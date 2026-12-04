<?php

namespace App\Console\Commands;

use App\Services\Social\Platforms;
use App\Services\Social\TokenStore;
use Illuminate\Console\Command;

/**
 * Keeps connected accounts usable without anyone having to think about it.
 *
 * Meta and X tokens refresh automatically (Meta exchanges the access token
 * itself, X uses its refresh token). LinkedIn's standard apps issue 60-day
 * tokens with no refresh token, so an expired LinkedIn account cannot be
 * auto-renewed — this command reports it so the dashboard can prompt a
 * one-click Reconnect before the next post fails.
 */
class RefreshSocialTokens extends Command
{
    protected $signature = 'social:refresh-tokens';

    protected $description = 'Refresh social access tokens before they expire';

    public function handle(): int
    {
        $accounts = TokenStore::all();
        if ($accounts === []) {
            $this->warn('No social accounts connected.');

            return self::SUCCESS;
        }

        foreach ($accounts as $platform => $account) {
            $label = Platforms::LABELS[$platform] ?? $platform;
            $expiresAt = $account->token_expires_at;

            if ($expiresAt === null) {
                $this->line("$label: no expiry (Page token) — nothing to refresh.");
                continue;
            }
            if ($expiresAt->isFuture() && $expiresAt->getTimestamp() > time() + 600) {
                $this->line("$label: valid until ".$expiresAt->format('Y-m-d H:i').".");
                continue;
            }

            try {
                TokenStore::fresh($platform);
                $this->info("$label: refreshed.");
            } catch (\Throwable $e) {
                $this->warn("$label: cannot auto-refresh (".$e->getMessage().") — click Reconnect on the Social page.");
            }
        }

        return self::SUCCESS;
    }
}
