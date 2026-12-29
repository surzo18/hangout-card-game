<?php

namespace App\Services\Email;

use App\Mail\AdminNewOrder\AdminNewOrderMail;
use App\Mail\OrderCompleted\OrderCompletedMail;
use App\Mail\OrderProcessing\OrderProcessingMail;
use App\Mail\OrderShipped\OrderShippedMail;
use App\Mail\OrderCreated\OrderCreatedMail;
use App\Models\Order\Order;
use App\Services\BaseService;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Class EmailService
 *
 * Handles sending order-related emails to customers and admins.
 *
 * @package App\Services\Email
 */
class EmailService extends BaseService implements IEmailService
{
    /**
     * Send email when an order is created (e.g., order received).
     *
     * Sends a confirmation email to the customer and a notification to the admin.
     *
     * @param Order $order The created order.
     * @return bool True on success, false on failure.
     */
    public function sendOrderCreated(Order $order): bool
    {
        try {
            Mail::to($order->email)->send(new OrderCreatedMail($order));
            Mail::to('store@example.com')->send(new AdminNewOrderMail($order));

            return true;
        } catch (Exception $e) {
            Log::error('Failed to send OrderCreated emails', [
                'order_id' => $order->id ?? null,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send email when an order is marked as "processing".
     *
     * @param Order $order The processing order.
     * @return bool True on success, false on failure.
     */
    public function sendOrderProcessing(Order $order): bool
    {
        try {
            Mail::to($order->email)->send(new OrderProcessingMail($order));
            return true;
        } catch (Exception $e) {
            Log::error('Failed to send OrderProcessing email', [
                'order_id' => $order->id ?? null,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send email when an order has been shipped.
     *
     * @param Order $order The shipped order.
     * @return bool True on success, false on failure.
     */
    public function sendOrderShipped(Order $order): bool
    {
        try {
            Mail::to($order->email)->send(new OrderShippedMail($order));
            return true;
        } catch (Exception $e) {
            Log::error('Failed to send OrderShipped email', [
                'order_id' => $order->id ?? null,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send email when an order is completed.
     *
     * @param Order $order The completed order.
     * @return bool True on success, false on failure.
     */
    public function sendOrderCompleted(Order $order): bool
    {
        try {
            Mail::to($order->email)->send(new OrderCompletedMail($order));
            return true;
        } catch (Exception $e) {
            Log::error('Failed to send OrderCompleted email', [
                'order_id' => $order->id ?? null,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
