<?php

namespace App\Http\Requests;

use App\Models\Newsletter\Newsletter;
use Illuminate\Foundation\Http\FormRequest;

class SubscribeRequest extends FormRequest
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
            Newsletter::EMAIL => 'required|email',
        ];
    }

    /**
     * Custom error messages for validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            Newsletter::EMAIL . '.required' => __('validation.email_required'),
            Newsletter::EMAIL . '.email' => __('validation.email_invalid'),
        ];
    }
}
