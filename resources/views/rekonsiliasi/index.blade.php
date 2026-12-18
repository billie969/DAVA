@extends('layouts.app')

@section('title', 'Matriks Rekonsiliasi & Kecocokan Identifikasi - DAVA')

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-1">
            <a href="{{ route('dashboard') }}" class="hover:text-sky-600 transition">Dashboard</a>
            <span>/</span>
            <span class="text-slate-700 font-medium">Rekonsiliasi Identifikasi</span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
            Matriks Rekonsiliasi & Pencocokan DVI (AM vs PM)
        </h1>
        <p class="text-sm text-slate-600 mt-1">
            Fase rekonsiliasi pleno komparatif data Antemortem dan Postmortem berdasarkan metode ilmiah primer & sekunder.
        </p>
    </div>
    <div class="flex items-center gap-3">
        @if(auth()->user()->isAdmin() || auth()->user()->isPetugasAdministrasi())
            <a href="{{ route('antemortem.create') }}" 
               class="inline-flex items-center px-3.5 py-2 text-xs font-bold text-amber-900 bg-amber-100 hover:bg-amber-200 border border-amber-300 rounded-xl transition shadow-sm">
                + Tambah AM
            </a>
        @endif
        @if(auth()->user()->isAdmin() || auth()->user()->isPetugasForensik())
            <a href="{{ route('postmortem.create') }}" 
               class="inline-flex items-center px-3.5 py-2 text-xs font-bold text-rose-900 bg-rose-100 hover:bg-rose-200 border border-rose-300 rounded-xl transition shadow-sm">
                + Tambah PM
            </a>
        @endif
    </div>
</div>
@endsection

@section('content')
<div x-data="rekonsiliasiMatrix(@js($formattedMatches))" class="space-y-6">

    {{-- BARIS FILTER & SEARCH CEPAT (ALPINE.JS LIVE FILTER) --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        {{-- Search Box --}}
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                Cari rekonsiliasi
            </label>
            <div class="relative">
                <input type="text" 
                       x-model="searchQuery" 
                       placeholder="Nama korban, nomor rekonsiliasi, atau kode AM/PM"
                       class="w-full pl-10 pr-4 py-2 text-sm rounded-xl border-slate-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200">
                <div class="absolute left-3.5 top-2.5 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <details class="mt-4 border-t border-slate-100 pt-3">
            <summary class="cursor-pointer text-xs font-semibold text-slate-600">Filter lanjutan: status dan skor</summary>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                {{-- Filter Status --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Status Kecocokan</label>
                    <select x-model="statusFilter" 
                            class="w-full py-2 text-sm rounded-xl border-slate-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200">
                        <option value="semua">Semua Status</option>
                        <option value="teridentifikasi_terkonfirmasi">Teridentifikasi Terkonfirmasi</option>
                        <option value="kemungkinan_cocok">Kemungkinan Cocok</option>
                        <option value="meragukan">Meragukan</option>
                        <option value="bukan_kecocokan">Bukan Kecocokan</option>
                    </select>
                </div>

                {{-- Filter Skor Minimum --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-600">Skor minimal</label>
                        <span class="text-xs font-extrabold text-emerald-600" x-text="minScore + '%'"></span>
                    </div>
                    <input type="range" 
                           min="0" 
                           max="100" 
                           step="5" 
                           x-model="minScore" 
                           class="w-full accent-emerald-600 cursor-pointer">
                </div>
            </div>
        </details>
    </div>

    {{-- TABEL MATRIKS REKONSILIASI --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Hasil Rekonsiliasi Sidang Pleno DVI</h3>
                <p class="text-xs text-slate-500">Menampilkan <span class="font-bold text-slate-700" x-text="filteredData.length"></span> dari total data terdaftar</p>
            </div>
            <div class="flex items-center space-x-2 text-xs">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                    Hijau: Teridentifikasi (>90%)
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-800">
                    Kuning: Kemungkinan Cocok
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-100/80 text-slate-600 uppercase text-[10px] tracking-wider font-extrabold border-b border-slate-200">
                        <th class="py-3 px-4">No. Rekonsiliasi</th>
                        <th class="py-3 px-4">Data Antemortem (AM)</th>
                        <th class="py-3 px-4">Data Postmortem (PM)</th>
                        <th class="py-3 px-4">Metode Primer/Sekunder</th>
                        <th class="py-3 px-4">Skor Kecocokan</th>
                        <th class="py-3 px-4">Status Pleno</th>
                        <th class="py-3 px-4">Penanggung Jawab Medis</th>
                        <th class="py-3 px-4 text-center">Aksi Komparasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="item in filteredData" :key="item.id">
                        <tr class="hover:bg-slate-50/80 transition group">
                            {{-- No. Rekonsiliasi --}}
                            <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                                <span class="font-mono text-sky-700" x-text="item.nomor_rekonsiliasi"></span>
                                <div class="text-[10px] text-slate-400" x-text="item.tanggal_rekonsiliasi"></div>
                            </td>

                            {{-- Data Antemortem --}}
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800" x-text="item.nama_korban"></div>
                                <div class="text-[11px] text-amber-600 font-mono font-medium" x-text="item.kode_antemortem"></div>
                                <div class="text-[10px] text-slate-500">
                                    TB: <span class="font-bold text-slate-700" x-text="item.am_tinggi"></span> cm | Gol: <span x-text="item.am_goldar"></span>
                                </div>
                            </td>

                            {{-- Data Postmortem --}}
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800" x-text="item.nomor_jenazah"></div>
                                <div class="text-[11px] text-rose-600 font-mono font-medium" x-text="item.kode_postmortem"></div>
                                <div class="text-[10px] text-slate-500">
                                    TB: <span class="font-bold text-slate-700" x-text="item.pm_tinggi"></span> cm | Gol: <span x-text="item.pm_goldar"></span>
                                </div>
                            </td>

                            {{-- Metode Identifikasi --}}
                            <td class="py-3.5 px-4 max-w-xs">
                                <span class="text-slate-700 font-medium" x-text="item.metode_identifikasi"></span>
                            </td>

                            {{-- Skor Kecocokan (DECIMAL) --}}
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <div class="w-16 bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="h-2 rounded-full transition-all duration-500"
                                             :class="{
                                                 'bg-emerald-500': item.skor_kecocokan >= 90,
                                                 'bg-amber-500': item.skor_kecocokan >= 70 && item.skor_kecocokan < 90,
                                                 'bg-rose-500': item.skor_kecocokan < 70
                                             }"
                                             :style="'width: ' + item.skor_kecocokan + '%'">
                                        </div>
                                    </div>
                                    <span class="font-bold text-xs font-mono" 
                                          :class="{
                                              'text-emerald-700': item.skor_kecocokan >= 90,
                                              'text-amber-700': item.skor_kecocokan >= 70 && item.skor_kecocokan < 90,
                                              'text-rose-700': item.skor_kecocokan < 70
                                          }"
                                          x-text="parseFloat(item.skor_kecocokan).toFixed(2) + '%'">
                                    </span>
                                </div>
                            </td>

                            {{-- Status --}}
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wide uppercase inline-flex items-center gap-1"
                                      :class="{
                                          'bg-emerald-100 text-emerald-800 border border-emerald-200': item.status_kecocokan === 'teridentifikasi_terkonfirmasi',
                                          'bg-amber-100 text-amber-800 border border-amber-200': item.status_kecocokan === 'kemungkinan_cocok',
                                          'bg-slate-100 text-slate-800 border border-slate-200': item.status_kecocokan === 'meragukan',
                                          'bg-rose-100 text-rose-800 border border-rose-200': item.status_kecocokan === 'bukan_kecocokan'
                                      }">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                          :class="{
                                              'bg-emerald-600': item.status_kecocokan === 'teridentifikasi_terkonfirmasi',
                                              'bg-amber-600': item.status_kecocokan === 'kemungkinan_cocok',
                                              'bg-slate-600': item.status_kecocokan === 'meragukan',
                                              'bg-rose-600': item.status_kecocokan === 'bukan_kecocokan'
                                          }"></span>
                                    <span x-text="formatStatus(item.status_kecocokan)"></span>
                                </span>
                            </td>

                            {{-- Penanggung Jawab Medis (RESTRICT) --}}
                            <td class="py-3.5 px-4 text-slate-700">
                                <div class="font-semibold text-xs text-slate-900" x-text="item.dokter_nama"></div>
                                <div class="text-[10px] text-slate-500" x-text="item.dokter_spesialisasi"></div>
                            </td>

                            {{-- Aksi Modal Side-by-Side --}}
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <button type="button" 
                                        @click="bukaModalKomparasi(item)" 
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 rounded-xl transition shadow-sm active:scale-95">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    Bandingkan AM vs PM
                                </button>
                            </td>
                        </tr>
                    </template>

                    {{-- Empty State --}}
                    <tr x-show="filteredData.length === 0">
                        <td colspan="8" class="py-12 text-center text-slate-400">
                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm font-semibold text-slate-600">Tidak ada data rekonsiliasi yang cocok dengan filter pencarian.</p>
                            <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau turunkan batas ambang skor minimal.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL KOMPARASI SIDE-BY-SIDE (ALPINE.JS INTERACTIVITY) --}}
    <div x-show="modalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all"
             @click.away="modalOpen = false">
            
            {{-- Modal Header --}}
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div>
                    <span class="text-xs font-mono font-bold text-sky-400" x-text="activeItem?.nomor_rekonsiliasi"></span>
                    <h3 class="text-lg font-extrabold text-white">Komparasi Ilmiah Antemortem vs Postmortem</h3>
                </div>
                <button type="button" 
                        @click="modalOpen = false" 
                        class="p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Body: Comparison Table --}}
            <div class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">
                {{-- Score Banner --}}
                <div class="p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 border"
                     :class="{
                         'bg-emerald-50 border-emerald-200 text-emerald-900': activeItem?.skor_kecocokan >= 90,
                         'bg-amber-50 border-amber-200 text-amber-900': activeItem?.skor_kecocokan >= 70 && activeItem?.skor_kecocokan < 90,
                         'bg-rose-50 border-rose-200 text-rose-900': activeItem?.skor_kecocokan < 70
                     }">
                    <div>
                        <div class="text-xs uppercase tracking-wider font-bold">Tingkat Keyakinan Rekonsiliasi Forensik</div>
                        <div class="text-2xl font-black font-mono mt-0.5">
                            Skor Kecocokan: <span x-text="activeItem?.skor_kecocokan + '%'"></span>
                        </div>
                        <p class="text-xs mt-1" x-text="activeItem?.metode_identifikasi"></p>
                    </div>
                    <div class="text-right">
                        <span class="px-3 py-1.5 rounded-full text-xs font-black uppercase tracking-wider"
                              :class="{
                                  'bg-emerald-600 text-white': activeItem?.status_kecocokan === 'teridentifikasi_terkonfirmasi',
                                  'bg-amber-600 text-white': activeItem?.status_kecocokan === 'kemungkinan_cocok',
                                  'bg-slate-600 text-white': activeItem?.status_kecocokan === 'meragukan',
                                  'bg-rose-600 text-white': activeItem?.status_kecocokan === 'bukan_kecocokan'
                              }"
                              x-text="formatStatus(activeItem?.status_kecocokan)">
                        </span>
                    </div>
                </div>

                {{-- Side-by-Side Comparison Columns --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Kolom AM --}}
                    <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200">
                        <div class="flex items-center space-x-2 text-amber-800 font-bold text-sm mb-3">
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                            <h4>Formulir Antemortem (AM)</h4>
                        </div>
                        <dl class="space-y-2.5 text-xs">
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Nama Korban Hilang</dt>
                                <dd class="font-bold text-slate-900 text-sm" x-text="activeItem?.nama_korban"></dd>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <dt class="text-[10px] uppercase font-bold text-slate-500">Tinggi Badan</dt>
                                    <dd class="font-bold text-slate-800 font-mono" x-text="activeItem?.am_tinggi + ' cm'"></dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase font-bold text-slate-500">Golongan Darah</dt>
                                    <dd class="font-bold text-slate-800" x-text="activeItem?.am_goldar"></dd>
                                </div>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Ciri Khusus / Tato</dt>
                                <dd class="text-slate-800 bg-white p-2 rounded-lg border border-amber-100" x-text="activeItem?.am_ciri"></dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Catatan Gigi (Odontologi)</dt>
                                <dd class="text-slate-800 bg-white p-2 rounded-lg border border-amber-100" x-text="activeItem?.am_odontologi"></dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Profil DNA Rujukan</dt>
                                <dd class="text-slate-800 bg-white p-2 rounded-lg border border-amber-100 font-mono text-[11px]" x-text="activeItem?.am_dna"></dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Kolom PM --}}
                    <div class="p-4 rounded-2xl bg-rose-50/50 border border-rose-200">
                        <div class="flex items-center space-x-2 text-rose-800 font-bold text-sm mb-3">
                            <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                            <h4>Pemeriksaan Postmortem (PM)</h4>
                        </div>
                        <dl class="space-y-2.5 text-xs">
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Label Jenazah / Kantong</dt>
                                <dd class="font-bold text-slate-900 text-sm" x-text="activeItem?.nomor_jenazah"></dd>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <dt class="text-[10px] uppercase font-bold text-slate-500">Panjang Jenazah</dt>
                                    <dd class="font-bold text-slate-800 font-mono" x-text="activeItem?.pm_tinggi + ' cm'"></dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase font-bold text-slate-500">Golongan Darah Lab</dt>
                                    <dd class="font-bold text-slate-800" x-text="activeItem?.pm_goldar"></dd>
                                </div>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Temuan Fisik / Tato Jenazah</dt>
                                <dd class="text-slate-800 bg-white p-2 rounded-lg border border-rose-100" x-text="activeItem?.pm_ciri"></dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Odontogram Forensik</dt>
                                <dd class="text-slate-800 bg-white p-2 rounded-lg border border-rose-100" x-text="activeItem?.pm_odontologi"></dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase font-bold text-slate-500">Profil DNA Jenazah</dt>
                                <dd class="text-slate-800 bg-white p-2 rounded-lg border border-rose-100 font-mono text-[11px]" x-text="activeItem?.pm_dna"></dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- Catatan Rekonsiliasi Sidang Pleno --}}
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                    <h5 class="text-xs font-bold text-slate-900 mb-1">Berita Acara & Kesimpulan Rekonsiliasi Pleno DVI:</h5>
                    <p class="text-xs text-slate-700 italic" x-text="activeItem?.catatan_rekonsiliasi"></p>
                    <div class="mt-3 pt-3 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                        <span>Penanggung Jawab Medis: <strong class="text-slate-800" x-text="activeItem?.dokter_nama"></strong></span>
                        <span class="text-emerald-600 font-bold">&#10003; Terverifikasi Berdasarkan Standar INTERPOL DVI</span>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end space-x-3">
                <button type="button" 
                        @click="modalOpen = false" 
                        class="px-4 py-2 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-sm">
                    Tutup
                </button>
                <button type="button" 
                        onclick="window.print()" 
                        class="inline-flex items-center px-4 py-2 text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 rounded-xl transition shadow-sm">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak Berita Acara Rekonsiliasi
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
