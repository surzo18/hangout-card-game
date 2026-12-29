@extends('layouts.admin')

@section('admin-content')
    <div class="container pb-5">
        <div class="row mb-4">
            <div class="col-md-12 text-end">
                <div class="d-flex justify-content-between align-items-center">

                    {{-- Actions --}}
                    <x-order.actions
                        :order="$presenter->order()"
                        :allowedTransitions="$presenter->allowedTransitions()"
                        :action="$presenter->currentAction()"
                    />

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.orders.invoice', $presenter->order()->id) }}" class="btn btn-outline-primary mr-2">
                            <i class="fas fa-file-invoice"></i> Generate Invoice
                        </a>

                        <a href="{{ route('admin.orders') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary & Customer --}}
        <x-order.summary
            :order="$presenter->order()"
            :statusColors="$presenter->statusColors()"
        />

        <x-order.customer-details :order="$presenter->order()"/>

        {{-- Address Details --}}
        <div class="row">
            <div class="col-md-6">
                <x-order.address
                    :type="\App\Support\Enums\AddressType::BILLING"
                    icon="fas fa-file-invoice"
                    :order="$presenter->order()"
                />
            </div>
            <div class="col-md-6">
                <x-order.address
                    :type="\App\Support\Enums\AddressType::SHIPPING"
                    icon="fas fa-truck"
                    :order="$presenter->order()"
                />
            </div>
        </div>

        {{-- Order Status History --}}
        @if($presenter->order()->histories->count() > 0)
            <x-order.history :histories="$presenter->order()->histories"/>
        @endif
    </div>
@endsection
