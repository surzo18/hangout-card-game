<div class="card mb-4 mt-3">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-tag mr-2"></i> Pricing
        </h5>
    </div>
    <div class="card-body">
        <x-form.input name="original_price" label="Original Price (€)" type="number" step="0.01" value="{{ $product->original_price }}" />
        <x-form.input name="price" label="Current Price (€)" type="number" step="0.01" value="{{ $product->price }}" required />
        <x-form.input name="stock" label="Stock" type="number" value="{{ $product->stock }}" required />
    </div>
    <div class="card-footer bg-light text-muted">
        <div class="d-flex justify-content-between">
            <span><i class="far fa-calendar-alt"></i> <strong>Created:</strong>
                <x-date :date="$product->created_at" :break="false"/>
            </span>
            <span><i class="far fa-clock"></i> <strong>Last Updated:</strong>
                <x-date :date="$product->updated_at" :break="false"/>
            </span>
        </div>
    </div>
</div>
