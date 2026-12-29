<?php

namespace App\Presenters\Admin\Order;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Interface IAdminOrderIndexPresenter
 *
 * Defines the contract for presenting order index data in the admin panel.
 */
interface IAdminOrderIndexPresenter
{
    /**
     * Get paginated list of orders.
     *
     * @return LengthAwarePaginator Paginated orders for display.
     */
    public function orders(): LengthAwarePaginator;

    /**
     * Get column headers for the orders table.
     *
     * @return array<string> List of column names.
     */
    public function columns(): array;

    /**
     * Get status options for filtering orders.
     *
     * @return array<string, string> Status values mapped to their labels.
     */
    public function statusOptions(): array;
}
