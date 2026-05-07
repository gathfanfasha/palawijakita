<?php

namespace App\Http\Controllers;

use App\Http\Requests\StokKeluarRequest;
use App\Models\Barang;
use App\Services\StokService;

class StokKeluarController extends Controller
{
    protected $stokService;

    public function __construct(StokService $stokService)
    {
        $this->stokService = $stokService;
    }

    /**
     * Show the form for creating a new stock exit.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('stok_keluar.create', compact('barangs'));
    }

    /**
     * Preview the batch to be taken (FEFO).
     */
    public function previewBatch(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'bobot_keluar' => 'required|numeric|min:0.01',
        ]);

        $totalStokTersedia = $this->stokService->getCurrentStock($request->barang_id);

        if ($request->bobot_keluar > $totalStokTersedia) {
            return response()->json([
                'error' => 'Stok tidak cukup.',
                'available' => $totalStokTersedia
            ], 422);
        }

        $stokMasuks = \App\Models\StokMasuk::with('petani')
            ->where('barang_id', $request->barang_id)
            ->where('bobot_tersisa', '>', 0)
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->orderBy('tgl_masuk', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $remainingToDeduct = $request->bobot_keluar;
        $instructions = [];

        foreach ($stokMasuks as $stok) {
            if ($remainingToDeduct <= 0) break;

            $deductAmount = min($stok->bobot_tersisa, $remainingToDeduct);
            
            $instructions[] = [
                'no_label' => $stok->no_label,
                'petani' => $stok->petani->nama_petani,
                'tgl_masuk' => $stok->tgl_masuk->format('d M Y'),
                'expired' => $stok->tanggal_kadaluarsa->format('d M Y'),
                'bobot_tersisa_awal' => $stok->bobot_tersisa,
                'bobot_diambil' => $deductAmount,
                'status_label' => ($stok->bobot_tersisa <= $deductAmount) ? 'Habiskan' : 'Ambil Eceran',
                'foto_awal' => $stok->foto_bukti ? asset('storage/' . $stok->foto_bukti) : null,
            ];

            $remainingToDeduct -= $deductAmount;
        }

        if (empty($instructions)) {
            return response()->json(['error' => 'Stok tidak ditemukan.'], 404);
        }

        return response()->json([
            'instructions' => $instructions,
            'total_requested' => $request->bobot_keluar
        ]);
    }

    /**
     * Store a newly created stock exit in storage.
     */
    public function store(StokKeluarRequest $request)
    {
        $totalStokTersedia = $this->stokService->getCurrentStock($request->barang_id);
        
        if ($request->bobot_keluar > $totalStokTersedia) {
            return back()->withErrors(['bobot_keluar' => 'Stok tidak cukup, Broku! Sisa stok di gudang saat ini hanya ' . $totalStokTersedia . ' Kg.']);
        }

        $result = $this->stokService->handleKeluar($request->validated());

        return redirect()->route('stok-keluar.success')->with([
            'stok_keluar_data' => $result,
            'barang_id' => $request->barang_id,
            'total_harga' => $request->total_harga
        ]);
    }

    /**
     * Show success page for stock exit.
     */
    public function success()
    {
        if (!session('stok_keluar_data')) {
            return redirect()->route('stok-keluar.create');
        }

        $data = session('stok_keluar_data');
        $barang = Barang::find(session('barang_id'));
        $total_harga = session('total_harga');

        return view('stok_keluar.success', compact('data', 'barang', 'total_harga'));
    }
}
