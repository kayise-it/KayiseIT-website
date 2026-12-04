<?php

namespace App\Console\Commands;

use App\Services\Social\Platforms;
use App\Services\Social\TokenStore;
use Illuminate\Console\Command;
use PDO;
use RuntimeException;

/**
 * Restores connections that were made in the standalone PostBuddy app.
 *
 * PostBuddy stores one row per platform in its own `accounts` table with
 * tokens encrypted by AES-256-GCM (storage/token.key). Only the app
 * credentials were ever copied into this site's .env, so every account
 * showed "Not connected" here. This command decrypts those tokens
 * server-side and re-saves them through TokenStore, which encrypts them
 * with this app's key. Token values are never printed.
 */
class ImportPostBuddySocialAccounts extends Command
{
    protected $signature = 'social:import-postbuddy
        {--db=postbuddy : PostBuddy database name}
        {--host=127.0.0.1 : MySQL host}
        {--port=3306 : MySQL port}
        {--user= : MySQL user (defaults to this app\'s DB user)}
        {--password= : MySQL password (defaults to this app\'s DB password)}
        {--key-file= : PostBuddy storage/token.key path}
        {--dry-run : List what would be imported without writing}';

    protected $description = 'Import connected social accounts from PostBuddy into this site';

    public function handle(): int
    {
        $keyFile = (string) ($this->option('key-file') ?: base_path('../PostBuddy/storage/token.key'));
        if (! is_file($keyFile)) {
            $this->error("PostBuddy token key not found at $keyFile. Pass --key-file=<path>.");

            return self::FAILURE;
        }
        $key = file_get_contents($keyFile);
        if (! is_string($key) || strlen($key) !== 32) {
            $this->error('PostBuddy token key is corrupt (expected 32 bytes).');

            return self::FAILURE;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $this->option('host'),
            $this->option('port'),
            $this->option('db')
        );
        $user = (string) ($this->option('user') ?: config('database.connections.mysql.username'));
        $password = (string) ($this->option('password') ?: config('database.connections.mysql.password'));

        try {
            $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $rows = $pdo->query('SELECT * FROM accounts ORDER BY platform')->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $this->error('Could not read PostBuddy accounts: '.$e->getMessage());

            return self::FAILURE;
        }

        if ($rows === []) {
            $this->warn('PostBuddy has no connected accounts to import.');

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $imported = 0;
        foreach ($rows as $row) {
            $platform = (string) ($row['platform'] ?? '');
            if (! in_array($platform, Platforms::keys(), true)) {
                $this->warn("Skipping unknown platform: $platform");
                continue;
            }

            try {
                $accessToken = $this->decrypt($key, $row['access_token'] ?? null);
                $refreshToken = $this->decrypt($key, $row['refresh_token'] ?? null);
                $extraJson = $this->decrypt($key, $row['extra'] ?? null);
            } catch (RuntimeException $e) {
                $this->error("Could not decrypt $platform tokens: ".$e->getMessage());
                continue;
            }

            $extra = null;
            if (is_string($extraJson) && $extraJson !== '') {
                $decoded = json_decode($extraJson, true);
                $extra = is_array($decoded) ? $decoded : null;
            }

            $expiresAt = $row['token_expires_at'] ?? null;
            $expiresIn = $expiresAt ? strtotime((string) $expiresAt) - time() : null;
            $status = $expiresAt === null
                ? 'no expiry'
                : ($expiresIn > 0 ? 'valid until '.$expiresAt : 'EXPIRED '.$expiresAt.' (reconnect after import)');

            if ($dryRun) {
                $this->line("[dry-run] $platform ({$row['display_name']}) — $status");
                $imported++;
                continue;
            }

            TokenStore::save(
                $platform,
                (string) ($row['display_name'] ?? ''),
                (string) $accessToken,
                $refreshToken,
                $expiresIn,
                (string) ($row['platform_user_id'] ?? ''),
                $row['page_id'] ?? null,
                $extra
            );
            $this->info("$platform ({$row['display_name']}) imported — $status");
            $imported++;
        }

        $this->info($dryRun ? "$imported account(s) would be imported." : "$imported account(s) imported.");

        return self::SUCCESS;
    }

    /** Mirrors PostBuddy's TokenCipher (AES-256-GCM, `enc:v1:` + base64(iv|tag|cipher)). */
    private function decrypt(string $key, ?string $value): ?string
    {
        if ($value === null || $value === '' || ! str_starts_with($value, 'enc:v1:')) {
            return $value;
        }
        $raw = base64_decode(substr($value, strlen('enc:v1:')), true);
        if ($raw === false || strlen($raw) < 28) {
            throw new RuntimeException('Stored token is corrupt.');
        }
        $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
        if ($plain === false) {
            throw new RuntimeException('Stored token could not be decrypted. The PostBuddy key file may have changed.');
        }

        return $plain;
    }
}
