<?php

namespace Modules\Geography\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Center extends Model
{
    use SoftDeletes, HasFactory;

    protected static function newFactory()
    {
        return \Modules\Geography\Database\Factories\CenterFactory::new();
    }

    protected $guarded = [];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function streets()
    {
        return $this->hasMany(Street::class);
    }
}
