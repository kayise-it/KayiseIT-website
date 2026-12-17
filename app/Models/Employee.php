<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $fillable = [
        'user_id',
        'approved_at',
        'manager_id',
        'sort_order',
        'first_name',
        'last_name',
        'job_title',
        'job_title_id',
        'email',
        'personal_email',
        'phone',
        'address',
        'province',
        'ID_number',
        'profile_picture',
        'id_copy_path',
        'bank_confirmation_path',
        'cv_path',
        'sars_income_tax_path',
        'id_verifi_doc',
        'proof_address_verifi_doc',
        'bank_confi_verifi',
        'date_of_birth',
    ];

    protected $hidden = [
        'claim_token',
        'claim_token_hash',
    ];

    protected $casts = [
        'id_verifi_doc' => 'boolean',
        'proof_address_verifi_doc' => 'boolean',
        'bank_confi_verifi' => 'boolean',
        'account_claimed' => 'boolean',
        'claim_token' => 'encrypted',
        'sort_order' => 'integer',
        'approved_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    protected static function booted(): void
    {
        // Records created outside the admin form stay listed.
        // The admin form sets approved_at to null when someone other than
        // the superadmin adds the person, so they stay off the list until approved.
        static::creating(function (self $employee) {
            if (! array_key_exists('approved_at', $employee->getAttributes())) {
                $employee->approved_at = now();
            }
        });

        // Every new staff member gets a draft contract, ready on the Contract tab.
        static::created(function (self $employee) {
            if (! config('contracts.auto_draft_on_create', true)) {
                return;
            }
            try {
                app(\App\Services\Hr\ContractWorkflow::class)
                    ->createDefaultDraft($employee, auth()->user(), 'new employee added');
            } catch (\Throwable $e) {
                \Log::warning('Could not generate draft contract for employee '.$employee->id.': '.$e->getMessage());
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedTitle(): BelongsTo
    {
        return $this->belongsTo(JobTitle::class, 'job_title_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(self::class, 'manager_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(self::class, 'manager_id')->orderBy('sort_order')->orderBy('first_name');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(EmployeeContract::class)->orderByDesc('id');
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(EmployeeLeave::class)->orderByDesc('start_date');
    }

    /**
     * Start of continuous service: the earliest accepted contract's effective date,
     * otherwise the date the staff record was created.
     */
    public function serviceStartDate(): \Carbon\Carbon
    {
        $accepted = $this->contracts()
            ->where('status', EmployeeContract::STATUS_ACCEPTED)
            ->orderBy('effective_date')
            ->value('effective_date');

        return \Carbon\Carbon::parse($accepted ?: $this->created_at ?: now())->startOfDay();
    }

    /**
     * The same link is returned until the staff member sets a password.
     * The raw token is stored encrypted. Only its hash is used to open the link.
     */
    public function issueClaimToken(): string
    {
        if ($this->account_claimed || $this->user?->isSuperAdmin()) {
            throw new \RuntimeException('This profile is already claimed.');
        }

        if (! is_string($this->email) || trim($this->email) === '') {
            throw new \RuntimeException('This staff member has no work email, so there is no login to claim.');
        }

        $existing = $this->claim_token;
        if (
            is_string($existing)
            && preg_match('/^[A-Za-z0-9]{48}$/', $existing)
            && is_string($this->claim_token_hash)
            && hash_equals($this->claim_token_hash, hash('sha256', $existing))
        ) {
            return $existing;
        }

        $token = \Illuminate\Support\Str::random(48);
        $this->forceFill([
            'claim_token' => $token,
            'claim_token_hash' => hash('sha256', $token),
        ])->save();

        return $token;
    }

    public function markAccountClaimed(): void
    {
        $this->forceFill([
            'account_claimed' => true,
            'claim_token' => null,
            'claim_token_hash' => null,
        ])->save();
    }

    /**
     * South African ID numbers start with the date of birth as YYMMDD.
     * A year that would fall in the future is read as the previous century.
     */
    public static function birthDateFromId(?string $idNumber): ?\Carbon\Carbon
    {
        $digits = preg_replace('/\D/', '', (string) $idNumber) ?? '';
        if (strlen($digits) < 6) {
            return null;
        }

        $year = 2000 + (int) substr($digits, 0, 2);
        $month = (int) substr($digits, 2, 2);
        $day = (int) substr($digits, 4, 2);
        if (! checkdate($month, $day, $year)) {
            return null;
        }

        $date = \Carbon\Carbon::create($year, $month, $day)->startOfDay();
        if ($date->isFuture()) {
            $year -= 100;
            if (! checkdate($month, $day, $year)) {
                return null;
            }
            $date = \Carbon\Carbon::create($year, $month, $day)->startOfDay();
        }

        return $date->isFuture() ? null : $date;
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(
            substr((string) $this->first_name, 0, 1)
            .substr((string) $this->last_name, 0, 1)
        );
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->profile_picture) {
            return null;
        }

        return \App\Helpers\StaffFolderHelper::url($this->profile_picture);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /**
     * South African ID on the staff file, or the one saved on the linked login.
     */
    public function identityNumber(): string
    {
        $own = trim((string) $this->ID_number);
        if ($own !== '') {
            return $own;
        }

        return trim((string) ($this->user?->id_number ?? ''));
    }

    /**
     * Employees grouped by reporting depth, CEO / roots first.
     *
     * @return \Illuminate\Support\Collection<int, \Illuminate\Support\Collection<int, self>>
     */
    public static function organogramLevels()
    {
        $employees = static::query()
            ->orderBy('sort_order')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $levels = collect();
        $current = $employees->filter(fn (self $employee) => $employee->manager_id === null)->values();
        $seen = [];

        while ($current->isNotEmpty()) {
            $levels->push($current);
            foreach ($current as $employee) {
                $seen[(int) $employee->id] = true;
            }

            $parentIds = $current->pluck('id')->map(fn ($id) => (int) $id)->all();
            $current = $employees
                ->filter(function (self $employee) use ($parentIds, $seen) {
                    $id = (int) $employee->id;
                    if (isset($seen[$id]) || $employee->manager_id === null) {
                        return false;
                    }

                    return in_array((int) $employee->manager_id, $parentIds, true);
                })
                ->sortBy([
                    ['sort_order', 'asc'],
                    ['first_name', 'asc'],
                    ['last_name', 'asc'],
                ])
                ->values();
        }

        return $levels;
    }

    /**
     * True if $candidateManagerId is this employee or any descendant (would create a cycle).
     */
    public function wouldCreateCycle(?int $candidateManagerId): bool
    {
        if ($candidateManagerId === null) {
            return false;
        }

        if ((int) $candidateManagerId === (int) $this->id) {
            return true;
        }

        $descendantIds = $this->descendantIds();

        return in_array((int) $candidateManagerId, $descendantIds, true);
    }

    /**
     * @return list<int>
     */
    public function descendantIds(): array
    {
        $ids = [];
        $queue = $this->reports()->pluck('id')->all();

        while (! empty($queue)) {
            $id = (int) array_shift($queue);
            if (in_array($id, $ids, true)) {
                continue;
            }
            $ids[] = $id;
            $childIds = self::query()->where('manager_id', $id)->pluck('id')->all();
            foreach ($childIds as $childId) {
                $queue[] = (int) $childId;
            }
        }

        return $ids;
    }
}
