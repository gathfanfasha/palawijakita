<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = User::whereIn('role', ['admin_gudang', 'super_admin'])->get();
        return view('admin.users.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin_gudang,super_admin',
            'no_wa' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_wa' => $request->no_wa,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Admin berhasil dihapus.');
    }

    public function resetPassword(User $user)
    {
        $user->update([
            'password' => Hash::make('password123')
        ]);

        return redirect()->route('admin.users.index')->with('success', "Password untuk {$user->name} berhasil direset menjadi: password123");
    }

    public function confirmDelete(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        return view('confirm-action', [
            'title' => 'Hapus Akun Admin',
            'message' => "Apakah Anda yakin ingin menghapus akun admin {$user->name}? Tindakan ini akan mencabut semua akses sistem untuk pengguna ini.",
            'type' => 'danger',
            'actionUrl' => route('admin.users.destroy', $user),
            'cancelUrl' => route('admin.users.index'),
            'method' => 'DELETE',
            'confirmText' => 'Ya, Hapus Permanen'
        ]);
    }

    public function confirmReset(User $user)
    {
        return view('confirm-action', [
            'title' => 'Reset Password Admin',
            'message' => "Anda akan me-reset password untuk admin {$user->name} kembali ke default (password123). Lanjutkan?",
            'type' => 'warning',
            'actionUrl' => route('admin.users.reset-password', $user),
            'cancelUrl' => route('admin.users.index'),
            'method' => 'POST',
            'confirmText' => 'Ya, Reset Password'
        ]);
    }
}
