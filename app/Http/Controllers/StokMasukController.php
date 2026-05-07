<?php

namespace App\Http\Controllers;

use App\Http\Requests\StokMasukRequest;
use App\Models\Petani;
use App\Models\Barang;
use App\Services\StokService;

class StokMasukController extends Controller
{
    protected $stokService;

    public function __construct(StokService $stokService)
    {
        $this->stokService = $stokService;
    }

    /**
     * Show the form for creating a new stock entry.
     */
    public function create()
    {
        $petanis = Petani::all();
        $barangs = Barang::all();
        
        return view('stok_masuk.create', compact('petanis', 'barangs'));
    }

    /**
     * Store a newly created stock entry in storage.
     */
    public function store(StokMasukRequest $request)
    {
        $stokMasuk = $this->stokService->handleMasuk($request->validated());

        return redirect()->route('stok-masuk.success', $stokMasuk->id);
    }

    /**
     * Show success page with labeling instructions.
     */
    public function success(\App\Models\StokMasuk $stokMasuk)
    {
        $stokMasuk->load(['petani', 'barang']);
        return view('stok_masuk.success', compact('stokMasuk'));
    }
}
