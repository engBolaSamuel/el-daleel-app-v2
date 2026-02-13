<?php

namespace Modules\Sales\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Sales\Models\OrderItem;

class OrderItemRepository extends BaseRepository implements OrderItemRepositoryInterface
{
    public function __construct(OrderItem $model)
    {
        parent::__construct($model);
    }
}
