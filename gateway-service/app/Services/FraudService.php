<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;

class FraudService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('FRAUD_SERVICE_URL', 'http://fraud-service:5000');
    }

    public function analyze($amount, $hour)
    {
        if (Cache::get('chaos.fraud-service.down')) {
            throw new ConnectionException("Simulated Chaos: Fraud Service is down");
        }

        try {
            $response = Http::timeout(5)->post("{$this->baseUrl}/analyze", [
                'amount' => $amount,
                'hour' => $hour,
            ]);

            if ($response->failed()) {
                throw new \Exception("Fraud Service unavailable");
            }

            return $response->json();
        } catch (ConnectionException $e) {
            throw new \Exception("Fraud Service down"); // Will be caught in controller
        }
    }

    public function healthCheck()
    {
        if (Cache::get('chaos.fraud-service.down')) {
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
