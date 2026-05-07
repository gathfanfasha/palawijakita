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
        Schema::table('barangs', function (Blueprint $bluePrint) {
            $bluePrint->integer('alert_before_expiry')->default(7)->after('masa_simpan_hari');
            $bluePrint->integer('max_storage_days')->default(30)->after('alert_before_expiry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $bluePrint) {
            $bluePrint->dropColumn(['alert_before_expiry', 'max_storage_days']);
        });
    }
};
