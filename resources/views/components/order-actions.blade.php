@php
    use App\Support\Enums\OrderStatus;

    $availableActions = [
        OrderStatus::PENDING->value => [
            'route' => 'admin.orders.updateStatus',
            'icon' => 'fas fa-undo',
            'class' => 'btn-secondary',
            'title' => 'Revert to Pending',
        ],
        OrderStatus::PROCESSING->value => [
            'route' => 'admin.orders.updateStatus',
            'icon' => 'fas fa-cogs',
            'class' => 'btn-primary',
            'title' => 'Mark as Processing',
        ],
        OrderStatus::SHIPPED->value => [
            'route' => 'admin.orders.updateStatus',
            'icon' => 'fas fa-truck',
            'class' => 'btn-info',
            'title' => 'Mark as Shipped',
        ],
        OrderStatus::COMPLETED->value => [
            'route' => 'admin.orders.updateStatus',
            'icon' => 'fas fa-check',
            'class' => 'btn-success',
            'title' => 'Mark as Completed',
        ],
        OrderStatus::CANCELLED->value => [
            'route' => 'admin.orders.updateStatus',
            'icon' => 'fas fa-times',
            'class' => 'btn-danger',
            'title' => 'Mark as Cancelled',
        ],
    ];
@endphp

@foreach($availableActions as $status => $action)
    @if($order->status !== $status)
        <form
                action="{{ route($action['route'], ['order' => $order->id, 'status' => $status]) }}"
                method="POST"
                class="d-inline"
                onsubmit="return confirm('Are you sure you want to {{ strtolower($action['title']) }}?');">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn {{ $action['class'] }} btn-sm" title="{{ $action['title'] }}">
                <i class="{{ $action['icon'] }}"></i>
            </button>
        </form>
    @endif
@endforeach
