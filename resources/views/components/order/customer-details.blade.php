@props(['order'])

<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <i class="fas fa-user mr-2"></i> Customer Information
    </div>
    <div class="card-body">
        <p><strong>Name:</strong> {{ $order->firstname }} {{ $order->surname }}</p>
        <p><strong>Email:</strong> {{ $order->email }}</p>
        <p><strong>Phone:</strong> {{ $order->phone }}</p>
    </div>
</div>
