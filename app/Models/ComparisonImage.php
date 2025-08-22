<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComparisonImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'comparison_session_id',
        'image_path',
        'alt_text',
        'position',
        'product_name'
    ];

    protected $casts = [
        'position' => 'integer'
    ];

    public function comparisonSession()
    {
        return $this->belongsTo(ComparisonSession::class);
    }

    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
