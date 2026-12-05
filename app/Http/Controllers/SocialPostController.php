<?php

namespace App\Http\Controllers;

use App\Models\SocialPost;
use App\Models\SocialPostTarget;
use App\Models\User;
use App\Services\Social\ContentSource;
use App\Services\Social\Dispatcher;
use App\Services\Social\MediaFiles;
use App\Services\Social\NetworkFeed;
use App\Services\Social\OAuthService;
use App\Services\Social\Platforms;
use App\Services\Social\TokenStore;
use GuzzleHttp\Exception\BadResponseException;
use Illuminate\Http\Request;
use RuntimeException;

class SocialPostController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeRead();

        $accounts = TokenStore::all();
        $posted = SocialPost::query()
            ->with('targets')
            ->where('status', '!=', 'queued')
            ->latest('id')
            ->limit(100)
            ->get();
        $scheduled = SocialPost::query()
            ->with('targets')
            ->where('status', 'queued')
            ->orderByRaw('scheduled_at IS NULL')
            ->orderBy('scheduled_at')
            ->limit(100)
            ->get();
        $tab = (string) $request->query('tab', 'posted');
        if (! in_array($tab, ['posted', 'scheduled', 'networks'], true)) {
            $tab = 'posted';
        }

        $readablePlatforms = array_values(array_intersect(
            ['facebook', 'instagram', 'x', 'linkedin'],
            array_keys($accounts)
        ));
        $networkItems = [];
        $networkNotes = [];
        if ($tab === 'networks') {
            $postedHere = [];
            $sent = SocialPostTarget::query()
                ->where('status', 'sent')
                ->whereNotNull('platform_post_id')
                ->get(['platform', 'platform_post_id']);
            foreach ($sent as $target) {
                $postedHere[$target->platform.'|'.$target->platform_post_id] = true;
            }
            $network = NetworkFeed::collect($accounts, $postedHere, $request->boolean('refresh'));
            $networkItems = $network['items'];
            $networkNotes = $network['notes'];
        }
        $networkGroups = NetworkFeed::group($networkItems);
        $networkCounts = [];
        foreach ($networkItems as $item) {
            $platform = (string) ($item['platform'] ?? '');
            $networkCounts[$platform] = ($networkCounts[$platform] ?? 0) + 1;
        }
        $attached = null;
        $attachError = null;

        if ($request->filled('source_type') && $request->filled('source_id')) {
            try {
                $attached = ContentSource::resolve((string) $request->query('source_type'), (int) $request->query('source_id'));
            } catch (RuntimeException $e) {
                $attachError = $e->getMessage();
            }
        }

        return view('admin.dashboard.social.index', [
            'platforms' => Platforms::LABELS,
            'accounts' => $accounts,
            'posted' => $posted,
            'scheduled' => $scheduled,
            'tab' => $tab,
            'readablePlatforms' => $readablePlatforms,
            'networkItems' => $networkItems,
            'networkGroups' => $networkGroups,
            'networkNotes' => $networkNotes,
            'networkCounts' => $networkCounts,
            'attached' => $attached,
            'attachError' => $attachError,
            'canCreate' => auth()->user()?->hasStaffPermission('social.create') ?? false,
            'canConnect' => auth()->user()?->hasStaffPermission('social.connect') ?? false,
            'credentials' => collect(Platforms::keys())->mapWithKeys(
                fn (string $platform) => [$platform => Platforms::hasCredentials($platform)]
            ),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->hasStaffPermission('social.create'), 403);

        $selected = array_values(array_intersect(Platforms::keys(), (array) $request->input('platforms', [])));
        if ($selected === []) {
            return back()->with('error', 'Pick at least one platform.')->withInput();
        }

        $connected = array_keys(TokenStore::all());
        $missing = array_diff($selected, $connected);
        if ($missing !== []) {
            $names = array_map(fn ($platform) => Platforms::LABELS[$platform], $missing);

            return back()->with('error', 'Not connected yet: '.implode(', ', $names).'.')->withInput();
        }

        $scheduledAt = null;
        if ($request->input('when') === 'later') {
            $ts = strtotime((string) $request->input('scheduled_at'));
            if ($ts === false || $ts < time()) {
                return back()->with('error', 'The scheduled time must be in the future.')->withInput();
            }
            $scheduledAt = date('Y-m-d H:i:s', $ts);
        }

        $choseImages = $request->boolean('image_choice');
        $picks = array_values(array_filter((array) $request->input('sources', []), 'is_string'));
        if ($choseImages && $request->input('source_type') === 'gallery' && $request->filled('source_id')) {
            $picks = ContentSource::filterGalleryKeys((int) $request->input('source_id'), $picks);
        }
        if ($picks === [] && ! $choseImages && $request->filled('source_type') && $request->filled('source_id')) {
            $picks = [$request->input('source_type').':'.$request->input('source_id')];
        }
        $sourceType = null;
        $sourceId = null;
        if ($request->filled('source_type') && isset(ContentSource::LABELS[(string) $request->input('source_type')])) {
            $sourceType = (string) $request->input('source_type');
            $sourceId = (int) $request->input('source_id');
        }
        $body = trim((string) $request->input('body', ''));

        try {
            $media = ['path' => null, 'type' => null];
            if ($request->hasFile('media')) {
                $media = MediaFiles::storeUploads($request->file('media'));
            } elseif ($picks !== []) {
                $picked = ContentSource::filesForKeys($picks);
                $media = MediaFiles::importLocal($picked['files']);
                if ($sourceType === null) {
                    $sourceType = $picked['type'];
                    $sourceId = $picked['id'];
                }
                if ($body === '') {
                    $body = $picked['caption'];
                }
            }
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        if ($body === '' && $media['path'] === null) {
            return back()->with('error', 'Write some text or attach media.')->withInput();
        }
        if (in_array('instagram', $selected, true) && $media['path'] === null) {
            return back()->with('error', 'Instagram requires an image or video.')->withInput();
        }

        $post = SocialPost::query()->create([
            'user_id' => auth()->id(),
            'body' => $body,
            'media_path' => $media['path'],
            'media_type' => $media['type'],
            'source_type' => $sourceType ?: null,
            'source_id' => $sourceId,
            'scheduled_at' => $scheduledAt,
            'status' => 'queued',
        ]);
        foreach ($selected as $platform) {
            SocialPostTarget::query()->create([
                'social_post_id' => $post->id,
                'platform' => $platform,
            ]);
        }

        if ($scheduledAt !== null) {
            return redirect()->route('dashboard.social', ['tab' => 'scheduled'])->with('success', 'Scheduled for '.date('D j M Y, H:i', strtotime($scheduledAt)).'.');
        }

        $summary = Dispatcher::dispatchPost($post->id);

        return redirect()->route('dashboard.social', ['tab' => 'posted'])->with($this->flashFor($summary));
    }

    public function update(Request $request, SocialPost $post)
    {
        abort_unless(auth()->user()?->hasStaffPermission('social.create'), 403);

        $body = trim((string) $request->input('body', ''));
        if ($body === '' && $post->media_path === null) {
            return back()->with('error', 'Write some text or keep the media.');
        }
        $post->update(['body' => $body]);

        return back()->with('success', 'Saved the text for post #'.$post->id.'.');
    }

    public function destroyPosts(Request $request)
    {
        abort_unless(auth()->user()?->hasStaffPermission('social.create'), 403);

        $ids = array_values(array_filter(array_map('intval', (array) $request->input('post_ids', []))));
        if ($ids === []) {
            return back()->with('error', 'Select at least one post to delete.');
        }

        $posts = SocialPost::query()->whereIn('id', $ids)->get();
        $cleared = 0;
        $failures = [];
        foreach ($posts as $post) {
            $result = Dispatcher::deleteFromNetworks($post);
            if ($result['cleared']) {
                $cleared++;
            }
            foreach ($result['failures'] as $failure) {
                $failures[] = '#'.$post->id.' '.$failure;
            }
        }

        if ($failures === []) {
            return back()->with('success', 'Deleted '.$cleared.' post'.($cleared === 1 ? '' : 's').' here and on the connected accounts.');
        }

        $prefix = $cleared > 0
            ? 'Removed '.$cleared.' post'.($cleared === 1 ? '' : 's').'. '
            : '';

        return back()->with('error', $prefix.'Could not remove every live post. '.implode(' ', $failures));
    }

    public function destroyNetwork(Request $request)
    {
        abort_unless(auth()->user()?->hasStaffPermission('social.create'), 403);

        $members = [];
        foreach ((array) $request->input('members', []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $platform = (string) ($row['platform'] ?? '');
            $id = trim((string) ($row['external_id'] ?? ''));
            if (! in_array($platform, ['facebook', 'instagram', 'x', 'linkedin'], true) || ! $this->acceptableLiveId($platform, $id)) {
                continue;
            }
            $members[$platform] = ['platform' => $platform, 'external_id' => $id];
        }
        $members = array_values($members);
        if ($members === []) {
            return back()->with('error', 'Nothing to delete.');
        }

        $accounts = TokenStore::all();
        $allowed = [];
        foreach (NetworkFeed::collect($accounts, [], false)['items'] as $item) {
            $allowed[(string) ($item['platform'] ?? '').'|'.(string) ($item['external_id'] ?? '')] = true;
        }
        $saved = SocialPostTarget::query()
            ->where('status', 'sent')
            ->whereNotNull('platform_post_id')
            ->get(['platform', 'platform_post_id']);
        foreach ($saved as $target) {
            $allowed[$target->platform.'|'.$target->platform_post_id] = true;
        }
        foreach ($members as $member) {
            if (! isset($allowed[$member['platform'].'|'.$member['external_id']])) {
                return back()->with('error', 'That post is not on a connected account.');
            }
        }

        $result = Dispatcher::deleteLive($members);
        NetworkFeed::forget($accounts);
        $names = implode(' and ', array_map(
            fn (array $member) => Platforms::LABELS[$member['platform']] ?? $member['platform'],
            $members
        ));

        if (! $result['cleared']) {
            return redirect()
                ->route('dashboard.social', ['tab' => 'networks', 'refresh' => 1])
                ->with('error', 'Left the copy in this dashboard. Not every account removed the post. '.implode(' ', $result['failures']));
        }

        $message = 'Deleted the post on '.$names.'.';
        if ($result['local'] > 0) {
            $message .= ' Removed it here too.';
        }

        return redirect()
            ->route('dashboard.social', ['tab' => 'networks', 'refresh' => 1])
            ->with('success', $message);
    }

    private function acceptableLiveId(string $platform, string $id): bool
    {
        return match ($platform) {
            'facebook' => preg_match('/^\d+_\d+$/', $id) === 1,
            'instagram', 'x' => preg_match('/^\d{5,25}$/', $id) === 1,
            'linkedin' => preg_match('/^urn:li:(?:share|ugcPost):\d+$/', $id) === 1,
            default => false,
        };
    }

    public function destroyContent(Request $request)
    {
        abort_unless(auth()->user()?->hasStaffPermission('social.create'), 403);

        $keys = array_values(array_filter((array) $request->input('sources', []), 'is_string'));
        if ($keys === []) {
            return back()->with('error', 'Select at least one item to delete.');
        }
        $count = ContentSource::deleteKeys($keys);

        return back()->with('success', 'Deleted '.$count.' item'.($count === 1 ? '' : 's').' from the website.');
    }

    public function retry(SocialPost $post)
    {
        abort_unless(auth()->user()?->hasStaffPermission('social.create'), 403);

        return back()->with($this->flashFor(Dispatcher::retryPost($post->id), 'Retry'));
    }

    public function connect(string $platform)
    {
        abort_unless(auth()->user()?->hasStaffPermission('social.connect'), 403);
        abort_unless(in_array($platform, Platforms::keys(), true), 404);

        if (! Platforms::hasCredentials($platform)) {
            return redirect()->route('dashboard.social')->with('error', 'Missing API credentials for '.Platforms::LABELS[$platform].'. Add them in the server .env first.');
        }

        return redirect()->away(OAuthService::authorizeUrl($platform));
    }

    public function callback(Request $request)
    {
        $state = (string) $request->query('state', '');
        $pending = OAuthService::pullState($state);
        if ($pending === null) {
            return redirect()->route('dashboard.social')->with('error', 'OAuth state mismatch. Connect again.');
        }

        $user = User::query()->find($pending['user_id']);
        if (! $user || ! $user->hasStaffPermission('social.connect')) {
            abort(403);
        }
        auth()->login($user);
        session(['social_oauth_verifier' => $pending['verifier']]);

        if ($request->filled('error')) {
            return redirect()->route('dashboard.social')->with('error', 'Authorization was denied: '.($request->query('error_description') ?: $request->query('error')));
        }

        $platform = explode('.', $state, 2)[0];
        try {
            $summary = OAuthService::handleCallback($platform, (string) $request->query('code', ''));
        } catch (BadResponseException $e) {
            return redirect()->route('dashboard.social')->with('error', 'Connecting '.$platform.' failed: '.mb_substr((string) $e->getResponse()->getBody(), 0, 500));
        } catch (\Throwable $e) {
            return redirect()->route('dashboard.social')->with('error', 'Connecting '.$platform.' failed: '.mb_substr($e->getMessage(), 0, 500));
        }

        return redirect()->route('dashboard.social')->with('success', $summary);
    }

    public function media(string $file)
    {
        $name = basename($file);
        if (preg_match('/^[A-Za-z0-9._-]+\.(jpe?g|png|gif|webp|mp4|mov)$/i', $name) !== 1) {
            abort(404);
        }

        $directory = realpath(MediaFiles::directory());
        $path = $directory ? realpath($directory.DIRECTORY_SEPARATOR.$name) : false;
        if ($directory === false || $path === false || ! str_starts_with($path, $directory.DIRECTORY_SEPARATOR) || ! is_file($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * @param  array<string, array{status: string, error: ?string}>  $summary
     * @return array{success?: string, error?: string}
     */
    private function flashFor(array $summary, string $prefix = ''): array
    {
        $sent = count(array_filter($summary, fn ($row) => $row['status'] === 'sent'));
        $failed = count($summary) - $sent;
        $lead = $prefix !== '' ? $prefix.': ' : '';
        if ($failed === 0 && $sent > 0) {
            return ['success' => $lead."Posted to all $sent platform".($sent === 1 ? '' : 's').'.'];
        }

        $details = [];
        foreach ($summary as $platform => $row) {
            if ($row['status'] === 'sent') {
                continue;
            }
            $label = Platforms::LABELS[$platform] ?? $platform;
            $details[] = $label.': '.mb_substr((string) ($row['error'] ?: 'did not publish'), 0, 220);
        }
        if ($details === []) {
            return ['error' => $lead.'Nothing was published.'];
        }

        return ['error' => $lead."Sent to $sent, failed on $failed. ".implode(' ', $details)];
    }

    private function authorizeRead(): void
    {
        abort_unless(auth()->user()?->canAccessSocial(), 403);
    }
}
