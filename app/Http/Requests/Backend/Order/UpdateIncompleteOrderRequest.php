<?php

namespace App\Http\Requests\Backend\Order;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateIncompleteOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'       => ['nullable','string','max:255'],
            'phone_number'        => ['required','string','max:30'],
            'shipping_address'    => ['nullable','string','max:1000'],
            'utm_source'          => ['nullable','string','max:255'],
            'customer_type_id'    => ['nullable','integer','exists:customer_types,id'],
            'order_source_id'     => ['nullable','integer','exists:order_sources,id'],
            'delivery_gateway_id' => ['nullable','integer','exists:delivery_gateways,id'],
            'payment_gateway_id'  => ['nullable','integer','exists:payment_gateways,id'],
            'status'              => ['sometimes','required',Rule::in(['pending','on_hold','cancelled','converted'])],
        ];
    }
}
