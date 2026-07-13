<?php

namespace App\Console\Commands;

use App\Jobs\SyncStocksJob;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:sync-stocks')]
#[Description('Sync stocks')]
class SyncStocks extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        SyncStocksJob::dispatch();

        $this->info('Stocks sync job dispatched');
    }
}
