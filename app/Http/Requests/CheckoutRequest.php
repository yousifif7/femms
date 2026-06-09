<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $countries = array_keys(config('checkout.countries', []));

        return [
            'email' => ['required', 'email', 'max:255'],
            'billing_same_as_shipping' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],

            'shipping_first_name' => ['required', 'string', 'max:255'],
            'shipping_last_name' => ['required', 'string', 'max:255'],
            'shipping_company' => ['nullable', 'string', 'max:255'],
            'shipping_line1' => ['required', 'string', 'max:255'],
            'shipping_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_state' => ['nullable', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', Rule::in($countries)],
            'shipping_phone' => ['nullable', 'string', 'max:30'],

            'billing_first_name' => ['required_unless:billing_same_as_shipping,1', 'nullable', 'string', 'max:255'],
            'billing_last_name' => ['required_unless:billing_same_as_shipping,1', 'nullable', 'string', 'max:255'],
            'billing_company' => ['nullable', 'string', 'max:255'],
            'billing_line1' => ['required_unless:billing_same_as_shipping,1', 'nullable', 'string', 'max:255'],
            'billing_line2' => ['nullable', 'string', 'max:255'],
            'billing_city' => ['required_unless:billing_same_as_shipping,1', 'nullable', 'string', 'max:255'],
            'billing_state' => ['nullable', 'string', 'max:255'],
            'billing_postal_code' => ['required_unless:billing_same_as_shipping,1', 'nullable', 'string', 'max:20'],
            'billing_country' => ['required_unless:billing_same_as_shipping,1', 'nullable', 'string', Rule::in($countries)],
            'billing_phone' => ['nullable', 'string', 'max:30'],
        ];
    }

    public function shippingAddress(): array
    {
        return [
            'first_name' => $this->input('shipping_first_name'),
            'last_name' => $this->input('shipping_last_name'),
            'company' => $this->input('shipping_company'),
            'line1' => $this->input('shipping_line1'),
            'line2' => $this->input('shipping_line2'),
            'city' => $this->input('shipping_city'),
            'state' => $this->input('shipping_state'),
            'postal_code' => $this->input('shipping_postal_code'),
            'country' => $this->input('shipping_country'),
            'phone' => $this->input('shipping_phone'),
        ];
    }

    public function billingAddress(): array
    {
        if ($this->boolean('billing_same_as_shipping')) {
            return $this->shippingAddress();
        }

        return [
            'first_name' => $this->input('billing_first_name'),
            'last_name' => $this->input('billing_last_name'),
            'company' => $this->input('billing_company'),
            'line1' => $this->input('billing_line1'),
            'line2' => $this->input('billing_line2'),
            'city' => $this->input('billing_city'),
            'state' => $this->input('billing_state'),
            'postal_code' => $this->input('billing_postal_code'),
            'country' => $this->input('billing_country'),
            'phone' => $this->input('billing_phone'),
        ];
    }
}
