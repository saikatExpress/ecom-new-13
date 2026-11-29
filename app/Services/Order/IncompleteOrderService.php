<?php

namespace App\Services\Order;

use App\Enums\StatusEnum;
use App\Exceptions\CustomException;
use App\Models\Order\CustomerType;
use App\Models\Order\DeliveryGateway;
use App\Models\Order\IncompleteOrder;
use App\Models\Order\IncompleteOrderDetail;
use App\Models\Order\Order;
use App\Models\Product\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IncompleteOrderService
{
    public function __construct(protected IncompleteOrder $model){}

    public function index($request)
    {
        $statusCounts = $this->model->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        $counts = [
            'pending'   => $statusCounts->get('pending', 0),
            'on_hold'   => $statusCounts->get('on_hold', 0),
            'cancelled' => $statusCounts->get('cancelled', 0),
            'converted' => $statusCounts->get('converted', 0),
            'all'       => $statusCounts->sum(),
        ];

        $query = $this->model
        ->with([
            'details',
            'customerType:id,name',
            'orderSource:id,name',
            'deliveryGateway:id,name',
            'paymentGateway:id,name',
            'convertedOrder:id',
        ])
        ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('shipping_address', 'like', "%{$search}%")
                    ->orWhere('request_key', 'like', "%{$search}%");
            });
        }

        if ($request->filled('customer_type_id')) {
            $query->where('customer_type_id', $request->customer_type_id);
        }

        if ($request->filled('order_source_id')) {
            $query->where('order_source_id', $request->order_source_id);
        }

        if ($request->filled('delivery_gateway_id')) {
            $query->where('delivery_gateway_id', $request->delivery_gateway_id);
        }

        if ($request->filled('payment_gateway_id')) {
            $query->where('payment_gateway_id', $request->payment_gateway_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $data = $query->paginate($request->input('paginate_size', 25))->withQueryString();

        return [
            'counts' => $counts,
            'data'   => $data,
        ];
    }

    public function store($request)
    {
        if (!$request->filled('request_key')) {
            throw new CustomException('Request key is required. Please refresh checkout and try again.');
        }

        $existingOrder = $this->model->where('request_key', $request->request_key)->first();

        if ($existingOrder) {
            throw new CustomException("Request Already Success");
        }

        return DB::transaction(function() use ($request) {
            $order = new $this->model();

            $previousOrderCount = Order::where('phone_number', $request->phone_number)->count();
            $customerType       = CustomerType::where('order_range', '<=', $previousOrderCount)->orderByDesc('order_range')->first();
            $deliveryGateway    = DeliveryGateway::findOrFail($request->delivery_gateway_id);


            $order->customer_type_id    = $customerType?->id;
            $order->order_source_id     = 1;
            $order->request_key         = $request->request_key;
            $order->delivery_gateway_id = $deliveryGateway->id;
            $order->delivery_charge     = $deliveryGateway->delivery_fee;
            $order->payment_gateway_id  = $request->payment_gateway_id;
            $order->customer_name       = Str::title($request->customer_name);
            $order->phone_number        = $request->phone_number;
            $order->shipping_address    = Str::title($request->shipping_address);
            $order->ip_address          = $request->ip();
            $order->utm_source          = $request->utm_source ?? NULL;

            $order->save();


            $totalBuyPrice  = 0;
            $totalMrp       = 0;
            $totalDiscount  = 0;
            $totalSellPrice = 0;

            foreach ($request->items as $item) {

                $product = Product::query()->with('variants.attributeValues.attribute')->lockForUpdate()->findOrFail($item['product_id']);

                $variant = null;

                if (!empty($item['product_variant_id'])) {

                    $variant = $product->variants()->with('attributeValues.attribute')->lockForUpdate()->find($item['product_variant_id']);

                    if (!$variant) {
                        throw new CustomException("The selected variant does not belong to product {$product->id}.");
                    }

                    if ($variant->current_stock < $item['quantity']) {
                        throw new CustomException("Insufficient stock for {$product->name}.");
                    }

                    $buyPrice  = $variant->buy_price ?? 0;
                    $mrp       = $variant->mrp;
                    $sellPrice = (!is_null($variant->offer_price) && $variant->offer_price > 0) ? $variant->offer_price : $variant->sell_price;
                    $discount  = $variant->discount_amount ?? 0;

                    $variantOptions = [];

                    foreach ($variant->attributeValues as $attributeValue) {
                        if ($attributeValue->attribute) {
                            $variantOptions[$attributeValue->attribute->name] = $attributeValue->value;
                        }
                    }

                    $variantName = collect($variantOptions)->map(fn ($value, $key) => "{$key}: {$value}")->implode(', ');
                } else {
                    if ($product->variants()->where('status', StatusEnum::ACTIVE)->exists()) {
                        throw new CustomException("Product {$product->name} requires a variant.");
                    }

                    if ($product->current_stock < $item['quantity']) {
                        throw new CustomException("Insufficient stock for {$product->name}.");
                    }

                    $buyPrice  = $product->buy_price ?? 0;
                    $mrp       = $product->mrp;
                    $sellPrice = (!is_null($product->offer_price) && $product->offer_price > 0) ? $product->offer_price : $product->sell_price;
                    $discount  = $product->discount_amount ?? 0;

                    $variantOptions = null;
                    $variantName = null;
                }

                $quantity = $item['quantity'];

                $lineBuyPrice  = $buyPrice * $quantity;
                $lineMrp       = $mrp * $quantity;
                $lineDiscount  = $discount * $quantity;
                $lineSellPrice = $sellPrice * $quantity;

                $detail = $order->details()->create([
                    'product_id'         => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name'       => $product->name,
                    'product_sku'        => $product->sku,
                    'product_img_path'   => $product->img_path,
                    'variant_name'       => $variantName,
                    'variant_sku'        => $variant?->sku,
                    'variant_options'    => $variantOptions,
                    'quantity'           => $quantity,
                    'buy_price'          => $buyPrice,
                    'mrp'                => $mrp,
                    'sell_price'         => $sellPrice,
                    'discount'           => $discount,
                ]);

                $totalBuyPrice  += $lineBuyPrice;
                $totalMrp       += $lineMrp;
                $totalDiscount  += $lineDiscount;
                $totalSellPrice += $lineSellPrice;
            }

            $netOrderAmount = $totalSellPrice;

            $totalPayableAmount = $netOrderAmount - $order->special_discount - $order->coupon_discount + $order->delivery_charge + $order->additional_cost;

            $due = max($totalPayableAmount - $order->advanced_payment,0);

            $order->update([
                'buy_price'            => $totalBuyPrice,
                'mrp'                  => $totalMrp,
                'discount'             => $totalDiscount,
                'sell_price'           => $totalSellPrice,
                'net_order_amount'     => $netOrderAmount,
                'total_payable_amount' => $totalPayableAmount,
                'due'                  => $due,
            ]);

            return $order;
        });
    }

    public function show($id)
    {
        return $this->model
        ->with([
            'details',
            'customerType',
            'orderSource',
            'deliveryGateway',
            'paymentGateway',
            'convertedOrder',
        ])
        ->findOrFail($id);
    }

    public function update($request, $id)
    {
        return DB::transaction(function () use ($request, $id) {

            $incompleteOrder = $this->model->lockForUpdate()->findOrFail($id);

            if ($incompleteOrder->status === 'converted') {
                throw new CustomException('Converted order cannot be updated.');
            }

            $incompleteOrder->fill($request->validated());

            $incompleteOrder->save();

            return $incompleteOrder->load([
                'details',
                'customerType',
                'orderSource',
                'deliveryGateway',
                'paymentGateway',
                'convertedOrder',
            ]);
        });
    }
    public function destroy($id)
    {
        return DB::transaction(function () use ($id) {

            $incompleteOrder = $this->model->with('details')->lockForUpdate()->findOrFail($id);

            if ($incompleteOrder->status === 'converted') {
                throw new CustomException('Converted order cannot be deleted.');
            }

            $incompleteOrder->details()->delete();

            $incompleteOrder->delete();

            return true;
        });
    }

    public function bulkDelete(array $ids)
    {
        return DB::transaction(function () use ($ids) {

            $orders = $this->model->whereIn('id', $ids)->lockForUpdate()->get(['id', 'status']);

            $deletableIds = $orders->where('status', '!=', 'converted')->pluck('id');

            $skippedCount = $orders->count() - $deletableIds->count();

            if ($deletableIds->isEmpty()) {
                return [
                    'deleted_count' => 0,
                    'skipped_count' => $skippedCount,
                ];
            }

            IncompleteOrderDetail::query()->whereIn('incomplete_order_id', $deletableIds)->delete();

            $deletedCount = $this->model->whereIn('id', $deletableIds)->delete();

            return [
                'deleted_count' => $deletedCount,
                'skipped_count' => $skippedCount,
            ];
        });
    }
}
