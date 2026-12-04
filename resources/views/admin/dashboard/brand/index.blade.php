@extends('admin.dashboard.layout')

@section('page-title', 'Brand bible')

@section('content')
<div class="p-6">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Company brand bible</h1>
            <p class="mt-1 text-sm text-gray-600">Upload the company font and the logo versions here. The tiles below are the rest of the brand rules.</p>
        </div>
        @if($canManage && ! $showForm)
            <a href="{{ route('dashboard.brand', ['tile' => 'new']) }}" class="inline-flex items-center px-4 py-2 rounded-md bg-kb-100 text-sm font-semibold text-white hover:bg-kb-200">
                Add tile
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('success') }}</div>
    @endif

    @include('admin.dashboard.brand._kit')

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" style="grid-auto-flow: dense; grid-auto-rows: minmax(11rem, auto);">
        @if($showForm)
            @include('admin.dashboard.brand._form', [
                'editing' => $editing,
                'nextSort' => ((int) $tiles->max('sort_order')) + 10,
            ])
        @endif

        @forelse($tiles as $tile)
            <article class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 {{ $tile->spanClass() }} {{ $editing && $editing->id === $tile->id ? 'ring-2 ring-kb-100' : '' }}">
                @if($tile->swatch)
                    <div class="h-16 shrink-0 border-b border-black/5" style="background: {{ $tile->swatch }}"></div>
                @endif
                @if($tile->imageUrl())
                    <div class="flex min-h-[7rem] items-center justify-center bg-gray-50 px-4 py-3">
                        <img src="{{ $tile->imageUrl() }}" alt="" class="max-h-28 w-auto">
                    </div>
                @endif
                <div class="flex flex-1 flex-col p-4 {{ $tile->size === 'large' ? 'sm:p-6' : '' }}">
                    @if($tile->kicker)
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">{{ $tile->kicker }}</p>
                    @endif
                    <h2 class="mt-1 font-semibold text-gray-900 {{ $tile->size === 'large' ? 'text-2xl' : 'text-base' }}">{{ $tile->title }}</h2>
                    @if($tile->body)
                        <p class="mt-2 whitespace-pre-line text-sm text-gray-600">{{ $tile->body }}</p>
                    @endif
                    @if($tile->downloadUrl())
                        <a href="{{ $tile->downloadUrl() }}" class="mt-3 text-sm font-semibold text-kb-100 hover:text-kb-200">{{ $tile->download_label ?: 'Download' }}</a>
                    @endif
                    @if($canManage)
                        <div class="mt-auto flex items-center gap-3 pt-4 text-xs">
                            <a href="{{ route('dashboard.brand', ['tile' => $tile->id]) }}" class="font-semibold text-gray-700 hover:text-gray-900">Edit</a>
                            <form method="POST" action="{{ route('dashboard.brand.destroy', $tile) }}" onsubmit="return confirm('Remove this tile?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-700 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <p class="sm:col-span-2 lg:col-span-4 text-sm text-gray-500">No tiles yet.</p>
        @endforelse
    </div>
</div>
@endsection
