<?php $__env->startSection('title', 'Portal Pemantauan Keluarga - DAVA'); ?>

<?php $__env->startSection('header'); ?>
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Portal Pelayanan Masyarakat</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-600 font-medium">Laporan Saya</span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
            Portal Pemantauan Status Korban Hilang
        </h1>
    </div>
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        Keluarga Pelapor
    </span>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 rounded-2xl p-6 sm:p-8 text-white shadow-xl shadow-emerald-600/20">
        <!-- Decorative -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/5 rounded-full"></div>
        <div class="absolute -bottom-8 -right-8 w-28 h-28 bg-white/5 rounded-full"></div>
        
        <div class="relative z-10 max-w-2xl space-y-3">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <h2 class="text-lg font-bold">Informasi Penting untuk Keluarga</h2>
            </div>
            <p class="text-sm text-emerald-100 leading-relaxed">
                Tim DVI Gabungan terus berupaya mencocokkan data (DNA & ciri fisik) dengan temuan di lapangan. 
                Seluruh perkembangan laporan Anda tercatat secara otomatis dan dapat dipantau di bawah ini.
            </p>
        </div>
        <a href="<?php echo e(route('portal-keluarga.create')); ?>"
           class="absolute z-10 right-6 top-6 sm:right-8 sm:top-8 inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-emerald-800 shadow-lg shadow-emerald-900/10 hover:bg-emerald-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Laporan Baru
        </a>
    </div>

    
    <div class="space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Berkas Laporan Anda
            </h3>
            <form method="GET" action="<?php echo e(route('portal-keluarga.index')); ?>" class="flex flex-col sm:flex-row gap-2">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                       placeholder="Cari nama atau nomor laporan"
                       class="w-full sm:w-64 rounded-xl border-slate-300 text-xs focus:border-emerald-500 focus:ring-emerald-200">
                <select name="status" class="rounded-xl border-slate-300 text-xs focus:border-emerald-500 focus:ring-emerald-200">
                    <option value="">Semua status</option>
                    <?php $__currentLoopData = ['menunggu_verifikasi' => 'Menunggu Verifikasi', 'diproses' => 'Dalam Proses', 'teridentifikasi' => 'Teridentifikasi', 'ditutup' => 'Ditutup']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(request('status') === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-700 transition">Filter</button>
            </form>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $myReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden hover:border-emerald-300/80 transition duration-300">
                
                <div class="p-6 pb-4 border-b border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-lg border border-sky-200">
                                    <?php echo e($laporan->nomor_laporan); ?>

                                </span>
                                <span class="text-xs text-slate-400">
                                    <svg class="w-3.5 h-3.5 inline -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <?php echo e($laporan->created_at->format('d M Y H:i')); ?>

                                </span>
                            </div>
                            <h4 class="text-lg font-extrabold text-slate-900">
                                <?php echo e($laporan->nama_korban_hilang); ?>

                            </h4>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Hubungan: <strong class="text-slate-700"><?php echo e($laporan->hubungan_pelapor); ?></strong>
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span class="font-mono"><?php echo e($laporan->kontak_pelapor); ?></span>
                                </span>
                            </div>
                        </div>

                        
                        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                            <?php if($laporan->status_laporan === 'teridentifikasi'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-ping"></span>
                                    &#10003; Teridentifikasi
                                </span>
                            <?php elseif($laporan->status_laporan === 'diproses'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold">
                                    <span class="w-2 h-2 rounded-full bg-amber-600 animate-pulse"></span>
                                    Dalam Proses
                                </span>
                            <?php elseif($laporan->status_laporan === 'ditutup'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-200 text-slate-800 border border-slate-300 text-xs font-bold">
                                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                                    Ditutup
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold">
                                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                    Menunggu Verifikasi
                                </span>
                            <?php endif; ?>

                            <a href="<?php echo e(route('portal-keluarga.show', $laporan->id)); ?>"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition shadow-sm">
                                Detail Berkas
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                
                <details class="border-t border-slate-100 bg-slate-50/50">
                    <summary class="cursor-pointer px-6 py-4 text-xs font-bold text-slate-600">
                        Lihat tahapan investigasi
                    </summary>
                    <div class="px-6 pb-6">
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                        
                        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200">
                            <div class="flex items-center gap-1.5 font-bold text-emerald-800 mb-1">
                                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px]">✓</span>
                                Laporan Masuk
                            </div>
                            <p class="text-[10px] text-emerald-700 leading-relaxed">Registrasi awal selesai diverifikasi petugas.</p>
                        </div>

                        
                        <div class="p-3.5 rounded-xl <?php echo e($laporan->dataAntemortem ? 'bg-emerald-50 border-emerald-200' : 'bg-white border-slate-200'); ?>">
                            <div class="flex items-center gap-1.5 font-bold <?php echo e($laporan->dataAntemortem ? 'text-emerald-800' : 'text-slate-400'); ?> mb-1">
                                <span class="w-5 h-5 rounded-full <?php echo e($laporan->dataAntemortem ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500'); ?> flex items-center justify-center text-[10px]">
                                    <?php echo e($laporan->dataAntemortem ? '✓' : '2'); ?>

                                </span>
                                Data Antemortem
                            </div>
                            <p class="text-[10px] <?php echo e($laporan->dataAntemortem ? 'text-emerald-700' : 'text-slate-400'); ?> leading-relaxed">
                                <?php echo e($laporan->dataAntemortem ? 'Tercatat: ' . $laporan->dataAntemortem->kode_antemortem : 'Sedang dikumpulkan'); ?>

                            </p>
                        </div>

                        
                        <?php
                            $hasMatch = $laporan->dataAntemortem && $laporan->dataAntemortem->kecocokanIdentifikasi->count() > 0;
                        ?>
                        <div class="p-3.5 rounded-xl <?php echo e($hasMatch ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200'); ?>">
                            <div class="flex items-center gap-1.5 font-bold <?php echo e($hasMatch ? 'text-emerald-800' : 'text-amber-800'); ?> mb-1">
                                <span class="w-5 h-5 rounded-full <?php echo e($hasMatch ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white'); ?> flex items-center justify-center text-[10px]">
                                    <?php echo e($hasMatch ? '✓' : '3'); ?>

                                </span>
                                Komparasi Forensik
                            </div>
                            <p class="text-[10px] <?php echo e($hasMatch ? 'text-emerald-700' : 'text-amber-700'); ?> leading-relaxed">
                                <?php echo e($hasMatch ? 'Kecocokan ditemukan & diuji' : 'Pencocokan DNA terus berjalan'); ?>

                            </p>
                        </div>

                        
                        <div class="p-3.5 rounded-xl <?php echo e($laporan->status_laporan === 'teridentifikasi' ? 'bg-emerald-50 border-emerald-200' : 'bg-white border-slate-200'); ?>">
                            <div class="flex items-center gap-1.5 font-bold <?php echo e($laporan->status_laporan === 'teridentifikasi' ? 'text-emerald-800' : 'text-slate-400'); ?> mb-1">
                                <span class="w-5 h-5 rounded-full <?php echo e($laporan->status_laporan === 'teridentifikasi' ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500'); ?> flex items-center justify-center text-[10px]">
                                    <?php echo e($laporan->status_laporan === 'teridentifikasi' ? '✓' : '4'); ?>

                                </span>
                                Sidang Pleno
                            </div>
                            <p class="text-[10px] <?php echo e($laporan->status_laporan === 'teridentifikasi' ? 'text-emerald-700' : 'text-slate-400'); ?> leading-relaxed">
                                <?php echo e($laporan->status_laporan === 'teridentifikasi' ? 'Identifikasi SAH' : 'Menunggu hasil sidang'); ?>

                            </p>
                            </div>
                        </div>
                    </details>
                </div>

                
                <?php
                    $confirmedMatch = $laporan->dataAntemortem?->kecocokanIdentifikasi
                        ?->where('status_kecocokan', 'teridentifikasi_terkonfirmasi')
                        ->first();
                ?>
                <?php if($laporan->status_laporan === 'teridentifikasi' && $confirmedMatch): ?>
                    <div class="px-6 pb-6">
                        <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm font-bold text-emerald-900">Hasil Identifikasi Resmi</p>
                                    <p class="text-xs text-emerald-800"><?php echo e($confirmedMatch->catatan_rekonsiliasi); ?></p>
                                    <p class="text-[11px] text-emerald-700 pt-1">
                                        Metode: <strong><?php echo e($confirmedMatch->metode_identifikasi); ?></strong> &bull; 
                                        Skor: <strong><?php echo e($confirmedMatch->skor_kecocokan); ?>%</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 text-slate-300 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h4 class="text-sm font-bold text-slate-700 mb-1">Belum Ada Laporan</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Belum ada laporan kehilangan yang terdaftar pada akun Anda.
                </p>
                <a href="<?php echo e(route('portal-keluarga.create')); ?>"
                   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition">
                    Buat Laporan Pertama
                </a>
            </div>
        <?php endif; ?>

        <?php if($myReports->hasPages()): ?>
            <div class="pt-2">
                <?php echo e($myReports->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tugas\sms 5\WF\resources\views\portal-keluarga\index.blade.php ENDPATH**/ ?>