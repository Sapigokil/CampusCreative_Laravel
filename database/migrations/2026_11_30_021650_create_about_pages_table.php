<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            
            // 1. Hero Section
            $table->string('hero_title')->default('Tentang Campus Creative');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();

            // 2. Sejarah Singkat (Perjalanan Kami)
            $table->string('story_title')->default('Perjalanan Kami');
            $table->longText('story_content')->nullable();
            $table->string('story_image')->nullable();

            // 3. Mengapa Memilih Kami (Why Us)
            $table->string('why_title')->default('Mengapa Memilih Kami?');
            $table->text('why_content')->nullable();

            // 4. Visi & Misi
            $table->text('vision_text')->nullable();
            $table->text('mission_items')->nullable();

            // 5. CTA Section
            $table->string('cta_title')->default('Siap Mendigitalisasi Bisnis Anda?');
            $table->text('cta_subtitle')->nullable();
            $table->string('cta_button_text')->default('Inisiasi Konsultasi Gratis');
            $table->string('cta_button_url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};