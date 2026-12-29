<?php

namespace App\Http\Requests;

use App\Models\Shipping\Shipping;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * Handles validation for updating a shipping option.
 */
class UpdateShippingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            Shipping::NAME => ['required', new Enum(\App\Support\Enums\ShippingMethod::class)],
            Shipping::LABEL => ['required', 'string', 'max:255'],
            Shipping::DESCRIPTION => ['nullable', 'string', 'max:1000'],
            Shipping::PRICE => ['required', 'numeric', 'min:0'],
            Shipping::CURRENCY => ['required', 'string', 'size:3'], // napr. EUR
            Shipping::IS_ACTIVE => ['required', 'boolean'],
            Shipping::SORT_ORDER => ['nullable', 'integer'],
            Shipping::EXTERNAL_PROVIDER => ['required', 'boolean'],
        ];
    }
}
