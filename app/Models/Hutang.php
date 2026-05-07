<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Hutang extends Model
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
        'stok_masuk_id', 
        'total_tagihan', 
        'sisa_tagihan', 
        'tgl_jatuh_tempo',
        'status' // 'belum_lunas', 'waiting_confirmation', 'disputed', 'lunas'
    ];

    // Relasi: Hutang ini berasal dari transaksi setoran yang mana?
    public function stokMasuk()
    {
        return $this->belongsTo(StokMasuk::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    /**
     * Scope a query to filter results based on request parameters.
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('status', $status);
        });

        $query->when($filters['petani_id'] ?? null, function ($query, $petaniId) {
            $query->whereHas('stokMasuk', function ($query) use ($petaniId) {
                $query->where('petani_id', $petaniId);
            });
        });

        $query->when($filters['item_id'] ?? null, function ($query, $itemId) {
            $query->whereHas('stokMasuk', function ($query) use ($itemId) {
                $query->where('barang_id', $itemId);
            });
        });

        $query->when($filters['start_date'] ?? null, function ($query, $startDate) {
            $query->whereDate('tgl_jatuh_tempo', '>=', $startDate);
        });

        $query->when($filters['end_date'] ?? null, function ($query, $endDate) {
            $query->whereDate('tgl_jatuh_tempo', '<=', $endDate);
        });

        return $query;
    }
}