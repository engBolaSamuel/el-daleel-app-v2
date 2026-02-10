<?php

namespace Modules\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transactions';

    protected $guarded = [];

    protected $casts = [
        'payload' => 'array',
    ];

    protected static function newFactory()
    {
        return \Modules\Sales\Database\Factories\TransactionFactory::new();
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
