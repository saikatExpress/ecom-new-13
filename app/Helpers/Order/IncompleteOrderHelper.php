<?php

namespace App\Helpers\Order;

use App\Models\Order\IncompleteOrder;
use App\Models\Order\IncompleteOrderDetail;

class IncompleteOrderHelper
{
    public static function deleteByPhone(string $phoneNumber): void
    {
        $incompleteOrders = IncompleteOrder::query()
        ->where('phone_number', $phoneNumber)
        ->where('status', '!=', 'converted')
        ->lockForUpdate()
        ->get(['id']);

        if ($incompleteOrders->isEmpty()) {
            return;
        }

        $ids = $incompleteOrders->pluck('id');

        IncompleteOrderDetail::query()->whereIn('incomplete_order_id', $ids)->delete();

        IncompleteOrder::query()->whereIn('id', $ids)->delete();
    }
}
