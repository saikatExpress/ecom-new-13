<?php

namespace App\Http\Controllers\Backend\Order;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Backend\Order\UpdateIncompleteOrderRequest;
use App\Services\Order\IncompleteOrderService;
use App\Http\Resources\Backend\Order\IncompleteOrderCollection;
use App\Http\Resources\Backend\Order\IncompleteOrderResource;

class IncompleteOrderController extends BaseController
{
    public function __construct(protected IncompleteOrderService $service){}

    public function index(Request $request)
    {
        // $this->authorizePermission($request->user(), 'incomplete-order-read', 'You dont have permission for read this');

        $result = $this->service->index($request);

        $incompleteOrders = new IncompleteOrderCollection($result['data']);

        $incompleteOrders->additionalData(['counts' => $result['counts'],]);

        return $this->sendResponse(
            $incompleteOrders,
            "Incomplete Orders"
        );
    }

    public function show(Request $request, $id)
    {
        $this->authorizePermission($request->user(), 'incomplete-order-read', 'You dont have permission for show this');

        $result = $this->service->show($id);

        $incompleteOrder = new IncompleteOrderResource($result);


        return $this->sendResponse($incompleteOrder,"Incomplete Order Show");
    }

    public function update(UpdateIncompleteOrderRequest $request, $id)
    {
        $this->authorizePermission($request->user(), 'incomplete-order-update', 'You dont have permission for update this');

        $result = $this->service->update($request, $id);

        $incompleteOrder = new IncompleteOrderResource($result);


        return $this->sendResponse($incompleteOrder,"Incomplete Order Update Successfully");
    }

    public function destroy(Request $request, $id)
    {
        $this->authorizePermission($request->user(), 'incomplete-order-delete', 'You dont have permission for delete this');

        $this->service->destroy($id);


        return $this->sendResponse([],"Incomplete Order Delete Successfully");
    }

    public function bulkDelete(Request $request)
    {
        $this->authorizePermission($request->user(), 'incomplete-order-delete', 'You dont have permission for delete this');

        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:incomplete_orders,id'],
        ]);

        $this->service->bulkDelete($validated['ids']);

        return $this->sendResponse([],"Orders Delete Successfully");
    }
}
