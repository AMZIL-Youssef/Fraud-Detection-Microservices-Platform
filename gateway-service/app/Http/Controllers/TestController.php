<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FraudService;
use App\Services\DecisionService;
use App\Services\LoggingService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Http;

class TestController extends Controller
{
    // We can reuse the services, but we need raw access sometimes.
    // The service classes I wrote have logic like throwing exceptions.
    // For a raw test tool, it might be better to just use Http client directly here to show raw service behavior.
    // But reusing services is cleaner. Let's use the services but wrap in try-catch to show errors.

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

    public function testFraud(Request $request)
    {
        try {
            // Call the service method (which checks chaos)
            $result = $this->fraudService->analyze($request->amount, $request->hour);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function testDecision(Request $request)
    {
        try {
            $result = $this->decisionService->makeDecision($request->all());
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getLogs()
    {
        try {
            // We need to add a method to LoggingService for getting logs, strictly it just has logTransaction
            // So we use HTTP client directly or add method. Let's use direct HTTP for this "test" controller to verify raw connectivity.
            // But wait, Chaos logic is in the service class.
            // If we want Chaos to apply to "getLogs" we should add it there.
            // For now, let's just use raw HTTP for the list, unrelated to the transaction flow.
            $url = env('LOGGING_SERVICE_URL', 'http://logging-service:7000');
            $response = Http::get("$url/logs");
            return $response->json();
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function testNotification(Request $request)
    {
        try {
            // Reusing service logic
            $this->notificationService->notify($request->decision, $request->merchant);
            return response()->json(['status' => 'Notification Sent (Check Container Logs)']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
