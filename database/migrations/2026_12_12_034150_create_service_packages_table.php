<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')
                  ->constrained('services')
                  ->cascadeOnDelete();
            $table->string('name');                          // Contoh: Basic, Standard, UI Design Starter, Start Up
            $table->string('subtitle')->nullable();          // Contoh: (Kontrak 1 Bulan), (Minimal Kontrak 3 Bulan)
            $table->string('price_prefix')->nullable();      // Contoh: Mulai dari (kosongkan jika harga tetap)
            $table->string('price');                         // Contoh: 500.000, 1.500.000
            $table->text('features');                        // Daftar fitur per baris baru (Enter)
            $table->string('note')->nullable();              // Contoh: *Syarat & ketentuan berlaku
            $table->boolean('is_popular')->default(false);   // Penanda paket unggulan/rekomendasi
            $table->integer('order_position')->default(1);   // Urutan tampil kartu paket
            $table->boolean('is_active')->default(true);     // Status aktif / draft
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};