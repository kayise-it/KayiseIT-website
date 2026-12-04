@php
    $shots = array_slice($images ?? [], 0, 4);
    $n = count($shots);
@endphp
<div class="relative aspect-[4/3] shrink-0 overflow-hidden bg-slate-100">
    <div class="absolute inset-0">
        @if(!empty($videoUrl))
            <video class="h-full w-full object-cover" src="{{ $videoUrl }}" muted playsinline></video>
        @elseif($n === 0)
            <div class="flex h-full items-center justify-center px-4 text-center text-xs font-medium text-slate-400">No image</div>
        @else
            <div class="grid h-full w-full {{ $n === 1 ? 'grid-cols-1' : 'grid-cols-2' }} {{ $n > 2 ? 'grid-rows-2' : 'grid-rows-1' }}">
                @foreach($shots as $shot)
                    <img src="{{ $shot }}" alt="" class="h-full w-full object-cover {{ $n === 3 && $loop->last ? 'col-span-2' : '' }}">
                @endforeach
            </div>
        @endif
    </div>
</div>
