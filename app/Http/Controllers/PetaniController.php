<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Petani;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // Kunci Database Transaction

class PetaniController extends Controller
{
    // 1. Tampilkan halaman daftar petani
    public function index()
    {
        // Ambil semua data petani beserta relasi akun user-nya
        $petanis = Petani::with('user')->orderBy('created_at', 'desc')->get();
        return view('petani.index', compact('petanis'));
    }

    // 2. Tampilkan form tambah petani
    public function create()
    {
        return view('petani.create');
    }

    // 3. Proses simpan data (Akun Login + Profil Petani)
    public function store(Request $request)
    {
        // Validasi inputan admin
        $request->validate([
            'nama_petani' => 'required|string|max:255',
            'kontak' => 'required|string|max:20',
            'alamat' => 'required|string',
            
            // Pastikan email belum pernah didaftarkan
            'email' => 'required|string|max:255|unique:users,email', 
            'password' => 'required|min:6',
        ]);

        // MULAI DATABASE TRANSACTION (Jurus Anti Data Nyangkut)
        DB::beginTransaction();
        
        try {
            // A. Buat Akun Login di tabel users
            $user = User::create([
                'name' => $request->nama_petani,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Enkripsi password
                'role' => 'petani', // Otomatis set role sebagai petani
            ]);

            // B. Buat Profil di tabel petanis, sambungkan dengan ID user yang baru dibuat
            Petani::create([
                'user_id' => $user->id,
                'nama_petani' => $request->nama_petani,
                'no_wa' => $request->kontak,
                'kontak' => $request->kontak,
                'alamat' => $request->alamat,
            ]);

            // Jika A dan B sukses, SIMPAN PERMANEN!
            DB::commit();

            return redirect()->route('petani.index')->with('success', 'Mantap! Profil petani dan akun login berhasil dibuat.');

        } catch (\Exception $e) {
            // Jika ada yang gagal/error di tengah jalan, BATALKAN SEMUA!
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()])->withInput();
        }
    }

    // 4. Proses hapus petani (Hapus Profil + Akun Login)
    public function destroy($id)
    {
        $petani = Petani::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Hapus akun login jika ada
            if ($petani->user) {
                $petani->user->delete();
            }
            
            // Hapus profil petani
            $petani->delete();
            
            DB::commit();
            return redirect()->route('petani.index')->with('success', 'Data petani berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    // 5. Reset Password ke default (password123)
    public function resetPassword($id)
    {
        $petani = Petani::findOrFail($id);
        
        if (!$petani->user) {
            return back()->with('error', 'Petani ini tidak memiliki akun login.');
        }

        $petani->user->update([
            'password' => Hash::make('password123')
        ]);

        return redirect()->route('petani.index')->with('success', "Password untuk {$petani->nama_petani} berhasil direset menjadi: password123");
    }

    // 6. Halaman Konfirmasi Hapus
    public function confirmDelete($id)
    {
        $petani = Petani::findOrFail($id);
        return view('confirm-action', [
            'title' => 'Hapus Data Petani',
            'message' => "Apakah Anda yakin ingin menghapus data petani {$petani->nama_petani}? Semua riwayat transaksi dan akun login terkait akan dihapus permanen.",
            'type' => 'danger',
            'actionUrl' => route('petani.destroy', $petani->id),
            'cancelUrl' => route('petani.index'),
            'method' => 'DELETE',
            'confirmText' => 'Ya, Hapus Permanen'
        ]);
    }

    // 7. Halaman Konfirmasi Reset Password
    public function confirmReset($id)
    {
        $petani = Petani::findOrFail($id);
        return view('confirm-action', [
            'title' => 'Reset Password Petani',
            'message' => "Anda akan me-reset password untuk {$petani->nama_petani} kembali ke default (password123). Lanjutkan?",
            'type' => 'warning',
            'actionUrl' => route('petani.reset-password', $petani->id),
            'cancelUrl' => route('petani.index'),
            'method' => 'POST',
            'confirmText' => 'Ya, Reset Password'
        ]);
    }
}