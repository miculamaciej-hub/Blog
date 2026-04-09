<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'author',
        'is_published',
        'photo',
        'lead',
        'likes',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', 1);
    }

    public function scopeSearch($query, ?string $term)
    {
        if ($term) {
            $query->where('title', 'like', "%{$term}%");
        }
        return $query;
    }
}