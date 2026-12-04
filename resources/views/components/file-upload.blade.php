@props([
    'name',
    'accept' => null,
    'required' => false,
    'id' => null,
    'placeholder' => 'Choose a file',
])

<div
    x-data="{ fileName: '', dragging: false }"
    {{ $attributes->merge(['class' => 'mt-1']) }}
>
    <input
        x-ref="picker"
        type="file"
        name="{{ $name }}"
        @if($id) id="{{ $id }}" @endif
        @if($accept) accept="{{ $accept }}" @endif
        @if($required) required @endif
        class="sr-only"
        @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''"
    >
    <button
        type="button"
        @click="$refs.picker.click()"
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="
            dragging = false;
            const files = $event.dataTransfer.files;
            if (!files.length) return;
            $refs.picker.files = files;
            fileName = files[0].name;
        "
        class="flex h-10 w-full items-center gap-2 rounded-md border border-dashed bg-white px-3 text-left text-sm shadow-sm transition-colors"
        :class="dragging || fileName ? 'border-kb-100 bg-blue-50 text-gray-900' : 'border-gray-300 text-gray-600 hover:border-kb-100 hover:bg-blue-50 hover:text-kb-100'"
    >
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0l-4 4m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
        </svg>
        <span class="truncate" x-text="fileName || @js($placeholder)"></span>
    </button>
</div>
