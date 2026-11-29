<?php

namespace App\Http\Requests\Frontend\Order;

use Illuminate\Foundation\Http\FormRequest;

class IncompleteOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_number' => ['required', 'min:11', 'max:20'],
            'status'       => ['nullable','in:pending,on_hold,cancelled,converted'],
        ];
    }
}
