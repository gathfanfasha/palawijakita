<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'nama_petani', 
        'no_wa',
        'kontak', 
        'alamat'
    ];

    // Relasi ke tabel User (untuk login)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu petani bisa punya banyak riwayat Setor/Stok Masuk
    public function stokMasuks()
    {
        return $this->hasMany(StokMasuk::class);
    }
}