<?php

namespace App\Presenters\Admin\Order;

use App\Presenters\BasePresenter;
use App\Support\Enums\OrderStatus;
use App\ViewModels\Admin\Order\IAdminOrderIndexViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Class AdminOrderIndexPresenter
 *
 * Handles presentation logic for the admin order index view.
 * Provides access to paginated order data, table columns and filter options.
 */
class AdminOrderIndexPresenter extends BasePresenter implements IAdminOrderIndexPresenter
{
    /**
     * AdminOrderIndexPresenter constructor.
     *
     * @param IAdminOrderIndexViewModel $viewModel ViewModel containing order index data.
     */
    public function __construct(IAdminOrderIndexViewModel $viewModel)
    {
        parent::__construct($viewModel);
    }

    /**
     * Get paginated orders for the index table.
     *
     * @return LengthAwarePaginator Paginated list of orders.
     */
    public function orders(): LengthAwarePaginator
    {
        return $this->viewModel->getOrders();
    }

    /**
     * Get table column headers.
     *
     * @return array<string> Array of column names.
     */
    public function columns(): array
    {
        return $this->viewModel->getColumns();
    }

    /**
     * Get available status filter options.
     *
     * @return array<string, string> Array of status values and their labels.
     */
    public function statusOptions(): array
    {
        return OrderStatus::options();
    }
}
