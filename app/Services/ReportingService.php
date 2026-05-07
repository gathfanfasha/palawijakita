<?php

namespace App\Services;

use App\Models\Hutang;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportingService
{
    /**
     * Export data to PDF.
     */
    public function exportToPdf($view, $data)
    {
        return Pdf::loadView($view, $data);
    }

    /**
     * Get Hutang recap with filters and summary.
     */
    public function getHutangRecap(array $filters)
    {
        $query = Hutang::with(['stokMasuk.petani', 'stokMasuk.barang'])
            ->filter($filters);

        $summary = $this->getHutangSummary(clone $query);

        return [
            'data' => $query->latest()->paginate(15)->withQueryString(),
            'summary' => $summary
        ];
    }

    /**
     * Get summary for Hutang query.
     */
    public function getHutangSummary($query)
    {
        return [
            'total_hutang' => (clone $query)->sum('total_tagihan'),
            'total_sisa' => (clone $query)->sum('sisa_tagihan'),
            'total_terbayar' => (clone $query)->sum(DB::raw('total_tagihan - sisa_tagihan')),
        ];
    }

    /**
     * Get Pembayaran history with filters.
     */
    public function getPembayaranHistory(array $filters)
    {
        return Pembayaran::with(['hutang.stokMasuk.petani', 'hutang.stokMasuk.barang'])
            ->filter($filters)
            ->latest('tgl_bayar')
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Get debt summary for dashboard.
     */
    public function getDebtSummary()
    {
        return [
            'total_hutang' => Hutang::where('status', '!=', 'lunas')->sum('sisa_tagihan'),
            'jumlah_transaksi_aktif' => Hutang::where('status', '!=', 'lunas')->count(),
            'lunas_bulan_ini' => Hutang::where('status', 'lunas')
                ->whereMonth('updated_at', now()->month)
                ->count(),
        ];
    }

    /**
     * Get total debt for a specific farmer.
     */
    public function getFarmerDebt($petaniId)
    {
        return (int) Hutang::whereHas('stokMasuk', function($query) use ($petaniId) {
            $query->where('petani_id', $petaniId);
        })->where('status', '!=', 'lunas')->sum('sisa_tagihan');
    }

    /**
     * Get debts waiting for confirmation for a specific farmer.
     */
    public function getWaitingConfirmation($petaniId)
    {
        return Hutang::with(['stokMasuk.barang'])
            ->whereHas('stokMasuk', function($query) use ($petaniId) {
                $query->where('petani_id', $petaniId);
            })
            ->where('status', 'waiting_confirmation')
            ->get();
    }

    /**
     * Get stock log for a specific farmer.
     */
    public function getFarmerStockLog($petaniId, array $filters = [])
    {
        return \App\Models\StokMasuk::with(['barang'])
            ->where('petani_id', $petaniId)
            ->when(isset($filters['barang_id']), function($q) use ($filters) {
                $q->where('barang_id', $filters['barang_id']);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Get debt history for a specific farmer.
     */
    public function getFarmerDebtHistory($petaniId, array $filters = [])
    {
        return Hutang::with(['stokMasuk.barang', 'pembayarans'])
            ->whereHas('stokMasuk', function($query) use ($petaniId) {
                $query->where('petani_id', $petaniId);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Get disputed debts for admin.
     */
    public function getDisputedDebts()
    {
        return Hutang::with(['stokMasuk.petani', 'stokMasuk.barang'])
            ->where('status', 'disputed')
            ->get();
    }
}
