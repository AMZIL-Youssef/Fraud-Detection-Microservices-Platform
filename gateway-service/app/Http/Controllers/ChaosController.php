<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChaosController extends Controller
{
    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'service' => 'required|string|in:fraud-service,decision-service,logging-service,notification-service',
        ]);

        $key = "chaos.{$validated['service']}.down";
        $current = Cache::get($key, false);
        
        if ($current) {
            Cache::forget($key);
            $status = 'UP';
        } else {
            Cache::put($key, true, now()->addMinutes(10));
            $status = 'DOWN';
        }

        return response()->json([
            'service' => $validated['service'],
            'status' => $status
        ]);
    }

    public function status()
    {
        return response()->json([
            'fraud-service' => Cache::get('chaos.fraud-service.down') ? 'DOWN' : 'UP',
            'decision-service' => Cache::get('chaos.decision-service.down') ? 'DOWN' : 'UP',
            'logging-service' => Cache::get('chaos.logging-service.down') ? 'DOWN' : 'UP',
            'notification-service' => Cache::get('chaos.notification-service.down') ? 'DOWN' : 'UP',
        ]);
    }
}
