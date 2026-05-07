<?php

namespace App\Http\Controllers;

use App\Services\ReportingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;

class PetaniReportController extends Controller
{
    protected $reportingService;

    public function __construct(ReportingService $reportingService)
    {
        $this->reportingService = $reportingService;
    }

    public function setoran(Request $request)
    {
        $user = Auth::user();
        if (!$user->petani) {
            return redirect()->route('dashboard')->with('error', 'Profil petani tidak ditemukan.');
        }

        $filters = $request->only(['barang_id']);
        $data = $this->reportingService->getFarmerStockLog($user->petani->id, $filters);
        $barangs = Barang::all();

        return view('petani.laporan-setoran', compact('data', 'barangs'));
    }

    public function riwayatHutang(Request $request)
    {
        $user = Auth::user();
        if (!$user->petani) {
            return redirect()->route('dashboard')->with('error', 'Profil petani tidak ditemukan.');
        }

        $filters = $request->only(['status']);
        $data = $this->reportingService->getFarmerDebtHistory($user->petani->id, $filters);

        return view('petani.riwayat-hutang', compact('data'));
    }
}
