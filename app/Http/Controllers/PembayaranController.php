<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Petani;
use App\Services\ReportingService;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    protected $reportingService;

    public function __construct(ReportingService $reportingService)
    {
        $this->reportingService = $reportingService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['item_id', 'petani_id', 'start_date', 'end_date']);
        $pembayarans = $this->reportingService->getPembayaranHistory($filters);

        $barangs = Barang::orderBy('nama_barang')->pluck('nama_barang', 'id');
        $petanis = Petani::orderBy('nama_petani')->pluck('nama_petani', 'id');

        return view('pembayaran.index', [
            'pembayarans' => $pembayarans,
            'barangs' => $barangs,
            'petanis' => $petanis
        ]);
    }
}
