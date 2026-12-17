@extends('admin.dashboard.layout')

@section('page-title', 'Services')

@section('content')
<div class="ki-page">
    <div class="ki-toolbar">
        <div class="ki-toolbar-start min-w-0">
            <p class="text-sm text-gray-600">Public offerings on the website — edit details, tiers, and subservices.</p>
        </div>
        <div class="ki-toolbar-end">
            <a href="{{ route('services') }}" target="_blank" rel="noopener"
               class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                View on website
            </a>
            <a href="{{ route('dashboard.services.addservice') }}"
               class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">
                Add Service
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            {{ session('error') }}
        </div>
    @endif
    @if(session('warning'))
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800" role="alert">
            {{ session('warning') }}
        </div>
    @endif

    @if($services->isEmpty())
        <div class="ki-panel text-center py-12">
            <p class="text-base font-semibold text-gray-900">No services yet</p>
            <p class="text-sm text-gray-500 mt-1">Add the first service to show it on the public site.</p>
            <a href="{{ route('dashboard.services.addservice') }}"
               class="inline-flex items-center mt-6 px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">
                Add Service
            </a>
        </div>
    @else
        <div class="ki-panel !p-0 overflow-hidden">
            <form action="{{ route('admin.dashboard.services.deleteSelected') }}" method="POST" id="delete-selected-form">
                @csrf
                @method('DELETE')
                <input type="hidden" name="selected_ids" id="selected-ids-input" value="">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 ki-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="w-12 px-4 py-3">
                                    <input id="checkbox-all" type="checkbox"
                                           class="w-4 h-4 text-kb-600 bg-white border-gray-300 rounded focus:ring-kb-500"
                                           aria-label="Select all services">
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tiers
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type
                                </th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($services as $service)
                                @php $pub = $service->publicSlug(); @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <input id="checkbox-table-{{ $service->id }}"
                                               value="{{ $service->id }}"
                                               name="selected_ids[]"
                                               type="checkbox"
                                               class="w-4 h-4 text-kb-600 bg-white border-gray-300 rounded focus:ring-kb-500 checkbox"
                                               aria-label="Select {{ $service->name }}">
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $service->name }}</div>
                                        @if($service->slug)
                                            <div class="text-xs text-gray-400 mt-0.5">{{ $service->slug }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <a class="text-kb-600 hover:underline" target="_blank" rel="noopener"
                                               href="{{ route('service.show.tier', ['slug' => $pub, 'tier' => 'small']) }}">S</a>
                                            <span class="text-gray-300">|</span>
                                            <a class="text-kb-600 hover:underline" target="_blank" rel="noopener"
                                               href="{{ route('service.show.tier', ['slug' => $pub, 'tier' => 'medium']) }}">M</a>
                                            <span class="text-gray-300">|</span>
                                            <a class="text-kb-600 hover:underline" target="_blank" rel="noopener"
                                               href="{{ route('service.show.tier', ['slug' => $pub, 'tier' => 'enterprise']) }}">E</a>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-md bg-gray-100 text-gray-700">
                                            {{ $service->service_type ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="ki-table-actions justify-end">
                                            <a href="{{ route('dashboard.services.viewservice.slug', $service->slug) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                                                View
                                            </a>
                                            <a href="{{ route('dashboard.services.viewservice', $service->id) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold text-white bg-kb-100 hover:bg-kb-600">
                                                Edit
                                            </a>
                                            <button type="button"
                                                    onclick="deleteService({{ $service->id }})"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold text-white bg-red-700 hover:bg-red-800">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 border-t border-gray-200 bg-gray-50">
                <button type="button" onclick="deleteSelected()"
                        class="inline-flex items-center px-4 py-2 rounded-md text-xs font-semibold uppercase tracking-widest text-white bg-red-700 hover:bg-red-800">
                    Delete selected
                </button>
                <span class="text-sm text-gray-500">{{ $services->count() }} services</span>
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAllCheckbox = document.getElementById('checkbox-all');
    const checkboxes = document.querySelectorAll('.checkbox');

    if (selectAllCheckbox && checkboxes.length > 0) {
        selectAllCheckbox.addEventListener('click', function () {
            checkboxes.forEach(function (checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    }
});

function deleteSelected() {
    const selectedIds = document.querySelectorAll('input[name="selected_ids[]"]:checked');
    const selectedIdsArray = Array.from(selectedIds).map(input => input.value);

    if (selectedIdsArray.length === 0) {
        alert('Please select at least one service to delete.');
        return;
    }

    if (confirm(`Are you sure you want to delete ${selectedIdsArray.length} service(s)?`)) {
        document.getElementById('selected-ids-input').value = JSON.stringify(selectedIdsArray);
        document.getElementById('delete-selected-form').submit();
    }
}

function deleteService(id) {
    if (!confirm('Are you sure you want to delete this service?')) {
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/dashboard/services/deleteservice/${id}`;

    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        alert('CSRF token not found. Please refresh the page and try again.');
        return;
    }

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken.getAttribute('content');
    form.appendChild(csrfInput);

    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection
