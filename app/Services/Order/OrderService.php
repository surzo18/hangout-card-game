<?php

namespace App\Services\Order;

use App\DTO\Order\OrderDTO;
use App\Models\Order\Order;
use App\Models\OrderProduct\OrderProduct;
use App\Models\Shipping\Shipping;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\OrderHistory\IOrderHistoryRepository;
use App\Repositories\Product\IProductRepository;
use App\Repositories\Shipping\IShippingRepository;
use App\Services\BaseService;
use App\Services\Email\IEmailService;
use App\Support\Enums\Currency;
use App\Support\Enums\OrderStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderService extends BaseService implements IOrderService
{

    /**
     * OrderService constructor.
     *
     * @param IOrderRepository $orderRepository
     * @param IProductRepository $productRepository
     * @param IOrderHistoryRepository $orderHistoryRepository
     * @param IShippingRepository $shippingRepository
     * @param IEmailService $emailService
     */
    public function __construct(
        protected IOrderRepository $orderRepository,
        protected IProductRepository $productRepository,
        protected IOrderHistoryRepository $orderHistoryRepository,
        protected IShippingRepository $shippingRepository,
        protected IEmailService $emailService,
    ) {}

    /**
     * Get an order with its related products.
     *
     * @param string $orderId
     * @return Order
     */
    public function getOrderWithProducts(string $orderId): Order
    {
        return $this->orderRepository->findByIdWithProducts($orderId);
    }

    /**
     * Create a new order with only email.
     *
     * @param string $email
     * @return Order
     */
    public function createOrderWithEmail(string $email): Order
    {
        return $this->orderRepository->create([
            Order::EMAIL => $email,
            Order::STATUS => OrderStatus::CREATED,
            Order::CURRENCY => Currency::EUR, // Todo GET currency from config or user settings in the future
        ]);
    }

    /**
     * Update order with personal and shipping details.
     *
     * @param OrderDTO $dto
     * @return bool
     */
    public function fillOrderDetails(OrderDTO $dto, \App\Support\Enums\PaymentMethod $paymentMethod): bool
    {
        return DB::transaction(function () use ($dto, $paymentMethod) {
            $order = $this->orderRepository->findById($dto->meta->id);

            $this->syncOrderProducts($order, $dto);
            $this->fillOrderAttributes($order, $dto, $paymentMethod);
            $this->logOrderCreatedHistory($order);

            return $order->save();
        });
    }

    /**
     * @param Order $order
     * @param OrderDTO $dto
     * @return void
     */
    private function syncOrderProducts(Order $order, OrderDTO $dto): void
    {
        $orderProducts = [];

        foreach ($dto->products as $item) {
            $product = $this->productRepository->find($item->id);

            $orderProducts[$item->id] = [
                OrderProduct::QUANTITY => $item->quantity,
                OrderProduct::PRICE => $product->price,
            ];
        }

        $order->products()->sync($orderProducts);
    }

    /**
     * @param Order $order
     * @param OrderDTO $dto
     * @return void
     */
    private function fillOrderAttributes(Order $order, OrderDTO $dto, \App\Support\Enums\PaymentMethod $paymentMethod): void
    {
        $shipping = $this->shippingRepository->findBy(Shipping::NAME, $dto->shipping->shippingType->value);

        $totalProductPrice = $order->products->sum(fn($product) =>
            $product->pivot->quantity * $product->pivot->price
        );

        $cashOnDeliveryFee = 0;
        if ($paymentMethod === \App\Support\Enums\PaymentMethod::CASH_ON_DELIVERY) {
            $cashOnDeliveryFee = $shipping->config['cash_on_delivery_fee'] ?? 0;
        }

        $totalPrice = $totalProductPrice + ($shipping->price ?? 0) + $cashOnDeliveryFee;

        $order->fill([
            Order::EMAIL => $dto->meta->email,
            Order::FIRSTNAME => $dto->shipping->firstname,
            Order::SURNAME => $dto->shipping->surname,
            Order::PHONE => $dto->shipping->phone,
            Order::STREET => $dto->shipping->street,
            Order::HOUSE_NUMBER => $dto->shipping->houseNumber,
            Order::CITY => $dto->shipping->city,
            Order::POSTAL_CODE => $dto->shipping->postalCode,
            Order::COUNTRY => $dto->shipping->country,
            Order::SHIPPING_TYPE => $shipping->id,
            Order::PAYMENT_METHOD => $paymentMethod,
            Order::ZBOX_ID => $dto->shipping->zboxId,
            Order::ZBOX_NAME => $dto->shipping->zboxName,
            Order::STATUS => OrderStatus::CREATED,
            Order::ORDER_TOTAL_PRICE => $totalPrice,
            Order::AGREE_TERMS => $dto->meta->agreeTerms,
            Order::CONFIRM_AGE => $dto->meta->confirmAge,
            Order::SUBSCRIBE_NEWSLETTER => $dto->meta->subscribeNewsletter,
        ]);
    }

    /**
     * @param Order $order
     * @return void
     */
    private function logOrderCreatedHistory(Order $order): void
    {
        $this->orderHistoryRepository->createHistory(
            orderId: $order->id,
            status: OrderStatus::CREATED,
            note: 'Status updated via payment result',
            userId: Auth::id()
        );
    }

    /**
     * Update order status and return the view.
     *
     * @param string $orderId
     * @param string $view View path to render.
     * @param OrderStatus|null $status Optional new order status.
     * @return View
     */
    public function handleOrderStatusAndView(string $orderId, string $view, ?OrderStatus $status = null): View
    {
        $order = $this->orderRepository->findById($orderId);

        if ($status !== null) {
            $this->orderRepository->updateOrderStatus($order, $status);

            $this->orderHistoryRepository->createHistory(
                orderId: $order->id,
                status: $status,
                note: 'Status updated via payment result',
                userId: Auth::id() // null if guest
            );

            if ($status === OrderStatus::PENDING) {
                $this->emailService->sendOrderCreated($order);
            }
        }

        return view($view, compact('order'));
    }

    /**
     * Update order status, create history and send notification email.
     *
     * @param string $orderId
     * @param OrderStatus $status
     * @return void
     */
    public function updateOrderStatus(string $orderId, OrderStatus $status): void
    {
        DB::transaction(function () use ($orderId, $status) {
            $order = $this->getOrderWithProducts($orderId);

            $this->orderHistoryRepository->createHistory(
                orderId: $order->id,
                status: $status,
                note: 'Status updated via payment result',
                userId: Auth::id()
            );

            $this->orderRepository->updateOrderStatus($order, $status);

            match ($status) {
                OrderStatus::CREATED    => $this->emailService->sendOrderCreated($order),
                OrderStatus::PROCESSING => $this->emailService->sendOrderProcessing($order),
                OrderStatus::SHIPPED    => $this->emailService->sendOrderShipped($order),
                OrderStatus::COMPLETED  => $this->emailService->sendOrderCompleted($order),
                default => null,
            };
        });
    }
}
