@props(['order', 'allowedTransitions', 'availableActions'])

<div class="btn-group">
    @foreach($allowedTransitions as $status)
        @if(isset($availableActions[$status]))
            @php $action = $availableActions[$status]; @endphp
            <form
                action="{{ route('admin.orders.updateStatus', ['order' => $order->id, 'status' => $status]) }}"
                method="POST"
                class="d-inline"
                onsubmit="return confirm('Are you sure you want to {{ strtolower($action['text']) }}?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn {{ $action['class'] }} btn-sm mx-1" title="{{ $action['title'] }}">
                    <i class="{{ $action['icon'] }}"></i> {{ $action['text'] }}
                </button>
            </form>
        @endif
    @endforeach
</div>
