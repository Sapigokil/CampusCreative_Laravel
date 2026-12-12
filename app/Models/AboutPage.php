<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'story_title',
        'story_content',
        'story_image',
        'why_title',
        'why_content',
        'vision_text',
        'mission_items',
        'cta_title',
        'cta_subtitle',
        'cta_button_text',
        'cta_button_url',
    ];
}