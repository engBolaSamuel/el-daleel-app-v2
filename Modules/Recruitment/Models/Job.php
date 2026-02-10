<?php

namespace Modules\Recruitment\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Catalog\Models\Merchant;

class Job extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'merchant_jobs';

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function newFactory()
    {
        return \Modules\Recruitment\Database\Factories\JobFactory::new();
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }
}
