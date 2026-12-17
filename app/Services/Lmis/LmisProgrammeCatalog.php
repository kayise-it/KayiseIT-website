<?php

namespace App\Services\Lmis;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Website programme reads — LMIS partner REST only (never local MySQL / Postgres).
 */
class LmisProgrammeCatalog
{
    /** @var Collection<int, LmisProgramme>|null */
    private ?Collection $cache = null;

    public function __construct(private LmisClient $client)
    {
    }

    /**
     * @return Collection<int, LmisProgramme>
     */
    public function all(): Collection
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        if (! $this->client->isPartnerConfigured()) {
            return $this->cache = collect();
        }

        try {
            $rows = $this->client->listProgrammes();
        } catch (LmisRequestException) {
            return $this->cache = collect();
        }

        return $this->cache = collect($rows)
            ->map(fn (array $row) => LmisProgramme::fromPartnerRow($row))
            ->filter(fn (LmisProgramme $p) => $p->id !== '')
            ->values();
    }

    /**
     * @return Collection<int, LmisProgramme>
     */
    public function active(): Collection
    {
        return $this->all()->filter(fn (LmisProgramme $p) => $p->is_active)->values();
    }

    /**
     * @return Collection<int, LmisProgramme>
     */
    public function collectingEnquiries(): Collection
    {
        return $this->active()
            ->filter(fn (LmisProgramme $p) => $p->allows_enquiry)
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * @return Collection<int, LmisProgramme>
     */
    public function activelyRunning(): Collection
    {
        return $this->active()
            ->filter(fn (LmisProgramme $p) => ! $p->allows_enquiry)
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * Public programmes page lists every active programme.
     * Cached briefly so the navbar does not call LMIS on every page view.
     */
    public function hasPublicProgrammes(): bool
    {
        return (bool) Cache::remember('lmis.nav.public_programmes', now()->addSeconds(60), function () {
            return $this->active()->isNotEmpty();
        });
    }

    /**
     * @return Collection<int, LmisProgramme>
     */
    public function currentlyRecruiting(): Collection
    {
        return $this->active()
            ->filter(fn (LmisProgramme $p) => $p->isCurrentlyRecruiting())
            ->sortBy(fn (LmisProgramme $p) => $p->recruitment_end_date?->timestamp ?? PHP_INT_MAX)
            ->values();
    }

    /**
     * @param  'enquiry'|'running'|'recruiting'|null  $status
     * @return Collection<int, LmisProgramme>
     */
    public function forStatus(?string $status): Collection
    {
        return match ($status) {
            'enquiry' => $this->collectingEnquiries(),
            'running' => $this->activelyRunning(),
            'recruiting' => $this->currentlyRecruiting(),
            default => $this->active()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values(),
        };
    }

    public function find(string $id): ?LmisProgramme
    {
        if ($id === '') {
            return null;
        }

        return $this->all()->first(fn (LmisProgramme $p) => $p->id === $id);
    }

    public function findActive(string $id): ?LmisProgramme
    {
        $program = $this->find($id);

        return $program && $program->is_active ? $program : null;
    }

    /**
     * Resolve a submitted programme id from request aliases.
     */
    public function findActiveFromRequestId(mixed $id): ?LmisProgramme
    {
        if ($id === null || $id === '') {
            return null;
        }

        return $this->findActive((string) $id);
    }

    public function existsActive(string $id, bool $enquiryOnly = false): bool
    {
        $program = $this->findActive($id);
        if (! $program) {
            return false;
        }

        return $enquiryOnly ? $program->allows_enquiry : true;
    }
}
