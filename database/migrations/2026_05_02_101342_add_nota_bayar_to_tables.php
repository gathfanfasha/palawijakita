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
            $table->decimal('total_bayar', 15, 2)->nullable()->after('status_bayar');
            $table->string('nota_bayar')->nullable()->after('total_bayar');
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('nota_bayar')->nullable()->after('nominal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dropColumn(['total_bayar', 'nota_bayar']);
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn('nota_bayar');
        });
    }
};
