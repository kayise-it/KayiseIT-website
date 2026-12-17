@php
    $fonts = $kit['fonts'];
    $uses = $kit['uses'];
    $logos = $kit['logos'];
    $colors = $kit['colors'] ?? collect();
    $weights = [100 => 'Thin 100', 200 => 'Extra light 200', 300 => 'Light 300', 400 => 'Regular 400', 500 => 'Medium 500', 600 => 'Semibold 600', 700 => 'Bold 700', 800 => 'Extra bold 800', 900 => 'Black 900'];
@endphp

@if($fonts->isNotEmpty())
    <style>{!! \App\Support\BrandKit::fontFaceCss($fonts->all(), true) !!}</style>
@endif

<section class="mb-8 rounded-xl border border-gray-200 bg-white p-5">
    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-900">Fonts</h2>
        <p class="mt-1 text-sm text-gray-600">Upload the font file. The company font is used on the website and on documents. Assign another uploaded font to one item, or to several. Clearing an item sends it back to the company font.</p>
        <p class="mt-1 text-sm text-gray-500">TTF or OTF is embedded in PDFs. WOFF is used on the website. Emails name the font, and show it when the reader has that font installed.</p>
    </div>

    @if($errors->has('file') || $errors->has('name') || $errors->has('brand_font_id') || $errors->has('targets'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $errors->first('file') ?: $errors->first('name') ?: $errors->first('brand_font_id') ?: $errors->first('targets') }}
        </div>
    @endif

    @if($fonts->isEmpty())
        <p class="mb-4 text-sm text-gray-600">No font uploaded yet. The website stays on Montserrat and documents stay on Aptos until you set a company font.</p>
    @else
        <ul class="mb-5 space-y-2">
            @foreach($fonts as $font)
                <li class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-gray-200 px-3 py-2">
                    <div class="flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1">
                        <p class="font-semibold text-gray-900" style="font-family: '{{ \App\Support\BrandKit::cssName($font->name) }}', sans-serif;">{{ $font->name }}</p>
                        @if($font->is_company)
                            <span class="text-xs font-semibold uppercase tracking-wide text-kg-700">Company font</span>
                        @endif
                        <span class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <button type="button" class="text-sm text-gray-500 underline decoration-dotted underline-offset-2" @click="open = !open">
                                {{ $font->files->count() }} {{ \Illuminate\Support\Str::plural('file', $font->files->count()) }}
                            </button>
                            <div x-show="open" x-cloak class="absolute left-0 top-full z-20 mt-1 w-80 max-w-[80vw] rounded-md bg-gray-900 px-3 py-2 text-xs text-white shadow-lg">
                                <ul class="max-h-52 space-y-1 overflow-y-auto">
                                    @foreach($font->files as $file)
                                        <li class="flex items-center justify-between gap-3">
                                            <span class="truncate">{{ $weights[$file->weight] ?? $file->weight }} · {{ $file->style }}</span>
                                            @if($canManage)
                                                <form method="POST" action="{{ route('dashboard.brand.fonts.files.destroy', $file) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="shrink-0 text-red-300 hover:text-white">Remove</button>
                                                </form>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </span>
                    </div>
                    @if($canManage)
                        <div class="flex flex-wrap gap-2">
                            @unless($font->is_company)
                                <form method="POST" action="{{ route('dashboard.brand.fonts.company', $font) }}">
                                    @csrf
                                    <button type="submit" class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Make company font</button>
                                </form>
                            @endunless
                            <form method="POST" action="{{ route('dashboard.brand.fonts.destroy', $font) }}" onsubmit="return confirm('Remove this font? Items using it return to the company font.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Remove</button>
                            </form>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    @if($canManage)
        <form method="POST" action="{{ route('dashboard.brand.fonts.store') }}" enctype="multipart/form-data" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            @csrf
            <label class="block text-sm lg:col-span-2">
                <span class="font-medium text-gray-700">Font name</span>
                <input type="text" name="name" value="{{ old('name') }}" list="brand-font-names" required maxlength="80" class="ki-input mt-1" placeholder="Same name adds another weight">
                <datalist id="brand-font-names">
                    @foreach($fonts as $font)
                        <option value="{{ $font->name }}"></option>
                    @endforeach
                </datalist>
            </label>
            <label class="block text-sm">
                <span class="font-medium text-gray-700">Weight</span>
                <select name="weight" class="ki-select mt-1">
                    @foreach($weights as $value => $label)
                        <option value="{{ $value }}" @selected((int) old('weight', 400) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm">
                <span class="font-medium text-gray-700">Style</span>
                <select name="style" class="ki-select mt-1">
                    <option value="normal" @selected(old('style', 'normal') === 'normal')>Normal</option>
                    <option value="italic" @selected(old('style') === 'italic')>Italic</option>
                </select>
            </label>
            <label class="block text-sm lg:col-span-2">
                <span class="font-medium text-gray-700">Font file</span>
                <x-file-upload name="file" accept=".ttf,.otf,.woff,.woff2" placeholder="Choose a font file" required />
            </label>
            <label class="flex items-center gap-2 text-sm text-gray-700 lg:col-span-4">
                <input type="checkbox" name="is_company" value="1" class="rounded border-gray-300 text-kb-100 focus:ring-kb-100" @checked(old('is_company'))>
                Make this the company font. This replaces the current company font everywhere that does not have its own font.
            </label>
            <div class="lg:col-span-2 flex items-end">
                <button type="submit" class="rounded-md bg-kb-100 px-4 py-2 text-sm font-semibold text-white hover:bg-kb-200">Upload font</button>
            </div>
        </form>

        @if($fonts->isNotEmpty())
            <form method="POST" action="{{ route('dashboard.brand.fonts.assign') }}" class="mt-5 border-t border-gray-100 pt-4">
                @csrf
                <p class="text-sm font-medium text-gray-800">Assign a font to one item or several</p>
                <div class="mt-2 flex flex-wrap gap-3">
                    <label class="text-sm">
                        <span class="sr-only">Font</span>
                        <select name="brand_font_id" class="ki-select" required>
                            @foreach($fonts as $font)
                                <option value="{{ $font->id }}">{{ $font->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    @foreach(\App\Support\BrandKit::TARGETS as $target => $label)
                        <label class="inline-flex items-center gap-1.5 text-sm text-gray-700">
                            <input type="checkbox" name="targets[]" value="{{ $target }}" class="rounded border-gray-300 text-kb-100 focus:ring-kb-100">
                            {{ $label }}
                        </label>
                    @endforeach
                    <button type="submit" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-50">Apply</button>
                </div>
            </form>
        @endif
    @endif

    @if($uses->isNotEmpty())
        <ul class="mt-4 space-y-1 text-sm text-gray-700">
            @foreach(\App\Support\BrandKit::TARGETS as $target => $label)
                @if($uses->has($target))
                    <li class="flex flex-wrap items-center justify-between gap-2">
                        <span>{{ $label }} uses {{ $uses[$target]->font->name }}</span>
                        @if($canManage)
                            <form method="POST" action="{{ route('dashboard.brand.fonts.uses.destroy', $target) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-gray-600 hover:underline">Use company font</button>
                            </form>
                        @endif
                    </li>
                @endif
            @endforeach
        </ul>
    @endif
</section>

<section class="mb-8 rounded-xl border border-gray-200 bg-white p-5">
    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-900">Colours</h2>
        <p class="mt-1 text-sm text-gray-600">These are live theme controls. Website colours update the site CSS. Document colours update letterheads and PDFs.</p>
    </div>
    @if($errors->has('colors.*') || $errors->has('colors'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $errors->first('colors') ?: $errors->first('colors.*') ?: 'Check the colour values and try again.' }}
        </div>
    @endif

    @php $colorFormTag = $canManage ? 'form' : 'div'; @endphp
    <{{ $colorFormTag }} @if($canManage) method="POST" action="{{ route('dashboard.brand.colors.update') }}" @endif class="space-y-6">
        @if($canManage) @csrf @endif
        @foreach(\App\Support\BrandKit::COLOR_GROUPS as $groupKey => $group)
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ $group['label'] }}</h3>
                <p class="mt-1 text-sm text-gray-600">{{ $group['hint'] }}</p>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($group['slots'] as $slot)
                        @php
                            $meta = \App\Support\BrandKit::COLORS[$slot];
                            $hex = \App\Support\BrandKit::normalizeHex(old('colors.'.$slot, \App\Support\BrandKit::color($slot))) ?? $meta['default'];
                        @endphp
                        <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3">
                            <input
                                type="color"
                                @if($canManage) name="colors[{{ $slot }}]" @endif
                                value="{{ strtolower($hex) }}"
                                class="h-10 w-10 shrink-0 rounded border border-gray-300 bg-white p-0 {{ $canManage ? 'cursor-pointer' : 'pointer-events-none' }}"
                                @required($canManage)
                                @readonly(! $canManage)
                            >
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold text-gray-900">{{ $meta['label'] }}</span>
                                <span class="block truncate font-mono text-xs text-gray-500">{{ $hex }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        @if($canManage)
            <div class="flex justify-end border-t border-gray-100 pt-4">
                <button type="submit" class="rounded-md bg-kb-100 px-4 py-2 text-sm font-semibold text-white hover:bg-kb-200">Save colours</button>
            </div>
        @endif
    </{{ $colorFormTag }}>
</section>

<section class="mb-8">
    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-900">Logos</h2>
        <p class="mt-1 text-sm text-gray-600">Upload a version for each place the logo appears. SVG, PNG, JPG, and WebP are allowed. Printed documents and emails use a PNG or JPG, because those programs do not reliably show SVG.</p>
    </div>
    @if($errors->has('logo'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first('logo') }}</div>
    @endif
    <div class="space-y-6">
        @foreach(\App\Support\BrandKit::LOGO_GROUPS as $groupKey => $group)
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ $group['label'] }}</h3>
                <p class="mt-1 text-sm text-gray-600">{{ $group['hint'] }}</p>
                <div class="mt-3 grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($group['slots'] as $slot)
                        @php
                            $meta = \App\Support\BrandKit::LOGOS[$slot];
                            $logo = $logos->get($slot);
                            $onDark = ! empty($meta['on_dark']);
                        @endphp
                        <article class="flex h-full flex-col rounded-xl border border-gray-200 bg-white p-4">
                            <h3 class="font-semibold text-gray-900">{{ $meta['label'] }}</h3>
                            <p class="mt-1 h-10 overflow-hidden text-sm leading-5 text-gray-600">{{ $meta['hint'] }}</p>
                            <div class="mt-3 h-24 shrink-0 overflow-hidden rounded-md border border-gray-200 {{ $onDark ? 'bg-slate-900' : 'bg-white' }}">
                                <div class="flex h-full w-full items-center justify-center px-3">
                                    @if($logo)
                                        <img src="{{ $logo->url() }}" alt="{{ $meta['label'] }}" class="max-h-16 max-w-full object-contain {{ $slot === 'watermark' ? 'opacity-40' : '' }}">
                                    @else
                                        <span class="text-xs {{ $onDark ? 'text-slate-400' : 'text-gray-400' }}">No file yet</span>
                                    @endif
                                </div>
                            </div>
                            <p class="mt-2 truncate text-xs text-gray-500 {{ $logo ? '' : 'invisible' }}">{{ $logo?->original_name ?: '—' }}</p>
                            @if($canManage)
                                <div class="mt-auto pt-3">
                                    <form method="POST" action="{{ route('dashboard.brand.logos.store') }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="slot" value="{{ $slot }}">
                                        <div class="flex items-center gap-2">
                                            <x-file-upload name="file" accept=".svg,.png,.jpg,.jpeg,.webp,image/svg+xml" placeholder="{{ $logo ? 'Choose a new file' : 'Choose a logo' }}" class="mt-0 min-w-0 flex-1" required />
                                            <button type="submit" class="inline-flex h-10 shrink-0 items-center rounded-md bg-kb-100 px-3 text-sm font-semibold text-white hover:bg-kb-200">{{ $logo ? 'Replace' : 'Upload' }}</button>
                                        </div>
                                    </form>
                                    <div class="mt-2 min-h-[1rem]">
                                        @if($logo)
                                            <form method="POST" action="{{ route('dashboard.brand.logos.destroy', $slot) }}" onsubmit="return confirm('Remove this logo version?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-700 hover:underline">Remove</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
