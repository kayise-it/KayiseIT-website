<?php

namespace App\Models;

use App\Support\LabourLaw;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class EmployeeContract extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SENT = 'sent';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_NOT_INTERESTED = 'not_interested';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'employee_id', 'job_title_id', 'reference', 'job_title_name', 'contract_type',
        'fixed_term_reason', 'registered_learnership', 'pay_basis',
        'effective_date', 'end_date', 'probation_months', 'monthly_salary', 'hours_per_week',
        'work_hours', 'work_location', 'reports_to', 'annual_leave_days', 'custom_clauses', 'law_snapshot',
        'status', 'body_html', 'content_hash', 'token_hash', 'approved_by', 'approved_by_name',
        'approved_at', 'sent_to', 'sent_at', 'expires_at', 'reminded_at', 'viewed_at',
        'responded_at', 'signed_name', 'signed_ip', 'signed_user_agent', 'signature_path', 'decline_reason',
        'archived_at', 'archive_reason', 'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'end_date' => 'date',
        'custom_clauses' => 'array',
        'registered_learnership' => 'boolean',
        'law_snapshot' => 'array',
        'monthly_salary' => 'decimal:2',
        'hours_per_week' => 'decimal:2',
        'approved_at' => 'datetime',
        'sent_at' => 'datetime',
        'expires_at' => 'datetime',
        'reminded_at' => 'datetime',
        'viewed_at' => 'datetime',
        'responded_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    protected $hidden = ['token_hash'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function jobTitle(): BelongsTo
    {
        return $this->belongsTo(JobTitle::class);
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(HrAuditLog::class, 'auditable')->orderBy('created_at')->orderBy('id');
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function archiveUntil(): ?\Illuminate\Support\Carbon
    {
        return $this->archived_at?->copy()->addYears((int) config('contracts.archive_years', 5));
    }

    /**
     * Approved by the Company and accepted by the employee.
     */
    public function isFullySigned(): bool
    {
        return $this->status === self::STATUS_ACCEPTED && $this->approved_at && $this->responded_at;
    }

    /**
     * @return array<string, mixed>
     */
    public function lawProfile(bool $fresh = false): array
    {
        return LabourLaw::profile($this, $fresh);
    }

    public function missingForApproval(): array
    {
        return LabourLaw::blockers($this);
    }

    public function isAwaitingResponse(): bool
    {
        return $this->status === self::STATUS_SENT && $this->expires_at && $this->expires_at->isFuture();
    }

    public function typeLabel(): string
    {
        return config('contracts.types.'.$this->contract_type, ucfirst(str_replace('_', ' ', $this->contract_type)));
    }

    public function statusLabel(): string
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SENT => 'Awaiting acceptance',
            self::STATUS_ACCEPTED => 'Accepted',
            self::STATUS_DECLINED => 'Declined',
            self::STATUS_NOT_INTERESTED => 'Lapsed – not interested',
            self::STATUS_CANCELLED => 'Cancelled',
        ][$this->status] ?? ucfirst($this->status);
    }

    public function statusClasses(): string
    {
        return [
            self::STATUS_DRAFT => 'bg-gray-100 text-gray-800',
            self::STATUS_SENT => 'bg-amber-100 text-amber-800',
            self::STATUS_ACCEPTED => 'bg-green-100 text-green-800',
            self::STATUS_DECLINED => 'bg-red-100 text-red-800',
            self::STATUS_NOT_INTERESTED => 'bg-red-100 text-red-800',
            self::STATUS_CANCELLED => 'bg-gray-200 text-gray-700',
        ][$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public static function nextReference(): string
    {
        $prefix = 'KIT-EC-'.now()->format('Y').'-';
        $last = static::where('reference', 'like', $prefix.'%')->orderByDesc('id')->value('reference');
        $n = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
