<?php

namespace Modules\Geography\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Geography\Models\Center;

class CenterRepository extends BaseRepository implements CenterRepositoryInterface
{
    public function __construct(Center $model)
    {
        parent::__construct($model);
    }
}
