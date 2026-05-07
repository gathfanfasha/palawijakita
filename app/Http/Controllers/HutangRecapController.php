<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Petani;
use App\Services\ReportingService;
use Illuminate\Http\Request;

class HutangRecapController extends Controller
{
    protected $reportingService;

    public function __construct(ReportingService $reportingService)
    {
        $this->reportingService = $reportingService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['item_id', 'petani_id', 'status', 'start_date', 'end_date']);
        $recap = $this->reportingService->getHutangRecap($filters);

        $barangs = Barang::orderBy('nama_barang')->pluck('nama_barang', 'id');
        $petanis = Petani::orderBy('nama_petani')->pluck('nama_petani', 'id');

        return view('hutang.index', [
            'hutangs' => $recap['data'],
            'summary' => $recap['summary'],
            'barangs' => $barangs,
            'petanis' => $petanis,
            'statuses' => [
                'belum_lunas' => 'Belum Lunas',
                'waiting_confirmation' => 'Menunggu Konfirmasi',
                'disputed' => 'Dispute',
                'lunas' => 'Lunas'
            ]
        ]);
    }
}
