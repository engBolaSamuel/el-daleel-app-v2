<?php

namespace Modules\Catalog\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Catalog\Models\Product;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }
}
