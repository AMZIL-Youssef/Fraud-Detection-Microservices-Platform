<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class LoggingService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('LOGGING_SERVICE_URL', 'http://logging-service:7000');
    }

    public function logTransaction($data)
    {
        if (Cache::get('chaos.logging-service.down')) {
            return; // Simulate failure by dropping log
        }

        // Fire and forget or async is better, but here we do sync simple
        try {
            Http::timeout(2)->post("{$this->baseUrl}/log", $data);
        } catch (\Exception $e) {
            // Logging failure shouldn't stop the flow
        }
    }

    public function healthCheck()
    {
        if (Cache::get('chaos.logging-service.down')) {
            return false;
        }

        try {
            $response = Http::timeout(1)->get("{$this->baseUrl}/health");
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }
}
