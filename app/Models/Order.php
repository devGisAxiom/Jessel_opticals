<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'order_date',
        'customer_name',
        'customer_email',
        'customer_phone',
        'subtotal',
        'discount',
        'total_amount',
        'payment_status',
        'order_status',
        'notes'
    ];

    protected $casts = [
        'order_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                // Generate a temporary order number that will be updated after creation
                $tempNumber = 'TEMP-' . time();
                $order->order_number = $tempNumber;
            }
        });
        
        static::created(function ($order) {
            if (str_starts_with($order->order_number, 'TEMP-')) {
                $order->order_number = 'ORD-' . date('Y') . '-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);
                $order->save();
            }
        });
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending($query)
    {
        return $query->where('order_status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('order_status', 'completed');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function calculateTotals()
    {
        $subtotal = $this->items->sum('total_amount');
        $this->subtotal = $subtotal;
        $this->total_amount = $subtotal - $this->discount;
        $this->save();
    }
}
