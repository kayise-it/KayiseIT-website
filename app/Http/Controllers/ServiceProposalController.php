<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceProposal;
use App\Services\Documents\OfficialPdf;
use App\Services\ServiceProposalService;
use App\Support\KayiseOffers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceProposalController extends Controller
{
    public function __construct(
        protected ServiceProposalService $proposals
    ) {
    }

    public function create(Service $service)
    {
        $service->load(['tiers.packages.features']);
        $rows = $this->proposals->packageDraftRows($service);
        $offerMeta = KayiseOffers::offerMetaForSlug($service->slug);

        return view('admin.services.proposals.create', [
            'service' => $service,
            'rows' => $rows,
            'offerMeta' => $offerMeta,
            'defaultMargin' => KayiseOffers::MARGIN_TYPICAL,
            'marginBenchmarks' => KayiseOffers::marginBenchmarks(),
            'intro' => $this->proposals->defaultIntro($service),
            'terms' => $this->proposals->defaultTerms(),
            'nextSteps' => $this->proposals->defaultNextSteps(),
        ]);
    }

    public function store(Request $request, Service $service)
    {
        $data = $this->validateProposal($request);
        $lines = $this->normalizeLines($request->input('lines', []));

        if (collect($lines)->where('included', true)->isEmpty()) {
            return back()->withInput()->with('error', 'Include at least one package.');
        }

        $proposal = $this->proposals->create(
            $service,
            $data,
            $lines,
            $request->user()?->id
        );

        return redirect()
            ->route('dashboard.services.proposals.show', $proposal)
            ->with('success', 'Proposal '.$proposal->reference.' created.');
    }

    public function show(ServiceProposal $proposal)
    {
        $proposal->load(['service', 'lines', 'creator']);

        return view('admin.services.proposals.show', compact('proposal'));
    }

    public function edit(ServiceProposal $proposal)
    {
        $proposal->load(['service', 'lines']);
        $marginDefault = (float) $proposal->default_margin_percent;
        // Refresh costs from KayiseOffers; keep previously selected service keys.
        $rows = $proposal->lines->map(function ($line) use ($marginDefault) {
            $keys = collect($line->selected_services ?? [])
                ->pluck('key')
                ->filter()
                ->values()
                ->all();

            return $this->proposals->applyCatalogCosting([
                'service_package_id' => $line->service_package_id,
                'package_name' => $line->package_name,
                'description' => $line->description,
                'included' => $line->included,
                'margin_percent' => $line->margin_percent,
                'selected_service_keys' => $keys !== [] ? $keys : null,
            ], $marginDefault);
        })->all();

        return view('admin.services.proposals.edit', [
            'proposal' => $proposal,
            'service' => $proposal->service,
            'rows' => $rows,
            'offerMeta' => KayiseOffers::offerMetaForSlug($proposal->service->slug),
            'defaultMargin' => $marginDefault,
            'marginBenchmarks' => KayiseOffers::marginBenchmarks(),
            'intro' => $proposal->intro,
            'terms' => $proposal->terms,
            'nextSteps' => $proposal->next_steps,
        ]);
    }

    public function update(Request $request, ServiceProposal $proposal)
    {
        $data = $this->validateProposal($request);
        $lines = $this->normalizeLines($request->input('lines', []));

        if (collect($lines)->where('included', true)->isEmpty()) {
            return back()->withInput()->with('error', 'Include at least one package.');
        }

        $proposal = $this->proposals->update($proposal, $data, $lines);

        return redirect()
            ->route('dashboard.services.proposals.show', $proposal)
            ->with('success', 'Proposal updated.');
    }

    public function pdf(ServiceProposal $proposal)
    {
        $proposal->load(['service', 'lines']);
        $filename = $proposal->reference.'.pdf';

        return OfficialPdf::make('pdf.service-proposal', [
            'proposal' => $proposal,
            'service' => $proposal->service,
        ], $proposal->reference)->download($filename);
    }

    protected function validateProposal(Request $request): array
    {
        return $request->validate([
            'client_name' => ['required', 'string', 'max:180'],
            'client_company' => ['nullable', 'string', 'max:180'],
            'client_email' => ['nullable', 'email', 'max:180'],
            'intro' => ['nullable', 'string'],
            'terms' => ['nullable', 'string'],
            'next_steps' => ['nullable', 'string'],
            'default_margin_percent' => ['nullable', 'numeric', 'min:0', 'max:90'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.package_name' => ['required', 'string', 'max:255'],
            'lines.*.pricing_model' => ['nullable', Rule::in(['one_off', 'monthly', 'hybrid'])],
            'lines.*.included' => ['nullable'],
            'lines.*.cost_one_off' => ['nullable', 'numeric', 'min:0'],
            'lines.*.cost_monthly' => ['nullable', 'numeric', 'min:0'],
            'lines.*.margin_percent' => ['nullable', 'numeric', 'min:0', 'max:90'],
            'lines.*.description' => ['nullable', 'string'],
            'lines.*.features' => ['nullable'],
            'lines.*.selected_service_keys' => ['nullable'],
            'lines.*.service_package_id' => ['nullable', 'integer'],
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @return list<array<string, mixed>>
     */
    protected function normalizeLines(array $lines): array
    {
        $out = [];
        foreach ($lines as $row) {
            if (empty($row['package_name'])) {
                continue;
            }
            $features = $row['features'] ?? [];
            if (is_string($features)) {
                $features = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $features) ?: [])));
            }
            $row['features'] = $features;

            $keys = $row['selected_service_keys'] ?? [];
            if (is_string($keys)) {
                $decoded = json_decode($keys, true);
                $keys = is_array($decoded) ? $decoded : [];
            }
            if (! is_array($keys)) {
                $keys = [];
            }
            $row['selected_service_keys'] = array_values(array_filter(array_map('strval', $keys)));
            $row['included'] = ! empty($row['included']);
            $out[] = $row;
        }

        return $out;
    }
}
