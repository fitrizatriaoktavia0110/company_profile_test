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
        Schema::create('careers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('created_by')->nullable()->index('careers_created_by_foreign')->comment('ID user (HR Manager/Admin) yang membuat');
            $table->string('title', 150);
            $table->string('slug', 150)->unique();
            $table->string('department', 100)->nullable()->comment('Misal: IT, Marketing, Finance');
            $table->string('location', 150)->default('Onsite');
            $table->enum('employment_type', ['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance'])->default('Full-time');
            $table->string('salary_range', 100)->nullable()->comment('Opsional, misal: Rp 5jt - 8jt atau Kompetitif');
            $table->longText('description');
            $table->longText('requirements');
            $table->text('benefits')->nullable();
            $table->string('application_email', 150)->nullable();
            $table->string('application_url')->nullable()->comment('Jika diarahkan ke Google Form/LinkedIn');
            $table->date('deadline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};
