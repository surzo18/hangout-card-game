@extends('layouts.admin')

@section('page-title', 'Products')

@section('admin-content')
    <div class="d-flex justify-content-end">
        <a href="{{route('admin.products.create')}}" class="btn btn-primary mb-3">Add Product</a>
    </div>

    <x-table
            :columns="$presenter->getViewModel()->getColumns()"
            :items="$presenter->getViewModel()->products"
            rowComponent="product.row"
            emptyMessage="No products found."
            :pagination="true"
    />
@endsection
