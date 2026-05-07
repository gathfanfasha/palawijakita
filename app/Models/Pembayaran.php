<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Pembayaran extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = ['hutang_id', 'tgl_bayar', 'nominal', 'nota_bayar'];

    protected $casts = [
        'tgl_bayar' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function hutang()
    {
        return $this->belongsTo(Hutang::class);
    }

    /**
     * Scope a query to filter results based on request parameters.
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['petani_id'] ?? null, function ($q, $petaniId) {
            $q->whereHas('hutang.stokMasuk', function ($sq) use ($petaniId) {
                $sq->where('petani_id', $petaniId);
            });
        });

        $query->when($filters['item_id'] ?? null, function ($q, $itemId) {
            $q->whereHas('hutang.stokMasuk', function ($sq) use ($itemId) {
                $sq->where('barang_id', $itemId);
            });
        });

        $query->when($filters['start_date'] ?? null, function ($q, $startDate) {
            $q->whereDate('tgl_bayar', '>=', $startDate);
        });

        $query->when($filters['end_date'] ?? null, function ($q, $endDate) {
            $q->whereDate('tgl_bayar', '<=', $endDate);
        });

        return $query;
    }
}