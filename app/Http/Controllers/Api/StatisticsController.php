<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderStatisticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function __construct(protected OrderStatisticsService $statisticsService) {}

    /**
     * Get comprehensive dashboard statistics
     */
    public function dashboard(): JsonResponse
    {
        return response()->json([
            'kitchen_stats' => $this->statisticsService->getKitchenStats(),
            'performance' => $this->statisticsService->getPerformanceMetrics(),
            'customer_insights' => $this->statisticsService->getCustomerInsights(),
        ]);
    }

    /**
     * Get hourly statistics
     */
    public function hourly(Request $request): JsonResponse
    {
        $hoursBack = $request->query('hours', 24);
        
        return response()->json([
            'data' => $this->statisticsService->getHourlyStats($hoursBack)
        ]);
    }

    /**
     * Get daily revenue trend
     */
    public function revenue(Request $request): JsonResponse
    {
        $daysBack = $request->query('days', 7);
        
        return response()->json([
            'data' => $this->statisticsService->getDailyRevenueTrend($daysBack)
        ]);
    }

    /**
     * Get order type breakdown
     */
    public function orderTypes(): JsonResponse
    {
        return response()->json([
            'data' => $this->statisticsService->getOrderTypeBreakdown()
        ]);
    }

    /**
     * Get payment method breakdown
     */
    public function paymentMethods(): JsonResponse
    {
        return response()->json([
            'data' => $this->statisticsService->getPaymentMethodBreakdown()
        ]);
    }

    /**
     * Get best selling items
     */
    public function bestSellers(Request $request): JsonResponse
    {
        $limit = $request->query('limit', 10);
        
        return response()->json([
            'data' => $this->statisticsService->getBestSellingItems($limit)
        ]);
    }

    /**
     * Get performance metrics
     */
    public function performance(): JsonResponse
    {
        return response()->json([
            'data' => $this->statisticsService->getPerformanceMetrics()
        ]);
    }

    /**
     * Get kitchen real-time stats
     */
    public function kitchenStats(): JsonResponse
    {
        return response()->json([
            'data' => $this->statisticsService->getKitchenStats()
        ]);
    }
}
