<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FraudService;
use App\Services\DecisionService;
use App\Services\LoggingService;
use App\Services\NotificationService;

class HealthController extends Controller
{
    protected $fraudService;
    protected $decisionService;
    protected $loggingService;
    protected $notificationService;

    public function __construct(
        FraudService $fraudService,
        DecisionService $decisionService,
        LoggingService $loggingService,
        NotificationService $notificationService
    ) {
        $this->fraudService = $fraudService;
        $this->decisionService = $decisionService;
        $this->loggingService = $loggingService;
        $this->notificationService = $notificationService;
    }

    public function check()
    {
        // 1. Check all services with graceful error handling
        $status = [
            'gateway' => 'UP',
            'fraud-service' => $this->fraudService->healthCheck() ? 'UP' : 'DOWN',
            'decision-service' => $this->decisionService->healthCheck() ? 'UP' : 'DOWN',
            'logging-service' => $this->loggingService->healthCheck() ? 'UP' : 'DOWN',
            'notification-service' => $this->notificationService->healthCheck() ? 'UP' : 'DOWN',
        ];

        return response()->json($status);
    }
}
