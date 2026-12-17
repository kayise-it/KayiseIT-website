<?php

namespace App\Models;

use App\Services\Lmis\LmisProgramme;
use App\Services\Lmis\LmisProgrammeCatalog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Person extends Model
{
    use HasFactory;

    public const TYPE_ENQUIRY = 'enquiry';

    public const TYPE_APPLICATION = 'application';

    protected $fillable = [
        'record_type',
        'user_id',
        'legacy_application_id',
        'app_id',
        'name',
        'surname',
        'id_number',
        'email',
        'cellphone',
        'country',
        'province',
        'location_type',
        'location_name',
        'lmis_programme_id',
        'lmis_learner_id',
        'lmis_transferred_at',
        'source',
        'age',
        'address',
        'high_school',
        'year_of_completion',
        'qualification',
        'year_obtained',
        'institution',
        'app_type',
        'field',
        'program_partner',
        'status',
        'cv_path',
        'id_copy_path',
        'qualification_copy_path',
        'proof_of_payment_path',
        'custom_fields',
        'admin_message',
        'responded_at',
        'responded_by',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'lmis_transferred_at' => 'datetime',
        'custom_fields' => 'array',
    ];

    /**
     * Resolve programme from LMIS catalog (not a local FK).
     */
    public function getProgramAttribute(): ?LmisProgramme
    {
        $id = $this->attributes['lmis_programme_id'] ?? null;
        if (! is_string($id) || $id === '') {
            return null;
        }

        return app(LmisProgrammeCatalog::class)->find($id);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function scopeEnquiries($query)
    {
        return $query->where('record_type', self::TYPE_ENQUIRY);
    }

    public function scopeApplications($query)
    {
        return $query->where('record_type', self::TYPE_APPLICATION);
    }

    public function isApplication(): bool
    {
        return $this->record_type === self::TYPE_APPLICATION;
    }

    public function isEnquiry(): bool
    {
        return $this->record_type === self::TYPE_ENQUIRY;
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->name.' '.$this->surname);
    }

    /**
     * Who submitted/created this record (account user, or source fallback).
     */
    public function getCreatorLabelAttribute(): string
    {
        if ($this->user) {
            $name = trim(($this->user->name ?? '').' '.($this->user->surname ?? ''));

            return $name !== '' ? $name : ($this->user->email ?? 'Account #'.$this->user_id);
        }

        return match ($this->source) {
            'public' => 'Public registration',
            'admin' => 'Admin entry',
            'application' => 'Applicant (no account linked)',
            default => $this->source ? ucfirst((string) $this->source) : 'Unknown',
        };
    }

    public function getMaskedIdNumberAttribute(): string
    {
        $id = (string) ($this->id_number ?? '');
        if ($id === '') {
            return '—';
        }

        if (strlen($id) <= 4) {
            return str_repeat('•', strlen($id));
        }

        return str_repeat('•', max(0, strlen($id) - 4)).substr($id, -4);
    }

    public function getMaskedEmailAttribute(): string
    {
        $email = (string) ($this->email ?? '');
        if ($email === '' || ! str_contains($email, '@')) {
            return $email !== '' ? '•••' : '—';
        }

        [$local, $domain] = explode('@', $email, 2);
        $keep = min(2, strlen($local));

        return substr($local, 0, $keep).str_repeat('•', max(1, strlen($local) - $keep)).'@'.$domain;
    }

    public function getMaskedCellphoneAttribute(): string
    {
        $phone = preg_replace('/\s+/', '', (string) ($this->cellphone ?? '')) ?? '';
        if ($phone === '') {
            return '—';
        }

        if (strlen($phone) <= 4) {
            return str_repeat('•', strlen($phone));
        }

        return str_repeat('•', max(0, strlen($phone) - 4)).substr($phone, -4);
    }

    public function getLocationTypeLabelAttribute(): string
    {
        if ($this->location_type === 'township') {
            return 'Township';
        }

        if ($this->location_type === 'town') {
            return 'Town';
        }

        return '—';
    }

    public function getRecordTypeLabelAttribute(): string
    {
        return $this->isApplication() ? 'Application' : 'Enquiry';
    }

    public function getStatusLabelAttribute(): ?string
    {
        return $this->status ? ucfirst($this->status) : null;
    }

    public function hasLmisTransfer(): bool
    {
        return filled($this->lmis_learner_id);
    }

    /**
     * Human label for Accept→LMIS transfer: Not transferred / Queued / Transferred / Failed.
     */
    public function getLmisTransferStatusLabelAttribute(): string
    {
        if ($this->hasLmisTransfer()) {
            return 'Transferred';
        }

        if (! $this->isApplication() || $this->status !== 'accepted') {
            return 'Not transferred';
        }

        $row = LmisSyncOutbox::query()
            ->where('entity_type', LmisSyncOutbox::ENTITY_LEARNER)
            ->where('entity_id', $this->id)
            ->orderByDesc('id')
            ->first();

        if (! $row) {
            return 'Not transferred';
        }

        return match ($row->status) {
            LmisSyncOutbox::STATUS_SYNCED => 'Transferred',
            LmisSyncOutbox::STATUS_FAILED => 'Failed',
            default => 'Queued',
        };
    }
}
