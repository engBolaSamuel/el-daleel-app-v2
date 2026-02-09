<?php

namespace Modules\Geography\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Geography\Models\Area;

class AreaRepository extends BaseRepository implements AreaRepositoryInterface
{
    public function __construct(Area $model)
    {
        parent::__construct($model);
    }
}
