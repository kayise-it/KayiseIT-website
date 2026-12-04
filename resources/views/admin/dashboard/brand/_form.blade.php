@php
    $isEdit = isset($editing) && $editing;
    $value = function (string $key, $default = '') use ($isEdit, $editing) {
        $current = $isEdit ? ($editing->{$key} ?? $default) : $default;

        return old($key, $current);
    };
    $label = 'block text-sm font-medium text-gray-700';
@endphp
<form method="POST"
      action="{{ $isEdit ? route('dashboard.brand.update', $editing) : route('dashboard.brand.store') }}"
      enctype="multipart/form-data"
      class="bg-white rounded-2xl shadow ring-1 ring-gray-200 p-5 sm:col-span-2 lg:col-span-4">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="flex items-start justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $isEdit ? 'Edit tile' : 'New tile' }}</h2>
            <p class="mt-1 text-sm text-gray-500">Title, text, a colour chip, a picture, and a file are all optional except the title.</p>
        </div>
        <a href="{{ route('dashboard.brand') }}" class="text-sm text-gray-500 hover:text-gray-800">Cancel</a>
    </div>

    <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="{{ $label }}" for="kicker">Label</label>
            <input id="kicker" name="kicker" value="{{ $value('kicker') }}" class="ki-input mt-1" placeholder="Trading name">
        </div>
        <div class="md:col-span-2">
            <label class="{{ $label }}" for="title">Title</label>
            <input id="title" name="title" required value="{{ $value('title') }}" class="ki-input mt-1">
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="{{ $label }}" for="sort_order">Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" required value="{{ $value('sort_order', $nextSort ?? 10) }}" class="ki-input mt-1">
        </div>
        <div class="md:col-span-3">
            <label class="{{ $label }}" for="body">Text</label>
            <textarea id="body" name="body" rows="3" class="ki-textarea mt-1">{{ $value('body') }}</textarea>
        </div>
        <div>
            <label class="{{ $label }}" for="size">Mosaic size</label>
            <select id="size" name="size" class="ki-select mt-1">
                @foreach(\App\Models\BrandBibleTile::SIZES as $key => $name)
                    <option value="{{ $key }}" @selected($value('size', 'small') === $key)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="{{ $label }}" for="swatch">Colour</label>
            <input id="swatch" name="swatch" value="{{ $value('swatch') }}" class="ki-input mt-1" placeholder="#00B050">
            @error('swatch')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="{{ $label }}" for="image">Picture</label>
            <x-file-upload id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" placeholder="Choose a picture" />
            @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            @if($isEdit && $editing->image_path)
                <label class="mt-2 inline-flex items-center gap-2 text-xs text-gray-600">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300">
                    Remove current picture
                </label>
            @endif
        </div>
        <div>
            <label class="{{ $label }}" for="download_label">File button label</label>
            <input id="download_label" name="download_label" value="{{ $value('download_label') }}" class="ki-input mt-1" placeholder="Download template">
        </div>
        <div>
            <label class="{{ $label }}" for="attachment">File</label>
            <x-file-upload id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.dotx" placeholder="Choose a file" />
            @error('attachment')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            @if($isEdit && $editing->download_path)
                <label class="mt-2 inline-flex items-center gap-2 text-xs text-gray-600">
                    <input type="checkbox" name="remove_download" value="1" class="rounded border-gray-300">
                    Remove current file
                </label>
            @endif
        </div>
    </div>

    <div class="mt-4 flex justify-end">
        <button type="submit" class="px-4 py-2 rounded-md bg-kb-100 text-sm font-semibold text-white hover:bg-kb-200">
            {{ $isEdit ? 'Save tile' : 'Add tile' }}
        </button>
    </div>
</form>
