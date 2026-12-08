<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\ContractSignatureSession;
use App\Models\EmployeeContract;
use App\Services\Hr\ContractSignature;
use App\Services\Hr\ContractWorkflow;
use Illuminate\Http\Request;

class ContractSignatureController extends Controller
{
    public function __construct(
        protected ContractSignature $signatures,
        protected ContractWorkflow $workflow,
    ) {}

    public function startFromLink(string $token)
    {
        return $this->json(fn () => $this->signatures->start($this->contractFromLink($token)));
    }

    public function startMine(Request $request)
    {
        return $this->json(fn () => $this->signatures->start($this->contractFromUser($request)));
    }

    public function saveFromLink(Request $request, string $token)
    {
        return $this->saveDirect($request, $this->contractFromLink($token));
    }

    public function saveMine(Request $request)
    {
        return $this->saveDirect($request, $this->contractFromUser($request));
    }

    public function show(Request $request, string $signToken)
    {
        $session = $this->signatures->find($signToken);
        abort_unless($session, 404);

        if ($session->status === ContractSignatureSession::STATUS_SAVED) {
            return view('admin.dashboard.hr.contract_sign', [
                'state' => 'saved',
                'imageUrl' => route('contracts.sign.image', $signToken, false),
            ]);
        }

        if (! $session->isOpen()) {
            return response()->view('admin.dashboard.hr.contract_sign', ['state' => 'expired'], 410);
        }

        $raw = $this->signatures->claimDevice($session, $request->cookie(ContractSignature::DEVICE_COOKIE));
        if ($raw === null) {
            return response()->view('admin.dashboard.hr.contract_sign', ['state' => 'locked'], 409);
        }

        cookie()->queue(cookie(
            ContractSignature::DEVICE_COOKIE,
            $raw,
            ContractSignature::TTL_MINUTES + 10,
            '/contract/sign',
            null,
            $request->isSecure() || $request->headers->get('X-Forwarded-Proto') === 'https',
            true,
            false,
            'lax'
        ));

        return view('admin.dashboard.hr.contract_sign', [
            'state' => 'pad',
            'strokesUrl' => route('contracts.sign.strokes', $signToken, false),
            'saveUrl' => route('contracts.sign.save', $signToken, false),
            'expiresAt' => $session->expires_at->toIso8601String(),
        ]);
    }

    public function strokes(Request $request, string $signToken)
    {
        $session = $this->openSession($request, $signToken);

        $data = $request->validate([
            'strokes' => 'present|array|max:40',
            'strokes.*' => 'array|max:800',
        ]);

        return $this->json(fn () => [
            'strokes' => $this->signatures->syncStrokes($session, $data['strokes']),
        ]);
    }

    public function save(Request $request, string $signToken)
    {
        $session = $this->openSession($request, $signToken);
        $data = $this->pngPayload($request, true);

        return $this->json(function () use ($session, $data) {
            $this->signatures->savePad($session, $data['png'], $data['strokes'] ?? null);

            return ['status' => 'saved'];
        });
    }

    public function preview(string $signToken)
    {
        $session = $this->signatures->find($signToken);
        abort_unless($session, 404);

        return response()->json($this->signatures->preview($session, $signToken));
    }

    public function image(string $signToken)
    {
        $session = $this->signatures->find($signToken);
        $bytes = $session ? $this->signatures->image($session) : null;
        abort_unless($bytes, 404);

        return response($bytes, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    protected function saveDirect(Request $request, EmployeeContract $contract)
    {
        $data = $this->pngPayload($request, false);

        return $this->json(fn () => $this->signatures->saveDirect($contract, $data['png'], $data['strokes']));
    }

    protected function pngPayload(Request $request, bool $strokesOptional): array
    {
        return $request->validate([
            'png' => 'required|string|max:800000',
            'strokes' => ($strokesOptional ? 'nullable' : 'required').'|array|min:1|max:40',
            'strokes.*' => 'array|min:2|max:800',
            'strokes.*.*' => 'array',
            'strokes.*.*.x' => 'required|numeric|between:0,1',
            'strokes.*.*.y' => 'required|numeric|between:0,1',
        ]);
    }

    protected function openSession(Request $request, string $signToken): ContractSignatureSession
    {
        $session = $this->signatures->find($signToken);
        abort_unless($session, 404);
        abort_unless(
            $this->signatures->deviceMatches($session, $request->cookie(ContractSignature::DEVICE_COOKIE)),
            403,
            'Open this code on your phone before drawing.'
        );

        return $session;
    }

    protected function contractFromLink(string $token): EmployeeContract
    {
        $contract = $this->workflow->findByToken($token);
        abort_unless($contract, 404, 'This contract link is invalid or has been replaced by a newer one.');

        return $this->openContract($contract);
    }

    protected function contractFromUser(Request $request): EmployeeContract
    {
        $employee = $request->user()?->employee;
        abort_unless($employee, 403, 'No staff profile is linked to this account.');
        $contract = $employee->contracts()->whereNull('archived_at')->where('status', EmployeeContract::STATUS_SENT)->latest('id')->first();
        abort_unless($contract, 404);

        return $this->openContract($contract);
    }

    protected function openContract(EmployeeContract $contract): EmployeeContract
    {
        if ($contract->status === EmployeeContract::STATUS_SENT && $contract->expires_at?->isPast()) {
            $this->workflow->lapse($contract);
            abort(410, 'The response period for this contract has ended.');
        }
        abort_unless($contract->isAwaitingResponse(), 409, 'This contract is no longer open for a signature.');

        return $contract;
    }

    protected function json(\Closure $callback)
    {
        try {
            return response()->json($callback());
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }
    }
}
