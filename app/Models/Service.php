<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'icon',        // Sesuaikan jika nama kolom gambar/ikon Anda berbeda (misal: image / thumbnail)
        'image',
        'price',
        'description',
        'features',    // Sesuaikan dengan nama kolom poin ringkas di tabel Anda
        'detail_content',
    ];

    protected static function booted(): void
    {
        static::saving(function (Service $service) {
            if (empty($service->slug) || $service->isDirty('title')) {
                $baseSlug = Str::slug($service->title);
                $slug = $baseSlug;
                $counter = 1;

                while (static::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $service->slug = $slug;
            }
        });
    }
    public function packages()
    {
        return $this->hasMany(ServicePackage::class)->orderBy('order_position', 'asc');
    }
}