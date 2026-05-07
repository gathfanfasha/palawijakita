<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class StokKeluar extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Ini kolom-kolom yang diizinkan untuk diisi datanya (Mass Assignment)
    protected $fillable = [
        'stok_masuk_id', // KUNCI UTAMA FEFO: Biar tahu motong dari batch yang mana
        'barang_id', 
        'admin_id',
        'qty_keluar', 
        'bobot_keluar',
        'total_harga',
        'nota_penerimaan',
        'tgl_keluar', 
        'catatan',
        'foto_bukti'
        ];
    /**
     * Relasi ke tabel Stok Masuk
     * Artinya: Pengeluaran ini ngambil/motong dari batch stok masuk yang mana?
     */
    public function stokMasuk()
    {
        return $this->belongsTo(StokMasuk::class, 'stok_masuk_id');
    }

    /**
     * Relasi ke tabel Barang
     * Artinya: Barang jenis apa (Jagung/Kedelai) yang dikeluarkan?
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /**
     * Relasi ke tabel User (Admin)
     * Artinya: Siapa admin yang mengeluarkan barang ini?
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    protected $casts = [
        'tgl_keluar' => 'datetime',
        'bobot_keluar' => 'decimal:2',
        'total_harga' => 'decimal:2',
    ];
}