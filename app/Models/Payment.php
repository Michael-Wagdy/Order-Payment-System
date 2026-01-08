<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    public const STATUS_PENDING = 'pending';
    public const STATUS_CANCELLED = 'cancelled';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_SUCCESS,
            self::STATUS_FAILED,
            self::STATUS_PENDING,
            self::STATUS_CANCELLED,
        ];
    }
    protected $fillable = [
        'order_id',
        'gateway',
        'amount',
        'status',
        'transaction_id'
    ];
    protected $casts = [
        'amount' => 'float',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
