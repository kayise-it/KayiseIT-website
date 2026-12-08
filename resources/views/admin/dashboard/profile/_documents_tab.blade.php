@php
    $missingDocuments = collect(\App\Helpers\StaffFolderHelper::DOCUMENT_TYPES)
        ->filter(fn ($meta) => blank($employee->{$meta['column']}))
        ->pluck('label');
@endphp
<div class="ki-panel max-w-4xl">
    <h2 class="text-base font-semibold text-gray-900 m-0">My documents</h2>
    <p class="mt-1 text-sm text-gray-600">Upload your own copies. These stay on your staff file.</p>
    @if($missingDocuments->isNotEmpty())
        <div class="mt-4 rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            Still needed: {{ $missingDocuments->implode(', ') }}.
        </div>
    @endif
    <form method="POST" action="{{ route('dashboard.profile.documents') }}" enctype="multipart/form-data" class="mt-4">
        @csrf
        @method('PUT')
        @include('admin.dashboard.staff._documents', ['employee' => $employee])
        <div class="mt-6">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-kb-100 text-white text-sm font-semibold rounded-md hover:bg-kb-200">
                Save documents
            </button>
        </div>
    </form>
</div>
