@extends('layouts.admin')

@section('page-title', 'Shipping Methods')

@section('admin-content')
    <div class="d-flex justify-content-end">
        {{-- <a href="{{ route('admin.shippings.create') }}" class="btn btn-primary mb-3">Add Shipping Method</a> --}}
    </div>

    <x-table
        :columns="$presenter->getViewModel()->getColumns()"
        :items="$presenter->getViewModel()->shippings"
        rowComponent="shipping.row"
        emptyMessage="No shipping methods found."
        :pagination="true"
    />
@endsection
