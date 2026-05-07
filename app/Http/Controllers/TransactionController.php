<?php

namespace App\Http\Controllers;

use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\Pembayaran;
use App\Models\Barang;
use App\Models\Petani;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::pluck('nama_barang', 'id');
        $petanis = Petani::pluck('nama_petani', 'id');

        // 1. Fetch Stok Masuk (Filtered)
        $masukQuery = StokMasuk::with(['petani', 'barang', 'admin', 'hutang']);
        if ($request->petani_id) $masukQuery->where('petani_id', $request->petani_id);
        if ($request->item_id) $masukQuery->where('barang_id', $request->item_id);
        if ($request->start_date) $masukQuery->whereDate('tgl_masuk', '>=', $request->start_date);
        if ($request->end_date) $masukQuery->whereDate('tgl_masuk', '<=', $request->end_date);
        $masuk = $masukQuery->get();

        // 2. Fetch Stok Keluar (Filtered)
        $keluarQuery = StokKeluar::with(['barang', 'admin', 'stokMasuk.petani']);
        if ($request->petani_id) {
            $keluarQuery->whereHas('stokMasuk', function($q) use ($request) {
                $q->where('petani_id', $request->petani_id);
            });
        }
        if ($request->item_id) $keluarQuery->where('barang_id', $request->item_id);
        if ($request->start_date) $keluarQuery->whereDate('tgl_keluar', '>=', $request->start_date);
        if ($request->end_date) $keluarQuery->whereDate('tgl_keluar', '<=', $request->end_date);
        $keluar = $keluarQuery->get();

        // 3. Fetch Pembayaran (Filtered) - To explain "Cash Out"
        $pembayaranQuery = Pembayaran::with(['hutang.stokMasuk.petani', 'hutang.stokMasuk.barang']);
        if ($request->petani_id) {
            $pembayaranQuery->whereHas('hutang.stokMasuk', fn($q) => $q->where('petani_id', $request->petani_id));
        }
        if ($request->item_id) {
            $pembayaranQuery->whereHas('hutang.stokMasuk', fn($q) => $q->where('barang_id', $request->item_id));
        }
        if ($request->start_date) $pembayaranQuery->whereDate('tgl_bayar', '>=', $request->start_date);
        if ($request->end_date) $pembayaranQuery->whereDate('tgl_bayar', '<=', $request->end_date);
        $pembayarans = $pembayaranQuery->get();

        // 4. Unified Mapping
        $transactions = new Collection();

        foreach ($masuk as $m) {
            $transactions->push([
                'id' => $m->id,
                'type' => 'masuk',
                'date' => Carbon::parse($m->tgl_masuk)->toIso8601String(),
                'sort_key' => $m->created_at,
                'item' => $m->barang->nama_barang,
                'party' => $m->petani->nama_petani,
                'weight' => (float) $m->bobot_awal,
                'financial_amount' => (float) ($m->status_bayar === 'lunas' ? $m->total_bayar : 0),
                'financial_type' => 'pengeluaran',
                'admin' => $m->admin->name,
                'label' => $m->no_label,
                'payment_status' => $m->status_bayar,
                'raw_data' => $m
            ]);
        }

        foreach ($keluar as $k) {
            $transactions->push([
                'id' => $k->id,
                'type' => 'keluar',
                'date' => Carbon::parse($k->tgl_keluar)->toIso8601String(),
                'sort_key' => $k->created_at,
                'item' => $k->barang->nama_barang,
                'party' => $k->stokMasuk->petani->nama_petani,
                'weight' => (float) $k->bobot_keluar,
                'financial_amount' => (float) ($k->total_harga ?? 0),
                'financial_type' => 'pemasukan',
                'admin' => $k->admin->name,
                'label' => $k->stokMasuk->no_label,
                'payment_status' => 'Lunas (Jual)',
                'raw_data' => $k
            ]);
        }

        foreach ($pembayarans as $p) {
            $transactions->push([
                'id' => $p->id,
                'type' => 'pembayaran_hutang',
                'date' => Carbon::parse($p->tgl_bayar)->toIso8601String(),
                'sort_key' => $p->created_at,
                'item' => 'Cicilan: ' . $p->hutang->stokMasuk->barang->nama_barang,
                'party' => $p->hutang->stokMasuk->petani->nama_petani,
                'weight' => 0,
                'financial_amount' => (float) $p->nominal,
                'financial_type' => 'pengeluaran',
                'admin' => 'Sistem',
                'label' => $p->hutang->stokMasuk->no_label,
                'payment_status' => 'Cicilan',
                'raw_data' => $p
            ]);
        }

        // Sort by created_at DESC (absolute latest first)
        $transactions = $transactions->sortByDesc('sort_key');

        // 5. Summary (Strictly based on filtered results for consistency)
        $summary = [
            'total_cash_out' => (float) $transactions->where('financial_type', 'pengeluaran')->sum('financial_amount'),
            'total_income' => (float) $transactions->where('financial_type', 'pemasukan')->sum('financial_amount'),
            'total_vol_masuk' => (float) $transactions->where('type', 'masuk')->sum('weight'),
            'total_vol_keluar' => (float) $transactions->where('type', 'keluar')->sum('weight'),
        ];
        
        $summary['net_stock'] = $summary['total_vol_masuk'] - $summary['total_vol_keluar'];

        return view('transaksi.index', compact('transactions', 'barangs', 'petanis', 'summary'));
    }
}
