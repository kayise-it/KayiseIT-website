@extends('admin.dashboard.layout')

@section('page-title', 'CTA toolkit')

@section('content')
@php
    $catalogJson = collect($templates)->map(fn ($meta) => [
        'key' => $meta['key'],
        'label' => $meta['label'],
        'tagline' => $meta['tagline'],
        'use_when' => $meta['use_when'],
        'funnel' => $meta['funnel'],
        'layout' => $meta['layout'],
        'creative' => (bool) ($meta['creative'] ?? false),
        'needs_image' => (bool) ($meta['needs_image'] ?? false),
        'inspired_by' => $meta['inspired_by'],
        'defaults' => $meta['defaults'],
    ])->values();
@endphp

<div
    class="ki-page"
    x-data="ctaToolkit(@js([
        'templates' => $catalogJson,
        'stages' => $funnelStages,
        'selected' => $defaultKey,
        'contactUrl' => route('contact'),
        'programsUrl' => route('programs'),
        'assetBase' => rtrim(asset('/'), '/'),
    ]))"
    x-cloak
>
    {{-- Row 1: page header --}}
    <div class="ki-toolbar ki-panel">
        <div class="ki-toolbar-start min-w-0">
            <h1 class="text-2xl font-bold text-gray-900 m-0">CTA toolkit</h1>
            <p class="m-0 mt-1 text-sm text-gray-600">
                Full-width preview on top. Templates, media, and copy sit below.
            </p>
        </div>
        <div class="ki-toolbar-end">
            <button type="button" class="ki-btn" @click="copySnippet()" x-text="copied ? 'Copied' : 'Copy Blade snippet'"></button>
        </div>
    </div>

    {{-- Preview stage on top, controls full-width below --}}
    <div class="ki-cta-workspace ki-stack">
        <section class="ki-panel ki-cta-stage-panel">
            <div class="ki-toolbar">
                <div class="ki-toolbar-start">
                    <nav class="ki-cta-tabs" aria-label="Stage view">
                        <button type="button" class="ki-cta-tab" :class="{ 'is-active': stageTab === 'preview' }" @click="stageTab = 'preview'">
                            <svg class="ki-cta-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 21h8M12 18v3"/></svg>
                            <span>Preview</span>
                        </button>
                        <button type="button" class="ki-cta-tab" :class="{ 'is-active': stageTab === 'blade' }" @click="stageTab = 'blade'">
                            <svg class="ki-cta-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M8 7 4 12l4 5M16 7l4 5-4 5M14 4l-4 16"/></svg>
                            <span>Blade</span>
                        </button>
                    </nav>
                </div>
                <div class="ki-toolbar-end ki-table-actions">
                    <template x-if="stageTab === 'preview'">
                        <button type="button" class="ki-btn ki-btn-ghost ki-btn-sm" @click="resetCopy()">Reset copy</button>
                    </template>
                    <template x-if="stageTab === 'blade'">
                        <button type="button" class="ki-btn ki-btn-sm" @click="copySnippet()" x-text="copied ? 'Copied' : 'Copy snippet'"></button>
                    </template>
                </div>
            </div>

            <div x-show="stageTab === 'preview'" class="ki-cta-preview-frame" x-html="previewHtml"></div>

            <div x-show="stageTab === 'blade'" x-cloak class="ki-stack">
                <pre class="ki-cta-snippet ki-cta-snippet--stage m-0" x-text="snippet"></pre>
            </div>
        </section>

        <section class="ki-panel ki-cta-controls">
            <nav class="ki-cta-tabs" aria-label="CTA controls">
                <button type="button" class="ki-cta-tab" :class="{ 'is-active': tab === 'templates' }" @click="tab = 'templates'">
                    <svg class="ki-cta-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Templates</span>
                </button>
                <button type="button" class="ki-cta-tab" :class="{ 'is-active': tab === 'media' }" @click="tab = 'media'; window.dispatchEvent(new CustomEvent('media-set-selected', { detail: draft.image }))">
                    <svg class="ki-cta-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="m21 15-4.5-4.5L7 20"/></svg>
                    <span>Media</span>
                </button>
                <button type="button" class="ki-cta-tab" :class="{ 'is-active': tab === 'copy' }" @click="tab = 'copy'">
                    <svg class="ki-cta-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 4h7l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M14 4v5h5M8 13h8M8 17h6"/></svg>
                    <span>Copy</span>
                </button>
            </nav>

            <div x-show="tab === 'templates'" class="ki-stack">
                <div class="ki-cta-filters">
                    <div class="ki-cta-filter-group" role="group" aria-label="Style">
                        <template x-for="item in [{key:'all',label:'All'},{key:'creative',label:'Creative'},{key:'classic',label:'Classic'}]" :key="item.key">
                            <button
                                type="button"
                                class="ki-cta-chip"
                                :class="{ 'is-active': mood === item.key }"
                                @click="setMood(item.key)"
                                x-text="item.label"
                            ></button>
                        </template>
                    </div>
                    <div class="ki-cta-filter-group" role="group" aria-label="Funnel stage">
                        <button type="button" class="ki-cta-chip" :class="{ 'is-active': funnel === 'all' }" @click="setFunnel('all')">All stages</button>
                        <template x-for="(meta, key) in stages" :key="key">
                            <button
                                type="button"
                                class="ki-cta-chip"
                                :class="{ 'is-active': funnel === key }"
                                @click="setFunnel(key)"
                                x-text="meta.label"
                            ></button>
                        </template>
                    </div>
                </div>

                <p class="ki-cta-filter-hint" x-text="filterHint"></p>

                <div class="ki-cta-picker-grid" role="listbox" aria-label="CTA templates">
                    <template x-for="tpl in filtered" :key="tpl.key">
                        <button
                            type="button"
                            class="ki-cta-pick"
                            role="option"
                            :aria-selected="selected === tpl.key"
                            :class="{ 'is-selected': selected === tpl.key }"
                            @click="choose(tpl.key)"
                        >
                            <span class="ki-cta-pick-top">
                                <span class="ki-cta-pick-name" x-text="tpl.label"></span>
                                <span class="ki-cta-pick-badges">
                                    <span class="ki-cta-badge" x-show="tpl.creative">Creative</span>
                                    <span class="ki-cta-badge" x-text="(stages[tpl.funnel[0]] && stages[tpl.funnel[0]].label) || tpl.funnel[0]"></span>
                                </span>
                            </span>
                            <span class="ki-cta-pick-desc" x-text="tpl.tagline"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div
                x-show="tab === 'media'"
                x-cloak
                class="ki-stack"
                @media-select="pickImage($event.detail)"
                @media-removed="if (draft.image === $event.detail.path) { draft.image = ''; draft.image_alt = ''; }"
            >
                <x-media.library
                    selectable
                    collection="all"
                    upload-collection="cta"
                    hint="Pick media for this CTA. PNG cutouts work best for creative layouts; uploads go into the CTA collection."
                />
            </div>

            <div x-show="tab === 'copy'" x-cloak class="ki-stack">
                <div class="ki-cta-copy-grid">
                    <label class="block">
                        <span class="ki-label">Kicker</span>
                        <input type="text" class="ki-input" x-model="draft.kicker" placeholder="Optional eyebrow">
                    </label>
                    <label class="block">
                        <span class="ki-label">Headline</span>
                        <input type="text" class="ki-input" x-model="draft.headline">
                    </label>
                    <label class="block ki-cta-copy-span">
                        <span class="ki-label">Support</span>
                        <textarea class="ki-input" rows="3" x-model="draft.support"></textarea>
                    </label>
                    <label class="block">
                        <span class="ki-label">Primary button</span>
                        <input type="text" class="ki-input" x-model="draft.primary_label">
                    </label>
                    <label class="block">
                        <span class="ki-label">Secondary button</span>
                        <input type="text" class="ki-input" x-model="draft.secondary_label" placeholder="Optional">
                    </label>
                    <label class="block">
                        <span class="ki-label">Microcopy / badge</span>
                        <input type="text" class="ki-input" x-model="draft.microcopy" placeholder="Optional">
                    </label>
                    <label class="block">
                        <span class="ki-label">Proof line</span>
                        <input type="text" class="ki-input" x-model="draft.proof" placeholder="Optional">
                    </label>
                    <label class="block">
                        <span class="ki-label">Image path</span>
                        <input type="text" class="ki-input" x-model="draft.image" placeholder="images/cta/…">
                    </label>
                    <label class="block">
                        <span class="ki-label">Image alt</span>
                        <input type="text" class="ki-input" x-model="draft.image_alt" placeholder="Describe the image">
                    </label>
                </div>
            </div>
        </section>
    </div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('ctaToolkit', (boot) => ({
        templates: boot.templates || [],
        stages: boot.stages || {},
        selected: boot.selected,
        funnel: 'all',
        mood: 'creative',
        tab: 'templates',
        stageTab: 'preview',
        draft: {},
        copied: false,
        contactUrl: boot.contactUrl || '/contact',
        programsUrl: boot.programsUrl || '/programs',
        assetBase: boot.assetBase || '',
        init() {
            this.choose(this.selected, false);
        },
        pickImage(item) {
            if (!item) return;
            this.draft.image = item.path;
            this.draft.image_alt = item.name.replace(/\.[^.]+$/, '').replace(/[-_]/g, ' ');
            window.dispatchEvent(new CustomEvent('media-set-selected', { detail: item.path }));
        },
        get current() {
            return this.templates.find((t) => t.key === this.selected) || this.templates[0] || null;
        },
        get filtered() {
            return this.templates.filter((t) => {
                if (this.mood === 'creative' && !t.creative) return false;
                if (this.mood === 'classic' && t.creative) return false;
                if (this.funnel !== 'all' && !(t.funnel || []).includes(this.funnel)) return false;
                return true;
            });
        },
        get filterHint() {
            if (this.mood === 'creative') {
                return 'Creative layouts break the box — cutouts bleed past edges, cards float over photos, type gets punched through.';
            }
            if (this.mood === 'classic') {
                return 'Classic layouts focus on copy hierarchy and funnel stage.';
            }
            if (this.funnel === 'all') {
                return 'Showing every layout. Filter by style or funnel stage.';
            }
            return (this.stages[this.funnel] && this.stages[this.funnel].description) || '';
        },
        setMood(key) {
            this.mood = key;
            this.ensureSelection();
        },
        setFunnel(key) {
            this.funnel = key;
            this.ensureSelection();
        },
        ensureSelection() {
            if (this.filtered.length && !this.filtered.find((t) => t.key === this.selected)) {
                this.choose(this.filtered[0].key);
            }
        },
        choose(key, reset = true) {
            this.selected = key;
            if (reset) this.resetCopy();
            else if (!this.draft.headline) this.resetCopy();
        },
        resetCopy() {
            const d = (this.current && this.current.defaults) || {};
            this.draft = {
                headline: d.headline || '',
                support: d.support || '',
                primary_label: d.primary_label || 'Get started',
                secondary_label: d.secondary_label || '',
                microcopy: d.microcopy || '',
                proof: d.proof || '',
                kicker: d.kicker || '',
                image: d.image || '',
                image_alt: d.image_alt || '',
            };
        },
        imageUrl() {
            const raw = this.draft.image || '';
            if (!raw) return '';
            if (/^(https?:)?\/\//i.test(raw) || raw.startsWith('data:')) return raw;
            return this.assetBase + '/' + String(raw).replace(/^\//, '');
        },
        esc(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        },
        get previewHtml() {
            const c = this.current;
            if (!c) return '';
            const layout = c.layout;
            const h = this.esc(this.draft.headline);
            const s = this.esc(this.draft.support);
            const p = this.esc(this.draft.primary_label);
            const sec = this.esc(this.draft.secondary_label);
            const micro = this.esc(this.draft.microcopy);
            const proof = this.esc(this.draft.proof);
            const kicker = this.esc(this.draft.kicker);
            const alt = this.esc(this.draft.image_alt || '');
            const img = this.esc(this.imageUrl());
            const hasSec = Boolean(this.draft.secondary_label);

            const primaryBtn = (onDark) =>
                `<a href="${this.contactUrl}" class="ki-btn${onDark ? ' ki-btn-on-dark' : ''}">${p}</a>`;
            const secondaryBtn = (onDark) =>
                hasSec
                    ? `<a href="${this.programsUrl}" class="ki-btn${onDark ? ' ki-btn-on-dark' : ''} ki-btn-ghost">${sec}</a>`
                    : '';
            const kickerHtml = (onLight) =>
                kicker ? `<p class="ki-cta-kicker${onLight ? ' ki-cta-kicker--on-light' : ''}">${kicker}</p>` : '';

            if (layout === 'bleed') {
                return `<section class="ki-cta ki-cta--bleed ki-cta--creative"><div class="ki-cta-stage ki-cta-stage--bleed">
                    <div class="ki-cta-inner ki-cta-inner--bleed"><div class="ki-cta-copy">${kickerHtml(false)}<h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}<div class="ki-cta-actions">${primaryBtn(true)}${secondaryBtn(true)}</div></div></div>
                    ${img ? `<div class="ki-cta-bleed"><img src="${img}" alt="${alt}" class="ki-cta-bleed-img"></div>` : ''}
                </div></section>`;
            }
            if (layout === 'float') {
                return `<section class="ki-cta ki-cta--float ki-cta--creative"><div class="ki-cta-photo" style="--ki-cta-photo:url('${img}')"><div class="ki-cta-inner ki-cta-inner--float">
                    <div class="ki-cta-float-card">${kickerHtml(true)}<h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}<div class="ki-cta-actions">${primaryBtn(false)}${secondaryBtn(false)}</div></div>
                </div></div></section>`;
            }
            if (layout === 'slant') {
                return `<section class="ki-cta ki-cta--slant ki-cta--creative"><div class="ki-cta-slant">
                    <div class="ki-cta-slant-panel"><div class="ki-cta-inner ki-cta-inner--slant">${kickerHtml(false)}<h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}<div class="ki-cta-actions">${primaryBtn(true)}</div>${micro ? `<p class="ki-cta-micro">${micro}</p>` : ''}</div></div>
                    <div class="ki-cta-slant-media">${img ? `<img src="${img}" alt="${alt}">` : ''}</div>
                </div></section>`;
            }
            if (layout === 'spotlight') {
                return `<section class="ki-cta ki-cta--spotlight ki-cta--creative"><div class="ki-cta-stage ki-cta-stage--dark"><div class="ki-cta-glow"></div><div class="ki-cta-inner ki-cta-inner--spotlight">
                    <div class="ki-cta-copy ki-cta-copy--center">${kickerHtml(false)}<h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}<div class="ki-cta-actions ki-cta-actions--center">${primaryBtn(true)}${secondaryBtn(true)}</div>${micro ? `<p class="ki-cta-micro ki-cta-micro--center">${micro}</p>` : ''}</div>
                    ${img ? `<div class="ki-cta-rise"><img src="${img}" alt="${alt}" class="ki-cta-rise-img"></div>` : ''}
                </div></div></section>`;
            }
            if (layout === 'orbit') {
                return `<section class="ki-cta ki-cta--orbit ki-cta--creative"><div class="ki-cta-stage"><div class="ki-cta-inner ki-cta-inner--orbit">
                    <div class="ki-cta-orbit">${img ? `<span class="ki-cta-orbit-ring ki-cta-orbit-ring--lg"><img src="${img}" alt=""></span><span class="ki-cta-orbit-ring ki-cta-orbit-ring--md"><img src="${img}" alt=""></span><span class="ki-cta-orbit-ring ki-cta-orbit-ring--sm"></span>` : ''}</div>
                    <div class="ki-cta-copy">${kickerHtml(false)}<h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}${proof ? `<p class="ki-cta-proof ki-cta-proof--light">${proof}</p>` : ''}<div class="ki-cta-actions">${primaryBtn(true)}${secondaryBtn(true)}</div></div>
                </div></div></section>`;
            }
            if (layout === 'punch') {
                return `<section class="ki-cta ki-cta--punch ki-cta--creative"><div class="ki-cta-stage ki-cta-stage--punch"><div class="ki-cta-inner ki-cta-inner--punch">
                    <p class="ki-cta-punch-type">${h}</p>
                    <div class="ki-cta-copy ki-cta-copy--center">${kickerHtml(false)}<h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}<div class="ki-cta-actions ki-cta-actions--center">${primaryBtn(true)}</div></div>
                    ${img ? `<div class="ki-cta-punch-figure"><img src="${img}" alt="${alt}"></div>` : ''}
                </div></div></section>`;
            }
            if (layout === 'split') {
                return `<section class="ki-cta ki-cta--split"><div class="ki-cta-inner">
                    <div class="ki-cta-copy"><h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}${micro ? `<p class="ki-cta-micro">${micro}</p>` : ''}</div>
                    <div class="ki-cta-actions">${primaryBtn(false)}${secondaryBtn(false)}</div>
                </div></section>`;
            }
            if (layout === 'bar') {
                return `<section class="ki-cta ki-cta--bar"><div class="ki-cta-inner"><div class="ki-cta-bar-row">
                    <div class="ki-cta-copy"><p class="ki-cta-headline">${h}</p>${s ? `<p class="ki-cta-support">${s}</p>` : ''}</div>
                    <div class="ki-cta-actions">${micro ? `<span class="ki-cta-badge">${micro}</span>` : ''}${primaryBtn(true)}</div>
                </div></div></section>`;
            }
            if (layout === 'proof') {
                return `<section class="ki-cta ki-cta--proof"><div class="ki-cta-inner">
                    <div class="ki-cta-copy ki-cta-copy--center"><h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}</div>
                    <div class="ki-cta-actions ki-cta-actions--center">${primaryBtn(false)}</div>
                    ${proof ? `<p class="ki-cta-proof">${proof}</p>` : ''}
                </div></section>`;
            }
            if (layout === 'band' || layout === 'consult') {
                return `<section class="ki-cta ki-cta--${layout}"><div class="ki-cta-inner">
                    <div class="ki-cta-copy ki-cta-copy--center"><h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}</div>
                    <div class="ki-cta-actions ki-cta-actions--center">${primaryBtn(true)}${secondaryBtn(true)}</div>
                    ${micro ? `<p class="ki-cta-micro ki-cta-micro--center">${micro}</p>` : ''}
                </div></section>`;
            }
            const center = ['hero', 'magnet', 'soft', 'dual'].includes(layout);
            return `<section class="ki-cta ki-cta--${layout}"><div class="ki-cta-inner">
                <div class="ki-cta-copy${center ? ' ki-cta-copy--center' : ''}"><h2 class="ki-cta-headline">${h}</h2>${s ? `<p class="ki-cta-support">${s}</p>` : ''}</div>
                <div class="ki-cta-actions${center ? ' ki-cta-actions--center' : ''}">${primaryBtn(false)}${secondaryBtn(false)}</div>
                ${micro ? `<p class="ki-cta-micro${center ? ' ki-cta-micro--center' : ''}">${micro}</p>` : ''}
            </div></section>`;
        },
        attr(value) {
            return String(value ?? '').replace(/"/g, '&quot;');
        },
        get snippet() {
            const lines = [
                `<x-cta.block`,
                `    template="${this.selected}"`,
                `    headline="${this.attr(this.draft.headline)}"`,
                `    support="${this.attr(this.draft.support)}"`,
                `    primary-label="${this.attr(this.draft.primary_label)}"`,
                `    primary-href="{{ route('contact') }}"`,
            ];
            if (this.draft.kicker) {
                lines.push(`    kicker="${this.attr(this.draft.kicker)}"`);
            }
            if (this.draft.image) {
                lines.push(`    image="${this.attr(this.draft.image)}"`);
                if (this.draft.image_alt) {
                    lines.push(`    image-alt="${this.attr(this.draft.image_alt)}"`);
                }
            }
            if (this.draft.secondary_label) {
                lines.push(`    secondary-label="${this.attr(this.draft.secondary_label)}"`);
                lines.push(`    secondary-href="{{ route('programs') }}"`);
            }
            if (this.draft.microcopy) {
                lines.push(`    microcopy="${this.attr(this.draft.microcopy)}"`);
            }
            if (this.draft.proof) {
                lines.push(`    proof="${this.attr(this.draft.proof)}"`);
            }
            lines.push(`/>`);
            return lines.join('\n');
        },
        async copySnippet() {
            try {
                await navigator.clipboard.writeText(this.snippet);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 1600);
            } catch (e) {
                this.copied = false;
            }
        },
    }));
});
</script>
@endsection
