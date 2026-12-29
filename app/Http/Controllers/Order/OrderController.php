<?php

namespace App\Http\Controllers\Order;

use App\DTO\Order\OrderDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\EmailRequest;
use App\Http\Requests\PersonalDetailsRequest;
use App\Models\Order\Order;
use App\Presenters\Order\OrderPersonalStepPresenter;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Product\IProductRepository;
use App\Repositories\Shipping\IShippingRepository;
use App\Services\Newsletter\INewsletterService;
use App\Services\Order\IOrderService;
use App\Services\Product\IProductService;
use App\Services\Stripe\IStripeService;
use App\Support\Constants\RouteNames\RouteNamesCheckout;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Constants\ViewNames\ViewNamesCheckout;
use App\Support\Enums\OrderStatus;
use App\ViewModels\Order\OrderPersonalStepViewModel;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Class OrderController
 *
 * This controller manages the checkout process, including order creation,
 * personal details collection, and payment processing.
 */
class OrderController extends Controller
{
    /**
     * Constructor to inject dependencies.
     *
     * @param INewsletterService $newsletterService
     * @param IOrderService $orderService
     * @param IProductService $productService
     * @param IStripeService $stripeService
     * @param IOrderRepository $orderRepository
     * @param IShippingRepository $shippingRepository
     * @param IProductRepository $productRepository
     */
    public function __construct(
        protected INewsletterService $newsletterService,
        protected IOrderService $orderService,
        protected IProductService $productService,
        protected IStripeService $stripeService,
        protected IOrderRepository $orderRepository,
        protected IShippingRepository $shippingRepository,
        protected IProductRepository $productRepository,
    ) {}

    /**
     * Display the email input step of the checkout process.
     *
     * @return View
     */
    public function showEmailStep(): View
    {
        return view(ViewNamesAdmin::PAYMENT_STEP_EMAIL);
    }

    /**
     * Handle the submission of the email during the checkout process.
     *
     * @param EmailRequest $request Validated email request.
     * @return RedirectResponse Redirects to the personal details step or back with errors.
     */
    public function handleEmailSubmission(EmailRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $email = $validated[Order::EMAIL];

        $order = $this->orderService->createOrderWithEmail($email);

        return redirect()->route(RouteNamesCheckout::PERSONAL_DETAILS_STEP, [
            'order_id' => $order->id,
        ]);
    }

    /**
     * Display the personal details input step of the checkout process.
     *
     * @param string $order_id The order's UUID.
     * @return View|RedirectResponse
     */
    public function showPersonalDetailsStep(string $order_id): View|RedirectResponse
    {
        $order = $this->orderRepository->findByIdWithProducts($order_id);
        $product = $this->productRepository->findBySKU('HNG-MAIN'); // Todo: Make this less specific
        $shipping = $this->shippingRepository->all();

        $viewModel = new OrderPersonalStepViewModel($order, $shipping, $product);
        $presenter = new OrderPersonalStepPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesCheckout::STEP_PERSONAL_INFO, $presenter);
    }

    /**
     * Handle the submission of personal details during the checkout process.
     *
     * @param PersonalDetailsRequest $request Validated personal details request.
     * @return RedirectResponse Redirects to the payment session or back with errors.
     * @throws Exception
     */
    public function handlePersonalDetailsSubmission(PersonalDetailsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $orderDTO = OrderDTO::fromArray($data);
        $paymentMethod = \App\Support\Enums\PaymentMethod::tryFrom($data[\App\Models\Order\Order::PAYMENT_METHOD]);

        if($this->orderService->fillOrderDetails($orderDTO, $paymentMethod)){
            if($paymentMethod === \App\Support\Enums\PaymentMethod::CASH_ON_DELIVERY){
                $this->orderService->updateOrderStatus($orderDTO->meta->id, OrderStatus::PENDING);
                return redirect()->route(RouteNamesCheckout::SUCCESS, ['order_id' => $orderDTO->meta->id]);
            }

            return redirect()->route(RouteNamesCheckout::PAYMENT, ['order_id' => $orderDTO->meta->id]);
        }

        return redirect()->back()->withErrors(['order' => __('errors.order_update_failed')]);
    }

    /**
     * Initiate the payment session using Stripe.
     *
     * @param string $order_id Encrypted order ID.
     * @return RedirectResponse Redirects to the Stripe session URL.
     * @throws Exception
     */
    public function initiatePayment(string $order_id): RedirectResponse
    {
        $order = $this->orderRepository->findWithProducts($order_id);
        $sessionUrl = $this->stripeService->createStripeSession($order);

        return redirect()->away($sessionUrl);
    }

    /**
     * Display the success page after a successful order payment.
     *
     * @param string $order_id Encrypted order ID.
     * @return View Returns the success confirmation view.
     */
    public function showOrderSuccess(string $order_id): View
    {
        return $this->orderService->handleOrderStatusAndView($order_id, ViewNamesCheckout::STEP_CONFIRM_ORDER, OrderStatus::PENDING);
    }

    /**
     * Display the failure page after an unsuccessful order payment.
     *
     * @param string $order_id Encrypted order ID.
     * @return View Returns the error view.
     */
    public function showOrderFailure(string $order_id): View
    {
        return $this->orderService->handleOrderStatusAndView($order_id, ViewNamesCheckout::STEP_ORDER_ERROR, OrderStatus::CANCELLED);
    }
}
