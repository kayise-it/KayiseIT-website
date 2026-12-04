<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\ContractClause;
use App\Models\JobTitle;
use App\Services\Hr\ContractBuilder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContractClauseController extends Controller
{
    use AdminOnly;

    public function __construct()
    {
        $this->adminOnly('contracts.manage');
    }

    public function index(Request $request)
    {
        return redirect()->route('dashboard.settings', array_filter([
            'tab' => 'clauses',
            'scope' => $request->query('scope'),
        ], fn ($value) => $value !== null && $value !== ''));
    }

    /**
     * @return array<string, mixed>
     */
    public function viewData(Request $request): array
    {
        $titles = JobTitle::orderBy('name')->withCount(['employees'])->get();
        $scope = $request->query('scope', 'common');
        $selectedTitle = $scope !== 'common' ? $titles->firstWhere('id', (int) $scope) : null;

        $clauses = ContractClause::query()
            ->when($selectedTitle, fn ($q) => $q->where('job_title_id', $selectedTitle->id), fn ($q) => $q->whereNull('job_title_id'))
            ->orderBy('section')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $roleCounts = ContractClause::whereNotNull('job_title_id')->selectRaw('job_title_id, count(*) as n')->groupBy('job_title_id')->pluck('n', 'job_title_id');

        return [
            'titles' => $titles,
            'clauses' => $clauses,
            'scope' => $selectedTitle ? (string) $selectedTitle->id : 'common',
            'selectedTitle' => $selectedTitle,
            'roleCounts' => $roleCounts,
            'placeholders' => ContractBuilder::placeholderHelp(),
            'types' => config('contracts.types'),
        ];
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'job_title_id' => 'nullable|exists:job_titles,id',
            'key' => 'nullable|string|max:60|regex:/^[a-z0-9_\-]+$/',
            'section' => ['required', Rule::in(['body', 'schedule'])],
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:50000',
            'contract_types' => 'nullable|array',
            'contract_types.*' => [Rule::in(array_keys(config('contracts.types')))],
            'sort_order' => 'required|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['contract_types'] = ! empty($data['contract_types']) ? array_values($data['contract_types']) : null;

        return $data;
    }

    protected function back(?int $titleId)
    {
        return redirect()->route('dashboard.settings', ['tab' => 'clauses', 'scope' => $titleId ?: 'common']);
    }

    public function store(Request $request)
    {
        $clause = ContractClause::create($this->validated($request));

        return $this->back($clause->job_title_id)->with('success', 'Clause "'.$clause->title.'" added.');
    }

    public function update(Request $request, ContractClause $clause)
    {
        $clause->update($this->validated($request));

        return $this->back($clause->job_title_id)->with('success', 'Clause "'.$clause->title.'" saved.');
    }

    public function destroy(ContractClause $clause)
    {
        $titleId = $clause->job_title_id;
        $clause->delete();

        return $this->back($titleId)->with('success', 'Clause deleted. Contracts already issued keep their text.');
    }
}
