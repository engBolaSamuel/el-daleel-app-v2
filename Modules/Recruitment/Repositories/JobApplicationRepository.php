<?php

namespace Modules\Recruitment\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Recruitment\Models\JobApplication;

class JobApplicationRepository extends BaseRepository implements JobApplicationRepositoryInterface
{
    public function __construct(JobApplication $model)
    {
        parent::__construct($model);
    }
}
