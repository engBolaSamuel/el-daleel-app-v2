<?php

namespace Modules\Sales\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Sales\Data\CreateOrderItemData;
use Modules\Sales\Data\OrderItemResource;
use Modules\Sales\Data\UpdateOrderItemData;
use Modules\Sales\Models\OrderItem;
use Modules\Sales\Services\OrderItemService;

class OrderItemController extends Controller
{
    public function __construct(
        protected OrderItemService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $items = OrderItem::all();
        
        return response()->json([
            'data' => OrderItemResource::collect($items),
        ]);
    }

    public function store(CreateOrderItemData $data): JsonResponse
    {
        $item = $this->service->createOrderItem($data);
        
        return response()->json([
            'data' => OrderItemResource::from($item),
            'message' => 'Order item created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = OrderItem::findOrFail($id);
        
        return response()->json([
            'data' => OrderItemResource::from($item),
        ]);
    }

    public function update(int $id, UpdateOrderItemData $data): JsonResponse
    {
        $item = $this->service->updateOrderItem($id, $data);
        
        return response()->json([
            'data' => OrderItemResource::from($item),
            'message' => 'Order item updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteOrderItem($id);
        
        return response()->json([
            'message' => 'Order item deleted successfully',
        ]);
    }
}
