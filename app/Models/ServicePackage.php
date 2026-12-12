<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'name',
        'subtitle',
        'price_prefix',
        'price',
        'features',
        'note',
        'is_popular',
        'order_position',
        'is_active',
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'is_active'  => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function getFormattedPriceAttribute()
    {
        $clean = str_replace(['.', ','], '', $this->price);

        if (is_numeric($clean)) {
            return number_format((float) $clean, 0, ',', '.');
        }

        return $this->price;
    }
}