<?php

namespace Modules\Geography\Services;

use App\Core\Services\BaseService;
use Modules\Geography\Repositories\ProvinceRepositoryInterface;

class ProvinceService extends BaseService
{
    protected $repository;

    public function __construct(ProvinceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllProvinces()
    {
        return $this->repository->all();
    }

    public function createProvince(array $data)
    {
        return $this->repository->create($data);
    }

    // Add other business logic methods here
}
