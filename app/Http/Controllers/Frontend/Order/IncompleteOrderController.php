<?php

namespace App\Http\Controllers\Frontend\Order;

use App\Http\Controllers\BaseController;
use App\Services\Order\IncompleteOrderService;
use App\Http\Requests\Frontend\Order\IncompleteOrderRequest;

class IncompleteOrderController extends BaseController
{
    public function __construct(protected IncompleteOrderService $service){}

    public function store(IncompleteOrderRequest $request)
    {
        $incompleteOrder = $this->service->store($request);

        return $this->sendResponse($incompleteOrder, "Order marked as incomplete success");
    }
}
