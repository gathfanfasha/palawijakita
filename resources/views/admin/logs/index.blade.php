@extends('layouts.app')

@section('title', 'Audit Log')
@section('header', 'Audit Log')

@section('content')
<div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Log Aktivitas Sistem</h2>
        <p class="text-slate-500 text-sm">Transparansi perubahan data dan aktivitas pengguna.</p>
    </div>
    <form action="{{ route('admin.logs.index') }}" method="GET" class="w-full flex flex-wrap gap-3 items-end">
        <div class="flex flex-col gap-1">
            <label class="text-[10px] font-bold text-slate-400 uppercase">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Deskripsi/User..." class="px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none w-full md:w-48 text-sm">
        </div>
        <div class="flex flex-col gap-1">
            <label class="text-[10px] font-bold text-slate-400 uppercase">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
        </div>
        <div class="flex flex-col gap-1">
            <label class="text-[10px] font-bold text-slate-400 uppercase">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-6 py-2 bg-slate-800 text-white rounded-xl hover:bg-slate-900 transition-colors text-sm font-bold shadow-sm">Filter</button>
            @if(request()->anyFilled(['search', 'start_date', 'end_date']))
                <a href="{{ route('admin.logs.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition-colors text-sm font-medium">Reset</a>
            @endif
        </div>
    </form>
</div>

<x-card>
    <x-table :headers="['Waktu', 'User', 'Aksi', 'Subjek', 'Detail']">
        @forelse($logs as $log)
            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                <td class="py-4 px-4 whitespace-nowrap">
                    <div class="text-sm font-bold text-slate-700">{{ $log->created_at->translatedFormat('d M Y') }}</div>
                    <div class="text-[10px] text-slate-500 font-medium">{{ $log->created_at->format('H:i:s') }} ({{ $log->created_at->diffForHumans() }})</div>
                </td>
                <td class="py-4 px-4">
                    @if($log->causer)
                        <div class="flex items-center gap-2">
                            <div class="h-7 w-7 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-600 border border-slate-200">
                                {{ substr($log->causer->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-bold text-slate-700">{{ $log->causer->name }}</span>
                        </div>
                    @else
                        <span class="text-xs text-slate-400 italic">System</span>
                    @endif
                </td>
                <td class="py-4 px-4">
                    @php
                        $badgeClass = match($log->event) {
                            'created' => 'bg-green-50 text-green-700 border-green-100',
                            'updated' => 'bg-blue-50 text-blue-700 border-blue-100',
                            'deleted' => 'bg-red-50 text-red-700 border-red-100',
                            default => 'bg-slate-50 text-slate-700 border-slate-100',
                        };
                    @endphp
                    <span class="px-2 py-1 {{ $badgeClass }} rounded-lg text-[10px] font-bold border uppercase tracking-wider">
                        {{ $log->event ?? 'activity' }}
                    </span>
                </td>
                <td class="py-4 px-4">
                    <div class="text-sm text-slate-700 font-medium">{{ $log->description }}</div>
                    <div class="text-[10px] text-slate-400 font-mono">{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</div>
                </td>
                <td class="py-4 px-4">
                    <a href="{{ route('admin.logs.show', $log) }}" class="text-blue-600 hover:text-blue-700 text-xs font-bold flex items-center gap-1">
                        Lihat Detail
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-8 text-center text-slate-500 italic">Belum ada log aktivitas.</td>
            </tr>
        @endforelse
    </x-table>
    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</x-card>
@endsection
