<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'stock',
        'status',
        'category_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    
    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id')->orderBy('order');
    }

    
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class, 'product_id')->where('is_primary', true);
    }

    
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

   
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

   
    public function isInStock()
    {
        return $this->stock > 0;
    }

    
    public function getRouteKeyName()
    {
        return 'slug';
    }
}

