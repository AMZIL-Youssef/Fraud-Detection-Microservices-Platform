<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class NotificationService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('NOTIFICATION_SERVICE_URL', 'http://notification-service:9000');
    }

    public function notify($decision, $merchant)
    {
        if (Cache::get('chaos.notification-service.down')) {
            return; // Simulate failure
        }
        
        try {
            Http::timeout(2)->post("{$this->baseUrl}/notify", [
                'decision' => $decision,
                'merchant' => $merchant,
            ]);
        } catch (\Exception $e) {
            // Notification failure shouldn't stop the flow
        }
    }

    public function healthCheck()
    {
        if (Cache::get('chaos.notification-service.down')) {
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
