<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id', 'transaction_code', 'total_price',
        'total_paid', 'total_return', 'transaction_date'
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'total_price' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'total_return' => 'decimal:2',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function details() { return $this->hasMany(TransactionDetail::class); }

    public static function generateCode()
    {
        $date = now()->format('Ymd');
        $last = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')->first();
        $num = $last ? (int) substr($last->transaction_code, -4) : 0;
        return "TRX-{$date}-" . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
    }
}