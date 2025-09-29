<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    use HasFactory;

    protected $table = 'homepage_settings';

    protected $fillable = [
        'hero_background',
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'hero_cta_url',
        'about_section',
        'featured_programs',
        'testimonials_section',
        'statistics_section',
    ];

    protected $casts = [
        'about_section' => 'array',
        'featured_programs' => 'array',
        'testimonials_section' => 'array',
        'statistics_section' => 'array',
    ];
}
