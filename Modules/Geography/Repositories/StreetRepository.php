<?php

namespace Modules\Geography\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Geography\Models\Street;

class StreetRepository extends BaseRepository implements StreetRepositoryInterface
{
    public function __construct(Street $model)
    {
        parent::__construct($model);
    }
}
