@php
    $input = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm';
    $label = 'block text-sm font-medium text-gray-700';
    $clauseLink = fn (array $params = []) => route('dashboard.settings', array_merge(['tab' => 'clauses'], $params));
@endphp
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Contract clause library</h1>
        <p class="text-sm text-gray-600 max-w-3xl mt-1">
            <strong>Common</strong> clauses go into every contract. Each <strong>job title</strong> can add its own clauses and schedules. The first role schedule becomes Schedule 1, "Roles and responsibilities".
            A job title with no role schedule gets a generic one automatically, so new job titles work straight away.
            Contracts you've already issued keep the text they were sent with.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <aside class="bg-white rounded-lg shadow p-3 h-fit">
            <a href="{{ $clauseLink(['scope' => 'common']) }}"
               class="block px-3 py-2 rounded-md text-sm {{ $scope === 'common' ? 'bg-kb-50 text-kb-100 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                Common to all contracts
            </a>
            <p class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-gray-400">Job titles</p>
            @foreach($titles as $t)
                <a href="{{ $clauseLink(['scope' => $t->id]) }}"
                   class="flex items-center justify-between px-3 py-2 rounded-md text-sm {{ $scope === (string) $t->id ? 'bg-kb-50 text-kb-100 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    <span>{{ $t->name }}@unless($t->is_active) <span class="text-xs text-gray-400">(inactive)</span>@endunless</span>
                    <span class="text-xs {{ ($roleCounts[$t->id] ?? 0) ? 'text-gray-500' : 'text-amber-600' }}">{{ ($roleCounts[$t->id] ?? 0) ?: 'generic' }}</span>
                </a>
            @endforeach
            @if(auth()->user()?->isSuperAdmin())
            <a href="{{ route('dashboard.settings', ['tab' => 'access', 'section' => 'titles']) }}" class="block px-3 pt-3 text-xs text-kb-100 underline">Add a job title</a>
            @endif
        </aside>

        <div class="lg:col-span-3 space-y-4">
            <h2 class="text-lg font-semibold text-gray-900">{{ $selectedTitle ? $selectedTitle->name.' clauses' : 'Common clauses' }}</h2>

            @foreach(['body' => 'Contract clauses', 'schedule' => 'Schedules'] as $section => $heading)
                @php $list = $clauses->where('section', $section); @endphp
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2">{{ $heading }} ({{ $list->count() }})</h3>
                    @forelse($list as $clause)
                        <details class="bg-white rounded-lg shadow mb-2 group">
                            <summary class="cursor-pointer px-4 py-3 flex items-center justify-between gap-3">
                                <span class="text-sm">
                                    <span class="text-gray-400 mr-2">#{{ $clause->sort_order }}</span>
                                    <span class="font-medium {{ $clause->is_active ? 'text-gray-900' : 'text-gray-400 line-through' }}">{{ $clause->title }}</span>
                                    @if($clause->key)<code class="ml-2 text-xs text-gray-500">{{ $clause->key }}</code>@endif
                                    @if($clause->contract_types)<span class="ml-2 text-xs text-amber-700">{{ collect($clause->contract_types)->map(fn ($k) => $types[$k] ?? $k)->implode(', ') }} only</span>@endif
                                </span>
                                <span class="text-xs text-kb-100">Edit</span>
                            </summary>
                            <div class="px-4 pb-4 border-t border-gray-100">
                                @include('admin.dashboard.hr._clause_form', ['clause' => $clause, 'action' => route('dashboard.contracts.clauses.update', $clause), 'method' => 'PUT'])
                                <form method="POST" action="{{ route('dashboard.contracts.clauses.destroy', $clause) }}" class="mt-2 text-right"
                                      onsubmit="return confirm('Delete “{{ addslashes($clause->title) }}”? Contracts you have already issued are not affected.');">
                                    @csrf @method('DELETE')
                                    <button class="text-sm text-red-700 hover:underline">Delete clause</button>
                                </form>
                            </div>
                        </details>
                    @empty
                        <p class="text-sm text-gray-500 mb-2">
                            @if($section === 'schedule' && $selectedTitle)
                                No role schedule yet. Contracts for {{ $selectedTitle->name }} get a generic "Roles and responsibilities" schedule. Add one below to make it specific to this role.
                            @else
                                None.
                            @endif
                        </p>
                    @endforelse
                </div>
            @endforeach

            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="font-semibold text-gray-900">Add a clause{{ $selectedTitle ? ' for '.$selectedTitle->name : ' to every contract' }}</h3>
                @include('admin.dashboard.hr._clause_form', [
                    'clause' => new \App\Models\ContractClause([
                        'job_title_id' => $selectedTitle?->id,
                        'section' => $selectedTitle && ! $clauses->where('section', 'schedule')->count() ? 'schedule' : 'body',
                        'key' => $selectedTitle && ! $clauses->where('section', 'schedule')->count() ? 'roles' : null,
                        'title' => $selectedTitle && ! $clauses->where('section', 'schedule')->count() ? '{job_title}: roles, responsibilities and targets' : '',
                        'sort_order' => $selectedTitle ? 10 : (($clauses->where('section', 'body')->where('sort_order', '<', 900)->max('sort_order') ?? 0) + 10),
                        'is_active' => true,
                    ]),
                    'action' => route('dashboard.contracts.clauses.store'),
                    'method' => 'POST',
                ])
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-700">
                <h3 class="font-semibold text-gray-900 mb-2">How to write a clause</h3>
                <ul class="list-disc ml-5 space-y-1">
                    <li>Leave a blank line to start a new numbered paragraph (5.1, 5.2 …).</li>
                    <li>Start a line with <code>- </code> to add a lettered sub-item (a), (b) …</li>
                    <li>Write table rows as <code>| Heading | Heading |</code>, one row per line. The first row is the header.</li>
                    <li>Refer to another clause with <code>{clause:key}</code> or a schedule with <code>{schedule:key}</code>. It becomes "clause 12" or "Schedule 4" with the right number.</li>
                </ul>
                <h4 class="font-semibold text-gray-900 mt-3 mb-1">Placeholders</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-1">
                    @foreach($placeholders as $key => $desc)
                        <p><code class="text-kb-100">{{ '{'.$key.'}' }}</code> <span class="text-gray-500">{{ $desc }}</span></p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
