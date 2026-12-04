@if(auth()->user()?->hasStaffPermission('social.create'))
    <a href="{{ route('dashboard.social', ['source_type' => $type, 'source_id' => $id]) }}" class="{{ $class ?? 'inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium border border-kb-100 text-kb-100 hover:bg-kb-50' }}">Post</a>
@endif
