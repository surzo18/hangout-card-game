@props([
    'action' => '',
    'statusOptions' => \App\Support\Enums\OrderStatus::cases(),
])

<form method="GET" action="{{ $action }}" class="row g-3 mb-3">

    <div class="col-12 d-flex justify-content-end mb-2">
        <button type="submit" class="btn btn-primary mr-2">Filter</button>
        <a href="{{ $action }}" class="btn btn-secondary">Reset</a>
    </div>

    <div class="col-md-3">
        <x-form.select name="status" label="Status" :options="$statusOptions" :default="request('status')"/>
    </div>

    <div class="col-md-3">
        <x-form.input name="email" label="Email" placeholder="Search by email" :value="request('email')"/>
    </div>

    <div class="col-md-3">
        <x-form.input name="name" label="Name" placeholder="Search by name" :value="request('name')"/>
    </div>

    <div class="col-md-3">
        <x-form.input name="order_number" label="Order Number" placeholder="Search by order number"
                      :value="request('order_number')"/>
    </div>
</form>
