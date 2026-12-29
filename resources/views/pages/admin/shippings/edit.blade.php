@extends('layouts.admin')

@section('admin-content')
    <div class="container pb-5">
        <h2>Edit Shipping Method</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.shippings.update', $presenter->getViewModel()->shipping->id) }}" method="POST">
            @csrf
            @method('PATCH')

            @php $shipping = $presenter->getViewModel()->shipping; @endphp

            <div class="mb-3">
                <label for="name" class="form-label">Method Name</label>
                <select name="name" id="name" class="form-select" required>
                    @foreach (\App\Support\Enums\ShippingMethod::cases() as $method)
                        <option value="{{ $method->value }}"
                            {{ old('name', $shipping->name) === $method->value ? 'selected' : '' }}>
                            {{ ucfirst($method->value) }}
                        </option>
                    @endforeach
                </select>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="label" class="form-label">Label</label>
                <input type="text" name="label" id="label" class="form-control"
                       value="{{ old('label', $shipping->label) }}" required>
                @error('label') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $shipping->description) }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price (€)</label>
                <input type="number" step="0.01" name="price" id="price" class="form-control"
                       value="{{ old('price', $shipping->price) }}" required>
                @error('price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="currency" class="form-label">Currency</label>
                <input type="text" name="currency" id="currency" class="form-control"
                       value="{{ old('currency', $shipping->currency) }}" required>
                @error('currency') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="sort_order" class="form-label">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" class="form-control"
                       value="{{ old('sort_order', $shipping->sort_order) }}">
                @error('sort_order') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-check mb-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                    {{ old('is_active', $shipping->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Active</label>
                @error('is_active') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-check mb-3">
                <input type="hidden" name="external_provider" value="0">
                <input type="checkbox" name="external_provider" id="external_provider" class="form-check-input" value="1"
                    {{ old('external_provider', $shipping->external_provider) ? 'checked' : '' }}>
                <label class="form-check-label" for="external_provider">External Provider</label>
                @error('external_provider') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="config" class="form-label">Config (JSON)</label>
                <textarea name="config" id="config" class="form-control" rows="4">{{ old('config', json_encode($shipping->config, JSON_PRETTY_PRINT)) }}</textarea>
                @error('config') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-success">Save Changes</button>
        </form>
    </div>
@endsection
