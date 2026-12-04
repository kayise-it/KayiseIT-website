@extends('admin.dashboard.layout')

@section('page-title', 'Image Downsizer')

@section('content')
    <div class="ki-page" x-data="imageDownsizer(@js(['defaults' => $defaults, 'limits' => $limits, 'webp' => $webpSupported, 'processUrl' => route('dashboard.downsizer.process'), 'jobs' => $jobs]))" x-cloak>
        <div class="ki-page-hero bg-kb-100 text-white shadow-lg">
            <div class="min-w-0">
                <h1 class="text-3xl font-bold">Image Downsizer</h1>
                <p class="text-white/90 mt-2">Make photos web-safe. Smaller files, same look. Only the reduced copies are kept.</p>
            </div>
            <div class="ki-page-hero-stat bg-white/20 text-right">
                <div class="text-2xl font-bold leading-none" x-text="savedLabel">0%</div>
                <div class="text-sm text-white/90 mt-1">Saved this run</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            {{-- Upload --}}
            <div class="lg:col-span-2 ki-stack">
                <div class="ki-panel ki-stack">
                    <div class="ki-toolbar">
                        <div class="ki-toolbar-start">
                            <h2 class="text-lg font-semibold text-gray-900 m-0">Images</h2>
                        </div>
                        <div class="ki-toolbar-end">
                            <button type="button" @click="$refs.folder.click()"
                                    class="px-3 py-2 text-sm font-medium rounded-md bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                Choose folder
                            </button>
                            <button type="button" x-show="files.length" @click="clearFiles()"
                                    class="px-3 py-2 text-sm font-medium rounded-md bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                Clear
                            </button>
                        </div>
                    </div>

                    <div class="border-2 border-dashed rounded-xl text-center cursor-pointer transition-colors"
                         style="padding: var(--ki-space-10) var(--ki-space-6);"
                         :class="dragging ? 'border-kb-100 bg-kb-50' : 'border-gray-300 bg-slate-50 hover:border-kb-100'"
                         tabindex="0" role="button" aria-label="Choose images"
                         @click="$refs.picker.click()"
                         @keydown.enter.prevent="$refs.picker.click()"
                         @dragover.prevent="dragging = true"
                         @dragleave.prevent="dragging = false"
                         @drop.prevent="dragging = false; addFiles($event.dataTransfer.files)">
                        <input type="file" x-ref="picker" multiple class="hidden" accept="image/*,.heic,.heif,.dng,.cr2,.cr3,.nef,.arw,.raf,.orf,.rw2,.pef,.srw,.svg"
                               @change="addFiles($event.target.files); $event.target.value = ''">
                        <input type="file" x-ref="folder" webkitdirectory multiple class="hidden"
                               @change="addFiles($event.target.files); $event.target.value = ''">
                        <p class="m-0 text-base font-semibold text-gray-900">Drop images here or click to browse</p>
                        <p class="m-0 mt-2 text-sm text-gray-600">JPG, PNG, WebP, GIF, HEIC and camera RAW. Up to <span x-text="limits.files"></span> images per run.</p>
                    </div>

                    <p x-show="notice" x-text="notice" class="m-0 text-sm text-amber-700"></p>

                    <ul x-show="files.length" class="m-0 p-0 list-none divide-y divide-gray-100 border border-gray-200 rounded-lg max-h-72 overflow-y-auto">
                        <template x-for="(item, index) in files" :key="item.key">
                            <li class="flex items-center gap-3 px-3 py-2">
                                <img :src="item.preview" alt="" class="w-10 h-10 rounded object-cover bg-gray-100 shrink-0" x-show="item.preview" x-on:error="item.preview = null">
                                <div class="w-10 h-10 rounded bg-gray-100 shrink-0" x-show="!item.preview"></div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-sm font-medium text-gray-900 truncate" x-text="item.file.name"></div>
                                    <div class="text-xs text-gray-500" x-text="formatBytes(item.file.size)"></div>
                                </div>
                                <button type="button" @click="removeFile(index)" class="text-sm text-gray-500 hover:text-red-600" aria-label="Remove">Remove</button>
                            </li>
                        </template>
                    </ul>
                </div>

                {{-- Results --}}
                <div class="ki-panel ki-stack" x-show="results.length" x-cloak>
                    <div class="ki-toolbar">
                        <div class="ki-toolbar-start">
                            <h2 class="text-lg font-semibold text-gray-900 m-0">Results</h2>
                            <span class="text-sm text-gray-600" x-text="resultSummary"></span>
                        </div>
                        <div class="ki-toolbar-end" x-show="job">
                            <a :href="job && job.zip_url"
                               class="px-4 py-2 text-sm font-medium rounded-md bg-kb-100 text-white no-underline hover:opacity-90">Download all (zip)</a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="ki-table min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600 border-b border-gray-200">
                                    <th>File</th>
                                    <th>Before</th>
                                    <th>After</th>
                                    <th>Size</th>
                                    <th>Saved</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(row, i) in results" :key="i">
                                    <tr class="border-b border-gray-100">
                                        <td class="max-w-[14rem] truncate" :title="row.source" x-text="row.error ? row.source : row.filename"></td>
                                        <template x-if="row.error">
                                            <td colspan="4" class="text-red-700" x-text="row.error"></td>
                                        </template>
                                        <template x-if="!row.error">
                                            <td x-text="formatBytes(row.original_bytes)"></td>
                                        </template>
                                        <template x-if="!row.error">
                                            <td x-text="formatBytes(row.new_bytes)"></td>
                                        </template>
                                        <template x-if="!row.error">
                                            <td x-text="row.new_width + ' x ' + row.new_height"></td>
                                        </template>
                                        <template x-if="!row.error">
                                            <td>
                                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full"
                                                      :class="row.unchanged ? 'bg-gray-100 text-gray-700' : 'bg-kg-50 text-kg-700'"
                                                      x-text="row.unchanged ? 'kept' : row.savings_percent + '%'"></span>
                                            </td>
                                        </template>
                                        <td class="text-right">
                                            <a x-show="row.download_url" :href="row.download_url" class="text-kb-100 font-medium no-underline hover:underline">Download</a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Options --}}
            <div class="ki-stack">
                <div class="ki-panel ki-stack">
                    <h2 class="text-lg font-semibold text-gray-900 m-0">Options</h2>

                    <div class="flex flex-wrap gap-2" role="group" aria-label="Presets">
                        <button type="button" @click="applyPreset('web')"
                                class="px-3 py-2 text-sm font-medium rounded-md"
                                :class="preset === 'web' ? 'bg-kb-100 text-white' : 'bg-white border border-gray-300 text-gray-700'">
                            Web
                        </button>
                        <button type="button" @click="applyPreset('posting')"
                                class="px-3 py-2 text-sm font-medium rounded-md"
                                :class="preset === 'posting' ? 'bg-kb-100 text-white' : 'bg-white border border-gray-300 text-gray-700'">
                            Posting
                        </button>
                    </div>
                    <p class="m-0 text-xs text-gray-500">
                        Web: WebP at quality 82, smallest files. Posting: JPEG at quality 95, for social uploads and phone photos.
                    </p>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="dz-width">Max width (px)</label>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <template x-for="w in [800, 1200, 1600, 1920]" :key="w">
                                <button type="button" @click="options.max_width = w; preset = null"
                                        class="px-3 py-1 text-sm rounded-md"
                                        :class="Number(options.max_width) === w ? 'bg-kb-100 text-white' : 'bg-white border border-gray-300 text-gray-700'"
                                        x-text="w"></button>
                            </template>
                        </div>
                        <input id="dz-width" type="number" min="100" max="8000" x-model.number="options.max_width" @input="preset = null"
                               class="mt-2 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <p class="m-0 mt-1 text-xs text-gray-500">Smaller images are never enlarged.</p>
                    </div>

                    <div>
                        <label class="flex items-center justify-between text-sm font-medium text-gray-700" for="dz-quality">
                            <span>Quality</span>
                            <span class="text-kb-100" x-text="options.quality"></span>
                        </label>
                        <input id="dz-quality" type="range" min="40" max="100" step="1" x-model.number="options.quality" @input="preset = null"
                               class="mt-2 w-full accent-[#183ea4]">
                        <p class="m-0 mt-1 text-xs text-gray-500">80 to 85 looks the same to most eyes at a fraction of the size.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="dz-format">Format</label>
                        <select id="dz-format" x-model="options.format" @change="preset = null"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                            <option value="webp" :disabled="!webp">WebP (smallest)</option>
                            <option value="jpg">JPEG (works everywhere)</option>
                            <option value="png">PNG (lossless)</option>
                            <option value="keep">Keep original type</option>
                        </select>
                    </div>

                    <p class="m-0 text-xs text-gray-500">Photo details such as GPS location are removed. Orientation is fixed automatically.</p>

                    <button type="button" @click="run()" :disabled="!files.length || busy"
                            class="w-full px-4 py-3 text-sm font-semibold rounded-md bg-kg-600 text-white disabled:opacity-50 disabled:cursor-not-allowed hover:opacity-90">
                        <span x-show="!busy" x-text="'Reduce ' + files.length + (files.length === 1 ? ' image' : ' images')"></span>
                        <span x-show="busy" x-text="progressLabel"></span>
                    </button>
                    <div x-show="busy" class="h-2 rounded-full bg-gray-200 overflow-hidden">
                        <div class="h-2 bg-kg-600 transition-all" :style="'width:' + progress + '%'"></div>
                    </div>
                    <p x-show="error" x-text="error" class="m-0 text-sm text-red-700"></p>
                </div>

                <div class="ki-panel ki-stack" x-show="jobs.length">
                    <h2 class="text-lg font-semibold text-gray-900 m-0">Recent runs</h2>
                    <ul class="m-0 p-0 list-none divide-y divide-gray-100">
                        <template x-for="past in jobs" :key="past.id">
                            <li class="flex items-center justify-between gap-3 py-2 text-sm">
                                <div class="min-w-0">
                                    <div class="font-medium text-gray-900"><span x-text="past.files"></span> images</div>
                                    <div class="text-xs text-gray-500">
                                        <span x-text="formatBytes(past.bytes_before)"></span> to <span x-text="formatBytes(past.bytes_after)"></span>
                                        &middot; <span x-text="formatDate(past.created_at)"></span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <a :href="past.zip_url" class="text-kb-100 font-medium no-underline hover:underline">Zip</a>
                                    <button type="button" @click="removeJob(past)" class="text-gray-500 hover:text-red-600">Delete</button>
                                </div>
                            </li>
                        </template>
                    </ul>
                    <p class="m-0 text-xs text-gray-500">Runs are removed automatically after a week.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    const EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'tif', 'tiff', 'heic', 'heif', 'svg',
        'dng', 'cr2', 'cr3', 'nef', 'arw', 'raf', 'orf', 'rw2', 'pef', 'srw'];
    const PRESETS = {
        web: { max_width: 1600, quality: 82, format: 'webp' },
        posting: { max_width: 1600, quality: 95, format: 'jpg' },
    };

    Alpine.data('imageDownsizer', (config) => ({
        limits: config.limits,
        webp: config.webp,
        processUrl: config.processUrl,
        jobs: config.jobs || [],
        files: [],
        results: [],
        job: null,
        options: { ...config.defaults, format: config.webp ? config.defaults.format : 'jpg' },
        preset: 'web',
        dragging: false,
        busy: false,
        progress: 0,
        progressLabel: '',
        error: '',
        notice: '',
        sequence: 0,

        get totals() {
            const ok = this.results.filter(r => !r.error);
            const before = ok.reduce((n, r) => n + r.original_bytes, 0);
            const after = ok.reduce((n, r) => n + r.new_bytes, 0);
            return { ok: ok.length, before, after };
        },
        get savedLabel() {
            const t = this.totals;
            return t.before > 0 ? Math.max(0, Math.round((1 - t.after / t.before) * 100)) + '%' : '0%';
        },
        get resultSummary() {
            const t = this.totals;
            const failed = this.results.length - t.ok;
            let text = t.ok + ' reduced, ' + this.formatBytes(t.before) + ' to ' + this.formatBytes(t.after);
            if (failed) text += ', ' + failed + ' failed';
            return text;
        },

        applyPreset(name) {
            this.options = { ...this.options, ...PRESETS[name] };
            if (!this.webp && this.options.format === 'webp') this.options.format = 'jpg';
            this.preset = name;
        },

        addFiles(list) {
            this.notice = '';
            let skipped = 0;
            for (const file of Array.from(list)) {
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!EXT.includes(ext)) { skipped++; continue; }
                if (this.files.length >= this.limits.files) {
                    this.notice = 'Only ' + this.limits.files + ' images fit in one run. The rest were left out.';
                    break;
                }
                if (this.files.some(f => f.file.name === file.name && f.file.size === file.size)) continue;
                const preview = /^(heic|heif|dng|cr2|cr3|nef|arw|raf|orf|rw2|pef|srw|tif|tiff)$/.test(ext) ? null : URL.createObjectURL(file);
                this.files.push({ key: ++this.sequence, file, preview });
            }
            if (skipped) this.notice = (this.notice ? this.notice + ' ' : '') + skipped + ' non-image file(s) skipped.';
        },
        removeFile(index) {
            const [gone] = this.files.splice(index, 1);
            if (gone && gone.preview) URL.revokeObjectURL(gone.preview);
        },
        clearFiles() {
            this.files.forEach(f => f.preview && URL.revokeObjectURL(f.preview));
            this.files = [];
            this.notice = '';
        },

        async run() {
            if (!this.files.length || this.busy) return;
            this.busy = true;
            this.error = '';
            this.results = [];
            this.job = null;
            this.progress = 0;

            const jobId = (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : null;
            const batchSize = this.limits.batch;
            const total = this.files.length;
            let done = 0;
            let jobToken = jobId;

            try {
                for (let i = 0; i < total; i += batchSize) {
                    const batch = this.files.slice(i, i + batchSize);
                    this.progressLabel = 'Reducing ' + Math.min(done + 1, total) + ' of ' + total + '...';
                    const data = new FormData();
                    if (jobToken) data.append('job', jobToken);
                    data.append('max_width', this.options.max_width);
                    data.append('quality', this.options.quality);
                    data.append('format', this.options.format);
                    batch.forEach(item => data.append('images[]', item.file));

                    const response = await fetch(this.processUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: data,
                    });
                    const payload = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw new Error(payload.message || 'The server could not process that batch.');
                    }
                    if (payload.job) {
                        this.job = payload.job;
                        jobToken = payload.job.id;
                    }
                    this.results = this.results.concat(payload.results || []);
                    done += batch.length;
                    this.progress = Math.round((done / total) * 100);
                }
                if (this.job) {
                    this.jobs = [this.job, ...this.jobs.filter(j => j.id !== this.job.id)].slice(0, 10);
                }
                this.clearFiles();
            } catch (e) {
                this.error = e.message || 'Something went wrong. Try again.';
            } finally {
                this.busy = false;
            }
        },

        async removeJob(past) {
            if (!confirm('Delete this run and its files?')) return;
            const response = await fetch(past.delete_url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });
            if (response.ok) {
                this.jobs = this.jobs.filter(j => j.id !== past.id);
                if (this.job && this.job.id === past.id) { this.job = null; this.results = []; }
            }
        },

        formatBytes(bytes) {
            if (!bytes) return '0 KB';
            if (bytes < 1024 * 1024) return Math.max(1, Math.round(bytes / 1024)) + ' KB';
            return (bytes / 1024 / 1024).toFixed(2) + ' MB';
        },
        formatDate(iso) {
            const d = new Date(iso);
            return isNaN(d) ? '' : d.toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' });
        },
    }));
});
</script>
@endpush
