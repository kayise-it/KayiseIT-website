@props(['active' => 'occupations'])

@php
    $showOnFrontend = \App\Models\SiteSetting::careerMappingVisible();
@endphp

<nav class="flex flex-wrap items-center gap-2 mb-6 border-b border-gray-200 pb-2">
    <a href="{{ route('dashboard.careermapping') }}"
       class="px-4 py-2 rounded-lg text-sm font-semibold min-h-[44px] inline-flex items-center {{ $active === 'occupations' ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
        Occupations
    </a>
    <a href="{{ route('dashboard.modules.index') }}"
       class="px-4 py-2 rounded-lg text-sm font-semibold min-h-[44px] inline-flex items-center {{ $active === 'modules' ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
        Training Modules
    </a>

    <div class="ml-auto flex items-center gap-3 min-h-[44px]">
        <span class="text-sm text-gray-600" id="career-mapping-toggle-label">
            {{ $showOnFrontend ? 'Visible on website' : 'Hidden on website' }}
        </span>
        <label class="relative inline-flex items-center cursor-pointer select-none" title="Show Career Mapping on the public website">
            <input type="checkbox"
                   class="sr-only peer"
                   id="career-mapping-frontend-toggle"
                   data-toggle-url="{{ route('dashboard.careermapping.toggle') }}"
                   {{ $showOnFrontend ? 'checked' : '' }}
                   onchange="toggleCareerMappingFrontend(this)">
            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-kg-700"></div>
        </label>
    </div>
</nav>

<script>
    function toggleCareerMappingFrontend(checkbox) {
        const url = checkbox.getAttribute('data-toggle-url');
        const label = document.getElementById('career-mapping-toggle-label');
        const wasChecked = checkbox.checked;

        checkbox.disabled = true;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({})
        })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (data.success) {
                    checkbox.checked = data.show_career_mapping;
                    if (label) {
                        label.textContent = data.show_career_mapping ? 'Visible on website' : 'Hidden on website';
                    }
                } else {
                    checkbox.checked = !wasChecked;
                    alert(data.message || 'Could not update Career Mapping visibility.');
                }
            })
            .catch(function () {
                checkbox.checked = !wasChecked;
                alert('Could not update Career Mapping visibility.');
            })
            .finally(function () {
                checkbox.disabled = false;
            });
    }
</script>
