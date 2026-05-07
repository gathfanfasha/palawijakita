<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Services\ReportingService;
use Barryvdh\DomPDF\Facade\Pdf; // panggil library pdfnya

class LaporanController extends Controller
{
    protected $reportingService;

    public function __construct(ReportingService $reportingService)
    {
        $this->reportingService = $reportingService;
    }

    public function exportHutang(Request $request)
    {
        $filters = $request->all();
        // Get all data for export (no pagination)
        $query = \App\Models\Hutang::with(['stokMasuk.petani', 'stokMasuk.barang'])
            ->filter($filters);
        
        $data = $query->latest()->get();
        $summary = $this->reportingService->getHutangSummary(clone $query);

        $pdf = $this->reportingService->exportToPdf('pdf.hutang-recap', compact('data', 'summary'));
        return $pdf->download('Rekap_Hutang_' . now()->format('Ymd') . '.pdf');
    }

    public function exportPembayaran(Request $request)
    {
        $filters = $request->all();
        $data = \App\Models\Pembayaran::with(['hutang.stokMasuk.petani', 'hutang.stokMasuk.barang'])
            ->filter($filters)
            ->latest('tgl_bayar')
            ->get();

        $pdf = $this->reportingService->exportToPdf('pdf.payment-log', compact('data'));
        return $pdf->download('Riwayat_Pembayaran_' . now()->format('Ymd') . '.pdf');
    }

    public function cetakPDF()
    {
        // 1. Tarik semua data dari database (diurutkan dari yang terbaru)
        $stok_masuk = StokMasuk::with(['barang', 'petani'])->orderBy('tgl_masuk', 'desc')->get();
        $stok_keluar = StokKeluar::with(['barang'])->orderBy('tgl_keluar', 'desc')->get();

        // 2. Render file HTML menjadi bentuk PDF
        $pdf = Pdf::loadView('laporan.pdf', compact('stok_masuk', 'stok_keluar'));
        
        // 3. Setting ukuran kertas A4, mode Lanskap (Tidur) biar tabelnya nggak kepotong
        $pdf->setPaper('A4', 'landscape');

        // 4. Perintahkan browser untuk otomatis mendownload filenya
        return $pdf->download('Laporan_Inventaris_Palawija.pdf');
    }
}