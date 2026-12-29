<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    use HasFactory;

    protected $table = 'footer_settings';

    protected $fillable = [
        'description',
        'address',
        'phone',
        'email',
        'whatsapp_url',
        'instagram_url',
        'tiktok_url',
        'youtube_url',
        'linkedin_url',
        'copyright_text',
    ];
    public function getSocialLinksAttribute(): array
    {
        return array_filter([
            'Instagram' => $this->instagram_url,
            'TikTok'    => $this->tiktok_url,
            'YouTube'   => $this->youtube_url,
            'LinkedIn'  => $this->linkedin_url,
        ]);
    }
}
