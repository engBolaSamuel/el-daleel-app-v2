<?php

namespace Modules\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Catalog\Models\Product;

class OrderItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'order_details';

    protected $guarded = [];

    protected $casts = [
        'attributes' => 'array',
    ];

    protected static function newFactory()
    {
        return \Modules\Sales\Database\Factories\OrderItemFactory::new();
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
