<?php

namespace App\Console\Commands;

use App\Jobs\SyncSalesJob;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:sync-sales')]
#[Description('Sync sales')]
class SyncSales extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        SyncSalesJob::dispatch();

        $this->info('Sales sync job dispatched');
    }
}
