<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stok_keluars', function (Blueprint $table) {
            // Menambahkan kolom catatan yang boleh kosong (nullable)
            $table->string('catatan')->nullable()->after('tgl_keluar');
        });
    }

    public function down(): void
    {
        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->dropColumn('catatan');
        });
    }
};