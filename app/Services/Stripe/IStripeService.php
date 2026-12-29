<?php

namespace App\Services\Stripe;

use App\Models\Order\Order;
use App\Services\IBaseService;
use Illuminate\Http\JsonResponse;

interface IStripeService extends IBaseService
{
    /**
     * Create a Stripe Checkout session and return the session URL.
     *
     * @param Order $order The order for which the session is created.
     * @return string The URL of the Stripe Checkout session.
     */
    public function createStripeSession(Order $order): string;

    /**
     * Process incoming Stripe webhook event.
     *
     * @param string $payload Raw payload from the Stripe webhook.
     * @param string $sigHeader Stripe signature header.
     * @param string $endpointSecret The endpoint secret used to validate the signature.
     * @return JsonResponse Response indicating success or error.
     */
    public function processWebhook(string $payload, string $sigHeader, string $endpointSecret): JsonResponse;
}
