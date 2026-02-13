<?php

namespace Modules\Sales\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Sales\Models\Order;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }
}
