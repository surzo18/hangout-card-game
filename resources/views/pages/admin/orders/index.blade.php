@extends('layouts.admin')

@section('page-title', 'Orders')

@section('admin-content')
    <x-order.filters
        :action="route('admin.orders')"
        :statusOptions="$presenter->statusOptions()"
    />

    {{-- Tabuľka s dátami --}}
    <x-table
        :columns="$presenter->columns()"
        :items="$presenter->orders()"
        rowComponent="order.row"
        emptyMessage="No orders found."
        :pagination="true"
    />
@stop
