@extends('admin.dashboard.layout')

@section('page-title', $pageTitle)

@section('content')
    <div class="ki-page">
        @if(session('success'))
            <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <div class="ki-toolbar">
            <div class="ki-toolbar-start">
                <h1 class="text-lg font-semibold text-gray-900">Navigation menu</h1>
            </div>
            <div class="ki-toolbar-end">
                <form method="POST" action="{{ route('dashboard.nav-menu.reset') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                        Reset to defaults
                    </button>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('dashboard.nav-menu.store') }}" class="ki-panel">
            @csrf
            <p class="text-sm text-gray-600">Labels shown in the public header. Reset restores the standard menu.</p>
            <div class="mt-6 flex flex-col gap-4">
                @foreach($menuTree as $index => $item)
                    @include('admin.dashboard.nav-menu._item', ['item' => $item, 'prefix' => 'items['.$index.']'])
                @endforeach
            </div>
            <div class="mt-6">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-kb-100 border border-transparent rounded-md text-xs font-semibold uppercase tracking-widest text-white hover:bg-kb-200">
                    Save labels
                </button>
            </div>
        </form>

        @if(!empty($availablePages))
            <div class="ki-panel">
                <h2 class="text-sm font-semibold text-gray-900">Pages that can be linked</h2>
                <ul class="mt-3 flex flex-col gap-2 text-sm text-gray-700">
                    @foreach($availablePages as $page)
                        <li>{{ $page['label'] }} <span class="text-gray-400">{{ $page['route_name'] }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
