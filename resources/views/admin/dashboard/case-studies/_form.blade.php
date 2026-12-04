@php
    use App\Support\CaseStudyTypes;

    $caseStudy = $caseStudy ?? null;
    $results = old('results_list', $caseStudy->results_list ?? [['text' => '']]);
    if (! is_array($results) || count($results) === 0) {
        $results = [['text' => '']];
    }
    $selectedType = old('type', $caseStudy->type ?? CaseStudyTypes::WEBSITE);
    if (! in_array($selectedType, CaseStudyTypes::keys(), true)) {
        $selectedType = CaseStudyTypes::WEBSITE;
    }
    $meta = old('type_meta', $caseStudy->type_meta ?? []);
    if (! is_array($meta)) {
        $meta = [];
    }
    $types = CaseStudyTypes::all();
    $scopeSelected = (array) ($meta['scope'] ?? []);
@endphp

<div
    class="space-y-6"
    x-data="{
        type: @js($selectedType),
        types: @js(collect($types)->map(fn ($t) => ['label' => $t['label'], 'help' => $t['help'], 'cover_hint' => $t['cover_hint'], 'requires_url' => $t['requires_url']])->all()),
        get current() { return this.types[this.type] || this.types.website; }
    }"
>
    {{-- TYPE SELECTOR --}}
    <div class="rounded-lg border border-gray-200 bg-slate-50 p-4">
        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
            Case study type <span class="text-red-500">*</span>
        </label>
        <select
            name="type"
            id="type"
            x-model="type"
            required
            class="w-full md:max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white"
        >
            @foreach(CaseStudyTypes::options() as $key => $label)
                <option value="{{ $key }}" @selected($selectedType === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-2 text-sm text-gray-600" x-text="current.help"></p>
        @error('type')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- SHARED: identity --}}
    <div class="border-t border-gray-200 pt-6">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-4">Shared details</h3>

        <div class="mb-6">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                Title <span class="text-red-500">*</span>
            </label>
            <input type="text" name="title" id="title" value="{{ old('title', $caseStudy->title ?? '') }}" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            <p class="mt-1 text-sm text-gray-500">Internal name. The public page can use a different outcome headline below.</p>
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="headline" class="block text-sm font-medium text-gray-700 mb-2">Outcome headline (public)</label>
            <input type="text" name="headline" id="headline" value="{{ old('headline', $caseStudy->headline ?? '') }}"
                   placeholder="How a municipal skills programme cut processing from 12 days to 5"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            @error('headline')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">URL slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $caseStudy->slug ?? '') }}"
                   placeholder="generated-from-title"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            <p class="mt-1 text-sm text-gray-500">Public URL: /case-studies/your-slug. Leave blank to generate from the title.</p>
            @error('slug')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="client_name" class="block text-sm font-medium text-gray-700 mb-2">Client name</label>
                <input type="text" name="client_name" id="client_name" value="{{ old('client_name', $caseStudy->client_name ?? '') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                @error('client_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <input type="text" name="year" id="year" value="{{ old('year', $caseStudy->year ?? '') }}" placeholder="2024"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div>
                <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                <input type="text" name="duration" id="duration" value="{{ old('duration', $caseStudy->duration ?? '') }}" placeholder="8 weeks"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
        </div>
    </div>

    {{-- TYPE-SPECIFIC --}}
    <div class="border-t border-gray-200 pt-6">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-1">Type requirements</h3>
        <p class="text-sm text-gray-500 mb-4">Fields below change with the type you selected.</p>

        {{-- Shared URL for website / software --}}
        <div x-show="type === 'website' || type === 'software'" x-cloak class="mb-4">
            <label for="hyperlink" class="block text-sm font-medium text-gray-700 mb-2">
                <span x-text="type === 'website' ? 'Live website URL' : 'Public / product URL (optional)'"></span>
                <span class="text-red-500" x-show="type === 'website'">*</span>
            </label>
            <input type="url" name="hyperlink" id="hyperlink" value="{{ old('hyperlink', $caseStudy->hyperlink ?? '') }}"
                   placeholder="https://example.com"
                   :required="type === 'website'"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
            @error('hyperlink')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- WEBSITE --}}
        <div x-show="type === 'website'" x-cloak class="space-y-4 rounded-lg border border-blue-100 bg-blue-50/40 p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="meta_tech_stack" class="block text-sm font-medium text-gray-700 mb-2">Tech stack</label>
                    <input type="text" name="type_meta[tech_stack]" id="meta_tech_stack" value="{{ $meta['tech_stack'] ?? '' }}"
                           placeholder="Laravel, Tailwind, MySQL"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
                <div>
                    <label for="meta_before_url" class="block text-sm font-medium text-gray-700 mb-2">Before URL (optional)</label>
                    <input type="url" name="type_meta[before_url]" id="meta_before_url" value="{{ $meta['before_url'] ?? '' }}"
                           placeholder="https://old-site.example.com"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-gray-800">
                <input type="checkbox" name="capture_screenshot" value="1" class="rounded border-gray-300 text-green-600 focus:ring-green-500"
                       {{ old('capture_screenshot') ? 'checked' : '' }}>
                Capture cover screenshot from the live URL on save
            </label>
            <p class="text-xs text-gray-500">Uses the live URL above. Skip this if you upload a cover manually.</p>
        </div>

        {{-- SOFTWARE --}}
        <div x-show="type === 'software'" x-cloak class="space-y-4 rounded-lg border border-indigo-100 bg-indigo-50/40 p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="meta_product_name" class="block text-sm font-medium text-gray-700 mb-2">Product name</label>
                    <input type="text" name="type_meta[product_name]" id="meta_product_name" value="{{ $meta['product_name'] ?? '' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
                <div>
                    <label for="meta_platform" class="block text-sm font-medium text-gray-700 mb-2">Platform</label>
                    <select name="type_meta[platform]" id="meta_platform" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <option value="">Select…</option>
                        @foreach(CaseStudyTypes::softwarePlatforms() as $key => $label)
                            <option value="{{ $key }}" @selected(($meta['platform'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label for="meta_demo_url" class="block text-sm font-medium text-gray-700 mb-2">Demo URL (optional)</label>
                <input type="url" name="type_meta[demo_url]" id="meta_demo_url" value="{{ $meta['demo_url'] ?? '' }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
            </div>
        </div>

        {{-- TRAINING --}}
        <div x-show="type === 'training'" x-cloak class="space-y-4 rounded-lg border border-emerald-100 bg-emerald-50/40 p-4">
            <div>
                <label for="meta_partners" class="block text-sm font-medium text-gray-700 mb-2">Partners</label>
                <input type="text" name="type_meta[partners]" id="meta_partners" value="{{ $meta['partners'] ?? '' }}"
                       placeholder="Unisa Enterprise, NYDA"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="meta_cohort_size" class="block text-sm font-medium text-gray-700 mb-2">Cohort size</label>
                    <input type="text" name="type_meta[cohort_size]" id="meta_cohort_size" value="{{ $meta['cohort_size'] ?? '' }}"
                           placeholder="300"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
                <div>
                    <label for="meta_completion_rate" class="block text-sm font-medium text-gray-700 mb-2">Completion rate</label>
                    <input type="text" name="type_meta[completion_rate]" id="meta_completion_rate" value="{{ $meta['completion_rate'] ?? '' }}"
                           placeholder="92%"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
                <div>
                    <label for="meta_employment_rate" class="block text-sm font-medium text-gray-700 mb-2">Employment / further study</label>
                    <input type="text" name="type_meta[employment_rate]" id="meta_employment_rate" value="{{ $meta['employment_rate'] ?? '' }}"
                           placeholder="75%"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
            </div>
            <div>
                <label for="meta_programme_dates" class="block text-sm font-medium text-gray-700 mb-2">Programme dates</label>
                <input type="text" name="type_meta[programme_dates]" id="meta_programme_dates" value="{{ $meta['programme_dates'] ?? '' }}"
                       placeholder="Jan–Jun 2023"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
            </div>
        </div>

        {{-- INFRASTRUCTURE --}}
        <div x-show="type === 'infrastructure'" x-cloak class="space-y-4 rounded-lg border border-amber-100 bg-amber-50/40 p-4">
            <div>
                <label for="meta_location" class="block text-sm font-medium text-gray-700 mb-2">Site / location</label>
                <input type="text" name="type_meta[location]" id="meta_location" value="{{ $meta['location'] ?? '' }}"
                       placeholder="Nelspruit office"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
            </div>
            <div>
                <p class="block text-sm font-medium text-gray-700 mb-2">Scope delivered</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                    @foreach(CaseStudyTypes::infrastructureScopeOptions() as $key => $label)
                        <label class="inline-flex items-center gap-2 text-sm text-gray-800 bg-white border border-gray-200 rounded-lg px-3 py-2">
                            <input type="checkbox" name="type_meta[scope][]" value="{{ $key }}"
                                   class="rounded border-gray-300 text-green-600 focus:ring-green-500"
                                   @checked(in_array($key, $scopeSelected, true))>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- REPAIR --}}
        <div x-show="type === 'repair'" x-cloak class="space-y-4 rounded-lg border border-rose-100 bg-rose-50/40 p-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="meta_device_type" class="block text-sm font-medium text-gray-700 mb-2">Device</label>
                    <select name="type_meta[device_type]" id="meta_device_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <option value="">Select…</option>
                        @foreach(CaseStudyTypes::repairDevices() as $key => $label)
                            <option value="{{ $key }}" @selected(($meta['device_type'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="meta_fault_category" class="block text-sm font-medium text-gray-700 mb-2">Fault</label>
                    <select name="type_meta[fault_category]" id="meta_fault_category" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <option value="">Select…</option>
                        @foreach(CaseStudyTypes::repairFaults() as $key => $label)
                            <option value="{{ $key }}" @selected(($meta['fault_category'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="meta_turnaround" class="block text-sm font-medium text-gray-700 mb-2">Turnaround</label>
                    <input type="text" name="type_meta[turnaround]" id="meta_turnaround" value="{{ $meta['turnaround'] ?? '' }}"
                           placeholder="Same day / 48 hours"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
            </div>
            <p class="text-xs text-gray-500">Use Extra photos for before/after shots.</p>
        </div>

        {{-- SUPPORT --}}
        <div x-show="type === 'support'" x-cloak class="space-y-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="meta_sla_tier" class="block text-sm font-medium text-gray-700 mb-2">SLA tier</label>
                    <input type="text" name="type_meta[sla_tier]" id="meta_sla_tier" value="{{ $meta['sla_tier'] ?? '' }}"
                           placeholder="Business / Priority"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
                <div>
                    <label for="meta_contract_duration" class="block text-sm font-medium text-gray-700 mb-2">Contract duration</label>
                    <input type="text" name="type_meta[contract_duration]" id="meta_contract_duration" value="{{ $meta['contract_duration'] ?? '' }}"
                           placeholder="12 months"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
                <div>
                    <label for="meta_tickets_before" class="block text-sm font-medium text-gray-700 mb-2">Tickets before (monthly)</label>
                    <input type="text" name="type_meta[tickets_before]" id="meta_tickets_before" value="{{ $meta['tickets_before'] ?? '' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
                <div>
                    <label for="meta_tickets_after" class="block text-sm font-medium text-gray-700 mb-2">Tickets after (monthly)</label>
                    <input type="text" name="type_meta[tickets_after]" id="meta_tickets_after" value="{{ $meta['tickets_after'] ?? '' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                </div>
            </div>
            <div>
                <label for="meta_response_time" class="block text-sm font-medium text-gray-700 mb-2">Typical response time</label>
                <input type="text" name="type_meta[response_time]" id="meta_response_time" value="{{ $meta['response_time'] ?? '' }}"
                       placeholder="Under 2 hours"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
            </div>
        </div>
    </div>

    {{-- SHARED: cover + gallery --}}
    <div class="border-t border-gray-200 pt-6">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-4">Photos</h3>
        <p class="text-sm text-gray-500 mb-3" x-text="current.cover_hint"></p>

        @if($caseStudy && $caseStudy->image)
            <div class="mb-3">
                <img src="{{ $caseStudy->imageUrl() }}" alt="Cover" class="w-full max-w-lg h-56 object-cover border border-gray-200">
                <label class="mt-2 inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="remove_cover" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                    Remove cover photo
                </label>
            </div>
        @endif

        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Cover photo</label>
        <input type="file" name="image" id="image"
               accept="image/jpeg,image/png,image/jpg,image/gif,image/webp,image/heic,image/heif"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
        <p class="mt-1 text-xs text-gray-500">Resized in your browser first, then again on save as a safety net (max 1600px wide). HEIC files convert on the server only.</p>
        <div id="cover-preview" class="mt-3 hidden">
            <div class="relative inline-block">
                <img alt="Cover preview" class="w-full max-w-lg h-56 object-cover border border-gray-200">
                <button type="button" id="cover-remove" class="absolute top-2 right-2 px-2 py-1 bg-white/90 border border-gray-300 rounded text-xs text-red-700 shadow-sm">× Remove</button>
            </div>
            <p id="cover-name" class="mt-1 text-xs text-gray-500 break-all"></p>
            <p id="cover-status" class="mt-1 text-xs text-gray-600"></p>
        </div>
        @error('image')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Extra photos</label>
            @if($caseStudy && $caseStudy->galleryImages && $caseStudy->galleryImages->count() > 0)
                <div class="mb-4 grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach($caseStudy->galleryImages as $galleryImage)
                        <label class="relative block">
                            <img src="{{ $galleryImage->url() }}" alt="Gallery image" class="w-full h-32 object-cover border border-gray-200">
                            <span class="mt-2 flex items-center gap-2 text-xs text-red-700">
                                <input type="checkbox" name="delete_gallery_images[]" value="{{ $galleryImage->id }}" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                Remove
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
            <input type="file" name="gallery_images[]" id="gallery_images" multiple
                   accept="image/jpeg,image/png,image/jpg,image/gif,image/webp,image/heic,image/heif"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            <div class="mt-2 flex items-center gap-3 text-xs text-gray-500">
                <span id="gallery-count"></span>
                <button type="button" id="gallery-clear" class="hidden px-2 py-1 border border-gray-300 rounded text-red-700 bg-white">Remove all selected</button>
            </div>
            <div id="gallery-preview" class="mt-3 grid grid-cols-2 md:grid-cols-4 gap-3"></div>
            @error('gallery_images.*')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- SHARED: story --}}
    <div class="border-t border-gray-200 pt-6">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-4">Story</h3>

        <div class="mb-6">
            <label for="problem" class="block text-sm font-medium text-gray-700 mb-2">
                The challenge <span class="text-red-500">*</span>
            </label>
            <textarea name="problem" id="problem" rows="4" required
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('problem', $caseStudy->problem ?? '') }}</textarea>
            @error('problem')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="solution" class="block text-sm font-medium text-gray-700 mb-2">
                Approach <span class="text-red-500">*</span>
            </label>
            <textarea name="solution" id="solution" rows="4" required
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('solution', $caseStudy->solution ?? '') }}</textarea>
            @error('solution')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="results" class="block text-sm font-medium text-gray-700 mb-2">Results summary</label>
            <textarea name="results" id="results" rows="3"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('results', $caseStudy->results ?? '') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Snapshot metrics</label>
            <div id="results-list-container">
                @foreach($results as $index => $result)
                    <div class="result-item mb-3">
                        <div class="flex items-center gap-2">
                            <input type="text"
                                   name="results_list[{{ $index }}][text]"
                                   value="{{ \App\Models\CaseStudy::plainMetric(is_array($result) ? ($result['text'] ?? '') : $result) }}"
                                   placeholder="e.g. Processing time 12 days → 5 days"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <button type="button" onclick="this.closest('.result-item').remove()" class="px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" onclick="addResultItem()" class="mt-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">
                <i class="fas fa-plus mr-2"></i>Add metric
            </button>
        </div>

        <div class="mb-6">
            <label for="quote" class="block text-sm font-medium text-gray-700 mb-2">Named quote</label>
            <textarea name="quote" id="quote" rows="3"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('quote', $caseStudy->quote ?? '') }}</textarea>
        </div>

        <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="quote_name" class="block text-sm font-medium text-gray-700 mb-2">Quote name</label>
                <input type="text" name="quote_name" id="quote_name" value="{{ old('quote_name', $caseStudy->quote_name ?? '') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div>
                <label for="quote_role" class="block text-sm font-medium text-gray-700 mb-2">Quote title / organisation</label>
                <input type="text" name="quote_role" id="quote_role" value="{{ old('quote_role', $caseStudy->quote_role ?? '') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
        </div>
    </div>

    {{-- SHARED: publishing --}}
    <div class="border-t border-gray-200 pt-6">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-4">Publishing</h3>
        <div class="mb-6 grid grid-cols-2 gap-4">
            <label class="flex items-center">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $caseStudy->is_featured ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                <span class="ml-2 text-sm text-gray-700">Featured on homepage</span>
            </label>
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $caseStudy->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                <span class="ml-2 text-sm text-gray-700">Published on website</span>
            </label>
        </div>
        <div class="mb-2">
            <label for="order" class="block text-sm font-medium text-gray-700 mb-2">Display order</label>
            <input type="number" name="order" id="order" value="{{ old('order', $caseStudy->order ?? 0) }}"
                   class="w-full md:max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
        </div>
    </div>
</div>

<script>
    let resultItemCount = {{ count($results) }};
    function addResultItem() {
        const container = document.getElementById('results-list-container');
        const newItem = document.createElement('div');
        newItem.className = 'result-item mb-3';
        newItem.innerHTML = `
            <div class="flex items-center gap-2">
                <input type="text"
                       name="results_list[${resultItemCount}][text]"
                       placeholder="e.g. Processing time 12 days → 5 days"
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                <button type="button" onclick="this.closest('.result-item').remove()" class="px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        container.appendChild(newItem);
        resultItemCount++;
    }
    // --- Client-side resize (first pass) + server safety net (second pass) ---
    // Mirrors config/image_downsizer.php: max 1600px wide, quality 82.
    // HEIC cannot be decoded in-browser and animated GIF would be flattened by
    // <canvas>, so both skip the client pass and keep the original for the server.
    // On ANY client error the broken resized temp is discarded and the ORIGINAL
    // is kept — the server re-validates and re-encodes regardless.
    const CLIENT_MAX_WIDTH = 1600;
    const CLIENT_QUALITY = 0.82;

    function clientSupportsWebp() {
        try {
            return document.createElement('canvas').toDataURL('image/webp').indexOf('data:image/webp') === 0;
        } catch (e) { return false; }
    }
    const CLIENT_OUTPUT_TYPE = clientSupportsWebp() ? 'image/webp' : 'image/jpeg';
    const CLIENT_OUTPUT_EXT = CLIENT_OUTPUT_TYPE === 'image/webp' ? 'webp' : 'jpg';

    function isHeicFile(file) {
        return /\.(heic|heif)$/i.test(file.name) || file.type === 'image/heic' || file.type === 'image/heif';
    }
    function isGifFile(file) {
        return /\.gif$/i.test(file.name) || file.type === 'image/gif';
    }
    function fmtBytes(n) {
        if (n < 1024 * 1024) return Math.round(n / 1024) + ' KB';
        return (n / 1048576).toFixed(2) + ' MB';
    }
    function canvasToBlob(canvas, type, quality) {
        return new Promise(function (resolve) { canvas.toBlob(resolve, type, quality); });
    }
    function decodeBitmap(file) {
        // Preferred: createImageBitmap (EXIF-aware where supported).
        if (window.createImageBitmap) {
            return createImageBitmap(file, { imageOrientation: 'from-image' }).catch(function () {
                return createImageBitmap(file);
            });
        }
        return new Promise(function (resolve, reject) {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = function () { URL.revokeObjectURL(url); resolve(img); };
            img.onerror = function () { URL.revokeObjectURL(url); reject(new Error('decode failed')); };
            img.src = url;
        });
    }
    async function clientResizeFile(file) {
        // Returns { file, note }. file is the resized file, or the original fallback.
        if (isHeicFile(file)) return { file: file, note: 'HEIC — server will convert' };
        if (isGifFile(file)) return { file: file, note: 'GIF kept — server handles' };
        try {
            const bitmap = await decodeBitmap(file);
            const srcW = bitmap.width, srcH = bitmap.height;
            if (!srcW || !srcH) throw new Error('unreadable dimensions');
            const scale = srcW > CLIENT_MAX_WIDTH ? CLIENT_MAX_WIDTH / srcW : 1;
            const canvas = document.createElement('canvas');
            canvas.width = Math.max(1, Math.round(srcW * scale));
            canvas.height = Math.max(1, Math.round(srcH * scale));
            const ctx = canvas.getContext('2d');
            if (!ctx) throw new Error('no canvas context');
            if (CLIENT_OUTPUT_TYPE === 'image/jpeg') { ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, canvas.width, canvas.height); }
            ctx.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
            if (bitmap.close) bitmap.close();
            const blob = await canvasToBlob(canvas, CLIENT_OUTPUT_TYPE, CLIENT_QUALITY);
            if (!blob) throw new Error('encode failed');
            const base = file.name.replace(/\.[^.]+$/, '') || 'image';
            const resized = new File([blob], base + '.' + CLIENT_OUTPUT_EXT, { type: CLIENT_OUTPUT_TYPE, lastModified: Date.now() });
            return { file: resized, note: fmtBytes(file.size) + ' → ' + fmtBytes(resized.size) };
        } catch (e) {
            // Delete the broken attempt; keep the original for the server.
            return { file: file, note: 'Resize failed — original kept' };
        }
    }

    // Block submit while any client resize is still running.
    const uploadForm = (document.getElementById('gallery_images') || document.getElementById('image') || {}).form || null;
    let pendingResizes = 0;
    let submitAfterReady = false;
    function trackResize(promise) {
        pendingResizes++;
        promise.finally(function () {
            pendingResizes--;
            if (pendingResizes === 0 && submitAfterReady && uploadForm) {
                submitAfterReady = false;
                uploadForm.submit();
            }
        });
    }
    if (uploadForm) {
        uploadForm.addEventListener('submit', function (e) {
            if (pendingResizes > 0) {
                e.preventDefault();
                submitAfterReady = true;
                const n = document.getElementById('gallery-count');
                if (n) n.textContent = 'Resizing in your browser… finishing ' + pendingResizes + ' image(s), then uploading (one moment).';
                const cs = document.getElementById('cover-status');
                if (cs) cs.textContent = 'Resizing in your browser… one moment.';
            }
        });
    }

    const coverInput = document.getElementById('image');
    if (coverInput) {
        const coverPreview = document.getElementById('cover-preview');
        const coverImg = coverPreview ? coverPreview.querySelector('img') : null;
        const coverName = document.getElementById('cover-name');
        const coverStatus = document.getElementById('cover-status');
        const coverRemove = document.getElementById('cover-remove');
        coverInput.addEventListener('change', function () {
            if (this.files && this.files[0] && coverPreview && coverImg) {
                const raw = this.files[0];
                coverImg.src = URL.createObjectURL(raw);
                if (coverName) coverName.textContent = raw.name;
                if (coverStatus) coverStatus.textContent = 'Resizing in your browser…';
                coverPreview.classList.remove('hidden');
                trackResize(clientResizeFile(raw).then(function (result) {
                    // Swap the input to the resized file; server re-encodes anyway.
                    const dt = new DataTransfer();
                    dt.items.add(result.file);
                    coverInput.files = dt.files;
                    if (coverImg) coverImg.src = URL.createObjectURL(result.file);
                    if (coverName) coverName.textContent = result.file.name;
                    if (coverStatus) coverStatus.textContent = result.note + ' • server will resize again on save';
                }));
            } else if (coverPreview) {
                coverPreview.classList.add('hidden');
            }
        });
        if (coverRemove) {
            coverRemove.addEventListener('click', function () {
                coverInput.value = '';
                if (coverPreview) coverPreview.classList.add('hidden');
                if (coverImg) coverImg.removeAttribute('src');
                if (coverStatus) coverStatus.textContent = '';
            });
        }
    }
    const galleryInput = document.getElementById('gallery_images');
    const galleryHolder = document.getElementById('gallery-preview');
    const galleryCount = document.getElementById('gallery-count');
    const galleryClear = document.getElementById('gallery-clear');
    if (galleryInput && galleryHolder) {
        const galleryItems = []; // { raw, ready, note, statusEl }
        const galleryTransfer = new DataTransfer();

        function syncGalleryInput() {
            const next = new DataTransfer();
            galleryItems.forEach(function (item) { next.items.add(item.ready || item.raw); });
            galleryTransfer.items.clear();
            Array.from(next.files).forEach(function (f) { galleryTransfer.items.add(f); });
            galleryInput.files = next.files;
        }

        function renderGallery() {
            galleryHolder.innerHTML = '';
            galleryItems.forEach(function (item, idx) {
                const current = item.ready || item.raw;
                const card = document.createElement('div');
                card.className = 'relative';
                if (isHeicFile(current)) {
                    const placeholder = document.createElement('div');
                    placeholder.className = 'w-full h-32 border border-gray-200 bg-gray-50 flex flex-col items-center justify-center text-center px-2';
                    const label = document.createElement('span');
                    label.className = 'text-xs font-medium text-gray-600 break-all';
                    label.textContent = current.name;
                    const sub = document.createElement('span');
                    sub.className = 'text-[11px] text-gray-400 mt-1';
                    sub.textContent = 'HEIC — will convert on save';
                    placeholder.appendChild(label);
                    placeholder.appendChild(sub);
                    card.appendChild(placeholder);
                } else {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(current);
                    img.alt = current.name;
                    img.title = current.name;
                    img.className = 'w-full h-32 object-cover border border-gray-200';
                    img.onerror = function () {
                        const placeholder = document.createElement('div');
                        placeholder.className = 'w-full h-32 border border-gray-200 bg-gray-50 flex items-center justify-center text-center px-2';
                        const label = document.createElement('span');
                        label.className = 'text-xs text-gray-600 break-all';
                        label.textContent = current.name;
                        placeholder.appendChild(label);
                        card.replaceChild(placeholder, img);
                    };
                    card.appendChild(img);
                }
                const status = document.createElement('p');
                status.className = 'mt-1 text-[11px] text-gray-500 break-all';
                status.textContent = item.note || ('Resizing ' + fmtBytes(item.raw.size) + ' in browser…');
                item.statusEl = status;
                card.appendChild(status);
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'mt-1 px-2 py-1 border border-gray-300 rounded text-xs text-red-700 bg-white w-full';
                removeBtn.textContent = '× Remove';
                removeBtn.setAttribute('aria-label', 'Remove ' + current.name);
                removeBtn.addEventListener('click', function () {
                    galleryItems.splice(idx, 1);
                    syncGalleryInput();
                    renderGallery();
                });
                card.appendChild(removeBtn);
                galleryHolder.appendChild(card);
            });
            if (galleryCount) {
                const busy = galleryItems.some(function (i) { return !i.ready && !i.done && !isHeicFile(i.raw) && !isGifFile(i.raw); });
                if (galleryItems.length) {
                    galleryCount.textContent = busy
                        ? ('Resizing ' + galleryItems.length + ' in your browser… (then server resizes again on save)')
                        : (galleryItems.length + ' selected — click Remove on any photo to unselect it before saving. Picking more adds to this list.');
                } else {
                    galleryCount.textContent = '';
                }
            }
            if (galleryClear) {
                galleryClear.classList.toggle('hidden', galleryItems.length === 0);
            }
        }

        galleryInput.addEventListener('change', function () {
            const seen = new Set(galleryItems.map(function (i) { return i.raw.name + '|' + i.raw.size + '|' + i.raw.lastModified; }));
            Array.from(this.files || []).forEach(function (file) {
                const key = file.name + '|' + file.size + '|' + file.lastModified;
                if (!seen.has(key)) {
                    galleryItems.push({ raw: file, ready: null, note: '', done: false });
                    seen.add(key);
                }
            });
            syncGalleryInput();
            renderGallery();
            // Sequential queue so 30 large photos don't spike browser memory.
            (async function () {
                for (const item of galleryItems) {
                    if (item.done || item.ready) continue;
                    item.note = 'Resizing ' + fmtBytes(item.raw.size) + ' in browser…';
                    if (item.statusEl) item.statusEl.textContent = item.note;
                    const job = clientResizeFile(item.raw).then(function (result) {
                        item.ready = result.file;
                        item.note = result.note;
                        item.done = true;
                        syncGalleryInput();
                        renderGallery();
                    });
                    trackResize(job);
                    await job;
                }
            })();
        });

        if (galleryClear) {
            galleryClear.addEventListener('click', function () {
                galleryItems.length = 0;
                syncGalleryInput();
                galleryInput.value = '';
                renderGallery();
            });
        }
    }
</script>
<style>[x-cloak]{display:none!important}</style>
