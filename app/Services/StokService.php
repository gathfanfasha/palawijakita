<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\StokAdjustment;
use App\Models\Hutang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class StokService
{
    protected $labelingService;

    public function __construct(LabelingService $labelingService)
    {
        $this->labelingService = $labelingService;
    }

    /**
     * Adjust stock weight (Opname).
     *
     * @param StokMasuk $batch
     * @param float $newWeight
     * @param string|null $note
     * @return StokAdjustment
     */
    public function adjustStock(StokMasuk $batch, float $newWeight, string $note = null)
    {
        return DB::transaction(function () use ($batch, $newWeight, $note) {
            $oldWeight = $batch->bobot_tersisa;

            $adjustment = StokAdjustment::create([
                'stok_masuk_id' => $batch->id,
                'admin_id' => Auth::id(),
                'old_weight' => $oldWeight,
                'new_weight' => $newWeight,
                'adjustment_type' => $newWeight < $oldWeight ? 'penyusutan' : 'koreksi',
                'note' => $note,
            ]);

            $batch->bobot_tersisa = $newWeight;
            
            // If weight becomes 0, also set qty_sisa to 0
            if ($newWeight <= 0) {
                $batch->qty_sisa = 0;
            }
            
            $batch->save();

            return $adjustment;
        });
    }

    /**
     * Handle stock entry.
     *
     * @param array $data
     * @return StokMasuk
     */
    public function handleMasuk(array $data)
    {
        return DB::transaction(function () use ($data) {
            $barang = Barang::findOrFail($data['barang_id']);

            $tgl_masuk = $data['tgl_masuk'] ?? now();
            // Use tanggal_kadaluarsa from data or calculate from masa_simpan_hari
            $tgl_expired = $data['tanggal_kadaluarsa'] ?? now()->addDays($barang->masa_simpan_hari);

            // Auto-labeling
            $no_label = $this->labelingService->getSmallestAvailableLabel();

            // Handle photo upload
            $fotoPath = null;
            if (isset($data['foto_bukti']) && $data['foto_bukti'] instanceof UploadedFile) {
                $fotoPath = $data['foto_bukti']->store('bukti_masuk', 'public');
            }

            // Handle receipt upload for immediate payment
            $notaPath = null;
            if (isset($data['nota_bayar']) && $data['nota_bayar'] instanceof UploadedFile) {
                $notaPath = $data['nota_bayar']->store('nota_pembayaran', 'public');
            }

            $stokMasuk = StokMasuk::create([
                'barang_id' => $data['barang_id'],
                'petani_id' => $data['petani_id'],
                'admin_id' => Auth::id(),
                'no_label' => (string) $no_label,
                'qty_awal' => $data['qty_awal'],
                'qty_sisa' => $data['qty_awal'],
                'bobot_awal' => $data['bobot_awal'],
                'bobot_tersisa' => $data['bobot_awal'], // Assuming bobot_awal is passed
                'tgl_masuk' => $tgl_masuk,
                'tanggal_kadaluarsa' => $tgl_expired,
                'foto_bukti' => $fotoPath,
                'status_bayar' => $data['status_bayar'],
                'total_bayar' => $data['total_bayar'] ?? null,
                'nota_bayar' => $notaPath,
            ]);

            if ($data['status_bayar'] === 'hutang') {
                Hutang::create([
                    'stok_masuk_id' => $stokMasuk->id,
                    'total_tagihan' => $data['total_tagihan'] ?? 0,
                    'sisa_tagihan' => $data['total_tagihan'] ?? 0,
                    'status' => 'belum_lunas',
                    'tgl_jatuh_tempo' => $data['jatuh_tempo'] ?? null,
                ]);
            }

            return $stokMasuk;
        });
    }

    /**
     * Handle stock exit using FEFO algorithm.
     *
     * @param array $data
     * @return array Picking instructions and total weight deducted
     */
    public function handleKeluar(array $data)
    {
        return DB::transaction(function () use ($data) {
            $barangId = $data['barang_id'];
            $bobotRequested = $data['bobot_keluar'];
            $catatan = $data['catatan'] ?? null;
            $tglKeluar = $data['tgl_keluar'] ?? now();

            // Handle photo upload
            $fotoPath = null;
            if (isset($data['foto_bukti']) && $data['foto_bukti'] instanceof UploadedFile) {
                $fotoPath = $data['foto_bukti']->store('bukti_keluar', 'public');
            }

            // Handle receipt upload (penerimaan uang)
            $notaPath = null;
            if (isset($data['nota_penerimaan']) && $data['nota_penerimaan'] instanceof UploadedFile) {
                $notaPath = $data['nota_penerimaan']->store('nota_keluar', 'public');
            }

            // FEFO: Order by tanggal_kadaluarsa ASC, then tgl_masuk and ID as tie-breakers
            $stokMasuks = StokMasuk::where('barang_id', $barangId)
                ->where('bobot_tersisa', '>', 0)
                ->orderBy('tanggal_kadaluarsa', 'asc')
                ->orderBy('tgl_masuk', 'asc')
                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->get();

            $remainingToDeduct = $bobotRequested;
            $totalDeducted = 0;
            $instructions = [];

            foreach ($stokMasuks as $stok) {
                if ($remainingToDeduct <= 0) {
                    break;
                }

                $deductAmount = min($stok->bobot_tersisa, $remainingToDeduct);
                
                // Calculate proportional price
                $proportionalPrice = ($deductAmount / $bobotRequested) * ($data['total_harga'] ?? 0);
                
                $stok->bobot_tersisa -= $deductAmount;
                if ($stok->bobot_tersisa <= 0) {
                    $stok->qty_sisa = 0;
                }
                $stok->save();

                StokKeluar::create([
                    'stok_masuk_id' => $stok->id,
                    'barang_id' => $barangId,
                    'admin_id' => Auth::id(),
                    'qty_keluar' => 0, // We use bobot_keluar now
                    'bobot_keluar' => $deductAmount,
                    'total_harga' => $proportionalPrice,
                    'nota_penerimaan' => $notaPath,
                    'tgl_keluar' => $tglKeluar,
                    'catatan' => $catatan,
                    'foto_bukti' => $fotoPath,
                ]);

                $instructions[] = [
                    'no_label' => $stok->no_label,
                    'bobot_diambil' => $deductAmount,
                    'sisa_di_label' => $stok->bobot_tersisa
                ];

                $totalDeducted += $deductAmount;
                $remainingToDeduct -= $deductAmount;
            }

            if ($totalDeducted < $bobotRequested) {
                throw new \Exception("Stok tidak mencukupi untuk mengeluarkan " . $bobotRequested . " Kg.");
            }

            return [
                'total_deducted' => $totalDeducted,
                'instructions' => $instructions
            ];
        });
    }

    /**
     * Get current available stock for a specific item.
     *
     * @param int $barangId
     * @return float
     */
    public function getCurrentStock($barangId)
    {
        return (float) StokMasuk::where('barang_id', $barangId)->sum('bobot_tersisa');
    }

    /**
     * Get latest stock entries.
     *
     * @param int $limit
     * @param int|null $petaniId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLatestEntries($limit = 5, $petaniId = null)
    {
        $query = StokMasuk::with(['petani', 'barang', 'admin'])->orderBy('created_at', 'desc');

        if ($petaniId) {
            $query->where('petani_id', $petaniId);
        }

        return $query->take($limit)->get();
    }

    /**
     * Get latest stock exits.
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLatestExits($limit = 5)
    {
        return StokKeluar::with(['barang', 'stokMasuk.petani', 'admin'])->orderBy('created_at', 'desc')->take($limit)->get();
    }

    /**
     * Get total deposits for a farmer in the current month.
     *
     * @param int $petaniId
     * @return float
     */
    public function getMonthlyDeposit($petaniId)
    {
        return (float) StokMasuk::where('petani_id', $petaniId)
            ->whereMonth('tgl_masuk', now()->month)
            ->sum('bobot_tersisa');
    }
}
