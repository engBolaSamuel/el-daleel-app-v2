<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubCategory extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'merchants_sub_categories';

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\Catalog\Database\Factories\SubCategoryFactory::new();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function merchants()
    {
        return $this->hasMany(Merchant::class, 'sub_category_id');
    }
}
