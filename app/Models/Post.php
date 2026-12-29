<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'meta_title',
        'slug',
        'featured_image',
        'og_image',
        'content',
        'excerpt',
        'meta_description',
        'canonical_url',
        'tags',
        'status',
        'no_index',
        'reading_time'
    ];

    protected $casts = [
        'no_index' => 'boolean',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getSeoTitleAttribute(): string
    {
        return !empty($this->meta_title)
            ? $this->meta_title
            : $this->title;
    }

    public function getSeoDescriptionAttribute(): string
    {
        if (!empty($this->meta_description)) {
            return $this->meta_description;
        }

        if (!empty($this->excerpt)) {
            return Str::limit(strip_tags($this->excerpt), 160);
        }

        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->content))), 160);
    }

    public function getSeoImageAttribute(): string
    {
        if (!empty($this->og_image)) {
            return asset('storage/' . ltrim($this->og_image, '/'));
        }

        if (!empty($this->featured_image)) {
            return asset('storage/' . ltrim($this->featured_image, '/'));
        }

        return asset('storage/logo.png');
    }
}