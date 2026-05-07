<?php

namespace App\Http\Controllers;

use App\Services\HutangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HutangController extends Controller
{
    protected $hutangService;

    public function __construct(HutangService $hutangService)
    {
        $this->hutangService = $hutangService;
    }

    /**
     * Admin pays a debt.
     */
    public function pay(Request $request)
    {
        $request->validate([
            'hutang_id' => 'required|exists:hutangs,id',
            'nominal' => 'required|numeric|min:1',
            'tgl_bayar' => 'required|date',
            'nota_bayar' => 'nullable|image|max:2048',
        ]);

        try {
            $this->hutangService->handlePembayaran($request->all());
            return redirect()->back()->with('success', 'Pembayaran berhasil dicatat. Menunggu konfirmasi petani.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mencatat pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Petani approves a debt payment.
     */
    public function approve($id)
    {
        try {
            $petani = Auth::user()->petani;
            if (!$petani) {
                return redirect()->back()->with('error', 'Profil petani tidak ditemukan.');
            }
            
            $this->hutangService->handleVerification($id, 'approve', $petani->id);
            return redirect()->back()->with('success', 'Hutang telah dikonfirmasi lunas.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal konfirmasi: ' . $e->getMessage());
        }
    }

    /**
     * Petani disputes a debt payment.
     */
    public function dispute($id)
    {
        try {
            $petani = Auth::user()->petani;
            if (!$petani) {
                return redirect()->back()->with('error', 'Profil petani tidak ditemukan.');
            }

            $this->hutangService->handleVerification($id, 'dispute', $petani->id);
            return redirect()->back()->with('success', 'Hutang ditandai sebagai sengketa (disputed).');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses sengketa: ' . $e->getMessage());
        }
    }

    /**
     * Petani batch approves multiple debts.
     */
    public function batchApprove(Request $request)
    {
        $request->validate([
            'hutang_ids' => 'required|array',
            'hutang_ids.*' => 'exists:hutangs,id',
        ]);

        try {
            $petani = Auth::user()->petani;
            if (!$petani) {
                return redirect()->back()->with('error', 'Profil petani tidak ditemukan.');
            }

            $count = $this->hutangService->batchApproval($request->hutang_ids, $petani->id);
            return redirect()->back()->with('success', "$count hutang berhasil dikonfirmasi lunas.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal konfirmasi batch: ' . $e->getMessage());
        }
    }
}
