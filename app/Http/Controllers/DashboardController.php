<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Petani;
use App\Services\HutangService;
use App\Services\StokService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $stokService;
    protected $hutangService;

    public function __construct(StokService $stokService, HutangService $hutangService)
    {
        $this->stokService = $stokService;
        $this->hutangService = $hutangService;
    }

    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        $aktivitas_terbaru = [];
        $stok_keluar_terbaru = [];
        $total_jagung = 0;
        $total_kedelai = 0;
        $total_hutang = 0;
        $total_setoran_saya = 0;
        $sisa_hutang_saya = 0;
        $disputed_debts = [];
        $waiting_confirmation = [];

        if ($user->isAdminGudang() || $user->isSuperAdmin()) {
            $aktivitas_terbaru = $this->stokService->getLatestEntries();
            $stok_keluar_terbaru = $this->stokService->getLatestExits();

            $total_jagung = $this->stokService->getCurrentStock(Barang::JAGUNG);
            $total_kedelai = $this->stokService->getCurrentStock(Barang::KEDELAI);
            $total_hutang = $this->hutangService->getDebtSummary()['total_hutang'];
            $disputed_debts = $this->hutangService->getDisputedDebts();

        } elseif ($user->isPetani()) {
            $petani = Petani::where('user_id', $user->id)->first();
            
            if ($petani) {
                $aktivitas_terbaru = $this->stokService->getLatestEntries(5, $petani->id);
                $total_setoran_saya = $this->stokService->getMonthlyDeposit($petani->id);
                $sisa_hutang_saya = $this->hutangService->getFarmerDebt($petani->id);
                $waiting_confirmation = $this->hutangService->getWaitingConfirmation($petani->id);
            }
        }

        return view('dashboard', compact(
            'aktivitas_terbaru', 
            'stok_keluar_terbaru', 
            'total_jagung', 
            'total_kedelai', 
            'total_hutang', 
            'total_setoran_saya', 
            'sisa_hutang_saya',
            'disputed_debts',
            'waiting_confirmation'
        ));
    }
}
