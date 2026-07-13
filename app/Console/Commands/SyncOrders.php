<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Jobs\SyncOrdersJob;

#[Signature('app:sync-orders')]
#[Description('Sync orders')]
class SyncOrders extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        SyncOrdersJob::dispatch();

        $this->info('Orders sync job dispatched');
    }
}
