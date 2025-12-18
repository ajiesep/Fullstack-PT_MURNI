<?php

namespace Modules\Blog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'status',
        'category_id',
        'author_id',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    
    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->where(function($q) {
                        $q->where('published_at', '<=', now())
                          ->orWhereNull('published_at');
                    });
    }

    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    
    public function getRouteKeyName()
    {
        return 'slug';
    }

    
    public function isPublished()
    {
        return $this->status === 'published' && 
               ($this->published_at === null || $this->published_at <= now());
    }

    
    public function getExcerptAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return substr(strip_tags($this->content), 0, 200) . '...';
    }
}