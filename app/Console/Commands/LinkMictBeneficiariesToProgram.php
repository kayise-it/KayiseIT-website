<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LinkMictBeneficiariesToProgram extends Command
{
    protected $signature = 'mict:link-program {program?}';

    protected $description = 'Deprecated — MICT/learner SoT moved to LMIS';

    public function handle(): int
    {
        $this->error('Local MICT linking was removed. Manage enrolments in LMIS.');

        return self::FAILURE;
    }
}
