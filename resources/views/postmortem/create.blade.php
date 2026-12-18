@extends('layouts.app')

@section('title', 'Input Data Postmortem (PM) - DAVA')

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-1">
            <a href="{{ route('dashboard') }}" class="hover:text-sky-600 transition">Dashboard</a>
            <span>/</span>
            <span class="text-slate-700 font-medium">Formulir Postmortem</span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-rose-500"></span>
            Registrasi Temuan Jenazah & Pemeriksaan Postmortem
        </h1>
        <p class="text-sm text-slate-600 mt-1">
            Pencatatan hasil autopsi, odontogram postmortem, dan data forensik jenazah bencana (Form Merah Muda INTERPOL DVI).
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('rekonsiliasi.index') }}" 
           class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 shadow-sm transition">
            <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 4h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Buka Matriks Rekonsiliasi
        </a>
    </div>
</div>
@endsection

@section('content')
@php
    $oldTemuan = json_decode(old('ciri_khusus_fisik', '[]'), true);
    if (!is_array($oldTemuan)) {
        $oldTemuan = [];
    }
@endphp
<form action="{{ route('postmortem.store') }}" 
      method="POST" 
      enctype="multipart/form-data"
      x-data="postmortemForm(@js($oldTemuan))" 
      class="space-y-8">
    @csrf

    {{-- KARTU 1: REGISTRASI TEMUAN JENAZAH (POSTMORTEM INTAKE) --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-rose-500/10 via-rose-500/5 to-transparent px-6 py-4 border-b border-rose-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-rose-600 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-rose-500/20">
                    1
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Data Registrasi Temuan Jenazah</h2>
                    <p class="text-xs text-slate-500">Informasi penemuan di lokasi bencana dan kondisi kantong jenazah</p>
                </div>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                Form Merah Muda INTERPOL DVI
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Nomor Jenazah --}}
            <div>
                <label for="nomor_jenazah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nomor / Label Jenazah <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nomor_jenazah" 
                       name="nomor_jenazah" 
                       value="{{ old('nomor_jenazah', 'JN-PM-' . date('Ymd') . '-' . rand(100, 999)) }}"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 @error('nomor_jenazah') border-red-500 bg-red-50 @enderror"
                       required readonly>
                @error('nomor_jenazah')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kode Kantong Jenazah --}}
            <div>
                <label for="kantong_jenazah_kode" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Label Kantong Jenazah (Body Bag) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="kantong_jenazah_kode" 
                       name="kantong_jenazah_kode" 
                       value="{{ old('kantong_jenazah_kode', 'BAG-' . chr(rand(65, 90)) . '-' . rand(101, 999)) }}"
                       placeholder="Contoh: BAG-A-101"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 @error('kantong_jenazah_kode') border-red-500 bg-red-50 @enderror"
                       required>
                @error('kantong_jenazah_kode')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waktu Penemuan --}}
            <div>
                <label for="waktu_penemuan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Waktu Penemuan di Lapangan <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" 
                       id="waktu_penemuan" 
                       name="waktu_penemuan" 
                       value="{{ old('waktu_penemuan', date('Y-m-d\TH:i')) }}"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 @error('waktu_penemuan') border-red-500 bg-red-50 @enderror"
                       required>
                @error('waktu_penemuan')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lokasi Penemuan --}}
            <div class="md:col-span-2">
                <label for="lokasi_penemuan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Lokasi Penemuan (Sektor / Koordinat) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="lokasi_penemuan" 
                       name="lokasi_penemuan" 
                       value="{{ old('lokasi_penemuan') }}"
                       placeholder="Contoh: Bantaran Sungai Opak, Sektor 3, Jarak 4 km dari jembatan"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 @error('lokasi_penemuan') border-red-500 bg-red-50 @enderror"
                       required>
                @error('lokasi_penemuan')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Petugas Evakuasi --}}
            <div>
                <label for="petugas_evakuasi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Petugas / Unit SAR Evakuasi
                </label>
                <input type="text" 
                       id="petugas_evakuasi" 
                       name="petugas_evakuasi" 
                       value="{{ old('petugas_evakuasi') }}"
                       placeholder="Contoh: Tim SAR Gabungan Regu B"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
            </div>

            {{-- Kondisi Jenazah --}}
            <div>
                <label for="kondisi_jenazah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kondisi Fisik Jenazah <span class="text-red-500">*</span>
                </label>
                <select id="kondisi_jenazah" 
                        name="kondisi_jenazah" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 @error('kondisi_jenazah') border-red-500 bg-red-50 @enderror"
                        required>
                    <option value="utuh" {{ old('kondisi_jenazah') == 'utuh' ? 'selected' : '' }}>Utuh (Intact)</option>
                    <option value="rusak_ringan" {{ old('kondisi_jenazah') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan (Minor Damage)</option>
                    <option value="dekomposisi_lanjut" {{ old('kondisi_jenazah') == 'dekomposisi_lanjut' ? 'selected' : '' }}>Dekomposisi Lanjut (Advanced)</option>
                    <option value="terbakar" {{ old('kondisi_jenazah') == 'terbakar' ? 'selected' : '' }}>Terbakar (Charred)</option>
                    <option value="kerangka" {{ old('kondisi_jenazah') == 'kerangka' ? 'selected' : '' }}>Kerangka (Skeletonized)</option>
                    <option value="bagian_tubuh" {{ old('kondisi_jenazah') == 'bagian_tubuh' ? 'selected' : '' }}>Bagian Tubuh (Body Parts)</option>
                </select>
                @error('kondisi_jenazah')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Dugaan Jenis Kelamin --}}
            <div>
                <label for="jenis_kelamin_dugaan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Dugaan Jenis Kelamin (Awal) <span class="text-red-500">*</span>
                </label>
                <select id="jenis_kelamin_dugaan" 
                        name="jenis_kelamin_dugaan" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200"
                        required>
                    <option value="laki_laki" {{ old('jenis_kelamin_dugaan') == 'laki_laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="perempuan" {{ old('jenis_kelamin_dugaan') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                    <option value="tidak_dapat_ditentukan" {{ old('jenis_kelamin_dugaan') == 'tidak_dapat_ditentukan' ? 'selected' : '' }}>Tidak Dapat Ditentukan</option>
                </select>
            </div>

            {{-- Status Jenazah --}}
            <div>
                <label for="status_jenazah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Status Jenazah <span class="text-red-500">*</span>
                </label>
                <select id="status_jenazah" 
                        name="status_jenazah" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
                    <option value="belum_teridentifikasi" {{ old('status_jenazah') == 'belum_teridentifikasi' ? 'selected' : '' }}>Belum Teridentifikasi</option>
                    <option value="teridentifikasi" {{ old('status_jenazah') == 'teridentifikasi' ? 'selected' : '' }}>Teridentifikasi (Match)</option>
                    <option value="diserahkan_keluarga" {{ old('status_jenazah') == 'diserahkan_keluarga' ? 'selected' : '' }}>Telah Diserahkan ke Keluarga</option>
                </select>
            </div>
        </div>
    </div>

    {{-- KARTU 2: DETAIL PEMERIKSAAN MEDIS FORENSIK (DECIMAL) --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-teal-500/10 via-teal-500/5 to-transparent px-6 py-4 border-b border-teal-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-teal-500/20">
                    2
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pemeriksaan Postmortem & Atribut Fisik Forensik</h2>
                    <p class="text-xs text-slate-500">Antropometri jenazah, autopsi, dan penanggung jawab medis bersertifikasi</p>
                </div>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 border border-teal-200">
                Verifikasi Dokter Forensik
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-6">
            {{-- Kode Postmortem --}}
            <div>
                <label for="kode_postmortem" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kode Postmortem (PM) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="kode_postmortem" 
                       name="kode_postmortem" 
                       value="{{ old('kode_postmortem', 'PM-' . date('Y') . '-' . rand(1000, 9999)) }}"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 @error('kode_postmortem') border-red-500 bg-red-50 @enderror"
                       required readonly>
                @error('kode_postmortem')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Dokter Forensik / PJ Medis --}}
            <div class="md:col-span-2">
                <label for="penanggung_jawab_medis_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Dokter Spesialis Forensik Pemeriksa <span class="text-red-500">*</span>
                </label>
                <select id="penanggung_jawab_medis_id" 
                        name="penanggung_jawab_medis_id" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 @error('penanggung_jawab_medis_id') border-red-500 bg-red-50 @enderror"
                        required>
                    <option value="">-- Pilih Dokter Forensik --</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ old('penanggung_jawab_medis_id') == $doc->id ? 'selected' : '' }}>
                            {{ $doc->name }} ({{ $doc->spesialisasi ?? 'Dokter Forensik' }})
                        </option>
                    @endforeach
                </select>
                @error('penanggung_jawab_medis_id')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Pemeriksaan --}}
            <div>
                <label for="tanggal_pemeriksaan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Tanggal & Jam Pemeriksaan <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" 
                       id="tanggal_pemeriksaan" 
                       name="tanggal_pemeriksaan" 
                       value="{{ old('tanggal_pemeriksaan', date('Y-m-d\TH:i')) }}"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 @error('tanggal_pemeriksaan') border-red-500 bg-red-50 @enderror"
                       required>
                @error('tanggal_pemeriksaan')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jenis Kelamin Konfirmasi Medis --}}
            <div>
                <label for="jenis_kelamin" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Jenis Kelamin Hasil Medis <span class="text-red-500">*</span>
                </label>
                <select id="jenis_kelamin" 
                        name="jenis_kelamin" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200"
                        required>
                    <option value="laki_laki" {{ old('jenis_kelamin') == 'laki_laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="perempuan" {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                    <option value="tidak_dapat_ditentukan" {{ old('jenis_kelamin') == 'tidak_dapat_ditentukan' ? 'selected' : '' }}>Tidak Dapat Ditentukan</option>
                </select>
            </div>

            {{-- Golongan Darah --}}
            <div>
                <label for="golongan_darah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Golongan Darah Lab
                </label>
                <select id="golongan_darah" 
                        name="golongan_darah" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">
                    <option value="">-- Menunggu Hasil Serologi --</option>
                    @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $goldar)
                        <option value="{{ $goldar }}" {{ old('golongan_darah') == $goldar ? 'selected' : '' }}>{{ $goldar }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tinggi Badan (DECIMAL) --}}
            <div>
                <label for="tinggi_badan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Panjang / Tinggi Jenazah <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="number" 
                           step="0.01" 
                           min="30" 
                           max="250" 
                           id="tinggi_badan" 
                           name="tinggi_badan" 
                           value="{{ old('tinggi_badan') }}"
                           placeholder="Contoh: 172.00"
                           class="w-full rounded-xl border-slate-300 pr-12 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 @error('tinggi_badan') border-red-500 bg-red-50 @enderror"
                           required>
                    <span class="absolute right-3 top-2.5 text-xs font-bold text-slate-400">cm</span>
                </div>
                <span class="text-[11px] text-slate-500">Presisi dua angka desimal (cm)</span>
                @error('tinggi_badan')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Berat Badan (DECIMAL) --}}
            <div>
                <label for="berat_badan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Berat Badan Jenazah
                </label>
                <div class="relative">
                    <input type="number" 
                           step="0.01" 
                           min="2" 
                           max="300" 
                           id="berat_badan" 
                           name="berat_badan" 
                           value="{{ old('berat_badan') }}"
                           placeholder="Contoh: 67.80"
                           class="w-full rounded-xl border-slate-300 pr-12 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 @error('berat_badan') border-red-500 bg-red-50 @enderror">
                    <span class="absolute right-3 top-2.5 text-xs font-bold text-slate-400">kg</span>
                </div>
                <span class="text-[11px] text-slate-500">Presisi dua angka desimal (kg)</span>
                @error('berat_badan')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Perkiraan Waktu Kematian --}}
            <div>
                <label for="perkiraan_waktu_kematian" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Perkiraan Waktu Kematian (TOD)
                </label>
                <input type="datetime-local" 
                       id="perkiraan_waktu_kematian" 
                       name="perkiraan_waktu_kematian" 
                       value="{{ old('perkiraan_waktu_kematian') }}"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">
            </div>

            {{-- Penyebab Kematian --}}
            <div class="md:col-span-3">
                <label for="penyebab_kematian" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Penyebab Kematian (Cause of Death)
                </label>
                <input type="text" 
                       id="penyebab_kematian" 
                       name="penyebab_kematian" 
                       value="{{ old('penyebab_kematian') }}"
                       placeholder="Contoh: Asfiksia mekanik akibat tenggelam (drowning) disertai trauma tumpul toraks"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">
            </div>
        </div>
    </div>

    {{-- KARTU 3: TEMUAN MEDIS & CIRI KHUSUS POSTMORTEM DINAMIS (ALPINE.JS) --}}
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" @if($errors->any() || count($oldTemuan) > 0) open @endif>
        <summary class="bg-blue-50/70 px-6 py-4 border-b border-blue-100 cursor-pointer">
            <span class="font-bold text-slate-900">Temuan khusus, luka & properti</span>
            <span class="ml-2 text-xs text-slate-500">Opsional</span>
            <span class="ml-2 text-xs font-semibold text-blue-700" x-text="temuanMedisList.length + ' temuan'"></span>
        </summary>

        <div class="p-6">
            <input type="hidden" name="ciri_khusus_fisik" :value="JSON.stringify(temuanMedisList)">

            <button type="button"
                    @click="tambahTemuan()"
                    class="mb-4 text-sm font-semibold text-blue-700 hover:text-blue-900">
                + Tambah temuan
            </button>

            <div class="space-y-4">
                <template x-for="(item, index) in temuanMedisList" :key="index">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex flex-col md:flex-row items-start md:items-center gap-4 transition hover:border-blue-300">
                        <div class="flex items-center space-x-2 w-full md:w-auto">
                            <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-800 text-xs font-bold flex items-center justify-center" 
                                  x-text="index + 1">
                            </span>
                        </div>

                        {{-- Kategori Temuan --}}
                        <div class="w-full md:w-48">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Kategori Temuan</label>
                            <select x-model="item.kategori" 
                                    class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                                <option value="Tato Tubuh">Tato Tubuh</option>
                                <option value="Jaringan Parut / Operasi">Jaringan Parut / Bekas Operasi</option>
                                <option value="Trauma / Luka">Luka Antemortem / Perimortem</option>
                                <option value="Implan Medis / Plat Tulang">Implan Medis / Plat Bedah</option>
                                <option value="Properti / Perhiasan Menempel">Properti / Aksesoris Menempel</option>
                                <option value="Tanda Lahir">Tanda Lahir / Pigmentasi</option>
                            </select>
                        </div>

                        {{-- Lokasi Anatomis --}}
                        <div class="w-full md:w-56">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lokasi Anatomis Jenazah</label>
                            <input type="text" 
                                   x-model="item.lokasi" 
                                   placeholder="Misal: Regio deltoid dextra / Kuadran kanan bawah" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                        </div>

                        {{-- Deskripsi Temuan --}}
                        <div class="flex-1 w-full">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Deskripsi Hasil Pemeriksaan</label>
                            <input type="text" 
                                   x-model="item.deskripsi" 
                                   placeholder="Misal: Ditemukan tato burung elang 10x8 cm, sikatriks linear 6.2 cm" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                        </div>

                        {{-- Tombol Hapus --}}
                        <div class="pt-4 md:pt-3">
                            <button type="button" 
                                    @click="hapusTemuan(index)" 
                                    class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-100 rounded-lg transition" 
                                    title="Hapus baris ini">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="temuanMedisList.length === 0" 
                     class="py-8 text-center border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                    <p class="text-xs text-slate-500">Belum ada temuan ciri khusus postmortem.</p>
                </div>
            </div>
        </div>
    </details>

    {{-- KARTU 4: ODONTOGRAM POSTMORTEM, DNA & CATATAN AUTOPSI --}}
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" @if($errors->any() || old('data_odontologi') || old('profil_dna') || old('catatan_autopsi')) open @endif>
        <summary class="bg-emerald-50/70 px-6 py-4 border-b border-emerald-100 cursor-pointer">
            <span class="font-bold text-slate-900">Odontologi, DNA & catatan autopsi</span>
            <span class="ml-2 text-xs text-slate-500">Opsional</span>
        </summary>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Odontologi Postmortem --}}
            <div>
                <label for="data_odontologi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Formula Odontogram Postmortem
                </label>
                <textarea id="data_odontologi" 
                          name="data_odontologi" 
                          rows="4"
                          placeholder="Contoh: Elemen 47 restorasi resin komposit oklusal. Elemen 24 rotasi mesiolingual 15 derajat. Seluruh molar ketiga telah erupsi sempurna..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200">{{ old('data_odontologi') }}</textarea>
                <span class="text-[11px] text-slate-500">Hasil pemeriksaan visual dan rontgen rahang kamar jenazah.</span>
            </div>

            {{-- Profil DNA Postmortem --}}
            <div>
                <label for="profil_dna" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Hasil Ekstraksi Profil DNA (STR Loci)
                </label>
                <textarea id="profil_dna" 
                          name="profil_dna" 
                          rows="4"
                          placeholder="Contoh: D3S1358: 15,16; TH01: 7,9; D21S11: 29,31.2; FGA: 21,24; VWA: 16,18..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200">{{ old('profil_dna') }}</textarea>
                <span class="text-[11px] text-slate-500">Sampel DNA diambil dari tulang femur / jaringan otot dalam.</span>
            </div>

            {{-- Catatan Autopsi --}}
            <div class="md:col-span-2">
                <label for="catatan_autopsi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Ringkasan Hasil Autopsi (Pemeriksaan Luar & Dalam)
                </label>
                <textarea id="catatan_autopsi" 
                          name="catatan_autopsi" 
                          rows="3"
                          placeholder="Deskripsi temuan autopsi toraks, abdomen, kepala, atau barang bawaan..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200">{{ old('catatan_autopsi') }}</textarea>
            </div>
        </div>
    </details>

    {{-- KARTU 5: DOKUMEN PENDUKUNG POSTMORTEM (UPLOAD DENGAN CHECK num_nonnulls) --}}
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" @if($errors->any()) open @endif>
        <summary class="bg-rose-50/70 px-6 py-4 border-b border-rose-100 cursor-pointer">
            <span class="font-bold text-slate-900">Dokumen pendukung</span>
            <span class="ml-2 text-xs text-slate-500">Opsional</span>
        </summary>

        <div class="p-6">
            <button type="button"
                    @click="tambahDokumen()"
                    class="mb-4 text-sm font-semibold text-rose-700 hover:text-rose-900">
                + Tambah berkas
            </button>

            <div class="space-y-4">
                <template x-for="(doc, idx) in dokumenList" :key="idx">
                    <div class="p-4 bg-rose-50/50 rounded-xl border border-rose-100 flex flex-col md:flex-row items-start md:items-center gap-4">
                        <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-900 text-xs font-bold flex items-center justify-center" 
                              x-text="idx + 1">
                        </span>

                        {{-- Jenis Dokumen --}}
                        <div class="w-full md:w-56">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Jenis Dokumen</label>
                            <select :name="'dokumen[' + idx + '][jenis_dokumen]'" 
                                    x-model="doc.jenis"
                                    class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
                                <option value="foto_jenazah">Foto Kondisi Jenazah</option>
                                <option value="odontogram">Lembar Odontogram Forensik</option>
                                <option value="hasil_uji_dna">Sertifikat Hasil Uji DNA</option>
                                <option value="sidik_jari">Kartu Sidik Jari Postmortem</option>
                                <option value="foto_ciri_khusus">Foto Tato / Luka Jenazah</option>
                                <option value="lainnya">Dokumen Lainnya</option>
                            </select>
                        </div>

                        {{-- Judul Dokumen --}}
                        <div class="w-full md:w-64">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Judul Dokumen</label>
                            <input type="text" 
                                   :name="'dokumen[' + idx + '][judul_dokumen]'" 
                                   x-model="doc.judul"
                                   placeholder="Contoh: Foto Odontogram Rahang Atas" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
                        </div>

                        {{-- File Input --}}
                        <div class="flex-1 w-full">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Pilih Berkas</label>
                            <input type="file" 
                                   :name="'dokumen[' + idx + '][berkas]'" 
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-100 file:text-rose-700 hover:file:bg-rose-200">
                        </div>

                        {{-- Tombol Hapus --}}
                        <div class="pt-4 md:pt-3">
                            <button type="button" 
                                    @click="hapusDokumen(idx)" 
                                    class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-100 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="dokumenList.length === 0" 
                     class="py-6 text-center border-2 border-dashed border-rose-200 rounded-xl bg-rose-50/20">
                    <p class="text-xs text-slate-500">Belum ada dokumen postmortem yang dilampirkan.</p>
                </div>
            </div>
        </div>
    </details>

    {{-- TOMBOL SUBMIT / AKSI --}}
    <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-200">
        <button type="reset" 
                class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-800 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition shadow-sm">
            Reset Formulir
        </button>
        <button type="submit" 
                class="inline-flex items-center px-6 py-2.5 text-sm font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-md shadow-rose-600/30 transition hover:shadow-lg active:scale-95">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Berkas Postmortem
        </button>
    </div>
</form>
@endsection
