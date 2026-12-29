<?php

namespace App\Http\Controllers\Admin;

use App\DTO\Order\OrderFilterDTO;
use App\Http\Controllers\Controller;
use App\Models\Order\Order;
use App\Presenters\Admin\Order\AdminOrderIndexPresenter;
use App\Presenters\Admin\Order\AdminOrderShowPresenter;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\OrderHistory\IOrderHistoryRepository;
use App\Services\Email\IEmailService;
use App\Services\Order\IOrderService;
use App\Services\Order\OrderService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\OrderStatus;
use App\ViewModels\Admin\Order\AdminOrderIndexViewModel;
use App\ViewModels\Admin\Order\AdminOrderShowViewModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Class AdminOrderController
 *
 * Handles order management within the admin panel, including listing, viewing,
 * and updating order statuses.
 *
 * @package App\Http\Controllers\Admin
 */
class AdminOrderController extends Controller
{
    /**
     * Constructor to inject dependencies.
     *
     * @param IOrderService $orderService
     * @param IOrderRepository $orderRepository
     * @param IOrderHistoryRepository $orderHistoryRepository
     * @param IEmailService $emailService
     */
    public function __construct(
        protected readonly IOrderService $orderService,
        protected readonly IOrderRepository $orderRepository,
        protected readonly IOrderHistoryRepository $orderHistoryRepository,
        protected readonly IEmailService $emailService
    ) {}

    /**
     * Display a list of all orders in the admin panel.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        // Todo custom request
        $filterDTO = OrderFilterDTO::fromArray(
            $request->only(['status', 'email', 'name', 'order_number', 'per_page'])
        );

        $orders = $this->orderRepository->getFilteredOrders($filterDTO);

        $viewModel = new AdminOrderIndexViewModel($orders);
        $presenter = new AdminOrderIndexPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::ORDERS, $presenter);
    }

    /**
     * Show details for a specific order.
     *
     * @param string $order_id
     * @return View
     */
    public function show(string $order_id): View
    {
        $order = $this->orderService->getOrderWithProducts($order_id);

        $viewModel = new AdminOrderShowViewModel($order);
        $presenter = new AdminOrderShowPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::ORDERS_SHOW, $presenter);
    }

    /**
     * Update order status in admin panel.
     *
     * @param Order $order
     * @param OrderStatus $order_status
     * @return RedirectResponse
     */
    public function updateStatus(Order $order, OrderStatus $order_status): RedirectResponse
    {
        try {
            $this->orderService->updateOrderStatus($order->id, $order_status);

            return redirect()->route(RouteNamesAdmin::ORDERS_SHOW, $order->id)
                ->with('success', 'Order status updated.');
        } catch (Exception $e) {
            Log::error('Error updating order status', ['error' => $e->getMessage()]);

            return redirect()->back()
                ->withErrors(['error' => 'Failed to update order status.']);
        }
    }

    /**
     * Generate an invoice PDF for a specific order.
     *
     * @param string $order_id
     * @return Response
     */
    public function generateInvoice(string $order_id): Response
    {
        // Todo: Better handling + move logic from view into service
        $order = $this->orderService->getOrderWithProducts($order_id);

        $pdf = PDF::loadView(ViewNamesAdmin::ORDERS_INVOICE, compact('order'));

        return $pdf->download("invoice_{$order->order_number}.pdf");
    }
}
