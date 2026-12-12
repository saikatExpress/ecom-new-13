<?php

namespace App\Http\Controllers\Backend\Order;

use App\Http\Controllers\BaseController;
use App\Http\Resources\Backend\Order\LatestOrderResource;
use App\Services\Order\LatestOrderService;

class LatestOrderController extends BaseController
{
    public function __construct(protected LatestOrderService $service){}

    public function index()
    {
        $orders = $this->service->index();

        $orders = LatestOrderResource::collection($orders);

        return $this->sendResponse($orders, "Latest Orders");
    }
}
