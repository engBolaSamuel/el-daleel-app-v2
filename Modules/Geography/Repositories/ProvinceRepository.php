<?php

namespace Modules\Geography\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Geography\Models\Province;

class ProvinceRepository extends BaseRepository implements ProvinceRepositoryInterface
{
    public function __construct(Province $model)
    {
        parent::__construct($model);
    }
}
