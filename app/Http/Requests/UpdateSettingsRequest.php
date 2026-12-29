<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'allow_purchases' => 'nullable|boolean',
            'discountsEnabled' => 'nullable|boolean',
        ];
    }

    /**
     * Get the validation messages for the defined rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'allow_purchases.boolean' => __('validation.allow_purchases_boolean'),
            'discountsEnabled.boolean' => __('validation.discountsEnabled_boolean'),
        ];
    }
}
