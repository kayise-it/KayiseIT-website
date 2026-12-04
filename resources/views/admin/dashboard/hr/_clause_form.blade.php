<form method="POST" action="{{ $action }}" class="mt-3 space-y-3">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <input type="hidden" name="job_title_id" value="{{ $clause->job_title_id }}">
    <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
        <div class="md:col-span-3">
            <label class="{{ $label }}">Title</label>
            <input type="text" name="title" required value="{{ $clause->title }}" class="{{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">Section</label>
            <select name="section" class="ki-select mt-1">
                <option value="body" @selected($clause->section === 'body')>Clause</option>
                <option value="schedule" @selected($clause->section === 'schedule')>Schedule</option>
            </select>
        </div>
        <div>
            <label class="{{ $label }}">Order</label>
            <input type="number" name="sort_order" min="0" max="9999" required value="{{ $clause->sort_order }}" class="{{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">Key</label>
            <input type="text" name="key" value="{{ $clause->key }}" pattern="[a-z0-9_\-]+" class="{{ $input }}" placeholder="optional">
        </div>
    </div>
    <div>
        <label class="{{ $label }}">Text</label>
        <textarea name="body" rows="{{ $clause->exists ? min(24, max(6, substr_count((string) $clause->body, "\n") + 2)) : 6 }}" required class="{{ $input }} font-mono text-xs">{{ $clause->body }}</textarea>
    </div>
    <div class="flex flex-wrap items-center gap-4 text-sm">
        <span class="text-gray-600">Applies to:</span>
        @foreach(config('contracts.types') as $k => $lbl)
            <label class="inline-flex items-center gap-1">
                <input type="checkbox" name="contract_types[]" value="{{ $k }}" @checked(in_array($k, $clause->contract_types ?? [], true)) class="rounded border-gray-300 text-kb-100"> {{ $lbl }}
            </label>
        @endforeach
        <span class="text-xs text-gray-400">(tick none for all types)</span>
        <label class="inline-flex items-center gap-1 ml-auto">
            <input type="checkbox" name="is_active" value="1" @checked($clause->is_active) class="rounded border-gray-300 text-kb-100"> Active
        </label>
        <button class="px-4 py-2 rounded-md text-sm font-medium text-white bg-kb-100 hover:bg-kb-200">{{ $clause->exists ? 'Save' : 'Add clause' }}</button>
    </div>
</form>
