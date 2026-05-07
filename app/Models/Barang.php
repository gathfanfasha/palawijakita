<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    const JAGUNG = 1;
    const KEDELAI = 2;

    protected $fillable = [
        'nama_barang', 
        'masa_simpan_hari', // Digunakan untuk menghitung Tanggal Expired otomatis
        'alert_before_expiry',
        'max_storage_days'
    ];

    // Relasi ke tabel Stok Masuk & Stok Keluar
    public function stokMasuks()
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class);
    }
}