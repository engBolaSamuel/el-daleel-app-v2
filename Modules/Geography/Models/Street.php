<?php

namespace Modules\Geography\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Street extends Model
{
    use SoftDeletes, HasFactory;

    protected static function newFactory()
    {
        return \Modules\Geography\Database\Factories\StreetFactory::new();
    }

    protected $guarded = [];

    public function center()
    {
        return $this->belongsTo(Center::class);
    }
}
