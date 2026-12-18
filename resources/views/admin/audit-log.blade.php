@extends('layouts.app')

@section('title', 'Audit Log - DAVA')

@section('header')
<div>
    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Audit Log</h1>
    <p class="text-sm text-slate-600 mt-1">Riwayat aktivitas dan akses pengguna.</p>
</div>
@endsection

@section('content')
<div class="space-y-6">

    {{-- FILTER BOX --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <form action="{{ route('admin.audit-log') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Search Keyword --}}
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Cari Deskripsi / Pengguna / IP</label>
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}"
                       placeholder="Ketik kata kunci pencarian..." 
                       class="w-full text-xs rounded-xl border-slate-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
            </div>

            {{-- Filter Modul --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Modul Sistem</label>
                <select name="module" 
                        class="w-full text-xs rounded-xl border-slate-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                    <option value="">Semua Modul</option>
                    @foreach(['AUTH', 'ANTEMORTEM', 'POSTMORTEM', 'REKONSILIASI', 'SECURITY', 'ADMIN'] as $mod)
                        <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol Filter --}}
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="w-full py-2 px-4 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    Terapkan Filter
                </button>
                @if(request()->anyFilled(['q', 'module', 'action']))
                    <a href="{{ route('admin.audit-log') }}" 
                       class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- TABEL AUDIT LOG --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 uppercase text-[10px] tracking-wider font-extrabold border-b border-slate-200">
                        <th class="py-3 px-4">Waktu (WIB)</th>
                        <th class="py-3 px-4">Pelaku / Pengguna</th>
                        <th class="py-3 px-4">Modul & Aksi</th>
                        <th class="py-3 px-4">Deskripsi Aktivitas</th>
                        <th class="py-3 px-4">IP Address & Agent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 transition">
                            {{-- Waktu --}}
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 font-mono text-[11px]">
                                {{ $log->created_at?->format('d M Y H:i:s') ?? '-' }}
                            </td>

                            {{-- Pengguna --}}
                            <td class="py-3.5 px-4">
                                @if($log->user)
                                    <div class="font-bold text-slate-900">{{ $log->user->name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $log->user->email }}</div>
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase
                                        {{ $log->user->role === 'admin' ? 'bg-purple-100 text-purple-800' : '' }}
                                        {{ $log->user->role === 'petugas_forensik' ? 'bg-rose-100 text-rose-800' : '' }}
                                        {{ $log->user->role === 'petugas_administrasi' ? 'bg-amber-100 text-amber-800' : '' }}
                                        {{ $log->user->role === 'keluarga_pelapor' ? 'bg-emerald-100 text-emerald-800' : '' }}">
                                        {{ $log->user->role_name }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Sistem / Tamu</span>
                                @endif
                            </td>

                            {{-- Modul & Aksi --}}
                            @php
                                $actionBadgeClass = match (true) {
                                    $log->action === 'LOGIN' => 'bg-sky-100 text-sky-800',
                                    $log->action === 'ACCESS_DENIED' || $log->action === 'LOGIN_FAILED' => 'bg-rose-100 text-rose-800',
                                    str_starts_with($log->action, 'CREATE') => 'bg-emerald-100 text-emerald-800',
                                    $log->action === 'VERIFY_MATCH' => 'bg-indigo-100 text-indigo-800',
                                    $log->action === 'SYSTEM_INIT' => 'bg-purple-100 text-purple-800',
                                    default => 'bg-slate-100 text-slate-800',
                                };
                            @endphp
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $actionBadgeClass }}">
                                    {{ $log->action }}
                                </span>
                                <div class="text-[10px] font-mono text-slate-500 mt-0.5">{{ $log->module }}</div>
                            </td>

                            {{-- Deskripsi --}}
                            <td class="py-3.5 px-4">
                                <p class="text-slate-800 font-medium">{{ $log->description }}</p>
                                @if(!empty($log->properties))
                                    <details class="mt-1">
                                        <summary class="text-[10px] font-semibold text-purple-600 cursor-pointer hover:underline">
                                            Lihat Metadata JSON
                                        </summary>
                                        <pre class="mt-1 p-2 bg-slate-900 text-slate-200 rounded-lg text-[10px] font-mono overflow-x-auto">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </details>
                                @endif
                            </td>

                            {{-- IP Address --}}
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 text-[11px] font-mono">
                                <div>{{ $log->ip_address ?? '127.0.0.1' }}</div>
                                <div class="text-[9px] text-slate-400 truncate max-w-[150px]" title="{{ $log->user_agent }}">
                                    {{ Str::limit($log->user_agent, 25) }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada catatan log aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
