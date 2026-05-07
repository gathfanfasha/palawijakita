<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Barang;
use App\Models\Setting;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $barangs = Barang::all();
        
        // Ambil config fonnte dari DB, jika tidak ada pakai dari .env
        $fonnte_token = Setting::get('fonnte_token', config('services.fonnte.token'));
        $admin_wa_number = Setting::get('admin_wa_number', config('services.fonnte.admin_number'));

        return view('admin.settings', compact('barangs', 'fonnte_token', 'admin_wa_number'));
    }

    /**
     * Update the system settings (barang thresholds and Fonnte config).
     */
    public function update(Request $request)
    {
        $rules = [
            'thresholds' => 'nullable|array',
            'thresholds.*.max_storage_days' => 'required|integer|min:1',
            'thresholds.*.alert_before_expiry' => 'required|integer|min:0',
        ];

        // Hanya Super Admin yang boleh ganti Token/Nomor WA Admin
        if (Auth::user()->isSuperAdmin()) {
            $rules['fonnte_token'] = 'required|string';
            $rules['admin_wa_number'] = 'required|string';
        }

        $request->validate($rules);

        // Update Thresholds
        if ($request->has('thresholds')) {
            foreach ($request->thresholds as $id => $data) {
                $barang = Barang::find($id);
                if ($barang) {
                    $barang->update([
                        'max_storage_days' => $data['max_storage_days'],
                        'alert_before_expiry' => $data['alert_before_expiry'],
                    ]);
                }
            }
        }

        // Update Fonnte Config (Super Admin Only)
        if (Auth::user()->isSuperAdmin()) {
            Setting::set('fonnte_token', $request->fonnte_token, 'fonnte');
            Setting::set('admin_wa_number', $request->admin_wa_number, 'fonnte');
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
