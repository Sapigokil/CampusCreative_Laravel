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
    Schema::create('footer_settings', function (Blueprint $table) {
        $table->id();
        $table->text('description')->nullable();
        $table->text('address')->nullable(); // Diubah ke text untuk alamat multi-baris
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->string('whatsapp_url')->nullable();
        $table->string('instagram_url')->nullable();
        $table->string('tiktok_url')->nullable();
        $table->string('youtube_url')->nullable();
        $table->string('linkedin_url')->nullable();
        $table->string('copyright_text')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_settings');
    }
};
