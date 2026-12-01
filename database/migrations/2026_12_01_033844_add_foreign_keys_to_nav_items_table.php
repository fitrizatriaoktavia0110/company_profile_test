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
        Schema::table('nav_items', function (Blueprint $table) {
            $table->foreign(['parent_id'])->references(['id'])->on('nav_items')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nav_items', function (Blueprint $table) {
            $table->dropForeign('nav_items_parent_id_foreign');
        });
    }
};
