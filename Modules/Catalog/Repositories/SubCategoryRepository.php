<?php

namespace Modules\Catalog\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Catalog\Models\SubCategory;

class SubCategoryRepository extends BaseRepository implements SubCategoryRepositoryInterface
{
    public function __construct(SubCategory $model)
    {
        parent::__construct($model);
    }
}
