@php
    use App\Services\Social\ContentSource;
    use App\Services\Social\MediaFiles;

    $tabs = [
        'posted' => ['label' => 'Posted', 'count' => $posted->count()],
        'scheduled' => ['label' => 'Scheduled', 'count' => $scheduled->count()],
        'networks' => ['label' => 'On the accounts', 'count' => $tab === 'networks' ? count($networkItems) : null],
    ];
    $library = $tab === 'scheduled' ? $scheduled : $posted;
@endphp
<section class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="grid grid-cols-3 gap-2 rounded-xl bg-slate-100 p-1">
        @foreach($tabs as $key => $meta)
            @php $active = $tab === $key; @endphp
            <a
                href="{{ route('dashboard.social', ['tab' => $key]) }}"
                class="flex flex-col items-center justify-center rounded-lg px-3 py-3 text-center min-h-[4.5rem] {{ $active ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}"
            >
                <span class="text-sm font-semibold">{{ $meta['label'] }}</span>
                <span class="mt-1 inline-flex h-6 min-w-[2.5rem] items-center justify-center rounded-full px-2 text-xs font-semibold tabular-nums {{ $active ? 'bg-kb-50 text-kb-700' : 'bg-white text-gray-500' }}">
                    {{ $meta['count'] === null ? '–' : $meta['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-gray-600 max-w-3xl">
            @if($tab === 'scheduled')
                These are waiting for their time. Each card is the same size. Select any to cancel them.
            @elseif($tab === 'networks')
                Latest posts on the connected accounts, including posts that were published on the apps themselves. The same post on more than one account is one card.
            @else
                Posts sent from this dashboard. Each card is the same size. Select any to delete them here and where they are live.
            @endif
        </p>
        @if($tab !== 'networks' && $canCreate)
            <form method="post" action="{{ route('dashboard.social.posts.delete') }}" onsubmit="return confirm('Delete the selected posts from this dashboard and from the connected accounts where they are already live?');">
                @csrf
                <template x-for="id in chosen" :key="'post-' + id">
                    <input type="hidden" name="post_ids[]" :value="id">
                </template>
                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold text-white bg-red-600 hover:bg-red-500 disabled:opacity-40" :disabled="chosen.length === 0" x-text="chosen.length === 0 ? 'Delete selected' : 'Delete ' + chosen.length"></button>
            </form>
        @endif
        @if($tab === 'networks')
            <a href="{{ route('dashboard.social', ['tab' => 'networks', 'refresh' => 1]) }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold border border-gray-300 text-gray-700 hover:bg-gray-50">Refresh</a>
        @endif
    </div>

    @if($tab === 'networks')
        <p class="mt-3 text-xs text-gray-500">Facebook Page, Instagram, and X include posts that were not created here. LinkedIn Page does too after you reconnect it. Personal Facebook and personal LinkedIn profiles cannot be listed.</p>
        @if($networkNotes !== [])
            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                @foreach($networkNotes as $note)
                    <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">{{ $note }}</p>
                @endforeach
            </div>
        @endif
        @if($readablePlatforms !== [])
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" class="min-w-[7.5rem] flex-1 rounded-lg border px-3 py-2 text-xs font-semibold" @click="network = 'all'" :class="network === 'all' ? 'border-kb-100 bg-kb-100 text-white' : 'border-gray-200 bg-white text-gray-700'">All</button>
                @foreach($readablePlatforms as $key)
                    <button type="button" class="min-w-[7.5rem] flex-1 rounded-lg border px-3 py-2 text-xs font-semibold" @click="network = '{{ $key }}'" :class="network === '{{ $key }}' ? 'border-kb-100 bg-kb-100 text-white' : 'border-gray-200 bg-white text-gray-700'">
                        {{ $platforms[$key] ?? $key }}
                        <span class="ml-1 tabular-nums">{{ $networkCounts[$key] ?? 0 }}</span>
                    </button>
                @endforeach
            </div>
        @endif
    @endif

    @if($tab === 'networks')
        @if($readablePlatforms === [])
            <div class="mt-4 flex min-h-[16rem] items-center justify-center rounded-xl border border-dashed border-gray-300 px-6 text-center text-sm text-gray-500">Connect a Facebook Page, Instagram, X, or LinkedIn Page to see posts made on those accounts.</div>
        @elseif($networkItems === [])
            <div class="mt-4 flex min-h-[16rem] items-center justify-center rounded-xl border border-dashed border-gray-300 px-6 text-center text-sm text-gray-500">No posts came back from the connected accounts.</div>
        @else
            <div class="mt-4 grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($networkGroups as $group)
                    @php
                        $when = '';
                        if (($group['published_at'] ?? '') !== '') {
                            try {
                                $when = \Illuminate\Support\Carbon::parse($group['published_at'])->timezone(config('app.timezone'))->format('D j M Y, H:i');
                            } catch (\Throwable $e) {
                                $when = '';
                            }
                        }
                        $members = $group['members'];
                        $keys = array_column($members, 'platform');
                        $keyList = implode(',', array_map(fn ($platform) => "'".preg_replace('/[^a-z_]/', '', (string) $platform)."'", $keys));
                        $only = count($members) === 1 ? $members[0] : null;
                    @endphp
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white" :class="(network === 'all' || [{{ $keyList }}].includes(network)) ? '' : 'hidden'">
                        @include('admin.dashboard.social._media-well', ['images' => $group['images'], 'videoUrl' => null])
                        <div class="flex flex-1 flex-col p-4">
                            <div class="flex items-center justify-between gap-2 text-xs text-gray-500">
                                <span class="truncate">{{ $when !== '' ? $when : 'On the account' }}</span>
                                @if($only)
                                    <span class="shrink-0 font-medium text-gray-700">{{ $platforms[$only['platform']] ?? $only['platform'] }}</span>
                                @endif
                            </div>
                            <p class="mt-2 min-h-[5rem] line-clamp-4 text-sm leading-5 text-gray-800">{{ $group['body'] !== '' ? $group['body'] : 'No caption' }}</p>
                            @if(! $only)
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach($members as $member)
                                        @php $label = $platforms[$member['platform']] ?? $member['platform']; @endphp
                                        @if($member['url'] !== '')
                                            <a href="{{ $member['url'] }}" target="_blank" rel="noopener" class="inline-flex h-7 items-center rounded-full bg-slate-100 px-2.5 text-xs font-medium text-slate-700 hover:bg-slate-200">{{ $label }}</a>
                                        @else
                                            <span class="inline-flex h-7 items-center rounded-full bg-slate-100 px-2.5 text-xs font-medium text-slate-700">{{ $label }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                                <span class="inline-flex h-7 items-center rounded-full px-2.5 text-xs font-medium {{ $group['from_here'] ? 'bg-kb-50 text-kb-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $group['from_here'] ? 'From this dashboard' : 'On the account' }}
                                </span>
                                <span class="flex items-center gap-2">
                                    @if($only && $only['url'] !== '')
                                        <a href="{{ $only['url'] }}" target="_blank" rel="noopener" class="inline-flex h-7 items-center rounded-md px-2.5 text-xs font-semibold text-kb-700 hover:underline">Open</a>
                                    @endif
                                    @if($canCreate)
                                        @php
                                            $where = implode(' and ', array_map(fn ($member) => $platforms[$member['platform']] ?? $member['platform'], $members));
                                        @endphp
                                        <form method="post" action="{{ route('dashboard.social.networks.delete') }}" onsubmit="return confirm('Delete this post on {{ $where }}? Each account is removed first. This dashboard deletes its copy only after every account succeeds.');">
                                            @csrf
                                            @foreach($members as $index => $member)
                                                <input type="hidden" name="members[{{ $index }}][platform]" value="{{ $member['platform'] }}">
                                                <input type="hidden" name="members[{{ $index }}][external_id]" value="{{ $member['external_id'] }}">
                                            @endforeach
                                            <button type="submit" class="inline-flex h-7 items-center rounded-md px-2.5 text-xs font-semibold text-red-700 hover:underline">Delete</button>
                                        </form>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    @else
        @if($library->isEmpty())
            <div class="mt-4 flex min-h-[16rem] items-center justify-center rounded-xl border border-dashed border-gray-300 px-6 text-center text-sm text-gray-500">
                {{ $tab === 'scheduled' ? 'Nothing is scheduled.' : 'Nothing has been posted from here yet.' }}
            </div>
        @else
            <div class="mt-4 grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($library as $post)
                    @php
                        $source = ContentSource::link($post->source_type, $post->source_id);
                        $paths = MediaFiles::paths($post->media_path);
                        $images = $post->media_type === 'video' ? [] : array_map(fn ($path) => MediaFiles::publicUrl($path), $paths);
                        $videoUrl = $post->media_type === 'video' && $paths !== [] ? MediaFiles::publicUrl($paths[0]) : null;
                        $statusLabel = match ($post->status) {
                            'done' => 'Posted',
                            'partial' => 'Partial',
                            'failed' => 'Failed',
                            'processing' => 'Sending',
                            'queued' => 'Scheduled',
                            default => ucfirst((string) $post->status),
                        };
                        $when = $post->status === 'queued' && $post->scheduled_at
                            ? $post->scheduled_at->timezone(config('app.timezone'))->format('D j M Y, H:i')
                            : $post->created_at?->timezone(config('app.timezone'))->format('D j M Y, H:i');
                    @endphp
                    <article class="relative flex h-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white" :class="chosen.includes({{ $post->id }}) ? 'border-kb-100 ring-2 ring-kb-100' : ''">
                        @if($canCreate)
                            <label class="absolute left-2 top-2 z-10 inline-flex h-7 items-center gap-1.5 rounded-md bg-white/95 px-2 text-xs font-medium text-gray-700 shadow">
                                <input type="checkbox" value="{{ $post->id }}" class="h-3.5 w-3.5" :checked="chosen.includes({{ $post->id }})" @change="chosen.includes({{ $post->id }}) ? chosen = chosen.filter(id => id !== {{ $post->id }}) : chosen.push({{ $post->id }})">
                                Select
                            </label>
                        @endif
                        @include('admin.dashboard.social._media-well', ['images' => $images, 'videoUrl' => $videoUrl])
                        <div class="flex flex-1 flex-col p-4">
                            <div class="flex items-center justify-between gap-2 text-xs text-gray-500">
                                <span class="truncate">{{ $when }}</span>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 font-medium text-gray-700">{{ $statusLabel }}</span>
                            </div>
                            <p class="mt-1 min-h-[1rem] truncate text-xs text-gray-500">
                                @if($source)
                                    From
                                    @if($source['admin_url'])
                                        <a href="{{ $source['admin_url'] }}" class="text-kb-600 hover:underline">{{ $source['label'] }}</a>
                                    @else
                                        {{ $source['label'] }}
                                    @endif
                                @endif
                            </p>
                            <p class="mt-2 min-h-[5rem] line-clamp-4 text-sm leading-5 text-gray-800">{{ $post->body !== '' ? $post->body : 'No caption' }}</p>
                            <div class="mt-3 flex min-h-[1.75rem] flex-wrap gap-1.5">
                                @foreach($post->targets as $target)
                                    @php
                                        $live = $target->liveUrl();
                                        $label = $platforms[$target->platform] ?? $target->platform;
                                        $tone = match ($target->status) {
                                            'sent' => 'bg-green-100 text-green-800',
                                            'failed' => 'bg-red-100 text-red-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <span class="inline-flex h-7 items-center rounded-full px-2.5 text-xs font-medium {{ $tone }}">
                                        @if($live)
                                            <a href="{{ $live }}" target="_blank" rel="noopener">{{ $label }}</a>
                                        @else
                                            {{ $label }}
                                        @endif
                                    </span>
                                @endforeach
                            </div>
                            @php $errors = $post->targets->filter(fn ($target) => $target->status !== 'sent' && $target->error)->take(2); @endphp
                            <div class="mt-2 min-h-[2rem]">
                                @foreach($errors as $target)
                                    <p class="line-clamp-2 text-xs text-red-700">{{ $platforms[$target->platform] ?? $target->platform }}: {{ $target->error }}</p>
                                @endforeach
                            </div>
                            <div class="mt-auto flex items-center justify-between gap-2 pt-2">
                                @if($canCreate && $post->status !== 'queued' && $post->targets->contains(fn ($target) => in_array($target->status, ['failed', 'pending'], true)))
                                    <form method="post" action="{{ route('dashboard.social.retry', $post) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex h-7 items-center rounded-md border border-gray-300 px-2.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Retry failed</button>
                                    </form>
                                @else
                                    <span></span>
                                @endif
                                @if($canCreate)
                                    <details class="text-right">
                                        <summary class="cursor-pointer text-xs font-semibold text-kb-700">Edit text</summary>
                                        <form method="post" action="{{ route('dashboard.social.update', $post) }}" class="mt-2 space-y-2 text-left">
                                            @csrf
                                            @method('PUT')
                                            <textarea name="body" rows="3" class="w-full rounded-md border border-gray-300 px-2 py-1 text-xs">{{ $post->body }}</textarea>
                                            <button type="submit" class="inline-flex h-7 items-center rounded-md border border-gray-300 px-2.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Save text</button>
                                        </form>
                                    </details>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    @endif
</section>
