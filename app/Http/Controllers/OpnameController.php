<?php

namespace App\Http\Controllers;

use App\Models\StokMasuk;
use App\Services\StokService;
use Illuminate\Http\Request;

class OpnameController extends Controller
{
    protected $stokService;

    public function __construct(StokService $stokService)
    {
        $this->stokService = $stokService;
    }

    /**
     * Display a listing of stock entries and recent adjustments.
     */
    public function index(Request $request)
    {
        $query = StokMasuk::with(['barang', 'petani'])
            ->where('bobot_tersisa', '>', 0);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('no_label', 'like', "%$search%")
                  ->orWhereHas('barang', function($q) use ($search) {
                      $q->where('nama_barang', 'like', "%$search%");
                  })
                  ->orWhereHas('petani', function($q) use ($search) {
                      $q->where('nama_petani', 'like', "%$search%");
                  });
            });
        }

        $stokMasuks = $query->latest()->paginate(10);
        
        // Fetch recent adjustments for history
        $adjustments = \App\Models\StokAdjustment::with(['stokMasuk.barang', 'stokMasuk.petani', 'admin'])
            ->latest()
            ->take(10)
            ->get();

        return view('opname.index', compact('stokMasuks', 'adjustments'));
    }

    /**
     * Show the form for adjusting stock.
     */
    public function edit(StokMasuk $stokMasuk)
    {
        return view('opname.edit', compact('stokMasuk'));
    }

    /**
     * Update the stock entry details (weight and dates).
     */
    public function update(Request $request, StokMasuk $stokMasuk)
    {
        $request->validate([
            'new_weight' => 'required|numeric|min:0',
            'tgl_masuk' => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date',
            'note' => 'nullable|string|max:255',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $stokMasuk) {
            // Adjust weight if changed
            if ((float) $request->new_weight !== (float) $stokMasuk->bobot_tersisa) {
                $this->stokService->adjustStock($stokMasuk, (float) $request->new_weight, $request->note);
            }

            // Update dates if changed
            $stokMasuk->update([
                'tgl_masuk' => $request->tgl_masuk,
                'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            ]);
        });

        return redirect()->route('opname.index')->with('success', 'Data stok berhasil diperbarui.');
    }

    /**
     * Delete an adjustment and revert the weight.
     */
    public function revertAdjustment($id)
    {
        try {
            $adjustment = \App\Models\StokAdjustment::findOrFail($id);
            $stokMasuk = $adjustment->stokMasuk;

            \Illuminate\Support\Facades\DB::transaction(function () use ($adjustment, $stokMasuk) {
                // Revert weight in stok_masuk
                $stokMasuk->bobot_tersisa = $adjustment->old_weight;
                
                // If old weight > 0, ensure qty_sisa is restored (heuristic)
                if ($adjustment->old_weight > 0 && $stokMasuk->qty_sisa == 0) {
                    $stokMasuk->qty_sisa = $stokMasuk->qty_awal; // Restore roughly
                }
                
                $stokMasuk->save();
                
                // Delete the adjustment record (Audit log will capture this deletion if model has LogsActivity)
                $adjustment->delete();
            });

            return redirect()->route('opname.index')->with('success', 'Penyesuaian stok berhasil dibatalkan dan berat dikembalikan.');
        } catch (\Exception $e) {
            return redirect()->route('opname.index')->with('error', 'Gagal membatalkan penyesuaian: ' . $e->getMessage());
        }
    }

    /**
     * Delete a stock entry (only if no exits exist).
     */
    public function destroy(StokMasuk $stokMasuk)
    {
        if ($stokMasuk->stokKeluars()->count() > 0) {
            return back()->with('error', 'Gagal hapus: Stok ini sudah pernah dikeluarkan sebagian/seluruhnya.');
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($stokMasuk) {
                // Deleting will also trigger activity log if model is set up
                $stokMasuk->delete();
            });

            return redirect()->route('opname.index')->with('success', 'Data stok berhasil dihapus permanen.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
