<?php

namespace App\Http\Requests;

use App\Models\Product\Product;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for updating a product.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            Product::NAME => 'sometimes|required|string|max:255',
            Product::SKU => 'sometimes|required|string|max:50',
            Product::ORIGINAL_PRICE  => 'sometimes|required|numeric|min:0',
            Product::PRICE  => 'sometimes|required|numeric|min:0',
            Product::STOCK  => 'sometimes|required|integer|min:0',
            Product::IS_ACTIVE  => 'sometimes|required|boolean',
            Product::DESCRIPTION => 'nullable|string',
        ];
    }
}
