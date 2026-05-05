<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

class ErrorLogService
{
    /**
     * Log order operation error
     */
    public static function logOrderError(int $orderId, string $operation, Exception $exception): void
    {
        Log::error("Order operation failed", [
            'order_id' => $orderId,
            'operation' => $operation,
            'error' => $exception->getMessage(),
            'code' => $exception->getCode(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'timestamp' => now()
        ]);
    }

    /**
     * Log payment processing error
     */
    public static function logPaymentError(int $orderId, string $method, Exception $exception): void
    {
        Log::error("Payment processing failed", [
            'order_id' => $orderId,
            'payment_method' => $method,
            'error' => $exception->getMessage(),
            'code' => $exception->getCode(),
            'timestamp' => now()
        ]);
    }

    /**
     * Log inventory/availability error
     */
    public static function logAvailabilityError(int $itemId, string $itemName, string $reason): void
    {
        Log::warning("Item availability issue", [
            'menu_item_id' => $itemId,
            'item_name' => $itemName,
            'reason' => $reason,
            'timestamp' => now()
        ]);
    }

    /**
     * Log status update error
     */
    public static function logStatusUpdateError(int $orderId, string $oldStatus, string $newStatus, Exception $exception): void
    {
        Log::error("Order status update failed", [
            'order_id' => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'error' => $exception->getMessage(),
            'timestamp' => now()
        ]);
    }

    /**
     * Log table allocation error
     */
    public static function logTableError(int $tableId, string $reason): void
    {
        Log::warning("Table allocation issue", [
            'table_id' => $tableId,
            'reason' => $reason,
            'timestamp' => now()
        ]);
    }

    /**
     * Log business metric
     */
    public static function logMetric(string $metricName, array $data): void
    {
        Log::info("Business metric recorded", array_merge([
            'metric' => $metricName,
            'timestamp' => now()
        ], $data));
    }

    /**
     * Log performance metric
     */
    public static function logPerformance(string $operation, float $durationSeconds, bool $success = true): void
    {
        $level = $success ? 'info' : 'warning';
        
        Log::{$level}("Operation performance", [
            'operation' => $operation,
            'duration_seconds' => round($durationSeconds, 4),
            'success' => $success,
            'timestamp' => now()
        ]);
    }

    /**
     * Log kitchen display system event
     */
    public static function logKitchenEvent(string $eventType, array $data): void
    {
        Log::info("Kitchen display event", array_merge([
            'event_type' => $eventType,
            'timestamp' => now()
        ], $data));
    }
}
