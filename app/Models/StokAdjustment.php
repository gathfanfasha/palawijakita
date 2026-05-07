<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class StokAdjustment extends Model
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
        'admin_id',
        'old_weight',
        'new_weight',
        'adjustment_type',
        'note',
    ];

    protected $casts = [
        'old_weight' => 'decimal:2',
        'new_weight' => 'decimal:2',
    ];

    /**
     * Relasi ke StokMasuk
     */
    public function stokMasuk()
    {
        return $this->belongsTo(StokMasuk::class);
    }

    /**
     * Relasi ke User (Admin yang melakukan adjustment)
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
