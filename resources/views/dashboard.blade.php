@extends('layouts.app')

@section('title', 'Dashboard Utama - DAVA')

@section('header')
<h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard</h1>
@endsection

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Laporan Kehilangan</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalLaporan }}</h2>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Temuan Jenazah</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalJenazah }}</h2>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Teridentifikasi</p>
            <h2 class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $totalTeridentifikasi }}</h2>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Dalam Proses</p>
            <h2 class="mt-2 text-3xl font-extrabold text-sky-600">{{ $totalProses }}</h2>
        </div>
    </div>

    <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <h2 class="text-sm font-bold text-slate-900 mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
            @if(auth()->user()->isAdmin() || auth()->user()->isPetugasAdministrasi())
                <a href="{{ route('antemortem.create') }}"
                   class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-bold text-amber-900 hover:bg-amber-100 transition">
                    Formulir Antemortem
                </a>
            @endif
            @if(auth()->user()->isAdmin() || auth()->user()->isPetugasForensik())
                <a href="{{ route('postmortem.create') }}"
                   class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-900 hover:bg-rose-100 transition">
                    Formulir Postmortem
                </a>
            @endif
            <a href="{{ route('rekonsiliasi.index') }}"
               class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-bold text-teal-900 hover:bg-teal-100 transition">
                Matriks Rekonsiliasi
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-xl border border-purple-200 bg-purple-50 px-4 py-3 text-sm font-bold text-purple-900 hover:bg-purple-100 transition">
                    Daftar Akun Pengguna
                </a>
                <a href="{{ route('admin.audit-log') }}"
                   class="rounded-xl border border-purple-200 bg-purple-50 px-4 py-3 text-sm font-bold text-purple-900 hover:bg-purple-100 transition">
                    Audit Log
                </a>
            @endif
        </div>
    </section>
</div>
@endsection
