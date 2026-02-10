<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'merchants_categories';

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\Catalog\Database\Factories\CategoryFactory::new();
    }

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id');
    }

    public function merchants()
    {
        return $this->hasManyThrough(Merchant::class, SubCategory::class);
    }
}
