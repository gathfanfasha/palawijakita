<?php

namespace App\Http\Controllers;

use App\Services\WaNotificationService;

class WaNotificationController extends Controller
{
    protected $waService;

    public function __construct(WaNotificationService $waService)
    {
        $this->waService = $waService;
    }

    /**
     * Send summary alert to admin about expiring stock and due debts.
     */
    public function sendAlertToAdmin()
    {
        // Memaksa jalankan alarm sistem (Stok + Hutang + Status Bot)
        $sent = $this->waService->sendSummaryAlertToAdmin();

        if ($sent) {
            return back()->with('success', '🚀 Notifikasi WhatsApp berhasil dikirim ke nomor Admin!');
        } else {
            // Jika service mengembalikan false, berarti ada masalah (token/koneksi)
            // atau tidak ada data yang perlu dikirim.
            return back()->with('error', '❌ Gagal mengirim notifikasi. Pastikan Token Fonnte di .env valid dan bot dalam keadaan aktif (Connect).');
        }
    }
}
