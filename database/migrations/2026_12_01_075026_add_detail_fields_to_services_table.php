<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->longText('detail_content')->nullable();
        });

        // Isi otomatis kolom slug untuk data layanan yang sudah ada sebelumnya
        $existingServices = DB::table('services')->get();
        foreach ($existingServices as $service) {
            $baseSlug = Str::slug($service->title ?? 'layanan');
            $slug = $baseSlug;
            $counter = 1;

            while (DB::table('services')->where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            DB::table('services')
                ->where('id', $service->id)
                ->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['slug', 'detail_content']);
        });
    }
};