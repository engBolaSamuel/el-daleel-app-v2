<?php

namespace Modules\Sales\Services;

use App\Core\Services\BaseService;
use Modules\Sales\Data\CreateOrderData;
use Modules\Sales\Data\UpdateOrderData;
use Modules\Sales\Models\Order;
use Modules\Sales\Repositories\OrderRepositoryInterface;

class OrderService extends BaseService
{public function getAllOrders()
    {
        return Order::all();
    }

    public function createOrder(CreateOrderData $data): Order
    {
        return Order::create($data->toArray());
    }

    public function updateOrder(int $id, UpdateOrderData $data): Order
    {
        $order = Order::findOrFail($id);
        $order->update($data->toArray());
        return $order->fresh();
    }

    public function deleteOrder(int $id): bool
    {
        $order = Order::findOrFail($id);
        return $order->delete();
    }
}
