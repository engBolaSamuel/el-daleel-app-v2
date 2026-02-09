<?php

namespace Modules\Geography\Services;

use App\Core\Services\BaseService;
use Modules\Geography\Repositories\AreaRepositoryInterface;

class AreaService extends BaseService
{
    protected $repository;

    public function __construct(AreaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
