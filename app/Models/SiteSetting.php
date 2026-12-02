<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    const CREATED_AT = null;

    protected $fillable = [
        'id', 'site_name', 'site_tagline', 'site_description', 'logo_light', 'logo_dark', 'favicon',
        'default_bg_image', 'primary_color', 'secondary_color', 'background_color',
        'font_heading', 'font_body', 'border_radius', 'header_style',
        'contact_email', 'contact_phone', 'whatsapp_number',
        'office_address', 'google_maps_embed', 'social_links', 'footer_text',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }
}
