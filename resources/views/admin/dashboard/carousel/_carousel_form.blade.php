@php
    $slides = $slides ?? $carousel ?? new \App\Models\Carousel();
    $isEdit = filled($slides->id);
    $templates = $templates ?? \App\Support\SlideTemplates::all();
    $blogs = $blogs ?? collect();
    $selectedTemplate = old('template', $slides->template ?? \App\Support\SlideTemplates::CLASSIC);
    $selectedLink = old('link_type', $slides->link_type ?? 'services');
    $selectedLifetime = old('lifetime', $isEdit
        ? ($slides->ends_at ? 'timed' : 'evergreen')
        : ($selectedTemplate === \App\Support\SlideTemplates::CAMPAIGN ? 'timed' : 'evergreen'));
    $endsAtValue = old('ends_at', $slides->ends_at
        ? $slides->ends_at->format('Y-m-d')
        : now()->addDays(\App\Models\Carousel::TIMED_DEFAULT_DAYS)->format('Y-m-d'));
    $reviewAtValue = old('review_at', $slides->review_at
        ? $slides->review_at->format('Y-m-d')
        : now()->addDays(\App\Models\Carousel::REVIEW_AFTER_DAYS)->format('Y-m-d'));
    $formAction = $isEdit
        ? route('admin.dashboard.carousel.update', $slides->id)
        : route('admin.dashboard.carousel.store');
    $currentImage = $slides->image ?? '';
    $previewSrc = $currentImage
        ? asset(ltrim(preg_replace('#^\.\./#', '', $currentImage), '/'))
        : '';
    $pickedExisting = old('existing_image', '');
    if (is_string($pickedExisting) && $pickedExisting !== '') {
        $previewSrc = asset(ltrim($pickedExisting, '/'));
    }
    $formDefaults = [
        'template' => $selectedTemplate,
        'linkType' => $selectedLink,
        'kicker' => old('head_title', $slides->title ?? ''),
        'headline' => old('middletxt', $slides->middletxt ?? ''),
        'support' => old('btmtxt', $slides->btmtxt ?? ''),
        'ctaLabel' => old('cta_label', $slides->cta_label ?? ''),
        'previewSrc' => $previewSrc,
        'lifetime' => $selectedLifetime,
        'endsAt' => $endsAtValue,
        'reviewAt' => $reviewAtValue,
    ];
@endphp

<style>
    [x-cloak] { display: none !important; }
    .slide-template-card { transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease; }
    .slide-template-card:hover { transform: translateY(-1px); }
    .slide-mini {
        height: 92px;
        border-radius: 0.5rem;
        overflow: hidden;
        position: relative;
        background: #0b1220;
    }
    .slide-mini::after { content: ""; position: absolute; inset: 0; }
    .slide-mini-classic::after { background: rgba(5,7,12,.62); }
    .slide-mini-editorial::after { background: linear-gradient(to top, rgba(5,7,12,.85) 0%, rgba(5,7,12,.1) 70%); }
    .slide-mini-campaign::after { background: linear-gradient(to top, rgba(5,7,12,.45) 0%, transparent 48%); }
    .slide-mini-copy { position: relative; z-index: 1; height: 100%; padding: .5rem .6rem; color: #fff; }
</style>

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <p class="font-medium mb-1">Please fix the following:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('slideForm', () => ({
            template: @json($formDefaults['template']),
            linkType: @json($formDefaults['linkType']),
            kicker: @json($formDefaults['kicker']),
            headline: @json($formDefaults['headline']),
            support: @json($formDefaults['support']),
            ctaLabel: @json($formDefaults['ctaLabel']),
            previewSrc: @json($formDefaults['previewSrc']),
            lifetime: @json($formDefaults['lifetime']),
            endsAt: @json($formDefaults['endsAt']),
            reviewAt: @json($formDefaults['reviewAt']),
            lifetimeTouched: @json($isEdit || old('lifetime') !== null),
            libraryUrl: @json(route('admin.dashboard.carousel.media')),
            libraryOpen: false,
            libraryTab: 'library',
            libraryQuery: '',
            librarySource: 'all',
            libraryItems: [],
            libraryLoading: false,
            libraryError: '',
            libraryPick: null,
            existingPath: @json(old('existing_image', '')),
            searchTimer: null,
            chooseTemplate(key) {
                this.template = key;
                if (key === 'campaign' && this.linkType === 'services') this.linkType = 'blog';
                if (this.lifetimeTouched) return;
                this.lifetime = key === 'campaign' ? 'timed' : 'evergreen';
            },
            onFile(event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;
                this.existingPath = '';
                this.libraryPick = null;
                const reader = new FileReader();
                reader.onload = (e) => { this.previewSrc = e.target.result; };
                reader.readAsDataURL(file);
                this.libraryOpen = false;
            },
            openLibrary(tab) {
                this.libraryTab = tab || 'library';
                this.libraryOpen = true;
                this.loadLibrary();
            },
            closeLibrary() {
                this.libraryOpen = false;
            },
            scheduleSearch() {
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => this.loadLibrary(), 250);
            },
            setSource(source) {
                this.librarySource = source;
                this.loadLibrary();
            },
            async loadLibrary() {
                this.libraryLoading = true;
                this.libraryError = '';
                const url = new URL(this.libraryUrl, window.location.origin);
                if (this.libraryQuery) url.searchParams.set('q', this.libraryQuery);
                if (this.librarySource !== 'all') url.searchParams.set('source', this.librarySource);
                try {
                    const res = await fetch(url, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    });
                    if (!res.ok) throw new Error('load failed');
                    const data = await res.json();
                    this.libraryItems = data.images || [];
                    if (this.libraryPick) {
                        this.libraryPick = this.libraryItems.find((item) => item.path === this.libraryPick.path) || this.libraryPick;
                    }
                } catch (e) {
                    this.libraryError = 'Could not load your images. Try again.';
                } finally {
                    this.libraryLoading = false;
                }
            },
            highlight(item) {
                this.libraryPick = item;
            },
            useLibraryImage() {
                if (!this.libraryPick) return;
                this.previewSrc = this.libraryPick.url;
                this.existingPath = this.libraryPick.path;
                if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                this.libraryOpen = false;
            },
            templateLabel() {
                return { classic: 'Classic overlay', editorial: 'Editorial caption', campaign: 'Campaign visual' }[this.template] || this.template;
            },
            defaultCta() {
                if (this.linkType === 'blog') return 'Read the story';
                if (this.linkType === 'custom') return 'Learn more';
                return 'Explore services';
            }
        }));
    });
</script>

<form
    action="{{ $formAction }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="slideForm"
    class="relative space-y-8"
>
    @csrf
    @if($isEdit)
        @method('PUT')
        <input type="hidden" name="id" value="{{ $slides->id }}">
    @endif
    <input type="hidden" name="template" value="{{ $selectedTemplate }}" :value="template">

    <section>
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Choose a template</h3>
            <p class="mt-1 text-sm text-gray-500">Templates keep everyday slides consistent. Campaign lets the photograph be the design — nothing is forced into three overlay lines.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4" role="radiogroup" aria-label="Slide template">
            @foreach ($templates as $key => $meta)
                <button
                    type="button"
                    role="radio"
                    :aria-checked="template === '{{ $key }}'"
                    @click="chooseTemplate('{{ $key }}')"
                    class="slide-template-card text-left rounded-xl border-2 bg-white p-3 focus:outline-none focus:ring-2 focus:ring-kb-100 focus:ring-offset-2"
                    :class="template === '{{ $key }}' ? 'border-kb-100 shadow-md' : 'border-gray-200 hover:border-gray-300'"
                >
                    <div class="slide-mini slide-mini-{{ $key }} mb-3">
                        @if($key === 'classic')
                            <div class="slide-mini-copy flex flex-col justify-center">
                                <span class="text-[9px] font-bold uppercase tracking-[0.16em] text-green-300">Kicker</span>
                                <span class="text-[12px] font-extrabold leading-tight">Headline</span>
                                <span class="text-[9px] text-gray-300 mt-0.5">Supporting line</span>
                                <span class="mt-1 inline-flex w-fit rounded-full bg-green-500 px-2 py-0.5 text-[8px] font-bold text-green-950">Button</span>
                            </div>
                        @elseif($key === 'editorial')
                            <div class="slide-mini-copy flex flex-col justify-end">
                                <span class="text-[11px] font-bold leading-tight">Headline on the photo</span>
                                <span class="mt-1 inline-flex w-fit rounded-full bg-green-500 px-2 py-0.5 text-[8px] font-bold text-green-950">Read more</span>
                            </div>
                        @else
                            <div class="slide-mini-copy flex flex-col justify-end">
                                <span class="text-[9px] text-white/80">Uncovered photography</span>
                                <span class="mt-1 inline-flex w-fit rounded-full bg-green-500/95 px-2 py-0.5 text-[8px] font-bold text-green-950">Read the story</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $meta['label'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $meta['tagline'] }}</p>
                        </div>
                        <span
                            class="mt-0.5 h-4 w-4 shrink-0 rounded-full border-2"
                            :class="template === '{{ $key }}' ? 'border-kb-100 bg-kb-100' : 'border-gray-300 bg-white'"
                        ></span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-gray-500">{{ $meta['use_when'] }}</p>
                </button>
            @endforeach
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <div class="lg:col-span-3 space-y-6">
            <section class="rounded-xl border border-gray-200 bg-white p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-1">Copy</h3>
                <p class="text-sm text-gray-500 mb-5" x-show="template === 'classic'">These three lines sit over a darkened photo, same structure as the current homepage hero.</p>
                <p class="text-sm text-gray-500 mb-5" x-show="template === 'editorial'" x-cloak>Keep this short. Only the caption bar is darkened — the rest of the photo stays visible.</p>
                <p class="text-sm text-gray-500 mb-5" x-show="template === 'campaign'" x-cloak>Headline and supporting line are optional. Leave them blank if the photo already speaks — for example a symposium stage graphic that should not be re-captioned.</p>

                <div class="space-y-4">
                    <div>
                        <label for="head_title" class="block text-sm font-medium text-gray-700">
                            <span x-show="template === 'campaign'" x-cloak>Slide name</span>
                            <span x-show="template !== 'campaign'">Kicker</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <p class="text-xs text-gray-500 mt-0.5" x-show="template === 'campaign'" x-cloak>Shown in the dashboard and used as the image label. Not drawn over the photo unless you also add a headline.</p>
                        <input
                            type="text"
                            name="head_title"
                            id="head_title"
                            x-model="kicker"
                            value="{{ old('head_title', $slides->title ?? '') }}"
                            class="mt-1 focus:ring-kb-100 focus:border-kb-100 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('head_title') border-red-500 @enderror"
                            placeholder="e.g. 4IR Symposium recap"
                        >
                    </div>

                    <div>
                        <label for="middletxt" class="block text-sm font-medium text-gray-700">
                            Headline
                            <span class="text-red-500" x-show="template === 'classic'">*</span>
                            <span class="text-gray-400 font-normal" x-show="template !== 'classic'" x-cloak>(optional)</span>
                        </label>
                        <input
                            type="text"
                            name="middletxt"
                            id="middletxt"
                            x-model="headline"
                            value="{{ old('middletxt', $slides->middletxt ?? '') }}"
                            class="mt-1 focus:ring-kb-100 focus:border-kb-100 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('middletxt') border-red-500 @enderror"
                            placeholder="The line people read first"
                        >
                    </div>

                    <div>
                        <label for="btmtxt" class="block text-sm font-medium text-gray-700">
                            Supporting line
                            <span class="text-red-500" x-show="template === 'classic'">*</span>
                            <span class="text-gray-400 font-normal" x-show="template !== 'classic'" x-cloak>(optional)</span>
                        </label>
                        <input
                            type="text"
                            name="btmtxt"
                            id="btmtxt"
                            x-model="support"
                            value="{{ old('btmtxt', $slides->btmtxt ?? '') }}"
                            class="mt-1 focus:ring-kb-100 focus:border-kb-100 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('btmtxt') border-red-500 @enderror"
                            placeholder="A short follow-up sentence"
                        >
                    </div>
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-1">Where this slide goes</h3>
                <p class="text-sm text-gray-500 mb-5">Classic slides can still open Services. Campaign slides should usually open a specific story — a blog, an event page, or any URL.</p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                    @foreach ([
                        'none' => 'No link',
                        'services' => 'Services',
                        'blog' => 'Blog post',
                        'custom' => 'Custom URL',
                    ] as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="link_type" value="{{ $value }}" class="sr-only" x-model="linkType" @checked($selectedLink === $value)>
                            <span
                                class="flex items-center justify-center rounded-lg border px-3 py-2 text-sm font-medium"
                                :class="linkType === '{{ $value }}' ? 'border-kb-100 bg-kb-50 text-kb-700' : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300'"
                            >{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="space-y-4">
                    <div x-show="linkType === 'blog'" x-cloak>
                        <label for="blog_id" class="block text-sm font-medium text-gray-700">Blog post</label>
                        @if($blogs->isEmpty())
                            <p class="mt-2 text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-md px-3 py-2">No blog posts yet. Publish the symposium recap first, then point this slide at it.</p>
                        @else
                            <select
                                name="blog_id"
                                id="blog_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm @error('blog_id') border-red-500 @enderror"
                            >
                                <option value="">Select a post</option>
                                @foreach ($blogs as $blog)
                                    <option value="{{ $blog->id }}" @selected(old('blog_id', $slides->blog_id ?? '') == $blog->id)>
                                        {{ $blog->title }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div x-show="linkType === 'custom'" x-cloak>
                        <label for="cta_url" class="block text-sm font-medium text-gray-700">URL</label>
                        <input
                            type="text"
                            name="cta_url"
                            id="cta_url"
                            value="{{ old('cta_url', $slides->cta_url ?? '') }}"
                            placeholder="/gallery or https://www.kayiseit.com/..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm @error('cta_url') border-red-500 @enderror"
                        >
                        <p class="mt-1 text-xs text-gray-500">A page on this site, such as /gallery, or a full address starting with https://.</p>
                    </div>

                    <div x-show="linkType !== 'none'" x-cloak>
                        <label for="cta_label" class="block text-sm font-medium text-gray-700">Button label</label>
                        <input
                            type="text"
                            name="cta_label"
                            id="cta_label"
                            x-model="ctaLabel"
                            value="{{ old('cta_label', $slides->cta_label ?? '') }}"
                            placeholder="Read the story"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm"
                        >
                        <p class="mt-1 text-xs text-gray-500">Leave blank to use a sensible default for the destination you chose.</p>
                    </div>
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-1">How long should this stay up?</h3>
                <p class="text-sm text-gray-500 mb-5">If it would be untrue or unwelcome a year from now — a symposium, an intake, a dated campaign — give it an end date. It leaves the homepage that day and stays in this list. A services slide can stay; we will ask you to check it.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mb-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="lifetime" value="evergreen" class="sr-only" x-model="lifetime" @change="lifetimeTouched = true">
                        <span
                            class="block rounded-lg border px-3 py-3 text-sm"
                            :class="lifetime === 'evergreen' ? 'border-kb-100 bg-kb-50 text-kb-700' : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300'"
                        >
                            <span class="block font-semibold">Long-lasting</span>
                            <span class="block mt-0.5 text-xs font-normal opacity-80">Stays on the homepage. We ask you to check it.</span>
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="lifetime" value="timed" class="sr-only" x-model="lifetime" @change="lifetimeTouched = true">
                        <span
                            class="block rounded-lg border px-3 py-3 text-sm"
                            :class="lifetime === 'timed' ? 'border-kb-100 bg-kb-50 text-kb-700' : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300'"
                        >
                            <span class="block font-semibold">Until a date</span>
                            <span class="block mt-0.5 text-xs font-normal opacity-80">Drops off the homepage after that day.</span>
                        </span>
                    </label>
                </div>

                <div x-show="lifetime === 'timed'" x-cloak>
                    <label for="ends_at" class="block text-sm font-medium text-gray-700">Last day on the homepage</label>
                    <input
                        type="date"
                        name="ends_at"
                        id="ends_at"
                        x-model="endsAt"
                        value="{{ $endsAtValue }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm @error('ends_at') border-red-500 @enderror"
                    >
                    <p class="mt-1 text-xs text-gray-500">Starts at {{ \App\Models\Carousel::TIMED_DEFAULT_DAYS }} days from today. Change it if the event should come down sooner or stay up longer.</p>
                    @error('ends_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div x-show="lifetime === 'evergreen'" x-cloak>
                    <label for="review_at" class="block text-sm font-medium text-gray-700">Ask me to check it on</label>
                    <input
                        type="date"
                        name="review_at"
                        id="review_at"
                        x-model="reviewAt"
                        value="{{ $reviewAtValue }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm @error('review_at') border-red-500 @enderror"
                    >
                    <p class="mt-1 text-xs text-gray-500">It stays up either way. The dashboard flags it on this date so a person can confirm it is still true.</p>
                    @error('review_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <section class="rounded-xl border border-gray-200 bg-white p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-1">Slide image</h3>
                <p class="text-sm text-gray-500 mb-4">Landscape, at least 1920×1080. Upload a new file, or use a photo already in the gallery, blogs, case studies, or other slides.</p>

                <button type="button" class="block w-full text-left" @click="openLibrary('library')">
                    <div
                        class="relative overflow-hidden rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 aspect-video"
                        :class="previewSrc ? 'border-solid border-gray-200' : ''"
                    >
                        <img
                            x-show="previewSrc"
                            :src="previewSrc"
                            alt="Slide preview"
                            class="absolute inset-0 h-full w-full object-cover"
                        >
                        <div x-show="!previewSrc" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 px-4 text-center">
                            <svg class="h-10 w-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 16l5-5 4 4 6-7 3 3v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6z" />
                                <circle cx="8" cy="8" r="1.5" />
                            </svg>
                            <span class="text-sm font-medium text-gray-600">Choose an image</span>
                            <span class="text-xs mt-1">Upload a new file, or pick one you already have</span>
                        </div>
                    </div>
                </button>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" @click="openLibrary('upload')" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Upload new
                    </button>
                    <button type="button" @click="openLibrary('library')" class="inline-flex items-center rounded-md border border-kb-100 bg-kb-50 px-3 py-1.5 text-sm font-medium text-kb-700 hover:bg-kb-100/10">
                        Media library
                    </button>
                </div>
                <p class="mt-2 text-xs text-gray-500" x-show="existingPath" x-cloak>Using an image already on the site. Saving will not upload a new copy.</p>
                @error('profile_picture')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('existing_image')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <input id="profile_picture_input" x-ref="fileInput" type="file" name="profile_picture" accept="image/jpeg,image/png,image/gif,image/webp" class="sr-only" @change="onFile($event)">
                <input type="hidden" name="existing_image" :value="existingPath">

                <template x-teleport="body">
                    <div
                        x-show="libraryOpen"
                        x-cloak
                        class="fixed inset-0 z-[80] flex items-center justify-center p-4"
                        @keydown.escape.window="closeLibrary()"
                    >
                        <div class="absolute inset-0 bg-gray-900/60" @click="closeLibrary()"></div>
                        <div
                            role="dialog"
                            aria-modal="true"
                            aria-label="Choose an image"
                            class="relative flex max-h-[min(820px,90vh)] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-xl"
                        >
                            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-900">Choose an image</h3>
                                    <p class="text-sm text-gray-500">Upload a new file, or use one you already have.</p>
                                </div>
                                <button type="button" class="rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600" @click="closeLibrary()" aria-label="Close">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div class="flex gap-2 border-b border-gray-200 px-5">
                                <button type="button" class="border-b-2 px-3 py-3 text-sm font-medium" :class="libraryTab === 'upload' ? 'border-kb-100 text-kb-700' : 'border-transparent text-gray-500 hover:text-gray-800'" @click="libraryTab = 'upload'">Upload</button>
                                <button type="button" class="border-b-2 px-3 py-3 text-sm font-medium" :class="libraryTab === 'library' ? 'border-kb-100 text-kb-700' : 'border-transparent text-gray-500 hover:text-gray-800'" @click="libraryTab = 'library'">Media library</button>
                            </div>

                            <div class="min-h-0 flex-1 overflow-y-auto p-5" x-show="libraryTab === 'upload'">
                                <button type="button" class="flex w-full flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-16 text-center hover:border-kb-100 hover:bg-kb-50/40" @click="$refs.fileInput.click()">
                                    <span class="text-sm font-medium text-gray-800">Click to upload</span>
                                    <span class="mt-1 text-xs text-gray-500">JPEG, PNG or WebP · up to 8MB</span>
                                </button>
                            </div>

                            <div class="flex min-h-0 flex-1 flex-col" x-show="libraryTab === 'library'" x-cloak>
                                <div class="space-y-3 border-b border-gray-100 px-5 py-3">
                                    <input
                                        type="search"
                                        x-model="libraryQuery"
                                        @input="scheduleSearch()"
                                        placeholder="Search by name or album"
                                        class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-kb-100 focus:ring-kb-100"
                                    >
                                    <div class="flex flex-wrap gap-1.5">
                                        <template x-for="source in [{id:'all', label:'All'}, {id:'gallery', label:'Gallery'}, {id:'carousel', label:'Slides'}, {id:'blogs', label:'Blogs'}, {id:'case-studies', label:'Case studies'}]" :key="source.id">
                                            <button
                                                type="button"
                                                class="rounded-full px-3 py-1 text-xs font-medium"
                                                :class="librarySource === source.id ? 'bg-kb-100 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                                @click="setSource(source.id)"
                                                x-text="source.label"
                                            ></button>
                                        </template>
                                    </div>
                                </div>
                                <div class="min-h-[280px] flex-1 overflow-y-auto p-5">
                                    <p x-show="libraryLoading" class="text-sm text-gray-500">Loading images…</p>
                                    <p x-show="libraryError" class="text-sm text-red-600" x-text="libraryError"></p>
                                    <p x-show="!libraryLoading && !libraryError && libraryItems.length === 0" class="text-sm text-gray-500">No images match that search.</p>
                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4" x-show="!libraryLoading && libraryItems.length">
                                        <template x-for="item in libraryItems" :key="item.path">
                                            <button
                                                type="button"
                                                class="overflow-hidden rounded-lg border text-left"
                                                :class="libraryPick && libraryPick.path === item.path ? 'border-kb-100 ring-2 ring-kb-100' : 'border-gray-200 hover:border-gray-300'"
                                                @click="highlight(item)"
                                                @dblclick="highlight(item); useLibraryImage()"
                                            >
                                                <span class="block aspect-video bg-gray-100">
                                                    <img :src="item.url" :alt="item.name" class="h-full w-full object-cover">
                                                </span>
                                                <span class="block px-2 py-1.5">
                                                    <span class="block truncate text-xs font-medium text-gray-800" x-text="item.album"></span>
                                                    <span class="block truncate text-[11px] text-gray-500" x-text="item.sourceLabel"></span>
                                                </span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-gray-200 px-5 py-3" x-show="libraryTab === 'library'">
                                <p class="truncate pr-4 text-xs text-gray-500" x-text="libraryPick ? libraryPick.album + ' · ' + libraryPick.name : 'Select an image'"></p>
                                <button
                                    type="button"
                                    class="inline-flex items-center rounded-md bg-kb-100 px-4 py-2 text-sm font-semibold text-white hover:bg-kb-600 disabled:cursor-not-allowed disabled:opacity-40"
                                    :disabled="!libraryPick"
                                    @click="useLibraryImage()"
                                >Use this image</button>
                            </div>
                        </div>
                    </div>
                </template>
            </section>

            <section class="rounded-xl border border-gray-200 bg-slate-950 overflow-hidden">
                <div class="px-4 py-3 border-b border-white/10 flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-white/70">Live preview</p>
                    <p class="text-xs text-white/40" x-text="templateLabel()"></p>
                </div>
                <div class="relative aspect-video bg-slate-900">
                    <div class="absolute inset-0 bg-cover bg-center" :style="previewSrc ? `background-image:url('${previewSrc}')` : ''"></div>
                    <div
                        class="absolute inset-0"
                        :class="{
                            'bg-black/60': template === 'classic',
                            'bg-gradient-to-t from-black/80 via-black/20 to-black/20': template === 'editorial',
                            'bg-gradient-to-t from-black/50 via-transparent to-transparent': template === 'campaign'
                        }"
                    ></div>
                    <div
                        class="absolute inset-0 p-5 flex"
                        :class="template === 'classic' ? 'items-center' : 'items-end'"
                    >
                        <div class="max-w-[85%]">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-green-300 mb-1" x-show="template !== 'campaign'" x-text="kicker || 'Kicker'"></p>
                            <p class="text-white font-extrabold leading-tight" :class="template === 'classic' ? 'text-xl' : 'text-base'" x-show="template !== 'campaign' || headline" x-text="headline || (template === 'classic' ? 'Headline' : '')"></p>
                            <p class="text-gray-300 text-xs mt-1 line-clamp-2" x-show="template === 'classic' || support" x-text="support || (template === 'classic' ? 'Supporting line' : '')"></p>
                            <span
                                x-show="linkType !== 'none'"
                                class="mt-3 inline-flex rounded-full bg-green-500 px-3 py-1 text-[11px] font-bold text-green-950"
                                x-text="ctaLabel || defaultCta()"
                            ></span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-6 py-4">
        <a href="{{ route('admin.dashboard.carousel') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kb-500">
            {{ $isEdit ? 'Save slide' : 'Create slide' }}
        </button>
    </div>
</form>
