@extends('layouts.app')

@section('title', 'Manajemen Admin - Sistem Palawija')
@section('header', 'Manajemen Admin')

@section('content')
<div class="mb-6 lg:mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-black text-primary-dark tracking-tight">Pengelola Sistem</h2>
        <p class="text-text/50 text-sm font-medium">Kelola akses admin gudang dan super admin.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="px-6 py-3 bg-primary hover:bg-primary-dark text-white text-sm font-black rounded-2xl shadow-lg shadow-primary/20 transition-all duration-300 hover:-translate-y-1 active:scale-95 flex items-center gap-2">
        <i data-lucide="user-plus" class="w-5 h-5"></i> Tambah Admin Baru
    </a>
</div>

<x-card icon="shield-check">
    <x-table :headers="['Nama', 'Email', 'Role', 'No. WA', 'Aksi']">
        @foreach($admins as $admin)
            <tr class="group hover:bg-slate-50/50 transition-colors">
                <td class="py-5 px-6 border-b border-primary/5">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 lg:h-10 lg:w-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary font-black">
                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                        </div>
                        <span class="font-black text-primary-dark">{{ $admin->name }}</span>
                    </div>
                </td>
                <td class="py-5 px-6 border-b border-primary/5 text-sm font-bold text-text/60 italic">{{ $admin->email }}</td>
                <td class="py-5 px-6 border-b border-primary/5">
                    @if($admin->role === 'super_admin')
                        <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-[10px] font-black uppercase tracking-wider border border-purple-200">Super Admin</span>
                    @else
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-black uppercase tracking-wider border border-blue-200">Admin Gudang</span>
                    @endif
                </td>
                <td class="py-5 px-6 border-b border-primary/5 text-sm font-bold text-text/60">{{ $admin->no_wa ?? '-' }}</td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <div class="flex items-center gap-2">
                        @if($admin->id !== auth()->id())
                            <a href="{{ route('admin.users.confirm-reset', $admin) }}" class="p-2 bg-secondary/10 hover:bg-secondary text-secondary hover:text-white rounded-lg transition-all duration-300" title="Reset Password">
                                <i data-lucide="key-round" class="w-4 h-4"></i>
                            </a>

                            <a href="{{ route('admin.users.confirm-delete', $admin) }}" class="p-2 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white rounded-lg transition-all duration-300" title="Hapus Admin">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary/5 text-primary/40 rounded-full text-[10px] font-black uppercase tracking-widest">
                                <i data-lucide="user-check" class="w-3 h-3"></i> Akun Anda
                            </span>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </x-table>
</x-card>
@endsection
