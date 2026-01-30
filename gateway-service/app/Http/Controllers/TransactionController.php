<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FraudService;
use App\Services\DecisionService;
use App\Services\LoggingService;
use App\Services\NotificationService;

class TransactionController extends Controller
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

    public function process(Request $request)
    {
        // 1. Validate Input
        $validated = $request->validate([
            'amount' => 'required|numeric|gt:0',
            'hour' => 'required|integer|min:0|max:23',
            'merchant' => 'required|string',
        ]);

        try {
            // 2. Call Fraud Service
            $fraudResult = $this->fraudService->analyze($validated['amount'], $validated['hour']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Fraud Service Unavailable'], 503);
        }

        try {
            // 3. Call Decision Service
            $decisionData = array_merge($validated, [
                'risk_score' => $fraudResult['risk_score'],
                'fraud_detected' => $fraudResult['fraud_detected']
            ]);
            
            $decisionResult = $this->decisionService->makeDecision($decisionData);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Decision Service Error'], 500);
        }

        // 4. Log Transaction (Async logic in Service)
        $logData = array_merge($validated, [
            'risk_score' => $fraudResult['risk_score'],
            'decision' => $decisionResult['decision']
        ]);
        $this->loggingService->logTransaction($logData);

        // 5. Send Notification
        $this->notificationService->notify($decisionResult['decision'], $validated['merchant']);

        // 6. Return Final Response
        return response()->json([
            'transaction_id' => uniqid(),
            'decision' => $decisionResult['decision'],
            'reason' => $decisionResult['reason'],
            'risk_score' => $fraudResult['risk_score']
        ]);
    }
}