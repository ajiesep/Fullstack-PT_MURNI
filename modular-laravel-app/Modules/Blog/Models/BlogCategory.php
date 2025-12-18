<?php

namespace Modules\Blog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    
    public function posts()
    {
        return $this->hasMany(BlogPost::class, 'category_id');
    }

    
    public function getPublishedPostsCountAttribute()
    {
        return $this->posts()->published()->count();
    }

    
    public function getRouteKeyName()
    {
        return 'slug';
    }
}