<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @property Table|null $table
 */
class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'table_id',
        'type',
        'status',
        'payment_status',
        'payment_method',
        'subtotal',
        'tax',
        'discount',
        'delivery_fee',
        'total',
        'notes',
        'customer_name',
        'customer_phone',
        'delivery_address',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public static function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (static::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function calculateTotals(): void
    {
        $subtotal = $this->items->sum('total_price');
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax - ($this->discount ?? 0) + ($this->delivery_fee ?? 0);

        $this->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ]);
    }

    public function getStatusBgColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50',
            'preparing' => 'bg-blue-50',
            'ready', 'served', 'delivered' => 'bg-emerald-50',
            default => 'bg-rose-50',
        };
    }

    // public function getStatusTextColorAttribute()
    // {
    //     return match ($this->status) {
    //         'pending' => 'text-amber-700',
    //         'preparing' => 'text-blue-700',
    //         'ready', 'served', 'delivered' => 'text-emerald-700',
    //         default => 'text-rose-700',
    //     };
    // }

    public function getStatusBorderColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'border-amber-200',
            'preparing' => 'border-blue-200',
            'ready', 'served', 'delivered' => 'border-emerald-200',
            default => 'border-rose-200',
        };
    }

    // In Order.php
    public function getStatusTextColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'text-amber-500',
            'preparing' => 'text-blue-500',
            'ready', 'served', 'delivered' => 'text-emerald-500',
            'cancelled' => 'text-rose-500',
            default => 'text-gray-500',
        };
    }
}
