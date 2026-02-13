<?php

namespace Modules\Catalog\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Catalog\Models\Category;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }
}
