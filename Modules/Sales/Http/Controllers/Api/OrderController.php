<?php

namespace Modules\Sales\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Sales\Data\CreateOrderData;
use Modules\Sales\Data\OrderResource;
use Modules\Sales\Data\UpdateOrderData;
use Modules\Sales\Models\Order;
use Modules\Sales\Services\OrderService;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $orders = Order::withCount('items')->get();
        
        return response()->json([
            'data' => OrderResource::collect($orders),
        ]);
    }

    public function store(CreateOrderData $data): JsonResponse
    {
        $order = $this->service->createOrder($data);
        $order->loadCount('items');
        
        return response()->json([
            'data' => OrderResource::from($order),
            'message' => 'Order created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::withCount('items')->findOrFail($id);
        
        return response()->json([
            'data' => OrderResource::from($order),
        ]);
    }

    public function update(int $id, UpdateOrderData $data): JsonResponse
    {
        $order = $this->service->updateOrder($id, $data);
        $order->loadCount('items');
        
        return response()->json([
            'data' => OrderResource::from($order),
            'message' => 'Order updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteOrder($id);
        
        return response()->json([
            'message' => 'Order deleted successfully',
        ]);
    }
}
