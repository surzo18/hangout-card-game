<?php

namespace App\Presenters\Admin\Order;

use App\Models\Order\Order;
use App\Presenters\IBasePresenter;

/**
 * Interface IAdminOrderShowPresenter
 *
 * Defines the contract for presenting admin order detail view data.
 */
interface IAdminOrderShowPresenter extends IBasePresenter
{
    /**
     * Get the order being presented.
     *
     * @return Order
     */
    public function order(): Order;

    /**
     * Get the page title for the order detail view.
     *
     * @return string
     */
    public function pageTitle(): string;

    /**
     * Get all allowed status transitions from current status.
     *
     * @return array<string>
     */
    public function allowedTransitions(): array;

    /**
     * Get all available actions for the current order status.
     *
     * @return array<string, string>
     */
    public function availableActions(): array;

    /**
     * Get color indicators for order statuses.
     *
     * @return array<string, string>
     */
    public function statusColors(): array;

    /**
     * Get the current action (if any) for the current status.
     *
     * @return string|null
     */
    public function currentAction(): ?string;
}
