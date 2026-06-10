<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'product_name', 'barcode',
        'buy_price', 'sell_price', 'stock'
    ];

    protected $casts = [
        'buy_price' => 'decimal:2',
        'sell_price' => 'decimal:2',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function transactionDetails() { return $this->hasMany(TransactionDetail::class); }
}