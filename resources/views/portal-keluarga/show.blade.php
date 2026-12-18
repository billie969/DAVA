@extends('layouts.app')

@section('title', 'Detail Laporan - ' . $laporan->nomor_laporan . ' - DAVA')

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-1">
            <a href="{{ route('portal-keluarga.index') }}" class="text-sky-600 hover:underline">Laporan Saya</a>
            <span>/</span>
            <span class="text-slate-700 font-medium">{{ $laporan->nomor_laporan }}</span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
            Detail Laporan Korban: {{ $laporan->nama_korban_hilang }}
        </h1>
        <p class="text-sm text-slate-600 mt-1">
            Informasi lengkap berkas kehilangan dan pemantauan status proses identifikasi DVI.
        </p>
    </div>
    <div>
        <a href="{{ route('portal-keluarga.index') }}" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Laporan
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Kartu Status Progres --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <span class="font-mono text-xs font-bold text-sky-700 bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-200">
                    {{ $laporan->nomor_laporan }}
                </span>
                <span class="text-xs text-slate-400 ml-2">&bull; Terdaftar: {{ $laporan->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                    @if($laporan->status_laporan === 'teridentifikasi') bg-emerald-100 text-emerald-800 border border-emerald-300
                    @elseif($laporan->status_laporan === 'diproses') bg-sky-100 text-sky-800 border border-sky-300
                    @elseif($laporan->status_laporan === 'ditutup') bg-slate-200 text-slate-800 border border-slate-300
                    @else bg-amber-100 text-amber-800 border border-amber-300 @endif">
                    {{ str_replace('_', ' ', $laporan->status_laporan) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-500 font-semibold block">Nama Korban Hilang</span>
                <span class="text-base font-extrabold text-slate-900">{{ $laporan->nama_korban_hilang }}</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-500 font-semibold block">Terakhir Dilihat</span>
                <span class="text-sm font-bold text-slate-800">{{ $laporan->tempat_terakhir_dilihat }}</span>
                <span class="text-[11px] text-slate-400 block">{{ \Carbon\Carbon::parse($laporan->tanggal_terakhir_dilihat)->format('d M Y') }}</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-500 font-semibold block">Nama Pelapor & Hubungan</span>
                <span class="text-sm font-bold text-slate-800">{{ $laporan->nama_pelapor }}</span>
                <span class="text-[11px] text-slate-500 block">Hubungan: {{ $laporan->hubungan_pelapor }}</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-500 font-semibold block">Kontak Pelapor</span>
                <span class="text-sm font-bold text-slate-800 font-mono">{{ $laporan->kontak_pelapor }}</span>
            </div>
        </div>

        @if($laporan->catatan_pelaporan)
            <div class="mt-4 p-4 rounded-xl bg-amber-50/60 border border-amber-200/60 text-xs text-amber-900">
                <span class="font-bold block mb-1">Catatan Tambahan Pelaporan:</span>
                <p>{{ $laporan->catatan_pelaporan }}</p>
            </div>
        @endif
    </div>

    {{-- Detail Data Antemortem Medis & Fisik --}}
    @if($laporan->dataAntemortem)
        @php $am = $laporan->dataAntemortem; @endphp
        <details class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <summary class="cursor-pointer">
                <span class="font-bold text-slate-900">Data Antemortem</span>
                <span class="ml-2 text-xs text-slate-500">AM: {{ $am->kode_antemortem }}</span>
                <span class="ml-2 text-xs text-slate-500">Dicatat {{ \Carbon\Carbon::parse($am->tanggal_pencatatan)->format('d M Y') }}</span>
            </summary>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-400 block font-medium">Jenis Kelamin</span>
                    <span class="font-bold text-slate-800 uppercase">{{ str_replace('_', ' ', $am->jenis_kelamin) }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-400 block font-medium">Golongan Darah</span>
                    <span class="font-bold text-slate-800">{{ $am->golongan_darah ?? '-' }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-400 block font-medium">Tinggi Badan</span>
                    <span class="font-bold text-slate-800">{{ number_format($am->tinggi_badan, 2) }} cm</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-400 block font-medium">Berat Badan</span>
                    <span class="font-bold text-slate-800">{{ $am->berat_badan ? number_format($am->berat_badan, 2) . ' kg' : '-' }}</span>
                </div>
            </div>

            @if(!empty($am->ciri_khusus_fisik))
                @php
                    $ciriItems = is_array($am->ciri_khusus_fisik)
                        ? $am->ciri_khusus_fisik
                        : json_decode($am->ciri_khusus_fisik, true);
                @endphp
                <div class="p-4 bg-slate-50 rounded-xl space-y-2">
                    <span class="text-xs font-bold text-slate-700 block">Ciri Khusus Fisik / Medis:</span>
                    <div class="flex flex-wrap gap-2">
                        @if(is_array($ciriItems))
                            @foreach($ciriItems as $trait)
                                <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-800 text-xs font-semibold border border-sky-200">
                                    @if(is_array($trait))
                                        {{ trim(($trait['kategori'] ?? '') . (!empty($trait['lokasi']) ? ' (' . $trait['lokasi'] . ')' : '') . (!empty($trait['deskripsi']) ? ': ' . $trait['deskripsi'] : '')) }}
                                    @else
                                        {{ $trait }}
                                    @endif
                                </span>
                            @endforeach
                        @else
                            <p class="text-xs text-slate-600">{{ $am->ciri_khusus_fisik }}</p>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Dokumen Pendukung --}}
            @if($am->dokumenPendukung && $am->dokumenPendukung->count() > 0)
                <div class="pt-3 border-t border-slate-100">
                    <span class="text-xs font-bold text-slate-700 block mb-2">Dokumen Pendukung Terlampir ({{ $am->dokumenPendukung->count() }}):</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                        @foreach($am->dokumenPendukung as $doc)
                            <div class="p-2.5 rounded-xl border border-slate-200 bg-white flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-bold text-slate-800 block">{{ $doc->judul_dokumen }}</span>
                                    <span class="text-[10px] text-slate-400 uppercase">{{ $doc->jenis_dokumen }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-mono text-[10px] font-bold border border-emerald-200">
                                    Tersimpan
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </details>
    @endif
</div>
@endsection
