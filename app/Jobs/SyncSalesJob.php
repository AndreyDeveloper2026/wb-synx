<?php

namespace App\Jobs;

use App\Models\Sale;
use App\Services\Api\ApiClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncSalesJob implements ShouldQueue
{
    use Queueable;


    public int $tries = 5;

    public int $backoff = 60;


    public function __construct(
        public int $page = 1
    ) {}


    public function handle(
        ApiClient $client
    ): void
    {

        $response = $client->get(
            '/api/stocks',
            [
                'dateFrom'=>now()->format('Y-m-d'),
                'dateTo'=>now()->format('Y-m-d'),
                'page'=>$this->page,
                'limit'=>100
            ]
        );


        foreach($response['data'] ?? [] as $item){

            Sale::updateOrCreate(
                [
                    'g_number'=>$item['g_number']
                ],
                $item
            );

        }


        echo "Page {$this->page} completed\n";


        $lastPage =
            $response['meta']['last_page'] ?? 1;


        if($this->page < $lastPage){

            self::dispatch(
                $this->page + 1
            )->delay(
                now()->addSeconds(2)
            );

        }

    }
}
