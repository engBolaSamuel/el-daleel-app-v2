<?php

namespace Modules\Geography\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Area extends Model
{
    use SoftDeletes, HasFactory;

    protected static function newFactory()
    {
        return \Modules\Geography\Database\Factories\AreaFactory::new();
    }

    protected $guarded = [];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function centers()
    {
        return $this->hasMany(Center::class);
    }
}
