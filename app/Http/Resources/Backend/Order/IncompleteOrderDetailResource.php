<?php

namespace App\Http\Resources\Backend\Order;

use App\Helpers\File\FileUrlHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncompleteOrderDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'incomplete_order_id' => $this->incomplete_order_id,
            'product_id'          => $this->product_id,
            'product_name'        => $this->product_name,
            'product_sku'         => $this->product_sku,
            'product_img_path'    => FileUrlHelper::url($this->product_img_path),
            'product_variant_id'  => $this->product_variant_id,
            'variant_name'        => $this->variant_name,
            'variant_sku'         => $this->variant_sku,
            'variant_options'     => $this->variant_options,
            'quantity'            => $this->quantity,
            'buy_price'           => $this->buy_price,
            'mrp'                 => $this->mrp,
            'discount'            => $this->discount,
            'sell_price'          => $this->sell_price,
        ];
    }
}
