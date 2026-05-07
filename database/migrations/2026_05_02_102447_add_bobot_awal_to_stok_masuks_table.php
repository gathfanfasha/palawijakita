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
            $table->decimal('bobot_awal', 10, 2)->after('qty_sisa')->default(0);
        });
        
        // Sync existing records if any (though DB is mostly fresh)
        DB::statement('UPDATE stok_masuks SET bobot_awal = bobot_tersisa');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dropColumn('bobot_awal');
        });
    }
};
