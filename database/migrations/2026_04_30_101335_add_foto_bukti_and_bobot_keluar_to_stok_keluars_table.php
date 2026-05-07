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
        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->decimal('bobot_keluar', 10, 2)->after('qty_keluar');
            $table->string('foto_bukti')->nullable()->after('catatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->dropColumn(['bobot_keluar', 'foto_bukti']);
        });
    }
};
