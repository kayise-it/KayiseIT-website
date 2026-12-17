<?php

namespace Tests\Unit;

use App\Models\ContractDefault;
use Tests\TestCase;

class ContractDefaultTest extends TestCase
{
    public function test_pay_day_keeps_the_25th_sentence_and_names_other_days(): void
    {
        $day = new ContractDefault(['pay_day' => 25]);

        $this->assertSame('the 25th day of each month', $day->payDayLabel());
        $this->assertSame(
            'on or before the 25th day of each month or, if that day is not a working day, on the preceding working day',
            $day->paymentTiming()
        );
        $this->assertSame('on the last working day of each month', (new ContractDefault(['pay_day' => 0]))->paymentTiming());
        $this->assertSame('1st', ContractDefault::ordinal(1));
        $this->assertSame('2nd', ContractDefault::ordinal(2));
        $this->assertSame('3rd', ContractDefault::ordinal(3));
        $this->assertSame('11th', ContractDefault::ordinal(11));
        $this->assertSame('13th', ContractDefault::ordinal(13));
        $this->assertSame('21st', ContractDefault::ordinal(21));
    }
}
