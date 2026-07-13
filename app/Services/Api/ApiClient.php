<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Http;

class ApiClient
{
    private string $url;

    private string $key;


    public function __construct()
    {
        $this->url = config('services.api.url');
        $this->key = config('services.api.key');
    }


    public function get(
        string $endpoint,
        array $params = []
    ): array {

        $params['key'] = $this->key;


        $response = Http::timeout(30)
            ->retry(
                5,
                5000,
                function ($exception, $request) {
                    return $exception instanceof \Illuminate\Http\Client\RequestException
                        && $exception->response->status() === 429;
                }
            )
            ->get(
                $this->url . $endpoint,
                $params
            );

        return $response->json();

    }

}
