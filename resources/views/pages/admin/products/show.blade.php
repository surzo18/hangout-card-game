@extends('layouts.admin')

@section('admin-content')
    <div id="product-show" class="container pb-5">
        {{-- Notifications --}}
        <x-notification.alert/>

        <form id="product-form" action="{{ route('admin.products.update', $presenter->getViewModel()->product->id) }}" method="POST"
              onsubmit="return confirmSave();">
            @csrf
            @method('PATCH')

            <div class="row mb-4">
                <div class="col-md-12">
                    <x-product.actions :product=" $presenter->getViewModel()->product"/>
                </div>
            </div>

            {{-- Product Details --}}
            <div class="row">
                <div class="col-md-6">
                    <x-product.details :product=" $presenter->getViewModel()->product"/>
                </div>
                <div class="col-md-6">
                    <x-product.pricing :product=" $presenter->getViewModel()->product"/>
                </div>
            </div>
        </form>

        {{-- HIDDEN DELETE FORM --}}
        <x-product.delete-form :product=" $presenter->getViewModel()->product"/>
    </div>
@endsection
