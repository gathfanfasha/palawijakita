<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('petanis', function (Blueprint $table) {
            // Menambahkan kolom kontak setelah nama_petani
            $table->string('kontak')->after('nama_petani')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('petanis', function (Blueprint $table) {
            $table->dropColumn('kontak');
        });
    }
};