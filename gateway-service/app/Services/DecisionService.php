<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class DecisionService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('DECISION_SERVICE_URL', 'http://decision-service:6000');
    }

    public function makeDecision($ticket)
    {
        if (Cache::get('chaos.decision-service.down')) {
            throw new \Exception("Simulated Chaos: Decision Service is down");
        }

        $response = Http::timeout(5)->post("{$this->baseUrl}/decide", $ticket);

        if ($response->failed()) {
            throw new \Exception("Decision Service failed");
        }

        return $response->json();
    }

    public function healthCheck()
    {
        if (Cache::get('chaos.decision-service.down')) {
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
