<?php

namespace Modules\Recruitment\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class JobApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'users_jobs';

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\Recruitment\Database\Factories\JobApplicationFactory::new();
    }

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
