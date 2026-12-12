<?php

namespace App\Services\Order;

use App\Models\Order\Order;

class LatestOrderService
{
    public function __construct(protected Order $model){}

    public function index()
    {
        $orders = $this->model
        ->with([
            'details',
            'currentStatus:id,name',
            'customerType:id,name',
            'orderSource:id,name,color_code',
            'deliveryGateway:id,name',
            'paymentGateway:id,name',
            'courier:id,name',
        ])
        ->latest()
        ->take(5)
        ->get();

        return $orders;
    }
}
