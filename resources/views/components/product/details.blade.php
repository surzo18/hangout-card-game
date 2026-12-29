<div class="card my-3">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-box mr-2"></i> Product Details
        </h5>
    </div>
    <div class="card-body">
        <x-form.input name="name" label="Product Name" value="{{ $product->name }}" required/>
        <x-form.input name="sku" label="SKU" value="{{ $product->sku }}" readonly/>

        <x-form.select name="is_active" label="Status" :options="[
            1 => 'Active',
            0 => 'Inactive'
        ]" default="{{ $product->is_active }}"/>

        <x-form.textarea name="description" label="Description" value="{{ $product->description }}"/>
    </div>
    <div class="card-footer bg-light text-muted">
        <div class="d-flex justify-content-between">
            <span><i class="fas fa-info-circle"></i> <strong>Product ID:</strong> {{ $product->id }}</span>
            <span><i class="far fa-eye"></i> <strong>Visibility:</strong>
                @if($product->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </span>
        </div>
    </div>
</div>
