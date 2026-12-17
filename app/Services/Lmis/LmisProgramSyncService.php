<?php

namespace App\Services\Lmis;

use App\Models\LmisSyncOutbox;
use Carbon\Carbon;

/**
 * Outbox flush only. Website is no longer programme write SoT —
 * queueProgram from local InternshipProgram rows is retired.
 */
class LmisProgramSyncService
{
    public const RESULT_SKIPPED = 'skipped';
    public const RESULT_SYNCED = 'synced';
    public const RESULT_PENDING = 'pending';
    public const RESULT_FAILED = 'failed';

    public function __construct(private LmisClient $client)
    {
    }

    /**
     * @deprecated Website no longer owns programmes; create them in LMIS.
     */
    public function queueProgram(mixed $program = null): string
    {
        return self::RESULT_SKIPPED;
    }

    public function flushPending(int $limit = 20): int
    {
        $processed = 0;
        $candidates = LmisSyncOutbox::query()
            ->where('entity_type', LmisSyncOutbox::ENTITY_PROGRAM)
            ->where('status', LmisSyncOutbox::STATUS_PENDING)
            ->orderBy('id')
            ->limit($limit * 3)
            ->get();

        foreach ($candidates as $row) {
            if (! $this->isDue($row)) {
                continue;
            }

            $this->flushOne($row);
            $processed++;

            if ($processed >= $limit) {
                break;
            }
        }

        return $processed;
    }

    public function flushOne(LmisSyncOutbox $row, bool $ignoreBackoff = false): void
    {
        if ($row->status === LmisSyncOutbox::STATUS_SYNCED) {
            return;
        }

        if (! $ignoreBackoff && ! $this->isDue($row)) {
            return;
        }

        if ($row->entity_type === LmisSyncOutbox::ENTITY_LEARNER) {
            app(LmisLearnerSyncService::class)->flushOne($row, $ignoreBackoff);

            return;
        }

        try {
            $response = $this->client->createProgramme($row->payload ?? []);
            $row->status = LmisSyncOutbox::STATUS_SYNCED;
            $row->lmis_id = isset($response['id']) ? (string) $response['id'] : $row->lmis_id;
            $row->last_error = null;
            $row->synced_at = now();
            $row->attempts = $row->attempts + 1;
            $row->save();
        } catch (LmisRequestException $e) {
            $this->markAttemptFailed($row, $e->getMessage());
        } catch (\Throwable $e) {
            $this->markAttemptFailed($row, $e->getMessage());
        }
    }

    private function isDue(LmisSyncOutbox $row): bool
    {
        if ($row->status !== LmisSyncOutbox::STATUS_PENDING) {
            return false;
        }

        if ((int) $row->attempts === 0) {
            return true;
        }

        $backoffSeconds = $this->backoffSeconds((int) $row->attempts);
        $dueAt = Carbon::parse($row->updated_at)->addSeconds($backoffSeconds);

        return now()->greaterThanOrEqualTo($dueAt);
    }

    private function backoffSeconds(int $attempts): int
    {
        $exponent = max(0, $attempts - 1);

        return (int) min(60 * (2 ** min($exponent, 6)), 3600);
    }

    private function markAttemptFailed(LmisSyncOutbox $row, string $error): void
    {
        $maxAttempts = (int) config('lmis.max_attempts', 10);
        $row->attempts = $row->attempts + 1;
        $row->last_error = mb_substr($error, 0, 2000);
        $row->status = $row->attempts >= $maxAttempts
            ? LmisSyncOutbox::STATUS_FAILED
            : LmisSyncOutbox::STATUS_PENDING;
        $row->save();
    }
}
