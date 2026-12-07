<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ZeffySyncPayments extends Command
{
    protected $signature = 'zeffy:sync {--full : Retained for compatibility; payments are no longer synced}';

    protected $description = 'Retired youth-camp payment sync (no payments or emails are processed).';

    public function handle(): int
    {
        $this->info('Youth-camp registration is closed; Zeffy payments are ignored.');

        return self::SUCCESS;
    }
}
