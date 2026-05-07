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
    Schema::create('hutangs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('stok_masuk_id')->constrained('stok_masuks')->onDelete('cascade');
        $table->integer('total_tagihan');
        $table->integer('sisa_tagihan');
        $table->enum('status', ['waiting_confirmation', 'disputed', 'belum_lunas', 'lunas'])->default('waiting_confirmation');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hutangs');
    }
};
