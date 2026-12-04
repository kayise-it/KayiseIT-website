<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class EmployeeLeave extends Model
{
    protected $fillable = [
        'employee_id', 'leave_type', 'start_date', 'end_date', 'days', 'reason', 'document_path',
        'status', 'clearance_reference', 'decided_by', 'decided_by_name', 'decided_at',
        'decision_note', 'recorded_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'days' => 'decimal:1',
        'decided_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(HrAuditLog::class, 'auditable')->orderBy('created_at')->orderBy('id');
    }

    public function typeLabel(): string
    {
        return config('contracts.leave_types.'.$this->leave_type.'.label', ucfirst(str_replace('_', ' ', $this->leave_type)));
    }

    public function statusClasses(): string
    {
        return [
            'pending' => 'bg-amber-100 text-amber-800',
            'approved' => 'bg-green-100 text-green-800',
            'declined' => 'bg-red-100 text-red-800',
            'cancelled' => 'bg-gray-200 text-gray-700',
        ][$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public static function nextClearanceReference(): string
    {
        $prefix = 'KIT-LV-'.now()->format('Y').'-';
        $last = static::where('clearance_reference', 'like', $prefix.'%')->orderByDesc('clearance_reference')->value('clearance_reference');
        $n = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
