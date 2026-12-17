<?php

namespace App\Services\Lmis;

use App\Models\LmisSyncOutbox;
use App\Models\Person;
use Carbon\Carbon;

/**
 * Queue and flush Accept→LMIS learner creates via partner REST + outbox.
 */
class LmisLearnerSyncService
{
    public const RESULT_SKIPPED = 'skipped';
    public const RESULT_SYNCED = 'synced';
    public const RESULT_PENDING = 'pending';
    public const RESULT_FAILED = 'failed';

    public function __construct(private LmisClient $client)
    {
    }

    /**
     * Build partner payload from a Person application.
     *
     * @return array<string, mixed>
     */
    public function payloadFromPerson(Person $person): array
    {
        return array_filter([
            'external_id' => $this->externalId($person),
            'source' => 'kayiseit',
            'first_name' => (string) $person->name,
            'last_name' => (string) $person->surname,
            'email' => (string) $person->email,
            'phone' => $person->cellphone ? (string) $person->cellphone : null,
            'id_number' => $person->id_number ? (string) $person->id_number : null,
            'programme_id' => $person->lmis_programme_id ? (string) $person->lmis_programme_id : null,
            'status' => 'ACTIVE',
        ], static fn ($v) => $v !== null && $v !== '');
    }

    public function externalId(Person $person): string
    {
        return 'kayise-person-'.$person->id;
    }

    /**
     * Enqueue learner create (idempotent on external_id) and optionally flush now.
     *
     * @return array{result: string, outbox: LmisSyncOutbox, learner_id: ?string}
     */
    public function queueAndFlush(Person $person, bool $flushNow = true): array
    {
        if ($person->hasLmisTransfer()) {
            $existing = LmisSyncOutbox::query()
                ->where('external_id', $this->externalId($person))
                ->first();

            return [
                'result' => self::RESULT_SYNCED,
                'outbox' => $existing ?? new LmisSyncOutbox([
                    'external_id' => $this->externalId($person),
                    'lmis_id' => $person->lmis_learner_id,
                    'status' => LmisSyncOutbox::STATUS_SYNCED,
                ]),
                'learner_id' => (string) $person->lmis_learner_id,
            ];
        }

        $externalId = $this->externalId($person);
        $row = LmisSyncOutbox::query()->where('external_id', $externalId)->first();

        if (! $row) {
            $row = LmisSyncOutbox::query()->create([
                'entity_type' => LmisSyncOutbox::ENTITY_LEARNER,
                'entity_id' => $person->id,
                'external_id' => $externalId,
                'payload' => $this->payloadFromPerson($person),
                'status' => LmisSyncOutbox::STATUS_PENDING,
                'attempts' => 0,
            ]);
        } elseif ($row->status === LmisSyncOutbox::STATUS_FAILED) {
            $row->status = LmisSyncOutbox::STATUS_PENDING;
            $row->payload = $this->payloadFromPerson($person);
            $row->last_error = null;
            $row->save();
        } elseif ($row->status === LmisSyncOutbox::STATUS_PENDING) {
            $row->payload = $this->payloadFromPerson($person);
            $row->save();
        }

        if ($row->status === LmisSyncOutbox::STATUS_SYNCED && filled($row->lmis_id)) {
            $this->applyTransferToPerson($person, (string) $row->lmis_id, $row);

            return [
                'result' => self::RESULT_SYNCED,
                'outbox' => $row->fresh(),
                'learner_id' => (string) $row->lmis_id,
            ];
        }

        if (! $flushNow) {
            return [
                'result' => self::RESULT_PENDING,
                'outbox' => $row->fresh(),
                'learner_id' => null,
            ];
        }

        $this->flushOne($row, true);
        $row->refresh();
        $person->refresh();

        return [
            'result' => match ($row->status) {
                LmisSyncOutbox::STATUS_SYNCED => self::RESULT_SYNCED,
                LmisSyncOutbox::STATUS_FAILED => self::RESULT_FAILED,
                default => self::RESULT_PENDING,
            },
            'outbox' => $row,
            'learner_id' => $person->lmis_learner_id ? (string) $person->lmis_learner_id : null,
        ];
    }

    public function flushPending(int $limit = 20): int
    {
        $processed = 0;
        $candidates = LmisSyncOutbox::query()
            ->where('entity_type', LmisSyncOutbox::ENTITY_LEARNER)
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
        if ($row->entity_type !== LmisSyncOutbox::ENTITY_LEARNER) {
            return;
        }

        if ($row->status === LmisSyncOutbox::STATUS_SYNCED) {
            return;
        }

        if (! $ignoreBackoff && ! $this->isDue($row)) {
            return;
        }

        try {
            $response = $this->client->createLearner($row->payload ?? []);
            $learnerId = $response['id'];

            $row->status = LmisSyncOutbox::STATUS_SYNCED;
            $row->lmis_id = $learnerId;
            $row->last_error = null;
            $row->synced_at = now();
            $row->attempts = $row->attempts + 1;
            $row->save();

            $person = Person::query()->find($row->entity_id);
            if ($person) {
                $this->applyTransferToPerson($person, $learnerId, $row);
            }
        } catch (LmisRequestException $e) {
            $this->markAttemptFailed($row, $e->getMessage());
        } catch (\Throwable $e) {
            $this->markAttemptFailed($row, $e->getMessage());
        }
    }

    private function applyTransferToPerson(Person $person, string $learnerId, LmisSyncOutbox $row): void
    {
        $person->lmis_learner_id = $learnerId;
        $person->lmis_transferred_at = $row->synced_at ?? now();
        $person->save();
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
