<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Order status constants
    public const STATUS_PENDING = 'pending';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_CONFIRMED = 'confirmed';


    // Array of all statuses for validation and reference
    public static function getStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_CANCELLED,
            self::STATUS_CONFIRMED,
        ];
    }
    protected $fillable = [
        'user_id',
        'total_amount',
        'status'
    ];
    protected $casts = [
        'total_amount' => 'float',
    ];
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
