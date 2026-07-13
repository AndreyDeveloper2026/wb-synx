<?php

namespace App\Console\Commands;

use App\Jobs\SyncIncomesJob;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:sync-incomes')]
#[Description('Sync incomes')]
class SyncIncomes extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        SyncIncomesJob::dispatch();

        $this->info('Incomes sync job dispatched');
    }
}
