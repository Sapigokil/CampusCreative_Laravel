<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'thumbnail',
        'title',
        'slug',
        'features',
        'detail_content',
        'price',
        'price_strike',
        'button_url',
        'order_position',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function ($service) {
            if (empty($service->slug) || $service->isDirty('title')) {
                $service->slug = Str::slug($service->title);
            }
        });
    }

    public function packages()
    {
        return $this->hasMany(ServicePackage::class)->orderBy('order_position', 'asc');
    }
}