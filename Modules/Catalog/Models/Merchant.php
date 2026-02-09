<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Modules\Geography\Models\Street;

class Merchant extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'merchants';

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\Catalog\Database\Factories\MerchantFactory::new();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function street()
    {
        return $this->belongsTo(Street::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'merchant_id');
    }
}
