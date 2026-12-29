<?php

namespace App\Http\Requests;

use App\Models\Order\Order;
use App\Models\OrderProduct\OrderProduct;
use App\Models\Product\Product;
use App\Support\Enums\ShippingMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * Class PersonalDetailsRequest
 *
 * Handles validation for personal details submitted via a form.
 *
 * @package App\Http\Requests
 */
class PersonalDetailsRequest extends FormRequest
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
     * @return array The validation rules for personal details input.
     */
    public function rules(): array
    {
        return [
            Order::ID => 'required|uuid',
            Order::EMAIL => 'required|email',
            Order::FIRSTNAME => 'required|string|max:255',
            Order::SURNAME => 'required|string|max:255',
            Order::PHONE => 'required|string|max:20',
            Order::STREET => 'required|string|max:255',
            Order::HOUSE_NUMBER => 'required|string|max:10',
            Order::CITY => 'required|string|max:255',
            Order::POSTAL_CODE => 'required|string|regex:/^\d{5}$/',
            Order::COUNTRY => 'required|string|max:100',
            Order::PAYMENT_METHOD => ['required', new Enum(\App\Support\Enums\PaymentMethod::class)],
            Order::AGREE_TERMS => 'accepted',
            Order::CONFIRM_AGE => 'accepted',
            Order::SUBSCRIBE_NEWSLETTER => 'nullable',
            Order::SHIPPING_TYPE => ['required', new Enum(ShippingMethod::class)],
            Order::ZBOX_ID => 'nullable|required_if:shipping_type,pickup|string|max:50',
            Order::ZBOX_NAME => 'nullable|required_if:shipping_type,pickup|string|max:255',

            'products' => 'required|array|min:1',
            'products.*.' . Product::ID => 'required|ulid|exists:' . Product::TABLE . ',' . Product::ID,
            'products.*.' . OrderProduct::QUANTITY => 'required|integer|min:1',
        ];
    }

    /**
     * Get the custom validation messages for the defined rules.
     *
     * @return array Custom validation messages for personal details input.
     */
    public function messages(): array
    {
        return [
            Order::ID . '.required' => __('validation.order_id_required'),
            Order::EMAIL . '.required' => __('validation.email_required'),
            Order::EMAIL . '.email' => __('validation.email_invalid'),
            Order::FIRSTNAME . '.required' => __('validation.firstname_required'),
            Order::FIRSTNAME . '.string' => __('validation.firstname_string'),
            Order::FIRSTNAME . '.max' => __('validation.firstname_max'),
            Order::SURNAME . '.required' => __('validation.surname_required'),
            Order::SURNAME . '.string' => __('validation.surname_string'),
            Order::SURNAME . '.max' => __('validation.surname_max'),
            Order::PHONE . '.required' => __('validation.phone_required'),
            Order::PHONE . '.string' => __('validation.phone_string'),
            Order::PHONE . '.max' => __('validation.phone_max'),
            Order::STREET . '.required' => __('validation.street_required'),
            Order::STREET . '.string' => __('validation.street_string'),
            Order::STREET . '.max' => __('validation.street_max'),
            Order::HOUSE_NUMBER . '.required' => __('validation.house_number_required'),
            Order::HOUSE_NUMBER . '.string' => __('validation.house_number_string'),
            Order::HOUSE_NUMBER . '.max' => __('validation.house_number_max'),
            Order::CITY . '.required' => __('validation.city_required'),
            Order::CITY . '.string' => __('validation.city_string'),
            Order::CITY . '.max' => __('validation.city_max'),
            Order::POSTAL_CODE . '.required' => __('validation.postal_code_required'),
            Order::POSTAL_CODE . '.string' => __('validation.postal_code_string'),
            Order::POSTAL_CODE . '.regex' => __('validation.postal_code_regex'),
            Order::COUNTRY . '.required' => __('validation.country_required'),
            Order::COUNTRY . '.string' => __('validation.country_string'),
            Order::COUNTRY . '.max' => __('validation.country_max'),
            Order::AGREE_TERMS . '.accepted' => __('validation.agree_terms'),
            Order::CONFIRM_AGE . '.accepted' => __('validation.confirm_age'),

            'products.*.' . Product::ID . '.required' => __('validation.product_id_required'),
            'products.*.' . Product::ID . '.exists' => __('validation.product_id_exists'),
            'products.*.' . OrderProduct::QUANTITY . '.required' => __('validation.quantity_required'),
            'products.*.' . OrderProduct::QUANTITY . '.integer' => __('validation.quantity_integer'),
            'products.*.' . OrderProduct::QUANTITY . '.min' => __('validation.quantity_min'),

            Order::SHIPPING_TYPE . '.required' => __('validation.shipping_type_required'),
            Order::PAYMENT_METHOD . '.required' => __('validation.payment_method_required'),
        ];
    }
}
