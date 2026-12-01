<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', ['settings' => SiteSetting::first() ?? new SiteSetting]);
    }

    public function update(Request $request)
    {
        $settings = SiteSetting::first() ?? new SiteSetting;

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:150'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'site_description' => ['nullable', 'string'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'background_color' => ['nullable', 'string', 'max:20'],
            'font_heading' => ['nullable', 'string', 'max:100'],
            'font_body' => ['nullable', 'string', 'max:100'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'office_address' => ['nullable', 'string'],
            'google_maps_embed' => ['nullable', 'string'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'social_instagram' => ['nullable', 'string', 'max:255'],
            'social_linkedin' => ['nullable', 'string', 'max:255'],
            'social_facebook' => ['nullable', 'string', 'max:255'],
            'social_youtube' => ['nullable', 'string', 'max:255'],
            'logo_light' => ['nullable', 'image', 'max:2048'],
            'logo_dark' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['social_links'] = array_filter([
            'instagram' => $request->input('social_instagram'),
            'linkedin' => $request->input('social_linkedin'),
            'facebook' => $request->input('social_facebook'),
            'youtube' => $request->input('social_youtube'),
        ]) ?: null;

        foreach (['logo_light', 'logo_dark', 'favicon'] as $field) {
            if ($file = $request->file($field)) {
                if ($settings->$field) {
                    Storage::disk('public')->delete($settings->$field);
                }
                $data[$field] = $file->store('settings', 'public');
            }
        }

        SiteSetting::updateOrCreate(['id' => 1], $data);

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
