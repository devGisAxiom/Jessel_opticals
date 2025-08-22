<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_number',
        'product_id',
        'vendor_id',
        'user_id',
        'purchase_date',
        'quantity',
        'buying_price',
        'selling_price',
        'total_amount',
        'notes',
        'status'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'quantity' => 'integer',
        'buying_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($purchase) {
            if (empty($purchase->purchase_number)) {
                // Generate a temporary purchase number that will be updated after creation
                $tempNumber = 'TEMP-' . time();
                $purchase->purchase_number = $tempNumber;
            }
            
            if (empty($purchase->purchase_date)) {
                $purchase->purchase_date = now();
            }
        });
        
        static::created(function ($purchase) {
            if (str_starts_with($purchase->purchase_number, 'TEMP-')) {
                $purchase->purchase_number = 'PUR-' . date('Y') . '-' . str_pad($purchase->id, 6, '0', STR_PAD_LEFT);
                $purchase->save();
            }
        });
    }
}
