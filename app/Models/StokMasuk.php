<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class StokMasuk extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'barang_id', 
        'petani_id', 
        'admin_id',
        'no_label',
        'qty_awal', 
        'qty_sisa', 
        'bobot_awal',
        'bobot_tersisa',
        'tgl_masuk', 
        'tanggal_kadaluarsa', 
        'foto_bukti',
        'status_bayar',
        'total_bayar',
        'nota_bayar'
    ];

    protected $casts = [
        'tgl_masuk' => 'datetime',
        'tanggal_kadaluarsa' => 'date',
        'bobot_tersisa' => 'decimal:2',
    ];

    // Relasi: Stok masuk ini punya jenis barang apa?
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    // Relasi: Stok masuk ini disetor oleh siapa?
    public function petani()
    {
        return $this->belongsTo(Petani::class);
    }

    // Relasi: Siapa admin yang melayani transaksi ini?
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Relasi: Satu batch stok masuk bisa dikeluarkan (FEFO) berkali-kali
    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class);
    }

    // Relasi: Jika hutang, maka dia punya 1 catatan di tabel Hutang
    public function hutang()
    {
        return $this->hasOne(Hutang::class);
    }

    // Relasi: Stok masuk bisa memiliki banyak riwayat adjustment (opname)
    public function stokAdjustments()
    {
        return $this->hasMany(StokAdjustment::class);
    }

    /**
     * Scope a query to filter results based on request parameters.
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['item_id'] ?? null, function ($query, $itemId) {
            $query->where('barang_id', $itemId);
        });

        $query->when($filters['petani_id'] ?? null, function ($query, $petaniId) {
            $query->where('petani_id', $petaniId);
        });

        $query->when($filters['start_date'] ?? null, function ($query, $startDate) {
            $query->whereDate('tgl_masuk', '>=', $startDate);
        });

        $query->when($filters['end_date'] ?? null, function ($query, $endDate) {
            $query->whereDate('tgl_masuk', '<=', $endDate);
        });

        $query->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('status_bayar', $status);
        });

        return $query;
    }

    /**
     * Scope a query to only include available stock.
     */
    public function scopeAvailable($query)
    {
        return $query->where('qty_sisa', '>', 0);
    }

    /**
     * Scope a query to order by expiry date (FEFO) with tie-breakers.
     */
    public function scopeOrderByExpiry($query)
    {
        return $query->orderBy('tanggal_kadaluarsa', 'asc')
            ->orderBy('tgl_masuk', 'asc')
            ->orderBy('id', 'asc');
    }
}