<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class HrAuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'employee_id', 'auditable_type', 'auditable_id', 'event', 'description',
        'actor_type', 'actor_user_id', 'actor_name', 'ip', 'user_agent', 'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Write one trail entry. $actor: a User, 'employee', or 'system'.
     */
    public static function record(Model $subject, int $employeeId, string $event, string $description, $actor = null, array $meta = []): self
    {
        $request = app()->runningInConsole() ? null : request();
        $actorType = 'system';
        $actorUserId = null;
        $actorName = 'System';

        if ($actor instanceof User) {
            $actorType = 'user';
            $actorUserId = $actor->id;
            $actorName = $actor->name ?? $actor->email;
        } elseif ($actor === 'employee') {
            $actorType = 'employee';
            $actorName = optional(Employee::find($employeeId))->full_name ?: 'Employee';
        }

        return static::create([
            'employee_id' => $employeeId,
            'auditable_type' => $subject->getMorphClass(),
            'auditable_id' => $subject->getKey(),
            'event' => $event,
            'description' => mb_substr($description, 0, 500),
            'actor_type' => $actorType,
            'actor_user_id' => $actorUserId,
            'actor_name' => $actorName,
            'ip' => $request?->ip(),
            'user_agent' => $request ? mb_substr((string) $request->userAgent(), 0, 500) : null,
            'meta' => $meta ?: null,
        ]);
    }
}
