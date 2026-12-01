<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('site_name', 150);
            $table->string('site_tagline')->nullable();
            $table->text('site_description')->nullable();
            $table->string('logo_light')->nullable()->comment('Logo utama untuk background terang');
            $table->string('logo_dark')->nullable()->comment('Logo alternatif untuk footer/background gelap');
            $table->string('favicon')->nullable();
            $table->string('default_bg_image')->nullable();
            $table->string('primary_color', 20)->default('#0F172A')->comment('Kode Hex warna utama');
            $table->string('secondary_color', 20)->default('#3B82F6')->comment('Kode Hex warna sekunder/aksen');
            $table->string('background_color', 20)->default('#FFFFFF');
            $table->string('font_heading', 100)->default('Inter');
            $table->string('font_body', 100)->default('Inter');
            $table->string('contact_email', 150)->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('whatsapp_number', 30)->nullable();
            $table->text('office_address')->nullable();
            $table->text('google_maps_embed')->nullable();
            $table->json('social_links')->nullable()->comment('Format JSON: {"instagram": "...", "linkedin": "..."}');
            $table->string('footer_text')->nullable();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
