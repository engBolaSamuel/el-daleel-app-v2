<?php

namespace Modules\Sales\Services;

use App\Core\Services\BaseService;
use Modules\Sales\Data\CreateOrderItemData;
use Modules\Sales\Data\UpdateOrderItemData;
use Modules\Sales\Models\OrderItem;
use Modules\Sales\Repositories\OrderItemRepositoryInterface;

class OrderItemService extends BaseService
{public function getAllOrderItems()
    {
        return OrderItem::all();
    }

    public function createOrderItem(CreateOrderItemData $data): OrderItem
    {
        return OrderItem::create($data->toArray());
    }

    public function updateOrderItem(int $id, UpdateOrderItemData $data): OrderItem
    {
        $item = OrderItem::findOrFail($id);
        $item->update($data->toArray());
        return $item->fresh();
    }

    public function deleteOrderItem(int $id): bool
    {
        $orderItem = OrderItem::findOrFail($id);
        return $orderItem->delete();
    }
}
