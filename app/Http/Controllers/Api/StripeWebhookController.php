<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Stripe\StripeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class StripeWebhookController
 *
 * Handles incoming webhook events from Stripe. This controller is responsible
 * for validating and processing Stripe events such as payment success, failure,
 * and refunds. Webhooks provide a way for Stripe to communicate asynchronously
 * with the application when certain events occur.
 */
class StripeWebhookController extends Controller
{
    /**
     * Constructor to inject dependencies.
     *
     * @param StripeService $stripeService
     */
    public function __construct(protected StripeService $stripeService) {}

    /**
     * Handle incoming Stripe webhook events.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function handle(Request $request): JsonResponse
    {
        // Todo Request custom object
        // Todo Check, implement, refactor and test this
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

        if (empty($payload) || empty($sigHeader) || empty($endpointSecret)) {
            Log::error('Invalid Stripe webhook request', [
                'payload' => $payload,
                'signature_header' => $sigHeader,
                'endpoint_secret' => $endpointSecret ? 'configured' : 'missing',
            ]);

            return response()->json(['error' => 'Invalid webhook configuration or request'], 400);
        }

        return $this->stripeService->processWebhook($payload, $sigHeader, $endpointSecret);
    }
}
