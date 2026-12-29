<?php

namespace App\Http\Requests;

use App\Models\Order\Order;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class EmailRequest
 *
 * Handles validation for email input.
 *
 * @package App\Http\Requests
 */
class EmailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool Always returns true, allowing all users to use this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array The validation rules for the email input.
     */
    public function rules(): array
    {
        return [
            ORDER::EMAIL => 'required|email',
        ];
    }

    /**
     * Get the validation messages for the defined rules.
     *
     * @return array Custom validation messages for the email rules.
     */
    public function messages(): array
    {
        return [
            ORDER::EMAIL . '.required' => __('validation.email.required'),
            ORDER::EMAIL . '.email' => __('validation.email.email'),
        ];
    }
}
