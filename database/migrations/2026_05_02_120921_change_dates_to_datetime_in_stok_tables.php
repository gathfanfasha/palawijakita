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
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dateTime('tgl_masuk')->change();
        });

        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->dateTime('tgl_keluar')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->date('tgl_masuk')->change();
        });

        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->date('tgl_keluar')->change();
        });
    }
};
