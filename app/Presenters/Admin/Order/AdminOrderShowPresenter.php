<?php

namespace App\Presenters\Admin\Order;

use App\Models\Order\Order;
use App\Presenters\BasePresenter;
use App\ViewModels\Admin\Order\AdminOrderShowViewModel;

/**
 * Class AdminOrderShowPresenter
 *
 * Presenter responsible for preparing order detail data for the admin order detail view.
 */
class AdminOrderShowPresenter extends BasePresenter implements IAdminOrderShowPresenter
{
    /**
     * AdminOrderShowPresenter constructor.
     *
     * @param AdminOrderShowViewModel $vm The view model with order detail data.
     */
    public function __construct(protected AdminOrderShowViewModel $vm)
    {
        parent::__construct($vm);
    }

    /**
     * Get the order model.
     *
     * @return Order
     */
    public function order(): Order
    {
        return $this->vm->order;
    }

    /**
     * Get the title for the order detail page.
     *
     * @return string
     */
    public function pageTitle(): string
    {
        return "Order #{$this->vm->order->order_number}";
    }

    /**
     * Get allowed transitions from the current order status.
     *
     * @return array<string>
     */
    public function allowedTransitions(): array
    {
        return $this->order()->status->allowedTransitions();
    }

    /**
     * Get the available actions based on order status.
     *
     * @return array<string, string>
     */
    public function availableActions(): array
    {
        return array_filter([
            $this->order()->status->value => $this->order()->status->action()
        ]);
    }

    /**
     * Get the color configuration for the current status.
     *
     * @return array<string, string>
     */
    public function statusColors(): array
    {
        return [$this->order()->status->value => $this->order()->status->statusColor()];
    }

    /**
     * Get the current action (if any) for the current status.
     *
     * @return string|null
     */
    public function currentAction(): ?string
    {
        $action = $this->availableActions()[$this->order()->status->value] ?? null;

        return is_array($action) ? ($action['label'] ?? null) : $action;
    }
}
