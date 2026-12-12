<?php

namespace App\Http\Resources\Backend\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LatestOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'customer_name'        => $this->customer_name,
            'phone_number'         => $this->phone_number,
            'shipping_address'     => $this->shipping_address,
            'utm_source'           => $this->utm_source,
            'invoice_number'       => $this->invoice_number,
            'ip_address'           => $this->ip_address,
            'order_date'           => $this->order_date,
            'buy_price'            => $this->buy_price,
            'mrp'                  => $this->mrp,
            'discount'             => $this->discount,
            'sell_price'           => $this->sell_price,
            'delivery_charge'      => $this->delivery_charge,
            'total_payable_amount' => $this->total_payable_amount,
            'due'                  => $this->due,
            'note'                 => $this->note,
            'status'               => $this->status,

            'details'    => OrderDetailResource::collection($this->whenLoaded('details')),
            'current_status' => $this->whenLoaded('currentStatus', function () {
                return [
                    'id'   => $this->currentStatus->id,
                    'name' => $this->currentStatus->name,
                ];
            }),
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
            'courier' => $this->whenLoaded('courier', function () {
                return [
                    'id'   => $this->courier->id,
                    'name' => $this->courier->name,
                ];
            }),

            'created_at' => $this->created_at,
        ];
    }
}
