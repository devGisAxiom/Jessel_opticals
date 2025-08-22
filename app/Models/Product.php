<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'model_number',
        'name',
        'selling_price',
        'specifications',
        'current_stock',
        'low_stock_threshold',
        'status'
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'current_stock' => 'integer',
        'low_stock_threshold' => 'integer'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    


    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isLowStock()
    {
        return $this->current_stock <= $this->low_stock_threshold;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('current_stock <= low_stock_threshold');
    }
}
