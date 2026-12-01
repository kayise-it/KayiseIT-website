<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportMictBeneficiaries extends Command
{
    protected $signature = 'mict:import {file?} {--program=}';

    protected $description = 'Deprecated — MICT/learner SoT moved to LMIS';

    public function handle(): int
    {
        $this->error('Local MICT import was removed. Create learners in LMIS.');

        return self::FAILURE;
    }
}
