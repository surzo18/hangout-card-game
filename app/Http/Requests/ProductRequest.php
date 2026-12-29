<?php

namespace App\Http\Requests;

use App\Models\Product\Product;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            Product::NAME => 'required|string|max:255',
            Product::DESCRIPTION => 'nullable|string',
            Product::SKU => 'required|string|unique:products,sku',
            Product::ORIGINAL_PRICE => 'required|numeric|min:0',
            Product::PRICE => 'required|numeric|min:0',
            Product::STOCK => 'required|integer|min:0',
            Product::IS_ACTIVE => 'required|boolean',
            Product::SLUG => 'required|string|unique:products,slug|max:255',
        ];
    }
}
