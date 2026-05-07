<?php

namespace App\Services;

use App\Models\Hutang;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;

class HutangService
{
    protected $reportingService;

    public function __construct(ReportingService $reportingService)
    {
        $this->reportingService = $reportingService;
    }

    /**
     * Handle recording a payment and updating the debt.
     *
     * @param array $data
     * @return Pembayaran
     * @throws \Exception
     */
    public function handlePembayaran(array $data)
    {
        return DB::transaction(function () use ($data) {
            $hutang = Hutang::findOrFail($data['hutang_id']);

            // Handle receipt upload
            $notaPath = null;
            if (isset($data['nota_bayar']) && $data['nota_bayar'] instanceof \Illuminate\Http\UploadedFile) {
                $notaPath = $data['nota_bayar']->store('nota_pembayaran', 'public');
            }

            // Create payment record
            $pembayaran = Pembayaran::create([
                'hutang_id' => $hutang->id,
                'tgl_bayar' => $data['tgl_bayar'],
                'nominal' => $data['nominal'],
                'nota_bayar' => $notaPath,
            ]);

            // Update sisa_tagihan
            $hutang->sisa_tagihan -= $data['nominal'];

            // Admin marks as paid, status moves to waiting_confirmation for Petani to verify
            $hutang->status = 'waiting_confirmation';

            if ($hutang->sisa_tagihan < 0) {
                $hutang->sisa_tagihan = 0;
            }

            $hutang->save();

            return $pembayaran;
        });
    }

    /**
     * Handle Petani verification (approve or dispute).
     *
     * @param int $hutangId
     * @param string $action 'approve' or 'dispute'
     * @param int $petaniId
     * @return Hutang
     * @throws \Exception
     */
    public function handleVerification($hutangId, $action, $petaniId)
    {
        $hutang = Hutang::where('id', $hutangId)
            ->whereHas('stokMasuk', function($q) use ($petaniId) {
                $q->where('petani_id', $petaniId);
            })->firstOrFail();

        if ($hutang->status !== 'waiting_confirmation') {
            throw new \Exception("Hutang tidak dalam status menunggu konfirmasi.");
        }

        if ($action === 'approve') {
            // Check if still has balance
            if ($hutang->sisa_tagihan <= 0) {
                $hutang->status = 'lunas';
            } else {
                // If still has balance, go back to active status (belum_lunas)
                $hutang->status = 'belum_lunas';
            }
        } elseif ($action === 'dispute') {
            $hutang->status = 'disputed';
        } else {
            throw new \Exception("Aksi verifikasi tidak valid.");
        }

        $hutang->save();
        return $hutang;
    }

    /**
     * Handle batch approval by Petani.
     *
     * @param array $hutangIds
     * @param int $petaniId
     * @return int Number of approved debts
     */
    public function batchApproval(array $hutangIds, $petaniId)
    {
        return DB::transaction(function () use ($hutangIds, $petaniId) {
            $hutangs = Hutang::whereIn('id', $hutangIds)
                ->where('status', 'waiting_confirmation')
                ->whereHas('stokMasuk', function($q) use ($petaniId) {
                    $q->where('petani_id', $petaniId);
                })->get();

            foreach ($hutangs as $hutang) {
                $hutang->status = 'lunas';
                $hutang->save();
            }

            return $hutangs->count();
        });
    }

    /**
     * Get debt summary for dashboard.
     * Delegated to ReportingService.
     */
    public function getDebtSummary()
    {
        return $this->reportingService->getDebtSummary();
    }

    /**
     * Get total debt for a specific farmer.
     * Delegated to ReportingService.
     */
    public function getFarmerDebt($petaniId)
    {
        return $this->reportingService->getFarmerDebt($petaniId);
    }

    /**
     * Get debts waiting for confirmation for a specific farmer.
     * Delegated to ReportingService.
     */
    public function getWaitingConfirmation($petaniId)
    {
        return $this->reportingService->getWaitingConfirmation($petaniId);
    }

    /**
     * Get disputed debts for admin.
     * Delegated to ReportingService.
     */
    public function getDisputedDebts()
    {
        return $this->reportingService->getDisputedDebts();
    }
}
