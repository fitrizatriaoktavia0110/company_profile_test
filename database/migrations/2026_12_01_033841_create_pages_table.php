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
        Schema::create('pages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 150)->comment('Contoh: Beranda, Tentang, Layanan, dll');
            $table->string('slug', 150)->unique()->comment('URL ramah SEO, contoh: tentang-kami');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('banner_image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
