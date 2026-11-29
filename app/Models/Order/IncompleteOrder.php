<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncompleteOrder extends Model
{
    protected $guarded = ['id'];

    // Relations
    public function details(): HasMany
    {
        return $this->hasMany(\App\Models\Order\IncompleteOrderDetail::class,'incomplete_order_id','id');
    }

    public function customerType(): BelongsTo
    {
        return $this->belongsTo(CustomerType::class, 'customer_type_id');
    }

    public function orderSource(): BelongsTo
    {
        return $this->belongsTo(OrderSource::class, 'order_source_id');
    }

    public function deliveryGateway(): BelongsTo
    {
        return $this->belongsTo(DeliveryGateway::class, 'delivery_gateway_id');
    }

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class, 'payment_gateway_id');
    }

    public function convertedOrder() : BelongsTo
    {
        return $this->belongsTo(Order::class, 'converted_order_id');
    }
}
