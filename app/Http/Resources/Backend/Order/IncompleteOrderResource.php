<?php

namespace App\Http\Resources\Backend\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncompleteOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'request_key'         => $this->request_key,
            'customer_type_id'    => $this->customer_type_id,
            'order_source_id'     => $this->order_source_id,
            'delivery_gateway_id' => $this->delivery_gateway_id,
            'payment_gateway_id'  => $this->payment_gateway_id,
            'customer_name'       => $this->customer_name,
            'phone_number'        => $this->phone_number,
            'shipping_address'    => $this->shipping_address,
            'ip_address'          => $this->ip_address,
            'utm_source'          => $this->utm_source,
            'delivery_charge'     => (float) $this->delivery_charge,
            'status'              => $this->status,
            'converted_order_id'  => $this->converted_order_id,
            'customer_type' => $this->whenLoaded('customerType', function () {
                return [
                    'id'   => $this->customerType->id,
                    'name' => $this->customerType->name,
                ];
            }),
            'order_source' => $this->whenLoaded('orderSource', function () {
                return [
                    'id'         => $this->orderSource->id,
                    'name'       => $this->orderSource->name,
                    'color_code' => $this->orderSource->color_code,
                ];
            }),
            'delivery_gateway' => $this->whenLoaded('deliveryGateway', function () {
                return [
                    'id'   => $this->deliveryGateway->id,
                    'name' => $this->deliveryGateway->name,
                ];
            }),
            'payment_gateway' => $this->whenLoaded('paymentGateway', function () {
                return [
                    'id'   => $this->paymentGateway->id,
                    'name' => $this->paymentGateway->name,
                ];
            }),
            'details'    => IncompleteOrderDetailResource::collection($this->whenLoaded('details')),
            'created_at'          => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'          => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
