<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\StokMasuk;
use App\Models\Hutang;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\Setting;
use Carbon\Carbon;

class WaNotificationService
{
    protected $token;
    protected $adminNumber;

    public function __construct()
    {
        // Ambil dari DB dulu, kalau tidak ada baru dari .env
        $this->token = Setting::get('fonnte_token', config('services.fonnte.token'));
        $this->adminNumber = Setting::get('admin_wa_number', config('services.fonnte.admin_number'));
    }

    /**
     * Format phone number to international standard (62...)
     *
     * @param string $number
     * @return string
     */
    protected function formatNumber($number)
    {
        // Hilangkan karakter non-digit
        $number = preg_replace('/[^0-9]/', '', $number);

        // Jika diawali '0', ganti dengan '62'
        if (strpos($number, '0') === 0) {
            $number = '62' . substr($number, 1);
        }

        // Jika tidak diawali '62', tambahkan '62'
        if (strpos($number, '62') !== 0) {
            $number = '62' . $number;
        }

        return $number;
    }

    /**
     * Get all admin numbers (Super Admin and Admin Gudang).
     *
     * @return array
     */
    public function getAdminNumbers()
    {
        $rawNumbers = User::whereIn('role', ['super_admin', 'admin_gudang'])
            ->whereNotNull('no_wa')
            ->pluck('no_wa')
            ->toArray();

        // Fallback to config if no users found with no_wa
        if (empty($rawNumbers) && $this->adminNumber) {
            $rawNumbers[] = $this->adminNumber;
        }

        // Format semua nomor ke standar 62
        $formattedNumbers = array_map(function($number) {
            return $this->formatNumber($number);
        }, $rawNumbers);

        return array_unique($formattedNumbers);
    }

    /**
     * Get Fonnte device status.
     *
     * @return array|null
     */
    public function getDeviceStatus()
    {
        Log::info('WA_DEBUG: Mengecek status device...');
        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->withoutVerifying()
              ->timeout(15)
              ->post('https://api.fonnte.com/device');

            Log::info('WA_DEBUG: Respon Device Status: ' . $response->body());
            return $response->json();
        } catch (\Exception $e) {
            Log::error('WA_DEBUG: Error Device Status: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send a generic WhatsApp message.
     *
     * @param string $to
     * @param string $message
     * @return \Illuminate\Http\Client\Response
     */
    public function sendMessage($to, $message)
    {
        Log::info('WA_DEBUG: Mengirim pesan ke ' . $to);
        Log::info('WA_DEBUG: Token yang digunakan: ' . substr($this->token, 0, 5) . '...');
        
        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->withoutVerifying()
              ->timeout(15)
              ->post('https://api.fonnte.com/send', [
                'target' => $to,
                'message' => $message,
            ]);

            Log::info('WA_DEBUG: Respon Kirim Pesan: ' . $response->body());
            return $response;
        } catch (\Exception $e) {
            Log::error('WA_DEBUG: Error Kirim Pesan: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Send stock alarms to all admins.
     *
     * @param string $message
     * @return void
     */
    public function sendStockAlarms($message)
    {
        $admins = $this->getAdminNumbers();
        foreach ($admins as $admin) {
            $this->sendMessage($admin, $message);
        }
    }

    /**
     * Notify admin about new stock entry.
     *
     * @param StokMasuk $stok
     * @return void
     */
    public function notifyAdminNewStock(StokMasuk $stok)
    {
        $stok->load(['barang', 'petani']);
        $message = "📦 *STOK MASUK BARU*\n\n" .
                   "Barang: {$stok->barang->nama_barang}\n" .
                   "Petani: {$stok->petani->nama_petani}\n" .
                   "Jumlah: {$stok->bobot_tersisa} Kg\n" .
                   "Tanggal: " . Carbon::parse($stok->tgl_masuk)->format('d M Y');

        $this->sendMessage($this->adminNumber, $message);
    }

    /**
     * Notify petani about payment received.
     *
     * @param Pembayaran $pembayaran
     * @return void
     */
    public function notifyPetaniPayment(Pembayaran $pembayaran)
    {
        $pembayaran->load(['hutang.stokMasuk.petani']);
        $petani = $pembayaran->hutang->stokMasuk->petani;
        
        // Use no_wa or kontak field, checking both for safety
        $target = $petani->no_wa ?? $petani->kontak;
        
        if (!$target) return;

        $message = "💸 *PEMBAYARAN DITERIMA*\n\n" .
                   "Halo {$petani->nama_petani},\n" .
                   "Kami telah mencatat pembayaran Anda sebesar Rp " . number_format($pembayaran->nominal, 0, ',', '.') . ".\n" .
                   "Sisa hutang Anda: Rp " . number_format($pembayaran->hutang->sisa_tagihan, 0, ',', '.') . ".\n" .
                   "Terima kasih.";

        $this->sendMessage($target, $message);
    }

    /**
     * Generate a consolidated alert message for system status, stock, and debts.
     *
     * @return string|null
     */
    public function generateConsolidatedAlertMessage()
    {
        $today = Carbon::today();
        
        // 1. Bot Status
        $device = $this->getDeviceStatus();
        $botStatus = "TERPUTUS";
        $deviceName = "Unknown";
        $isDisconnected = true;
        
        if ($device && isset($device['status']) && $device['status'] == true) {
            $status = $device['device_status'] ?? 'disconnect';
            $botStatus = $status === 'connect' ? "AKTIF" : "TERPUTUS";
            $deviceName = $device['name'] ?? 'Unknown';
            $isDisconnected = ($status !== 'connect');
        }

        // 2. Stock Alarms (Expiry & Stagnant)
        $stocks = StokMasuk::with('barang')
            ->where('bobot_tersisa', '>', 0)
            ->get();

        $expiringAlerts = [];
        $stagnantAlerts = [];

        foreach ($stocks as $stock) {
            $barang = $stock->barang;
            $alertBeforeExpiry = $barang->alert_before_expiry ?? 7;
            $maxStorageDays = $barang->max_storage_days ?? 30;

            // Expiry Check
            if ($stock->tanggal_kadaluarsa) {
                $expiryDate = Carbon::parse($stock->tanggal_kadaluarsa);
                $daysUntilExpiry = $today->diffInDays($expiryDate, false);

                if ($daysUntilExpiry <= $alertBeforeExpiry) {
                    $expiringAlerts[] = [
                        'nama' => $barang->nama_barang,
                        'label' => $stock->no_label,
                        'bobot' => $stock->bobot_tersisa,
                        'days' => $daysUntilExpiry,
                        'date' => $expiryDate->format('d/m/Y')
                    ];
                }
            }

            // Stagnancy Check
            $storageDays = $today->diffInDays($stock->created_at);
            if ($storageDays >= $maxStorageDays) {
                $stagnantAlerts[] = [
                    'nama' => $barang->nama_barang,
                    'label' => $stock->no_label,
                    'bobot' => $stock->bobot_tersisa,
                    'days' => $storageDays
                ];
            }
        }

        // 3. Debt Due Alarms (H-10)
        $tenDaysFromNow = Carbon::today()->addDays(10);
        $debts = Hutang::with(['stokMasuk.petani'])
            ->where('status', '!=', 'lunas')
            ->whereNotNull('tgl_jatuh_tempo')
            ->whereDate('tgl_jatuh_tempo', '<=', $tenDaysFromNow)
            ->orderBy('tgl_jatuh_tempo', 'asc')
            ->get();

        $debtAlerts = [];
        foreach ($debts as $debt) {
            $tglJatuhTempo = Carbon::parse($debt->tgl_jatuh_tempo);
            $daysUntilDue = $today->diffInDays($tglJatuhTempo, false);
            
            $debtAlerts[] = [
                'petani' => $debt->stokMasuk->petani->nama_petani,
                'nominal' => $debt->sisa_tagihan,
                'days' => $daysUntilDue,
                'date' => $tglJatuhTempo->format('d/m/Y')
            ];
        }

        // Only return message if there's something to report
        if (empty($expiringAlerts) && empty($stagnantAlerts) && empty($debtAlerts) && !$isDisconnected) {
            return null;
        }

        // 4. Construct Message
        $message = "⚠️ *SISTEM PALAWIJA ALERT* ⚠️\n\n";
        $message .= "🤖 *STATUS BOT:* [{$botStatus}] ({$deviceName})\n\n";

        if (!empty($expiringAlerts)) {
            $message .= "⚠️ *STOK HAMPIR EXPIRED*\n";
            foreach ($expiringAlerts as $alert) {
                $status = $alert['days'] < 0 ? "EXPIRED!" : "H-{$alert['days']}";
                $message .= "- {$alert['nama']} ({$alert['label']}): {$alert['bobot']} Kg | {$status} ({$alert['date']})\n";
            }
            $message .= "\n";
        }

        if (!empty($stagnantAlerts)) {
            $message .= "📦 *STOK MENGENDAP*\n";
            foreach ($stagnantAlerts as $alert) {
                $message .= "- {$alert['nama']} ({$alert['label']}): {$alert['bobot']} Kg | Sudah {$alert['days']} hari\n";
            }
            $message .= "\n";
        }

        if (!empty($debtAlerts)) {
            $message .= "💸 *HUTANG JATUH TEMPO*\n";
            foreach ($debtAlerts as $alert) {
                $status = $alert['days'] < 0 ? "LEWAT!" : "H-{$alert['days']}";
                $nominal = number_format($alert['nominal'], 0, ',', '.');
                $message .= "- {$alert['petani']}: Rp {$nominal} | {$status} ({$alert['date']})\n";
            }
            $message .= "\n";
        }

        $message .= "_Mohon segera tindak lanjuti informasi di atas._";

        return $message;
    }

    /**
     * Send summary alert to admin about expiring stock, due debts, and bot status.
     *
     * @return bool
     */
    public function sendSummaryAlertToAdmin()
    {
        $message = $this->generateConsolidatedAlertMessage();

        if (!$message) {
            Log::info('WA_DEBUG: Tidak ada pesan yang perlu dikirim (Gudang aman).');
            return false;
        }

        $admins = $this->getAdminNumbers();
        $success = false;

        Log::info('WA_DEBUG: --- MEMULAI PENGIRIMAN ALARM ---');
        Log::info('WA_DEBUG: ISI PESAN: ' . "\n" . $message);
        Log::info('WA_DEBUG: DAFTAR TUJUAN: ' . implode(', ', $admins));

        foreach ($admins as $admin) {
            Log::info('WA_DEBUG: Mencoba kirim ke -> ' . $admin);
            try {
                $response = $this->sendMessage($admin, $message);
                
                if ($response && $response->successful()) {
                    $resJson = $response->json();
                    // Fonnte mengirim status true jika pesan masuk antrian
                    if (isset($resJson['status']) && $resJson['status'] === true) {
                        Log::info('WA_DEBUG: BERHASIL dikirim ke ' . $admin . '. Respon Fonnte: ' . $response->body());
                        $success = true;
                    } else {
                        Log::error('WA_DEBUG: REJECTED oleh Fonnte untuk ' . $admin . '. Respon: ' . $response->body());
                        // Jangan set $success = true di sini karena ditolak API (misal token invalid)
                    }
                } else {
                    $resBody = $response ? $response->body() : 'No Response';
                    Log::error('WA_DEBUG: GAGAL (HTTP Error) ke ' . $admin . '. Respon: ' . $resBody);
                }
            } catch (\Exception $e) {
                Log::error('WA_DEBUG: EXCEPTION saat kirim ke ' . $admin . ': ' . $e->getMessage());
            }
        }
        
        Log::info('WA_DEBUG: --- SELESAI PENGIRIMAN ALARM ---');

        return $success;
    }
}
