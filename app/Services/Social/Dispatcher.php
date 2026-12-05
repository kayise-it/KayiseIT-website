<?php

namespace App\Services\Social;

use App\Services\Social\Publisher\FacebookPublisher;
use App\Services\Social\Publisher\InstagramPublisher;
use App\Services\Social\Publisher\LinkedInPublisher;
use App\Services\Social\Publisher\Publisher;
use App\Services\Social\Publisher\XPublisher;
use App\Models\SocialPost;
use App\Models\SocialPostTarget;

class Dispatcher
{
    private static function publisherFor(string $platform): Publisher
    {
        return match ($platform) {
            'facebook', 'facebook_personal' => new FacebookPublisher(),
            'instagram' => new InstagramPublisher(),
            'x' => new XPublisher(),
            'linkedin' => new LinkedInPublisher(),
            default => throw new \InvalidArgumentException("Unknown platform: $platform"),
        };
    }

    public static function dispatchDuePosts(): int
    {
        $ids = SocialPost::query()
            ->where('status', 'queued')
            ->where(function ($query) {
                $query->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now());
            })
            ->pluck('id');

        $count = 0;
        foreach ($ids as $id) {
            self::dispatchPost((int) $id);
            $count++;
        }

        return $count;
    }

    /**
     * @return array<string, array{status: string, error: ?string}>
     */
    public static function dispatchPost(int $postId): array
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $claimed = SocialPost::query()
            ->where('id', $postId)
            ->where('status', 'queued')
            ->update(['status' => 'processing']);
        if ($claimed === 0) {
            return [];
        }

        $post = SocialPost::query()->findOrFail($postId);
        $targets = SocialPostTarget::query()
            ->where('social_post_id', $postId)
            ->where('status', 'pending')
            ->get()
            ->sortBy(fn (SocialPostTarget $target) => $target->platform === 'instagram' ? 1 : 0)
            ->values();

        $summary = [];
        foreach ($targets as $target) {
            try {
                $account = TokenStore::fresh($target->platform);
                $result = self::publisherFor($target->platform)->publish($account, $post->toPublisherArray());
            } catch (\Throwable $e) {
                $result = Publisher\PublishResult::fail($e->getMessage());
            }

            if ($result->success) {
                $target->update([
                    'status' => 'sent',
                    'platform_post_id' => $result->platformPostId,
                    'error' => null,
                    'sent_at' => now(),
                ]);
            } else {
                $target->update([
                    'status' => 'failed',
                    'error' => mb_substr((string) $result->error, 0, 2000),
                ]);
            }
            $summary[$target->platform] = [
                'status' => $result->success ? 'sent' : 'failed',
                'error' => $result->error,
            ];
        }

        $counts = SocialPostTarget::query()
            ->where('social_post_id', $postId)
            ->selectRaw("SUM(status = 'sent') as sent, SUM(status = 'failed') as failed, COUNT(*) as total")
            ->first();

        $status = match (true) {
            (int) $counts->sent === (int) $counts->total => 'done',
            (int) $counts->sent > 0 => 'partial',
            default => 'failed',
        };
        $post->update(['status' => $status]);

        return $summary;
    }

    /**
     * @return array<string, array{status: string, error: ?string}>
     */
    public static function retryPost(int $postId): array
    {
        SocialPostTarget::query()
            ->where('social_post_id', $postId)
            ->whereIn('status', ['failed', 'pending'])
            ->update(['status' => 'pending', 'error' => null]);
        SocialPost::query()->where('id', $postId)->update(['status' => 'queued']);

        return self::dispatchPost($postId);
    }

    /**
     * Remove a post from every network it went live on, then drop the dashboard row
     * when nothing is still live.
     *
     * @return array{cleared: bool, failures: list<string>}
     */
    public static function deleteFromNetworks(SocialPost $post): array
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $failures = [];
        $targets = $post->targets()->where('status', 'sent')->get();
        foreach ($targets as $target) {
            $label = Platforms::LABELS[$target->platform] ?? $target->platform;
            if (! $target->platform_post_id) {
                $failures[] = $label.' has no saved post id, so that live post was left up.';
                continue;
            }

            try {
                $account = TokenStore::fresh($target->platform);
                $result = self::publisherFor($target->platform)->delete($account, (string) $target->platform_post_id);
            } catch (\Throwable $e) {
                $result = Publisher\PublishResult::fail($e->getMessage());
            }

            if ($result->success) {
                $target->update(['status' => 'removed', 'error' => null]);
                continue;
            }

            $message = self::safeError((string) $result->error);
            $target->update(['error' => $message]);
            $failures[] = $label.': '.$message;
        }

        $stillLive = $post->targets()->where('status', 'sent')->exists();
        if (! $stillLive) {
            ContentSource::deletePosts([$post->id]);
        }

        return ['cleared' => ! $stillLive, 'failures' => $failures];
    }

    /**
     * Delete one live post on every account in the card. The dashboard row is
     * removed only after every account delete returns success.
     *
     * @param list<array{platform: string, external_id: string}> $members
     * @return array{cleared: bool, failures: list<string>, local: int}
     */
    public static function deleteLive(array $members): array
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $failures = [];
        foreach ($members as $member) {
            $platform = $member['platform'];
            $label = Platforms::LABELS[$platform] ?? $platform;
            try {
                $account = TokenStore::fresh($platform);
                $result = self::publisherFor($platform)->delete($account, $member['external_id']);
            } catch (\Throwable $e) {
                $result = Publisher\PublishResult::fail($e->getMessage());
            }

            if (! $result->success) {
                $failures[] = $label.': '.self::safeError((string) $result->error);
            }
        }

        if ($failures !== []) {
            return ['cleared' => false, 'failures' => $failures, 'local' => 0];
        }

        return ['cleared' => true, 'failures' => [], 'local' => self::deleteLocalAfterLive($members)];
    }

    /**
     * @param list<array{platform: string, external_id: string}> $members
     */
    private static function deleteLocalAfterLive(array $members): int
    {
        $covered = [];
        foreach ($members as $member) {
            $covered[$member['platform'].'|'.$member['external_id']] = true;
        }

        $postIds = SocialPostTarget::query()
            ->where(function ($query) use ($members) {
                foreach ($members as $member) {
                    $query->orWhere(function ($query) use ($member) {
                        $query->where('platform', $member['platform'])
                            ->where('platform_post_id', $member['external_id']);
                    });
                }
            })
            ->pluck('social_post_id')
            ->unique()
            ->all();

        $deleted = 0;
        $posts = SocialPost::query()->with('targets')->whereIn('id', $postIds)->get();
        foreach ($posts as $post) {
            $stillLive = $post->targets->contains(function (SocialPostTarget $target) use ($covered): bool {
                return $target->status === 'sent'
                    && ! isset($covered[$target->platform.'|'.$target->platform_post_id]);
            });
            if ($stillLive) {
                continue;
            }
            ContentSource::deletePosts([$post->id]);
            $deleted++;
        }

        return $deleted;
    }

    private static function safeError(string $message): string
    {
        $message = (string) preg_replace('/access_token=[^&\s]+/i', 'access_token=redacted', $message);
        $message = (string) preg_replace('/Bearer\s+\S+/i', 'Bearer redacted', $message);

        return mb_substr($message, 0, 500);
    }
}
