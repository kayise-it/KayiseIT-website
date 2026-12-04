<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 bg-kb-100">
        <h2 class="text-2xl font-bold text-white">Documents</h2>
    </div>

    <div class="p-6">
        @if($missingDocuments->isNotEmpty())
            <div class="mb-6 flex items-start gap-2 rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                <i class="fas fa-exclamation-triangle mt-0.5 text-amber-500" aria-hidden="true"></i>
                <p>Still needed: {{ $missingDocuments->implode(', ') }}.</p>
            </div>
        @endif

        <form action="{{ route('dashboard.staff.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="form_section" value="documents">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @include('admin.dashboard.staff._documents', ['employee' => $employee])

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Verification Status</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center">
                            <input id="id_verifi_doc" name="id_verifi_doc" type="checkbox" value="1"
                                   class="h-4 w-4 text-kb-100 focus:ring-kb-100 border-gray-300 rounded"
                                   {{ old('id_verifi_doc', $employee->id_verifi_doc) ? 'checked' : '' }}>
                            <label for="id_verifi_doc" class="ml-2 block text-sm text-gray-900">ID Verification Document</label>
                        </div>

                        <div class="flex items-center">
                            <input id="proof_address_verifi_doc" name="proof_address_verifi_doc" type="checkbox" value="1"
                                   class="h-4 w-4 text-kb-100 focus:ring-kb-100 border-gray-300 rounded"
                                   {{ old('proof_address_verifi_doc', $employee->proof_address_verifi_doc) ? 'checked' : '' }}>
                            <label for="proof_address_verifi_doc" class="ml-2 block text-sm text-gray-900">Proof of Address</label>
                        </div>

                        <div class="flex items-center">
                            <input id="bank_confi_verifi" name="bank_confi_verifi" type="checkbox" value="1"
                                   class="h-4 w-4 text-kb-100 focus:ring-kb-100 border-gray-300 rounded"
                                   {{ old('bank_confi_verifi', $employee->bank_confi_verifi) ? 'checked' : '' }}>
                            <label for="bank_confi_verifi" class="ml-2 block text-sm text-gray-900">Bank Confirmation</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'details']) }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Back to details
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-kb-100 hover:bg-kb-200">
                    Save documents
                </button>
            </div>
        </form>
    </div>
</div>
