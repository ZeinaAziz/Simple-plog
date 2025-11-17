<?php

namespace App\Models\V1;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'category_id',
        'author_id',
        'status',
        'published_at'
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    } 

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

     protected static function booted()
    {
        static::deleting(function ($post) {
            if ($post->isForceDeleting()) {
                $post->comments()->forceDelete();
            } else {
                $post->comments()->delete();
            }
        });


        static::restoring(function ($post) {
            $post->comments()->restore();
        });
    }
}
