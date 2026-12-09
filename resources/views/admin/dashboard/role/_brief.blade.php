@php
    $section = $section ?? 'job';
    $roleBrief = $roleBrief ?? app(\App\Support\RoleBrief::class)->for($employee);
    $isKpi = $section === 'kpi';
    $html = $isKpi ? ($roleBrief['kpi_html'] ?? null) : ($roleBrief['description_html'] ?? null);
    $title = $roleBrief['title'] ?? null;
    $heading = $isKpi ? 'KPIs' : 'Job description';
    if (! $title) {
        $empty = 'No job title is on this profile yet.';
    } elseif ($isKpi) {
        $empty = 'No KPIs have been set for '.$title.' yet.';
    } else {
        $empty = 'No job description has been written for '.$title.' yet.';
    }
@endphp
<div class="ki-panel max-w-3xl">
    <h2 class="text-base font-semibold text-gray-900 m-0">{{ $heading }}</h2>
    @if($title)
        <p class="mt-1 text-sm text-gray-600">{{ $title }}</p>
    @endif
    @if($html)
        <div class="mt-4 flex flex-col gap-3">{!! $html !!}</div>
    @else
        <p class="mt-4 text-sm text-gray-500">{{ $empty }}</p>
    @endif
    @if(auth()->user()?->isSuperAdmin() && $employee->job_title_id)
        <p class="mt-4 text-sm">
            <a href="{{ route('dashboard.settings', ['tab' => 'clauses', 'scope' => $employee->job_title_id]) }}" class="text-kb-100 underline">Edit in the clause library</a>
        </p>
    @endif
</div>
