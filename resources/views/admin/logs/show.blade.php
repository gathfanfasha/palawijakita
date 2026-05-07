@extends('layouts.app')

@section('title', 'Detail Log')
@section('header', 'Detail Log')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.logs.index') }}" class="text-blue-600 hover:text-blue-700 font-medium flex items-center gap-2 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Log
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1 space-y-6">
            <x-card>
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Informasi Log</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-500">Waktu Kejadian</p>
                        <p class="text-sm font-bold text-slate-800">{{ $activity->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Pelaku (Causer)</p>
                        <p class="text-sm font-bold text-slate-800">{{ $activity->causer->name ?? 'System' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Event</p>
                        <span class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 rounded text-[10px] font-bold uppercase">
                            {{ $activity->event ?? 'activity' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Tipe Subjek</p>
                        <p class="text-sm font-mono text-slate-600">{{ class_basename($activity->subject_type) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">ID Subjek</p>
                        <p class="text-sm font-bold text-slate-800">#{{ $activity->subject_id }}</p>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="md:col-span-2 space-y-6">
            <x-card>
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Perubahan Data</h3>
                
                        @if(isset($activity->properties['old']) || isset($activity->properties['attributes']))
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left">
                                    <thead class="text-xs text-slate-400 uppercase bg-slate-50">
                                        <tr>
                                            <th class="px-4 py-2">Field</th>
                                            <th class="px-4 py-2 text-red-500">Data Lama</th>
                                            <th class="px-4 py-2 text-green-600">Data Baru</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-mono text-xs">
                                        @php
                                            $keys = array_unique(array_merge(
                                                array_keys($activity->properties['old'] ?? []),
                                                array_keys($activity->properties['attributes'] ?? [])
                                            ));
                                        @endphp
                                        @foreach($keys as $key)
                                            <tr>
                                                <td class="px-4 py-3 font-bold text-slate-600 capitalize">{{ str_replace('_', ' ', $key) }}</td>
                                                <td class="px-4 py-3 text-red-700 bg-red-50/30">
                                                    {{ is_array($activity->properties['old'][$key] ?? '') ? json_encode($activity->properties['old'][$key]) : ($activity->properties['old'][$key] ?? '-') }}
                                                </td>
                                                <td class="px-4 py-3 text-green-800 bg-green-50/30">
                                                    {{ is_array($activity->properties['attributes'][$key] ?? '') ? json_encode($activity->properties['attributes'][$key]) : ($activity->properties['attributes'][$key] ?? '-') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="bg-slate-50 p-6 lg:p-8 rounded-xl border border-slate-100 text-center">
                                <p class="text-slate-500 italic text-sm">Tidak ada detail perubahan data yang terekam.</p>
                            </div>
                        @endif
            </x-card>

            @if($activity->properties->has('note'))
                <x-card>
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Catatan Tambahan</h3>
                    <p class="text-slate-700">{{ $activity->properties['note'] }}</p>
                </x-card>
            @endif
        </div>
    </div>
</div>
@endsection
