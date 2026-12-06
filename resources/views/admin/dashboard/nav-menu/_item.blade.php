<div class="rounded-md border border-gray-200 p-4">
    <label class="block text-sm font-medium text-gray-700">Label</label>
    <input type="text" name="{{ $prefix }}[label]" value="{{ $item['label'] ?? '' }}" required
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-500 focus:ring-kb-500 text-sm">
    <input type="hidden" name="{{ $prefix }}[type]" value="{{ $item['type'] ?? 'link' }}">
    <input type="hidden" name="{{ $prefix }}[route_name]" value="{{ $item['route_name'] ?? '' }}">
    <input type="hidden" name="{{ $prefix }}[url]" value="{{ $item['url'] ?? '' }}">
    <input type="hidden" name="{{ $prefix }}[url_hash]" value="{{ $item['url_hash'] ?? '' }}">
    <input type="hidden" name="{{ $prefix }}[active_key]" value="{{ $item['active_key'] ?? '' }}">
    <input type="hidden" name="{{ $prefix }}[active_patterns]" value="{{ $item['active_patterns'] ?? '' }}">
    <input type="hidden" name="{{ $prefix }}[badge_label]" value="{{ $item['badge_label'] ?? '' }}">
    <input type="hidden" name="{{ $prefix }}[title_attr]" value="{{ $item['title_attr'] ?? '' }}">
    <input type="hidden" name="{{ $prefix }}[open_in_new_tab]" value="{{ !empty($item['open_in_new_tab']) ? 1 : 0 }}">
    @if(!empty($item['href_preview']))
        <p class="mt-2 text-xs text-gray-500">{{ $item['href_preview'] }}</p>
    @endif
    @if(!empty($item['children']))
        <div class="mt-4 ml-4 flex flex-col gap-3 border-l border-gray-200 pl-4">
            @foreach($item['children'] as $childIndex => $child)
                @include('admin.dashboard.nav-menu._item', ['item' => $child, 'prefix' => $prefix.'[children]['.$childIndex.']'])
            @endforeach
        </div>
    @endif
</div>
