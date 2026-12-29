<?php

namespace App\Services\Stripe;

use App\Models\Order\Order;
use App\Models\Payment\Payment;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\OrderHistory\IOrderHistoryRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Services\BaseService;
use App\Services\Email\EmailService;
use App\Services\Payment\PaymentService;
use App\Services\Product\ProductService;
use App\Support\Enums\OrderStatus;
use App\Support\Enums\PaymentStatus;
use Exception;
use Faker\Provider\Base;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Charge;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use Stripe\PaymentIntent;
use Stripe\StripeClient;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeService extends BaseService implements IStripeService
{
    protected StripeClient $stripeClient;
    protected ProductService $productService;
    protected PaymentService $paymentService;
    protected IPaymentRepository $paymentRepository;
    protected EmailService $emailService;
    protected IOrderRepository $orderRepository;
    protected IOrderHistoryRepository $orderHistoryRepository;

    public function __construct(
        PaymentService      $paymentService,
        IOrderRepository    $orderRepository,
        EmailService        $emailService,
        ProductService      $productService,
        IPaymentRepository  $paymentRepository,
        IOrderHistoryRepository  $orderHistoryRepository
    ) {
        $this->stripeClient = new StripeClient(env('STRIPE_SECRET_KEY'));
        $this->paymentService = $paymentService;
        $this->emailService = $emailService;
        $this->productService = $productService;
        $this->orderRepository = $orderRepository;
        $this->paymentRepository = $paymentRepository;
        $this->orderHistoryRepository = $orderHistoryRepository;
    }

    /**
     * Process incoming Stripe webhook events.
     *
     * @param string $payload
     * @param string $sigHeader
     * @param string $endpointSecret
     * @return JsonResponse
     */
    public function processWebhook(string $payload, string $sigHeader, string $endpointSecret): JsonResponse
    {
        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);

            switch ($event->type) {
                case 'checkout.session.completed':
                    // Triggered when a Checkout Session is successfully completed.
                    // This indicates that the customer has completed the payment process
                    // and the payment has been confirmed.
                    if ($event->data->object instanceof Session) {
                        $session = $event->data->object;
                        $this->handleCheckoutSessionCompleted($session);
                    }
                    break;

                case 'checkout.session.expired':
                    // Triggered when a Checkout Session expires.
                    // This happens when a customer does not complete the payment
                    // within the session's allowed time frame.
                    if ($event->data->object instanceof Session) {
                        $session = $event->data->object;
                        $this->handleCheckoutSessionExpired($session);
                    }
                    break;

                /* FOR NOW NOT NEEDED
                case 'payment_intent.succeeded':
                    // Triggered when a PaymentIntent transitions to the "succeeded" status.
                    // This means the payment was successfully processed, and funds were collected.
                    if ($event->data->object instanceof PaymentIntent) {
                        $paymentIntent = $event->data->object;
                        $this->processPaymentIntent($paymentIntent, PaymentStatus::PAYMENT_COMPLETED, null);
                    }
                    break;
                case 'payment_intent.payment_failed':
                case 'payment_intent.canceled':
                    // Triggered when a PaymentIntent transitions to the "requires_payment_method" status
                    // after a payment attempt fails. This means the payment could not be processed,
                    // and a new payment method is required.
                    if ($event->data->object instanceof PaymentIntent) {
                        $paymentIntent = $event->data->object;
                        $this->processPaymentIntent($paymentIntent, PaymentStatus::PAYMENT_FAILED, OrderStatus::FAILED);
                    }
                    break;

                case 'charge.refunded':
                    // Triggered when a charge is refunded, either partially or fully.
                    // This indicates that a refund was issued to the customer for the associated payment.
                    if ($event->data->object instanceof Charge) {
                        $charge = $event->data->object;
                        $this->handleChargeRefunded($charge);
                    }
                    break;
                */

                default:
                    // Catches any unhandled event types. Useful for logging events
                    // that may require further implementation in the future.
                    Log::warning('Unhandled Stripe event type', ['type' => $event->type]);
                    break;
            }

            return response()->json(['success' => true]);
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            Log::error('Error processing Stripe webhook', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid payload or signature'], 400);
        } catch (Exception $e) {
            Log::error('Unexpected error processing Stripe webhook', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Unexpected error'], 500);
        }
    }

    /**
     * Handle a completed checkout session.
     *
     * Processes a completed checkout session, verifies the associated order,
     * updates the payment status, and sends a confirmation email to the customer.
     *
     * @param Session $session The Stripe session object containing checkout details.
     * @return void
     */
    protected function handleCheckoutSessionCompleted(Session $session): void
    {
        try {
            $orderId = $this->validateSessionMetadata($session);
            $order = $this->orderRepository->findById($orderId);
            $paymentIntent = $this->stripeClient->paymentIntents->retrieve($session->payment_intent);

            $this->createOrUpdatePayment($order, $paymentIntent, PaymentStatus::COMPLETED);
            $this->orderRepository->updateOrderStatus($order, OrderStatus::PENDING);
            $this->orderHistoryRepository->createHistory(
                orderId: $order->id,
                status: OrderStatus::PENDING,
                note: 'Status updated via payment result',
                userId: Auth::id() // null if guest
            );

            if (!$this->emailService->sendOrderReceived($order->load('payments'))) {
                Log::error('Failed to send order confirmation email', ['order_id' => $order->id]);
            }
        } catch (Exception $e) {
            Log::error('Error processing checkout.session.completed', [
                'error_message' => $e->getMessage(),
                'session_id' => $session->id,
            ]);
        }
    }

    /**
     * Validate session metadata and extract the order ID.
     *
     * @param Session $session The Stripe session object.
     * @return string The decrypted order ID.
     * @throws Exception If the metadata is invalid or missing order_id.
     */
    private function validateSessionMetadata(Session $session): string
    {
        $metadata = $session->metadata;

        if (empty($metadata->order_id)) {
            Log::error('Checkout session metadata is missing order_id', ['session_id' => $session->id]);

            if (!empty($session->payment_intent)) {
                $this->cancelUnconfirmedPaymentIntent($session->payment_intent, 'Missing order_id in metadata');
            }

            throw new Exception('Invalid session metadata: Missing order_id');
        }

        return $metadata->order_id;
    }

    /**
     * Cancel a Stripe PaymentIntent if it's not yet confirmed.
     *
     * @param string $paymentIntentId
     * @param string $reason
     * @return void
     */
    protected function cancelUnconfirmedPaymentIntent(string $paymentIntentId, string $reason): void
    {
        try {
            $paymentIntent = $this->stripeClient->paymentIntents->retrieve($paymentIntentId);

            if ($paymentIntent->status === 'requires_payment_method' || $paymentIntent->status === 'requires_confirmation') {
                $this->stripeClient->paymentIntents->cancel($paymentIntentId);
                Log::info('PaymentIntent canceled successfully', [
                    'payment_intent_id' => $paymentIntentId,
                    'reason' => $reason,
                ]);
            } else {
                Log::info('PaymentIntent not eligible for cancellation', [
                    'payment_intent_id' => $paymentIntentId,
                    'status' => $paymentIntent->status,
                ]);
            }
        } catch (Exception $e) {
            Log::error('Failed to cancel PaymentIntent', [
                'payment_intent_id' => $paymentIntentId,
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Create or update a payment record for an order.
     *
     * This method updates an existing payment record or creates a new one
     * based on the provided PaymentIntent details from Stripe.
     *
     * @param Order $order The order associated with the payment.
     * @param PaymentIntent $paymentIntent The PaymentIntent object retrieved from Stripe.
     * @param PaymentStatus $status The status of the payment (e.g., pending, completed, failed).
     *
     * @return void
     * @throws Exception
     */
    protected function createOrUpdatePayment(Order $order, PaymentIntent $paymentIntent, PaymentStatus $status): void
    {
        if (empty($paymentIntent->id) || empty($paymentIntent->amount) || empty($paymentIntent->currency)) {
            Log::error('Invalid PaymentIntent data for creating or updating payment', [
                'payment_intent' => $paymentIntent,
            ]);
            throw new Exception('Invalid PaymentIntent data. Cannot create or update payment.');
        }

        try {
            Payment::updateOrCreate(
                ['order_id' => $order->id, 'stripe_id' => $paymentIntent->id],
                [
                    'amount' => $paymentIntent->amount / 100, //amount is in cents
                    'currency' => strtoupper($paymentIntent->currency),
                    'stripe_status' => $status,
                    'receipt_url' => $paymentIntent->charges->data[0]->receipt_url ?? null,
                ]
            );
        } catch (Exception $e) {
            Log::error('Failed to create or update payment', [
                'order_id' => $order->id,
                'payment_intent' => $paymentIntent->id,
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Handle an expired checkout session.
     *
     * This method processes a checkout session that has expired,
     * updates the order status to CANCELLED, and logs the event.
     *
     * @param Session $session The Stripe session object containing checkout details.
     * @return void
     */
    protected function handleCheckoutSessionExpired(Session $session): void
    {
        try {
            $metadata = $session->metadata;

            if (empty($metadata->order_id)) {
                Log::error('Checkout session metadata is missing order_id', ['session_id' => $session->id]);
                return;
            }

            $orderId = $metadata->order_id;

            $order = $this->orderService->getOrderById($orderId);
            if (!$order) {
                Log::error('Order not found for decrypted order_id', ['order_id' => $orderId]);
                return;
            }

            $this->orderRepository->updateOrderStatus($order, OrderStatus::CANCELLED);
        } catch (Exception $e) {
            Log::error('Error handling expired checkout session', [
                'error_message' => $e->getMessage(),
                'session_id' => $session->id,
            ]);
        }
    }

    /**
     * Handle a refunded charge.
     *
     * This method processes a refunded charge, retrieves the associated order,
     * and updates the order status to REFUNDED.
     *
     * @param Charge $charge The Stripe charge object.
     * @return void
     */
    protected function handleChargeRefunded(Charge $charge): void
    {
        try {
            if (empty($charge->payment_intent)) {
                Log::error('Charge does not contain a payment_intent', ['charge_id' => $charge->id]);
                return;
            }

            $payment = Payment::where('stripe_id', $charge->payment_intent)->first();
            if (!$payment) {
                Log::error('Payment not found for charge', ['charge_id' => $charge->id]);
                return;
            }

            $order = Order::find($payment->order_id);
            if (!$order) {
                Log::error('Order not found for payment', ['payment_id' => $payment->id]);
                return;
            }

            $order->updateStatus(OrderStatus::REFUNDED);
        } catch (Exception $e) {
            Log::error('Error handling refunded charge', [
                'error_message' => $e->getMessage(),
                'charge_id' => $charge->id,
            ]);
        }
    }

    /**
     * Process a PaymentIntent and update associated payment and order.
     *
     * This method retrieves the PaymentIntent details from Stripe, validates the data,
     * and updates or creates a payment record. It also updates the associated order's status
     * if specified. If any issue arises, the PaymentIntent is canceled, and the error is logged.
     *
     * @param PaymentIntent $paymentIntent The Stripe PaymentIntent object.
     * @param PaymentStatus $paymentStatus The new status to assign to the payment (e.g., completed, failed, refunded).
     * @param OrderStatus|null $orderStatus The new status to assign to the order (optional, can be null).
     *
     * @return void
     */
    protected function processPaymentIntent(PaymentIntent $paymentIntent, PaymentStatus $paymentStatus, ?OrderStatus $orderStatus = null): void
    {
        try {
            if (empty($paymentIntent->id) || empty($paymentIntent->amount) || empty($paymentIntent->currency)) {
                Log::error('Invalid PaymentIntent data', ['payment_intent' => $paymentIntent]);
                return;
            }

            $payment = Payment::where('stripe_id', $paymentIntent->id)->first();
            if (!$payment || !$payment->order_id) {
                Log::error('Payment or associated order not found for PaymentIntent', [
                    'stripe_id' => $paymentIntent->id,
                    'payment' => $payment,
                ]);
                return;
            }

            $order = Order::find($payment->order_id);
            if (!$order) {
                Log::error('Order not found for PaymentIntent', [
                    'order_id' => $payment->order_id,
                    'stripe_id' => $paymentIntent->id,
                ]);
                return;
            }

            $this->createOrUpdatePayment($order, $paymentIntent, $paymentStatus);

            if ($orderStatus) {
                $order->updateStatus($orderStatus);
            }
        } catch (Exception $e) {
            Log::error('Error processing PaymentIntent', [
                'stripe_id' => $paymentIntent->id ?? 'unknown',
                'error_message' => $e->getMessage(),
            ]);
        }
    }


    /**
     * Create a Stripe Checkout Session.
     *
     * @param Order $order The order containing products.
     * @return string The Stripe checkout session URL.
     * @throws Exception If Stripe session creation fails.
     */
    public function createStripeSession(Order $order): string
    {
        $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));

        try {
            $lineItems = $order->products->map(function ($product) {
                return [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => $product->name,
                        ],
                        'unit_amount' => $product->price * 100, // Convert to cents
                    ],
                    'quantity' => $product->pivot->quantity,
                ];
            })->toArray();

            if ($order->shipping->price > 0) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => __('shipping.label'),
                        ],
                        'unit_amount' => (int) round($order->shipping->price * 100), // cents
                    ],
                    'quantity' => 1,
                ];
            }

            // Check if we have products in the order
            if (empty($lineItems)) {
                throw new Exception('No products found for the order.');
            }

            $session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'customer_email' => $order->email,
                'line_items' => $lineItems,
                'mode' => 'payment',
                'metadata' => [
                    'order_id' => $order->id,
                ],
                'success_url' => route('checkout.success', ['order_id' => $order->id]),
                'cancel_url' => route('checkout.failure', ['order_id' => $order->id]),
            ]);

            Log::info('Stripe session created successfully', ['session_id' => $session->id]);

            $this->paymentRepository->createForOrder($order->id, [
                'amount' => $session->amount_total,
                'currency' => $session->currency,
                'stripe_id' => $session->id,
                'stripe_status' => 'pending',
            ]);

            return $session->url;
        } catch (Exception $e) {
            Log::error('Failed to create Stripe session', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
