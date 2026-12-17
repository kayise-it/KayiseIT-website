<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * One row of terms shared by every staff contract: pay day, hours, place of work, leave.
 * Salary, title, dates and reporting line stay on each contract.
 */
class ContractDefault extends Model
{
    protected $fillable = [
        'pay_day',
        'hours_per_week',
        'work_hours',
        'work_location',
        'annual_leave_days',
        'probation_months',
    ];

    protected $casts = [
        'pay_day' => 'integer',
        'hours_per_week' => 'decimal:1',
        'annual_leave_days' => 'integer',
        'probation_months' => 'integer',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function attributes(): array
    {
        $places = \App\Support\CompanyProfile::addresses();
        $workLocation = $places[0] ?? null;
        if ($workLocation === null || $workLocation === '') {
            $city = config('contracts.company.city') ?: config('company.city') ?: 'Nelspruit';
            $workLocation = "the Company's offices in {$city}";
        }

        return [
            'pay_day' => 25,
            'hours_per_week' => 40,
            'work_hours' => 'Monday to Friday, 08:00 to 17:00, with an unpaid meal interval of one hour',
            'work_location' => $workLocation,
            'annual_leave_days' => 15,
            'probation_months' => 3,
        ];
    }

    public static function current(): self
    {
        if (! Schema::hasTable((new static)->getTable())) {
            return new static(static::attributes());
        }

        $row = static::query()->first();
        if ($row === null) {
            $row = static::query()->create(static::attributes());
        }

        return $row;
    }

    public static function ordinal(int $day): string
    {
        $suffix = 'th';
        if (! in_array($day % 100, [11, 12, 13], true)) {
            $suffix = [1 => 'st', 2 => 'nd', 3 => 'rd'][$day % 10] ?? 'th';
        }

        return $day.$suffix;
    }

    /**
     * Short label, for example "the 25th day of each month".
     */
    public function payDayLabel(): string
    {
        if ((int) $this->pay_day === 0) {
            return 'the last working day of each month';
        }

        return 'the '.self::ordinal((int) $this->pay_day).' day of each month';
    }

    /**
     * Clause wording for a monthly salary. Keeps the original 25th sentence when pay day is 25.
     */
    public function paymentTiming(): string
    {
        if ((int) $this->pay_day === 0) {
            return 'on the last working day of each month';
        }

        return 'on or before '.$this->payDayLabel().' or, if that day is not a working day, on the preceding working day';
    }
}
