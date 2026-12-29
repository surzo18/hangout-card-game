@props(['product'])

<form id="delete-product-form" action="{{ route('admin.products.delete', $product->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
