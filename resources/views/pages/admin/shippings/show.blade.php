@extends('layouts.admin')

@section('admin-content')
    <div id="shipping-show" class="container pb-5">
        <x-notification.alert/>

        <form action="{{ route('admin.shippings.edit', $presenter->shipping()->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to update this shipping method?')">
            @csrf
            @method('PATCH')

            <div class="row mb-4">
                <div class="col-md-12">
                    <x-shipping.actions :shipping="$presenter->shipping()"/>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-shipping.details :shipping="$presenter->shipping()"/>
                </div>
                <div class="col-md-6">
                    <x-shipping.pricing :shipping="$presenter->shipping()"/>
                </div>
            </div>
        </form>

        <x-shipping.delete-form :shipping="$presenter->shipping()"/>
    </div>
@endsection
