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
}
