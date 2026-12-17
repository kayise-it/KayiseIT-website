@props([
    /** page = full dashboard surface; embed = nest inside another panel */
    'mode' => 'embed',
    /** When true, clicking a tile selects it and dispatches media-select */
    'selectable' => false,
    /** Pre-selected public path (e.g. images/cta/foo.png) */
    'selected' => null,
    /** Initial collection filter: all | uploads | cta */
    'collection' => 'all',
    /** Collection new uploads land in */
    'uploadCollection' => 'uploads',
    'hint' => 'Upload once, reuse anywhere — same idea as the WordPress media library.',
    'items' => null,
])

@php
    $initialItems = $items ?? \App\Support\MediaLibrary::all($collection === 'all' ? null : $collection);
    $collections = \App\Support\MediaLibrary::collectionOptions();
    $isPage = $mode === 'page';
@endphp

<div
    {{ $attributes->class(['ki-media-library', 'ki-stack']) }}
    data-media-library
    x-data="mediaLibrary({
        items: @js($initialItems),
        collections: @js($collections),
        collection: @js($collection),
        uploadCollection: @js($uploadCollection),
        selectable: @js((bool) $selectable),
        selected: @js($selected),
        listUrl: @js(route('dashboard.media.list')),
        uploadUrl: @js(route('dashboard.media.store')),
        deleteUrl: @js(route('dashboard.media.destroy')),
        csrf: @js(csrf_token()),
        assetBase: @js(rtrim(asset('/'), '/')),
        hint: @js($hint),
    })"
    @media-refresh.window="refresh()"
    @media-set-selected.window="selected = $event.detail"
>
    <div class="ki-toolbar" style="padding: 0;">
        <div class="ki-toolbar-start min-w-0">
            @if($isPage)
                <h1 class="text-2xl font-bold text-gray-900 m-0">Media</h1>
                <p class="m-0 mt-1 text-sm text-gray-600" x-text="hint"></p>
            @else
                <p class="m-0 text-sm text-gray-600" x-text="hint"></p>
            @endif
        </div>
        <div class="ki-toolbar-end ki-table-actions">
            <label class="ki-btn ki-btn-sm" style="cursor: pointer;">
                <input type="file" class="sr-only" accept="image/png,image/jpeg,image/webp,image/gif" multiple @change="uploadFiles($event)">
                <span x-text="uploading ? 'Uploading…' : 'Upload'"></span>
            </label>
        </div>
    </div>

    <div class="ki-media-library-toolbar">
        <div class="ki-cta-filter-group" role="group" aria-label="Collection">
            <template x-for="opt in collections" :key="opt.key">
                <button
                    type="button"
                    class="ki-cta-chip"
                    :class="{ 'is-active': collection === opt.key }"
                    @click="setCollection(opt.key)"
                    x-text="opt.label"
                ></button>
            </template>
        </div>
        <label class="ki-media-library-search">
            <span class="sr-only">Search media</span>
            <input
                type="search"
                class="ki-input"
                placeholder="Search media…"
                x-model="query"
                @input.debounce.300ms="refresh()"
            >
        </label>
    </div>

    <p class="text-sm m-0" :class="error ? 'text-red-600' : 'text-slate-500'" x-show="notice" x-text="notice"></p>

    <div class="ki-media-library-grid" role="listbox" :aria-label="selectable ? 'Select media' : 'Media library'">
        <template x-for="item in items" :key="item.path">
            <div
                class="ki-media-library-card"
                :class="{ 'is-selected': selected === item.path }"
            >
                <button
                    type="button"
                    class="ki-media-library-thumb"
                    :class="{ 'is-cutout': item.cutout }"
                    @click="selectItem(item)"
                    :aria-label="(selectable ? 'Select ' : 'View ') + item.name"
                >
                    <img :src="item.url || (assetBase + '/' + item.path)" :alt="item.name" loading="lazy">
                    <span class="ki-media-library-kind" x-show="item.cutout" x-cloak>Cutout</span>
                </button>
                <div class="ki-media-library-meta">
                    <div class="min-w-0">
                        <p class="ki-media-library-name" x-text="item.name"></p>
                        <p class="ki-media-library-source" x-text="item.collectionLabel || item.collection"></p>
                    </div>
                    <button
                        type="button"
                        class="ki-cta-media-remove"
                        @click.stop="removeItem(item)"
                        aria-label="Remove media"
                    >Remove</button>
                </div>
            </div>
        </template>
    </div>

    <p class="text-sm text-slate-500 m-0" x-show="!loading && !items.length">
        No media yet. Upload a PNG, JPG, WebP, or GIF to get started.
    </p>
    <p class="text-sm text-slate-500 m-0" x-show="loading">Loading media…</p>
</div>

@once
<script>
document.addEventListener('alpine:init', () => {
    if (window.__kiMediaLibraryRegistered) return;
    window.__kiMediaLibraryRegistered = true;

    Alpine.data('mediaLibrary', (boot) => ({
        items: boot.items || [],
        collections: boot.collections || [],
        collection: boot.collection || 'all',
        uploadCollection: boot.uploadCollection || 'uploads',
        selectable: Boolean(boot.selectable),
        selected: boot.selected || null,
        listUrl: boot.listUrl || '',
        uploadUrl: boot.uploadUrl || '',
        deleteUrl: boot.deleteUrl || '',
        csrf: boot.csrf || '',
        assetBase: boot.assetBase || '',
        hint: boot.hint || '',
        query: '',
        uploading: false,
        loading: false,
        notice: '',
        error: false,
        async refresh() {
            if (!this.listUrl) return;
            this.loading = true;
            try {
                const url = new URL(this.listUrl, window.location.origin);
                if (this.query) url.searchParams.set('q', this.query);
                if (this.collection && this.collection !== 'all') {
                    url.searchParams.set('collection', this.collection);
                }
                const res = await fetch(url, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Could not load media.');
                this.items = data.images || [];
                if (data.collections) this.collections = data.collections;
            } catch (e) {
                this.error = true;
                this.notice = e.message || 'Could not load media.';
            } finally {
                this.loading = false;
            }
        },
        setCollection(key) {
            this.collection = key;
            this.refresh();
        },
        selectItem(item) {
            if (!item) return;
            this.selected = item.path;
            this.$dispatch('media-select', item);
            if (!this.selectable) {
                this.notice = item.name;
                this.error = false;
            }
        },
        async uploadFiles(event) {
            const files = event.target.files;
            if (!files || !files.length) return;
            this.uploading = true;
            this.notice = '';
            this.error = false;
            const body = new FormData();
            Array.from(files).forEach((file) => body.append('images[]', file));
            body.append('collection', this.uploadCollection);
            if (this.collection && this.collection !== 'all') {
                body.append('filter_collection', this.collection);
            }
            if (this.query) body.append('q', this.query);
            try {
                const res = await fetch(this.uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': this.csrf,
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    body,
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Upload failed');
                this.items = data.library || this.items.concat(data.images || []);
                this.notice = data.message || 'Uploaded.';
                if (data.images && data.images[0] && this.selectable) {
                    this.selectItem(data.images[0]);
                }
                window.dispatchEvent(new CustomEvent('media-refresh'));
            } catch (e) {
                this.error = true;
                this.notice = e.message || 'Upload failed.';
            } finally {
                this.uploading = false;
                event.target.value = '';
            }
        },
        async removeItem(item) {
            if (!item || !confirm('Remove ' + item.name + ' from the media library?')) return;
            try {
                const res = await fetch(this.deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': this.csrf,
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        path: item.path,
                        collection: this.collection === 'all' ? null : this.collection,
                        q: this.query || null,
                    }),
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Delete failed');
                this.items = data.library || this.items.filter((m) => m.path !== item.path);
                if (this.selected === item.path) this.selected = null;
                this.notice = data.message || 'Removed.';
                this.error = false;
                this.$dispatch('media-removed', item);
                window.dispatchEvent(new CustomEvent('media-refresh'));
            } catch (e) {
                this.error = true;
                this.notice = e.message || 'Delete failed.';
            }
        },
    }));
});
</script>
@endonce
