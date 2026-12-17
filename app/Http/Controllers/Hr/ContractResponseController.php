<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\EmployeeContract;
use App\Services\Hr\ContractSignature;
use App\Services\Hr\ContractWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Where the staff member reads and answers their contract: either through the
 * emailed link (token) or signed in, from "My contract" in the dashboard.
 */
class ContractResponseController extends Controller
{
    public function __construct(
        protected ContractWorkflow $workflow,
        protected ContractSignature $signatures,
    ) {}

    // ── Emailed link ────────────────────────────────────────────────

    protected function resolve(string $token): EmployeeContract
    {
        $contract = $this->workflow->findByToken($token);
        abort_unless($contract, 404, 'This contract link is invalid or has been replaced by a newer one.');

        return $this->lapseIfExpired($contract);
    }

    public function show(string $token)
    {
        $contract = $this->resolve($token);
        $this->workflow->markViewed($contract);

        return $this->reviewView(
            $contract,
            route('contracts.review.accept', $token),
            route('contracts.review.decline', $token),
            false,
            route('contracts.review.sign-session', $token),
            route('contracts.review.signature', $token),
        );
    }

    public function accept(Request $request, string $token)
    {
        return $this->handleAccept($request, $this->resolve($token), route('contracts.review', $token));
    }

    public function decline(Request $request, string $token)
    {
        return $this->handleDecline($request, $this->resolve($token), route('contracts.review', $token));
    }

    // ── Signed in: My contract ──────────────────────────────────────

    /**
     * The signed-in staff member's contract that matters now: one awaiting
     * their answer, else the latest signed one, else the latest they were sent.
     */
    protected function mine(Request $request): ?EmployeeContract
    {
        $employee = $request->user()?->employee;
        abort_unless($employee, 403, 'No staff profile is linked to this account.');

        $contracts = $employee->contracts()->with('employee')
            ->whereNull('archived_at')
            ->where('status', '!=', EmployeeContract::STATUS_DRAFT)
            ->get();
        $contract = $contracts->firstWhere('status', EmployeeContract::STATUS_SENT)
            ?? $contracts->first(fn (EmployeeContract $c) => $c->isFullySigned())
            ?? $contracts->first();

        return $contract ? $this->lapseIfExpired($contract) : null;
    }

    public function myShow(Request $request)
    {
        $contract = $this->mine($request);
        if (! $contract) {
            $preparing = $request->user()->employee->contracts()->where('status', EmployeeContract::STATUS_DRAFT)->exists();

            return view('admin.dashboard.hr.my_contract_empty', compact('preparing'));
        }
        $this->workflow->markViewed($contract);

        return $this->reviewView(
            $contract,
            route('dashboard.my-contract.accept'),
            route('dashboard.my-contract.decline'),
            true,
            route('dashboard.my-contract.sign-session'),
            route('dashboard.my-contract.signature'),
        );
    }

    public function myAccept(Request $request)
    {
        $contract = $this->mine($request);
        abort_unless($contract, 404);

        return $this->handleAccept($request, $contract, route('dashboard.my-contract'));
    }

    public function myDecline(Request $request)
    {
        $contract = $this->mine($request);
        abort_unless($contract, 404);

        return $this->handleDecline($request, $contract, route('dashboard.my-contract'));
    }

    public function myPdf(Request $request, EmployeeContract $contract)
    {
        abort_unless((int) $contract->employee_id === (int) $request->user()?->employee?->id, 403);
        abort_unless($contract->isFullySigned(), 403, 'Your contract PDF is available once it has been approved and signed.');

        return response($this->workflow->pdf($contract->load('employee')), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$contract->reference.'.pdf"',
        ]);
    }

    // ── Shared ──────────────────────────────────────────────────────

    protected function lapseIfExpired(EmployeeContract $contract): EmployeeContract
    {
        if ($contract->status === EmployeeContract::STATUS_SENT && $contract->expires_at?->isPast()) {
            $this->workflow->lapse($contract);
            $contract->refresh();
        }

        return $contract;
    }

    protected function reviewView(EmployeeContract $contract, string $acceptUrl, string $declineUrl, bool $signedIn = false, ?string $signSessionUrl = null, ?string $signSaveUrl = null)
    {
        return view('admin.dashboard.hr.contract_review', [
            'contract' => $contract,
            'html' => $contract->body_html,
            'acceptUrl' => $acceptUrl,
            'declineUrl' => $declineUrl,
            'signedIn' => $signedIn,
            'needsId' => filled($contract->employee->identityNumber()),
            'signSessionUrl' => $signSessionUrl,
            'signSaveUrl' => $signSaveUrl,
        ]);
    }

    protected function handleAccept(Request $request, EmployeeContract $contract, string $backUrl)
    {
        $employee = $contract->employee;

        $data = $request->validate([
            'signed_name' => 'required|string|max:255',
            'id_last4' => filled($employee->identityNumber()) ? 'required|digits:4' : 'nullable',
            'agree' => 'accepted',
            'sign_token' => 'required|alpha_num|size:48',
        ], [
            'agree.accepted' => 'Tick the box to confirm you have read and accept the contract.',
            'sign_token.required' => 'Draw and save your signature before accepting.',
        ]);

        $official = trim((string) $employee->full_name);
        $same = Str::of($data['signed_name'])->squish()->lower()->value() === Str::of($official)->squish()->lower()->value();
        if ($official === '' || ! $same) {
            return back()->withInput()->withErrors(['signed_name' => 'The name on this contract is '.$official.' and comes from the staff record.']);
        }
        if (filled($employee->identityNumber()) && substr(preg_replace('/\D/', '', $employee->identityNumber()), -4) !== $data['id_last4']) {
            $this->workflow->audit($contract, 'verification_failed', 'Acceptance attempt with incorrect ID digits.', 'employee');

            return back()->withInput()->withErrors(['id_last4' => 'Those digits do not match the ID number on file.']);
        }

        if (! $this->signatures->isSavedFor($contract, $data['sign_token'])) {
            return back()->withInput()->withErrors(['sign_token' => 'Draw and save your signature before accepting.']);
        }

        try {
            $this->workflow->accept($contract, $official, (string) $request->ip(), $request->userAgent(), $data['sign_token']);
        } catch (\RuntimeException $e) {
            return redirect($backUrl)->with('error', $e->getMessage());
        }

        return view('admin.dashboard.hr.contract_done', ['contract' => $contract->fresh('employee'), 'outcome' => 'accepted', 'signedIn' => $request->user() !== null]);
    }

    protected function handleDecline(Request $request, EmployeeContract $contract, string $backUrl)
    {
        $data = $request->validate(['decline_reason' => 'nullable|string|max:2000']);

        try {
            $this->workflow->decline($contract, $data['decline_reason'] ?? null);
        } catch (\RuntimeException $e) {
            return redirect($backUrl)->with('error', $e->getMessage());
        }

        return view('admin.dashboard.hr.contract_done', ['contract' => $contract->fresh('employee'), 'outcome' => 'declined', 'signedIn' => $request->user() !== null]);
    }
}
