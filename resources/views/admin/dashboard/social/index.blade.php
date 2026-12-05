@extends('admin.dashboard.layout')

@section('page-title', 'Social')

@section('content')
<div class="ki-page space-y-6" x-data="{ chosen: [], network: 'all' }">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Social</h1>
        <p class="text-sm text-gray-600 mt-1">Posted and scheduled work from this dashboard. On the accounts also shows posts published directly on Facebook, Instagram, X, and LinkedIn.</p>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif
    @if($attachError)
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">{{ $attachError }}</div>
    @endif

    @php
        $accountsByPlatform = collect($accounts);
        $expiredAccounts = $accountsByPlatform->filter(fn ($a) => $a->token_expires_at && $a->token_expires_at->isPast());
        // Only warn about accounts that cannot refresh themselves (e.g. LinkedIn, no refresh token).
        $expiringAccounts = $accountsByPlatform->filter(
            fn ($a) => $a->token_expires_at && $a->token_expires_at->isFuture()
                && $a->token_expires_at->diffInDays(now()) <= 7
                && ! ($a->refresh_token ?? null)
        );
    @endphp
    @if($expiredAccounts->isNotEmpty() || $expiringAccounts->isNotEmpty())
        <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 space-y-2">
            @foreach($expiredAccounts as $key => $account)
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span><strong>{{ $platforms[$key] }}</strong> expired {{ $account->token_expires_at->format('j M Y') }}. Posting there will fail until you reconnect — one click, approve at the platform, done.</span>
                    @if($canConnect)
                        <a href="{{ \App\Services\Social\SocialConfig::connectUrl($key) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold bg-amber-600 text-white">Reconnect {{ $platforms[$key] }}</a>
                    @endif
                </div>
            @endforeach
            @foreach($expiringAccounts as $key => $account)
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span><strong>{{ $platforms[$key] }}</strong> expires {{ $account->token_expires_at->format('j M Y') }} and can't renew itself. Reconnect now (one click) so posting keeps working.</span>
                    @if($canConnect)
                        <a href="{{ \App\Services\Social\SocialConfig::connectUrl($key) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold bg-amber-600 text-white">Reconnect {{ $platforms[$key] }}</a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @include('admin.dashboard.social._library')

    <div class="grid gap-6 lg:grid-cols-3">
    @if($canCreate)
    <section class="bg-white border border-gray-200 rounded-xl p-5 lg:col-span-2">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Compose</h2>
        @if($attached)
            <p class="text-sm text-gray-600 mb-3">
                From {{ $attached['label'] }}:
                <a href="{{ $attached['admin_url'] }}" class="text-kb-600 hover:underline">{{ \Illuminate\Support\Str::limit($attached['caption'], 80) }}</a>
            </p>
        @endif
        <form method="post" action="{{ route('dashboard.social.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if($attached)
                <input type="hidden" name="source_type" value="{{ $attached['type'] }}">
                <input type="hidden" name="source_id" value="{{ $attached['id'] }}">
            @endif
            <textarea name="body" rows="5" maxlength="5000" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" placeholder="What do you want to say?">{{ old('body', $attached['caption'] ?? '') }}</textarea>
            @php
                $attachedImages = [];
                if (is_array($attached)) {
                    $attachedImages = array_values(array_filter(
                        $attached['images'] ?? [],
                        fn ($image) => ! empty($image['url']) && ! empty($image['key'])
                    ));
                }
                $preselected = array_column(array_slice($attachedImages, 0, \App\Services\Social\MediaFiles::MAX_IMAGES), 'key');
            @endphp
            @if($attachedImages !== [])
                <div class="space-y-2" x-data="{ max: {{ \App\Services\Social\MediaFiles::MAX_IMAGES }}, selected: {{ \Illuminate\Support\Js::from($preselected) }} }">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Images</p>
                        <p class="text-xs text-gray-500 mt-1">
                            <span x-text="selected.length"></span> of {{ count($attachedImages) }} selected.
                            Uncheck any you want to leave out. Up to {{ \App\Services\Social\MediaFiles::MAX_IMAGES }} can go out, and X uses the first 4 of those.
                            A file chosen below replaces these.
                        </p>
                    </div>
                    <input type="hidden" name="image_choice" value="1">
                    <div class="flex flex-wrap gap-2 rounded-lg border border-gray-200 p-2" style="max-height: 22rem; overflow: auto;">
                        @foreach($attachedImages as $image)
                            <label class="relative block">
                                <input
                                    type="checkbox"
                                    name="sources[]"
                                    value="{{ $image['key'] }}"
                                    class="absolute top-1 left-1 h-4 w-4"
                                    @checked(in_array($image['key'], $preselected, true))
                                    @change="
                                        const key = $event.target.value;
                                        if ($event.target.checked) {
                                            if (selected.length >= max) { $event.target.checked = false; return; }
                                            if (!selected.includes(key)) selected.push(key);
                                        } else {
                                            selected = selected.filter((item) => item !== key);
                                        }
                                    "
                                >
                                <img
                                    src="{{ $image['url'] }}"
                                    alt=""
                                    class="h-20 w-20 object-cover rounded border"
                                    :class="selected.includes({{ \Illuminate\Support\Js::from($image['key']) }}) ? 'border-kb-100 ring-2 ring-kb-100' : 'border-gray-200'"
                                >
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
            <div>
                <p class="text-sm font-medium text-gray-700 mb-2">Post to</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($platforms as $key => $label)
                        @php $connected = isset($accounts[$key]); @endphp
                        <label class="inline-flex {{ $connected ? 'cursor-pointer' : '' }}" x-data="{ on: {{ $connected ? 'true' : 'false' }} }">
                            <input
                                type="checkbox"
                                name="platforms[]"
                                value="{{ $key }}"
                                class="hidden"
                                @checked($connected)
                                @disabled(! $connected)
                                @change="on = $event.target.checked"
                            >
                            <span
                                class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold border"
                                :class="on ? 'bg-kb-100 text-white border-kb-100' : '{{ $connected ? 'bg-white text-gray-700 border-gray-300' : 'bg-gray-100 text-gray-400 border-gray-200' }}'"
                            >{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700" for="social-media">Other media {{ $attached ? '(optional — leave empty to post the images above)' : '(optional, required for Instagram)' }}</label>
                <input id="social-media" type="file" name="media[]" multiple accept="image/jpeg,image/png,image/gif,image/webp,video/mp4,video/quicktime" class="mt-2 block w-full text-sm">
                <p class="text-xs text-gray-500 mt-1">Up to 10 images, or one video. X uses the first 4 images.</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                <label class="inline-flex items-center gap-2"><input type="radio" name="when" value="now" checked> Post now</label>
                <label class="inline-flex items-center gap-2"><input type="radio" name="when" value="later"> Schedule</label>
                <input type="datetime-local" name="scheduled_at" class="rounded-md border border-gray-300 px-2 py-1 text-sm">
            </div>
            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">Publish</button>
        </form>
    </section>
    @endif

    <section class="bg-white border border-gray-200 rounded-xl p-5 {{ $canCreate ? '' : 'lg:col-span-3' }}">
        <div class="mb-1 flex items-center gap-2">
            <h2 class="text-lg font-semibold text-gray-900">Connected accounts</h2>
            @if(in_array(request()->getHost(), ['127.0.0.1', 'localhost', '::1'], true))
                @php
                    $localCallback = \App\Services\Social\SocialConfig::redirectUri();
                    $liveCallback = rtrim((string) config('company.website_url'), '/').'/dashboard/social/callback';
                @endphp
                <span class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @focusin="open = true" @focusout="open = false">
                    <button type="button" class="inline-flex h-5 w-5 items-center justify-center rounded-full text-gray-400 hover:text-gray-700" aria-label="Local callback details" @click="open = !open">
                        <i class="fas fa-info-circle text-sm" aria-hidden="true"></i>
                    </button>
                    <div x-show="open" x-cloak role="tooltip" class="absolute right-0 top-full z-20 mt-1 w-max max-w-[36rem] rounded-md bg-gray-900 px-3 py-2 text-xs leading-5 text-white shadow-lg">
                        <p>Use <span class="font-mono">http://localhost:8001</span> while this is local.</p>
                        <p class="mt-2 whitespace-nowrap font-mono">{{ $liveCallback }}</p>
                        <p>is saved for the live site.</p>
                        <p class="mt-2">LinkedIn also has</p>
                        <p class="whitespace-nowrap font-mono">{{ $localCallback }}</p>
                        <p>saved.</p>
                    </div>
                </span>
            @endif
        </div>
        <p class="text-xs text-gray-500 mb-4">Reconnecting is one click — approve at the platform and you're back. Tokens refresh automatically; nothing to run in a terminal.</p>
        <div class="grid gap-3 {{ $canCreate ? 'sm:grid-cols-2 lg:grid-cols-1' : 'md:grid-cols-2 xl:grid-cols-3' }}">
            @foreach($platforms as $key => $label)
                @php
                    $account = $accounts[$key] ?? null;
                    $expired = $account && $account->token_expires_at && $account->token_expires_at->isPast();
                @endphp
                <div class="border border-gray-200 rounded-lg p-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-medium text-gray-900 flex items-center gap-2">
                            <span class="inline-block h-2.5 w-2.5 rounded-full {{ $expired ? 'bg-amber-500' : ($account ? 'bg-green-500' : 'bg-gray-300') }}"></span>
                            {{ $label }}
                        </div>
                        <div class="text-xs text-gray-500 break-words">
                            @if($expired)
                                Expired {{ $account->token_expires_at->format('j M Y') }} — reconnect
                            @elseif($account)
                                {{ $account->display_name ?: 'Connected' }}
                            @elseif(!($credentials[$key] ?? false))
                                Add the app credentials in .env
                            @else
                                Not connected
                            @endif
                        </div>
                    </div>
                    @if($canConnect)
                        <a href="{{ \App\Services\Social\SocialConfig::connectUrl($key) }}" target="_blank" rel="noopener noreferrer" class="shrink-0 inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold {{ $account ? 'bg-white border border-gray-300 text-gray-700' : 'bg-kb-100 text-white' }}">
                            {{ $account ? 'Reconnect' : 'Connect' }}
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    </div>
</div>
@endsection
