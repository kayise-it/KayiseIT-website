<?php

namespace App\Services\Hr;

use App\Models\ContractSignatureSession;
use App\Models\EmployeeContract;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * One-hour signing codes. The phone draws; the desktop only previews.
 * The raw token is returned once and stored as a hash.
 */
class ContractSignature
{
    public const DEVICE_COOKIE = 'kit_sign_device';

    public const TTL_MINUTES = 60;

    public function start(EmployeeContract $contract): array
    {
        $this->assertAwaiting($contract);
        $this->discardPending($contract);

        $token = Str::random(48);
        $session = ContractSignatureSession::create([
            'employee_contract_id' => $contract->id,
            'token_hash' => hash('sha256', $token),
            'status' => ContractSignatureSession::STATUS_OPEN,
            'strokes' => [],
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
        ]);

        return $this->issued($token, $session);
    }

    /**
     * Phone already on the contract page: store the drawing without a QR.
     *
     * @param  array<int, array<int, array{x: float|int, y: float|int}>>  $strokes
     * @return array{token: string, url: string, expires_at: string}
     */
    public function saveDirect(EmployeeContract $contract, string $png, array $strokes): array
    {
        $this->assertAwaiting($contract);
        $normal = $this->normalizeStrokes($strokes);
        if ($normal === []) {
            throw new \InvalidArgumentException('Draw your signature before saving.');
        }

        $this->discardPending($contract);
        $token = Str::random(48);
        $session = ContractSignatureSession::create([
            'employee_contract_id' => $contract->id,
            'token_hash' => hash('sha256', $token),
            'status' => ContractSignatureSession::STATUS_OPEN,
            'strokes' => $normal,
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
        ]);
        $this->writePng($session, $png);

        return $this->issued($token, $session->fresh());
    }

    public function find(string $token): ?ContractSignatureSession
    {
        $session = ContractSignatureSession::where('token_hash', hash('sha256', $token))->first();
        if (! $session || $session->status === ContractSignatureSession::STATUS_CONSUMED) {
            return null;
        }

        return $session;
    }

    /**
     * First phone to open the code owns it until the code is replaced.
     * Returns the cookie value to set, or null when another phone already owns it.
     */
    public function claimDevice(ContractSignatureSession $session, ?string $presented): ?string
    {
        $presented = $this->deviceValue($presented);

        if ($session->device_token_hash === null) {
            $raw = $presented ?: Str::random(40);
            $won = ContractSignatureSession::query()
                ->where('id', $session->id)
                ->whereNull('device_token_hash')
                ->update(['device_token_hash' => hash('sha256', $raw)]);
            if ($won) {
                $session->device_token_hash = hash('sha256', $raw);

                return $raw;
            }
            $session->refresh();
        }

        if ($presented && hash_equals((string) $session->device_token_hash, hash('sha256', $presented))) {
            return $presented;
        }

        return null;
    }

    public function deviceMatches(ContractSignatureSession $session, ?string $presented): bool
    {
        $presented = $this->deviceValue($presented);

        return $presented !== null
            && $session->device_token_hash !== null
            && hash_equals($session->device_token_hash, hash('sha256', $presented));
    }

    /**
     * @param  array<int, array<int, mixed>>  $strokes
     * @return array<int, array<int, array{x: float, y: float}>>
     */
    public function syncStrokes(ContractSignatureSession $session, array $strokes): array
    {
        $this->assertDrawable($session);
        $normal = $this->normalizeStrokes($strokes);
        $session->forceFill(['strokes' => $normal])->save();

        return $normal;
    }

    /**
     * @param  array<int, array<int, mixed>>|null  $strokes
     */
    public function savePad(ContractSignatureSession $session, string $png, ?array $strokes): void
    {
        $this->assertDrawable($session);
        if ($strokes !== null) {
            $session->strokes = $this->normalizeStrokes($strokes);
            $session->save();
        }
        if ($session->strokes === null || $session->strokes === []) {
            throw new \InvalidArgumentException('Draw your signature before saving.');
        }
        $this->writePng($session, $png);
    }

    /**
     * @return array{status: string, expires_at: string, strokes: array, image_url: ?string}
     */
    public function preview(ContractSignatureSession $session, string $token): array
    {
        $expired = $session->status === ContractSignatureSession::STATUS_OPEN && $session->expires_at->isPast();

        return [
            'status' => $expired ? 'expired' : $session->status,
            'expires_at' => $session->expires_at->toIso8601String(),
            'strokes' => $session->status === ContractSignatureSession::STATUS_OPEN ? ($session->strokes ?? []) : [],
            'image_url' => $session->status === ContractSignatureSession::STATUS_SAVED
                ? route('contracts.sign.image', $token)
                : null,
        ];
    }

    public function image(ContractSignatureSession $session): ?string
    {
        if ($session->status !== ContractSignatureSession::STATUS_SAVED || ! $session->image_path) {
            return null;
        }
        if (! Storage::disk('local')->exists($session->image_path)) {
            return null;
        }

        return Storage::disk('local')->get($session->image_path);
    }

    public function isSavedFor(EmployeeContract $contract, ?string $token): bool
    {
        if (! is_string($token) || strlen($token) !== 48) {
            return false;
        }
        $session = ContractSignatureSession::where('token_hash', hash('sha256', $token))->first();

        return $session
            && (int) $session->employee_contract_id === (int) $contract->id
            && $session->status === ContractSignatureSession::STATUS_SAVED
            && $session->image_path
            && Storage::disk('local')->exists($session->image_path);
    }

    /**
     * Attach a saved drawing to the contract and retire the code.
     */
    public function take(EmployeeContract $contract, string $token): string
    {
        if (! $this->isSavedFor($contract, $token)) {
            throw new \RuntimeException('Draw and save your signature before accepting.');
        }
        $session = ContractSignatureSession::where('token_hash', hash('sha256', $token))->first();
        $path = $session->image_path;
        $session->forceFill([
            'status' => ContractSignatureSession::STATUS_CONSUMED,
            'token_hash' => null,
            'device_token_hash' => null,
        ])->save();
        $this->discardPending($contract);

        return $path;
    }

    public function discardPending(EmployeeContract $contract): void
    {
        ContractSignatureSession::where('employee_contract_id', $contract->id)
            ->whereIn('status', [ContractSignatureSession::STATUS_OPEN, ContractSignatureSession::STATUS_SAVED])
            ->get()
            ->each(function (ContractSignatureSession $session) {
                if ($session->image_path) {
                    Storage::disk('local')->delete($session->image_path);
                }
                $session->forceFill([
                    'status' => ContractSignatureSession::STATUS_CONSUMED,
                    'token_hash' => null,
                    'device_token_hash' => null,
                    'strokes' => null,
                    'image_path' => null,
                ])->save();
            });
    }

    /**
     * @param  array<int, mixed>  $strokes
     * @return array<int, array<int, array{x: float, y: float}>>
     */
    public function normalizeStrokes(array $strokes): array
    {
        $out = [];
        $points = 0;
        foreach ($strokes as $stroke) {
            if (! is_array($stroke)) {
                throw new \InvalidArgumentException('The signature could not be read.');
            }
            $line = [];
            foreach ($stroke as $point) {
                if (! is_array($point) || ! isset($point['x'], $point['y']) || ! is_numeric($point['x']) || ! is_numeric($point['y'])) {
                    throw new \InvalidArgumentException('The signature could not be read.');
                }
                $x = (float) $point['x'];
                $y = (float) $point['y'];
                if ($x < 0 || $x > 1 || $y < 0 || $y > 1) {
                    throw new \InvalidArgumentException('A signature point is off the page.');
                }
                $line[] = ['x' => round($x, 4), 'y' => round($y, 4)];
                $points++;
                if ($points > 3000 || count($out) >= 40) {
                    throw new \InvalidArgumentException('That signature is too long. Clear it and sign again.');
                }
            }
            if (count($line) >= 2) {
                $out[] = $line;
            }
        }

        return $out;
    }

    public function decodePng(string $dataUrl): string
    {
        if (! str_starts_with($dataUrl, 'data:image/png;base64,')) {
            throw new \InvalidArgumentException('The signature must be a PNG image.');
        }
        $bin = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);
        if ($bin === false || strlen($bin) < 32 || strlen($bin) > 500_000) {
            throw new \InvalidArgumentException('The signature image is empty or too large.');
        }
        if (! str_starts_with($bin, "\x89PNG\r\n\x1a\n")) {
            throw new \InvalidArgumentException('The signature must be a PNG image.');
        }
        $info = @getimagesizefromstring($bin);
        if (! $info || ($info[2] ?? null) !== IMAGETYPE_PNG) {
            throw new \InvalidArgumentException('The signature must be a PNG image.');
        }
        if ($info[0] < 20 || $info[1] < 20 || $info[0] > 1600 || $info[1] > 1600) {
            throw new \InvalidArgumentException('The signature image is the wrong size.');
        }

        return $bin;
    }

    protected function writePng(ContractSignatureSession $session, string $dataUrl): void
    {
        $bin = $this->decodePng($dataUrl);
        $path = 'contract-signatures/'.$session->employee_contract_id.'/'.$session->id.'.png';
        Storage::disk('local')->put($path, $bin);
        $session->forceFill([
            'image_path' => $path,
            'status' => ContractSignatureSession::STATUS_SAVED,
            'saved_at' => now(),
        ])->save();
    }

    protected function assertAwaiting(EmployeeContract $contract): void
    {
        if (! $contract->isAwaitingResponse()) {
            throw new \RuntimeException('This contract is no longer open for a signature.');
        }
    }

    protected function assertDrawable(ContractSignatureSession $session): void
    {
        if ($session->status !== ContractSignatureSession::STATUS_OPEN || $session->expires_at->isPast()) {
            throw new \RuntimeException('This signing code has expired. Generate a new one on the computer.');
        }
    }

    /**
     * @return array{token: string, url: string, expires_at: string}
     */
    protected function issued(string $token, ContractSignatureSession $session): array
    {
        return [
            'token' => $token,
            'url' => $this->phoneSignUrl($token),
            'expires_at' => $session->expires_at->toIso8601String(),
        ];
    }

    /**
     * On www.kayiseit.com the code opens that site. On localhost a phone on
     * the same Wi-Fi uses this computer's network address. A configured public
     * origin is used when the phone is somewhere else, such as another country.
     */
    protected function phoneSignUrl(string $token): string
    {
        $path = route('contracts.sign', ['signToken' => $token], false);
        $origin = $this->publicSignOrigin();
        if ($origin !== null) {
            return $origin.$path;
        }

        $url = route('contracts.sign', ['signToken' => $token]);
        $host = request()?->getHost();
        if (! in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
            return $url;
        }

        $lan = $this->localNetworkAddress();
        if ($lan === null) {
            return $url;
        }

        $parts = parse_url($url);
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        return ($parts['scheme'] ?? 'http').'://'.$lan.$port.($parts['path'] ?? '');
    }

    protected function localNetworkAddress(): ?string
    {
        $configured = config('contracts.sign_host');
        if (is_string($configured) && filter_var($configured, FILTER_VALIDATE_IP)) {
            return $configured;
        }

        $socket = @socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if ($socket === false) {
            return null;
        }
        $connected = @socket_connect($socket, '8.8.8.8', 53);
        $address = '';
        if ($connected) {
            @socket_getsockname($socket, $address);
        }
        socket_close($socket);

        if (! is_string($address) || ! filter_var($address, FILTER_VALIDATE_IP) || in_array($address, ['127.0.0.1', '0.0.0.0'], true)) {
            return null;
        }

        return $address;
    }

    protected function publicSignOrigin(): ?string
    {
        $configured = config('contracts.sign_origin');
        if (! is_string($configured) || trim($configured) === '') {
            return null;
        }

        $parts = parse_url(trim($configured));
        $host = $parts['host'] ?? '';
        if (($parts['scheme'] ?? '') !== 'https' || $host === '' || in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
            return null;
        }

        return 'https://'.$host.(isset($parts['port']) ? ':'.$parts['port'] : '');
    }

    protected function deviceValue(?string $presented): ?string
    {
        if (! is_string($presented) || ! preg_match('/^[A-Za-z0-9]{40}$/', $presented)) {
            return null;
        }

        return $presented;
    }
}
