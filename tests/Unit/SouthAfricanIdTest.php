<?php

namespace Tests\Unit;

use App\Models\Employee;
use PHPUnit\Framework\TestCase;

class SouthAfricanIdTest extends TestCase
{
    public function test_first_six_digits_are_year_month_day(): void
    {
        $date = Employee::birthDateFromId('9001015800083');

        $this->assertNotNull($date);
        $this->assertSame('1990-01-01', $date->toDateString());
    }

    public function test_a_recent_birth_year_stays_in_this_century(): void
    {
        $date = Employee::birthDateFromId('0506155800083');

        $this->assertSame('2005-06-15', $date->toDateString());
    }

    public function test_an_incomplete_or_impossible_date_is_ignored(): void
    {
        $this->assertNull(Employee::birthDateFromId('9001'));
        $this->assertNull(Employee::birthDateFromId('9013325800083'));
    }
}
