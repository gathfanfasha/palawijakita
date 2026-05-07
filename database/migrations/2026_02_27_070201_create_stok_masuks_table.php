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
    Schema::create('stok_masuks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
        $table->foreignId('petani_id')->constrained('petanis')->onDelete('cascade');
        $table->string('no_label')->unique();
        $table->integer('qty_awal');
        $table->integer('qty_sisa');
        $table->decimal('bobot_tersisa', 10, 2);
        $table->date('tgl_masuk');
        $table->date('tanggal_kadaluarsa');
        $table->string('foto_bukti')->nullable();
        $table->enum('status_bayar', ['lunas', 'hutang']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_masuks');
    }
};
