<?php $__env->startSection('title', 'Input Data Antemortem (AM) - DAVA'); ?>

<?php $__env->startSection('header'); ?>
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-1">
            <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-sky-600 transition">Dashboard</a>
            <span>/</span>
            <span class="text-slate-700 font-medium">Formulir Antemortem</span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
            Registrasi Laporan Kehilangan & Data Antemortem
        </h1>
        <p class="text-sm text-slate-600 mt-1">
            Pencatatan data identitas primer dan sekunder korban hilang dari pelaporan keluarga/masyarakat (Form Kuning INTERPOL DVI).
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a href="<?php echo e(route('rekonsiliasi.index')); ?>" 
           class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 shadow-sm transition">
            <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 4h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Lihat Matriks Rekonsiliasi
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $oldCiri = json_decode(old('ciri_khusus_fisik', '[]'), true);
    if (!is_array($oldCiri)) {
        $oldCiri = [];
    }
?>
<form action="<?php echo e(route('antemortem.store')); ?>" 
      method="POST" 
      enctype="multipart/form-data"
      x-data="antemortemForm(<?php echo \Illuminate\Support\Js::from($oldCiri)->toHtml() ?>)" 
      class="space-y-8">
    <?php echo csrf_field(); ?>

    
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent px-6 py-4 border-b border-amber-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-amber-500/20">
                    1
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Data Pelaporan Kehilangan (Intake Pelapor)</h2>
                    <p class="text-xs text-slate-500">Informasi identitas pelapor dan kondisi terakhir saat korban terlihat</p>
                </div>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 border border-amber-200">
                Form Kuning INTERPOL DVI
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div>
                <label for="nomor_laporan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nomor Laporan <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nomor_laporan" 
                       name="nomor_laporan" 
                       value="<?php echo e(old('nomor_laporan', 'LP-AM-' . date('Ymd') . '-' . rand(100, 999))); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 <?php $__errorArgs = ['nomor_laporan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required readonly>
                <?php $__errorArgs = ['nomor_laporan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="nama_pelapor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Lengkap Pelapor <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nama_pelapor" 
                       name="nama_pelapor" 
                       value="<?php echo e(old('nama_pelapor')); ?>"
                       placeholder="Contoh: Ahmad Fauzi"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 <?php $__errorArgs = ['nama_pelapor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['nama_pelapor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="hubungan_pelapor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Hubungan dengan Korban <span class="text-red-500">*</span>
                </label>
                <select id="hubungan_pelapor" 
                        name="hubungan_pelapor" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 <?php $__errorArgs = ['hubungan_pelapor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required>
                    <option value="">-- Pilih Hubungan --</option>
                    <?php $__currentLoopData = ['Orang Tua (Ayah/Ibu)', 'Anak Kandung', 'Suami/Istri', 'Saudara Kandung', 'Kerabat/Keluarga Lain', 'Teman/Kolega']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($relasi); ?>" <?php echo e(old('hubungan_pelapor') == $relasi ? 'selected' : ''); ?>><?php echo e($relasi); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['hubungan_pelapor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="kontak_pelapor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nomor Telepon/HP Pelapor <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="kontak_pelapor" 
                       name="kontak_pelapor" 
                       value="<?php echo e(old('kontak_pelapor')); ?>"
                       placeholder="08123456789"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 <?php $__errorArgs = ['kontak_pelapor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['kontak_pelapor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="nama_korban_hilang" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Korban yang Dilaporkan Hilang <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nama_korban_hilang" 
                       name="nama_korban_hilang" 
                       value="<?php echo e(old('nama_korban_hilang')); ?>"
                       placeholder="Contoh: Rian Hidayat"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 <?php $__errorArgs = ['nama_korban_hilang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['nama_korban_hilang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="tanggal_terakhir_dilihat" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Tanggal & Waktu Terakhir Dilihat <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" 
                       id="tanggal_terakhir_dilihat" 
                       name="tanggal_terakhir_dilihat" 
                       value="<?php echo e(old('tanggal_terakhir_dilihat')); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 <?php $__errorArgs = ['tanggal_terakhir_dilihat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['tanggal_terakhir_dilihat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="md:col-span-2">
                <label for="tempat_terakhir_dilihat" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Lokasi/Tempat Terakhir Dilihat <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="tempat_terakhir_dilihat" 
                       name="tempat_terakhir_dilihat" 
                       value="<?php echo e(old('tempat_terakhir_dilihat')); ?>"
                       placeholder="Contoh: Area Perkemahan Sektor 2, Lereng Gunung Merapi"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 <?php $__errorArgs = ['tempat_terakhir_dilihat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['tempat_terakhir_dilihat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="catatan_pelaporan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kronologi Singkat / Catatan Tambahan
                </label>
                <input type="text" 
                       id="catatan_pelaporan" 
                       name="catatan_pelaporan" 
                       value="<?php echo e(old('catatan_pelaporan')); ?>"
                       placeholder="Informasi kronologi evakuasi/kehilangan..."
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200">
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-sky-500/10 via-sky-500/5 to-transparent px-6 py-4 border-b border-sky-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-sky-600 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-sky-500/20">
                    2
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Data Forensik Antemortem & Atribut Fisik</h2>
                    <p class="text-xs text-slate-500">Spesifikasi metrik fisik presisi tinggi dan verifikator medis resmi</p>
                </div>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-sky-100 text-sky-800 border border-sky-200">
                Verifikasi PJ Medis Resmi
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <div>
                <label for="kode_antemortem" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kode Antemortem (AM) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="kode_antemortem" 
                       name="kode_antemortem" 
                       value="<?php echo e(old('kode_antemortem', 'AM-' . date('Y') . '-' . rand(1000, 9999))); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 <?php $__errorArgs = ['kode_antemortem'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required readonly>
                <?php $__errorArgs = ['kode_antemortem'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="md:col-span-2">
                <label for="penanggung_jawab_medis_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Penanggung Jawab Medis / Dokter Verifikator <span class="text-red-500">*</span>
                </label>
                <select id="penanggung_jawab_medis_id" 
                        name="penanggung_jawab_medis_id" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 <?php $__errorArgs = ['penanggung_jawab_medis_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required>
                    <option value="">-- Pilih Dokter / PJ Medis --</option>
                    <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($doc->id); ?>" <?php echo e(old('penanggung_jawab_medis_id') == $doc->id ? 'selected' : ''); ?>>
                            <?php echo e($doc->name); ?> (<?php echo e($doc->spesialisasi ?? 'Dokter Forensik'); ?> - NIP: <?php echo e($doc->nip_str ?? '-'); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['penanggung_jawab_medis_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="tanggal_pencatatan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Tanggal Wawancara/Pencatatan <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" 
                       id="tanggal_pencatatan" 
                       name="tanggal_pencatatan" 
                       value="<?php echo e(old('tanggal_pencatatan', date('Y-m-d\TH:i'))); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 <?php $__errorArgs = ['tanggal_pencatatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['tanggal_pencatatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="jenis_kelamin" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Jenis Kelamin <span class="text-red-500">*</span>
                </label>
                <select id="jenis_kelamin" 
                        name="jenis_kelamin" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 <?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required>
                    <option value="laki_laki" <?php echo e(old('jenis_kelamin') == 'laki_laki' ? 'selected' : ''); ?>>Laki-laki</option>
                    <option value="perempuan" <?php echo e(old('jenis_kelamin') == 'perempuan' ? 'selected' : ''); ?>>Perempuan</option>
                </select>
                <?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="golongan_darah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Golongan Darah
                </label>
                <select id="golongan_darah" 
                        name="golongan_darah" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200">
                    <option value="">-- Tidak Tahu / Belum Uji --</option>
                    <?php $__currentLoopData = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $goldar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($goldar); ?>" <?php echo e(old('golongan_darah') == $goldar ? 'selected' : ''); ?>><?php echo e($goldar); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            
            <div>
                <label for="tinggi_badan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Tinggi Badan (cm) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="number" 
                           step="0.01" 
                           min="30" 
                           max="250" 
                           id="tinggi_badan" 
                           name="tinggi_badan" 
                           value="<?php echo e(old('tinggi_badan')); ?>"
                           placeholder="Contoh: 172.50"
                           class="w-full rounded-xl border-slate-300 pr-12 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 <?php $__errorArgs = ['tinggi_badan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           required>
                    <span class="absolute right-3 top-2.5 text-xs font-bold text-slate-400">cm</span>
                </div>
                <span class="text-[11px] text-slate-500">Presisi dua angka desimal (cm)</span>
                <?php $__errorArgs = ['tinggi_badan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="berat_badan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Estimasi Berat Badan (kg)
                </label>
                <div class="relative">
                    <input type="number" 
                           step="0.01" 
                           min="2" 
                           max="300" 
                           id="berat_badan" 
                           name="berat_badan" 
                           value="<?php echo e(old('berat_badan')); ?>"
                           placeholder="Contoh: 68.20"
                           class="w-full rounded-xl border-slate-300 pr-12 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 <?php $__errorArgs = ['berat_badan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <span class="absolute right-3 top-2.5 text-xs font-bold text-slate-400">kg</span>
                </div>
                <span class="text-[11px] text-slate-500">Presisi dua angka desimal (kg)</span>
                <?php $__errorArgs = ['berat_badan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label for="warna_kulit" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Warna Kulit
                </label>
                <input type="text" 
                       id="warna_kulit" 
                       name="warna_kulit" 
                       value="<?php echo e(old('warna_kulit')); ?>"
                       placeholder="Contoh: Sawo Matang / Kuning Langsat"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200">
            </div>

            
            <div class="md:col-span-3">
                <label for="pakaian_terakhir" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Deskripsi Pakaian & Aksesoris Terakhir yang Dikenakan
                </label>
                <input type="text" 
                       id="pakaian_terakhir" 
                       name="pakaian_terakhir" 
                       value="<?php echo e(old('pakaian_terakhir')); ?>"
                       placeholder="Contoh: Kaos hitam lengan pendek merk Eiger, celana jeans biru tua, jam tangan Casio G-Shock tali hitam"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200">
            </div>
        </div>
    </div>

    
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" <?php if($errors->any() || count($oldCiri) > 0): ?> open <?php endif; ?>>
        <summary class="bg-indigo-50/70 px-6 py-4 border-b border-indigo-100 cursor-pointer">
            <span class="font-bold text-slate-900">Ciri khusus fisik</span>
            <span class="ml-2 text-xs text-slate-500">Opsional</span>
            <span class="ml-2 text-xs font-semibold text-indigo-700" x-text="ciriKhususList.length + ' ciri'"></span>
        </summary>

        <div class="p-6">
            
            <input type="hidden" name="ciri_khusus_fisik" :value="JSON.stringify(ciriKhususList)">

            <button type="button"
                    @click="tambahCiriKhusus()"
                    class="mb-4 text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                + Tambah ciri
            </button>

            <div class="space-y-4">
                <template x-for="(item, index) in ciriKhususList" :key="index">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex flex-col md:flex-row items-start md:items-center gap-4 transition hover:border-indigo-300">
                        <div class="flex items-center space-x-2 w-full md:w-auto">
                            <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-800 text-xs font-bold flex items-center justify-center" 
                                  x-text="index + 1">
                            </span>
                            <span class="text-xs font-semibold text-slate-500 md:hidden">Ciri Khusus #<span x-text="index + 1"></span></span>
                        </div>

                        
                        <div class="w-full md:w-48">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Kategori</label>
                            <select x-model="item.kategori" 
                                    class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                <option value="Tato">Tato Tubuh</option>
                                <option value="Bekas Luka Operasi">Bekas Luka / Jahitan Operasi</option>
                                <option value="Tanda Lahir / Tahi Lalat">Tanda Lahir / Tahi Lalat</option>
                                <option value="Deformitas Fisik">Deformitas / Fraktur Tulang</option>
                                <option value="Tindik / Modifikasi">Tindik / Modifikasi Tubuh</option>
                                <option value="Lainnya">Karakteristik Lainnya</option>
                            </select>
                        </div>

                        
                        <div class="w-full md:w-56">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lokasi Anatomis</label>
                            <input type="text" 
                                   x-model="item.lokasi" 
                                   placeholder="Misal: Lengan Kanan Atas / Pipi Kiri" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                        </div>

                        
                        <div class="flex-1 w-full">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Deskripsi Bentuk / Ukuran / Ciri</label>
                            <input type="text" 
                                   x-model="item.deskripsi" 
                                   placeholder="Misal: Tato elang sayap melebar 10x8 cm, tinta hitam pekat" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                        </div>

                        
                        <div class="pt-4 md:pt-3">
                            <button type="button" 
                                    @click="hapusCiriKhusus(index)" 
                                    class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-100 rounded-lg transition" 
                                    title="Hapus baris ini">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="ciriKhususList.length === 0" 
                     class="py-8 text-center border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                    <p class="text-xs text-slate-500">Belum ada ciri khusus yang ditambahkan.</p>
                </div>
            </div>
        </div>
    </details>

    
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" <?php if($errors->any() || old('data_odontologi') || old('profil_dna')): ?> open <?php endif; ?>>
        <summary class="bg-emerald-50/70 px-6 py-4 border-b border-emerald-100 cursor-pointer">
            <span class="font-bold text-slate-900">Odontologi & DNA</span>
            <span class="ml-2 text-xs text-slate-500">Opsional</span>
        </summary>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div>
                <label for="data_odontologi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Catatan Odontologi Antemortem (Gigi)
                </label>
                <textarea id="data_odontologi" 
                          name="data_odontologi" 
                          rows="4"
                          placeholder="Contoh: Gigi molar kedua kanan bawah (47) tambalan komposit estetis, gigi seri atas sedikit gingsul, kawat gigi pernah dipakai..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200"><?php echo e(old('data_odontologi')); ?></textarea>
                <span class="text-[11px] text-slate-500">Catatan riwayat perawatan dari klinik atau dokter gigi keluarga.</span>
            </div>

            
            <div>
                <label for="profil_dna" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Data Profil DNA Pembanding (Keluarga)
                </label>
                <textarea id="profil_dna" 
                          name="profil_dna" 
                          rows="4"
                          placeholder="Contoh lokus STR: D3S1358: 15,16; TH01: 7,9; D21S11: 29,31.2; FGA: 21,24..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200"><?php echo e(old('profil_dna')); ?></textarea>
                <span class="text-[11px] text-slate-500">Sampel DNA reference dari ayah kandung, ibu kandung, atau anak kandung.</span>
            </div>
        </div>
    </details>

    
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" <?php if($errors->any()): ?> open <?php endif; ?>>
        <summary class="bg-purple-50/70 px-6 py-4 border-b border-purple-100 cursor-pointer">
            <span class="font-bold text-slate-900">Dokumen pendukung</span>
            <span class="ml-2 text-xs text-slate-500">Opsional</span>
        </summary>

        <div class="p-6">
            <button type="button"
                    @click="tambahDokumen()"
                    class="mb-4 text-sm font-semibold text-purple-700 hover:text-purple-900">
                + Tambah berkas
            </button>

            <div class="space-y-4">
                <template x-for="(doc, idx) in dokumenList" :key="idx">
                    <div class="p-4 bg-purple-50/50 rounded-xl border border-purple-100 flex flex-col md:flex-row items-start md:items-center gap-4">
                        <span class="w-6 h-6 rounded-full bg-purple-200 text-purple-900 text-xs font-bold flex items-center justify-center" 
                              x-text="idx + 1">
                        </span>

                        
                        <div class="w-full md:w-56">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Jenis Dokumen</label>
                            <select :name="'dokumen[' + idx + '][jenis_dokumen]'" 
                                    x-model="doc.jenis"
                                    class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                <option value="foto_wajah_korban">Foto Wajah Semasa Hidup</option>
                                <option value="foto_ciri_khusus">Foto Ciri Khusus / Tato</option>
                                <option value="rontgen_gigi">Rontgen Panoramik Gigi</option>
                                <option value="rekam_medis">Berkas Rekam Medis RS</option>
                                <option value="identitas_resmi">KTP / Paspor / SIM</option>
                                <option value="lainnya">Dokumen Lainnya</option>
                            </select>
                        </div>

                        
                        <div class="w-full md:w-64">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Judul / Keterangan Berkas</label>
                            <input type="text" 
                                   :name="'dokumen[' + idx + '][judul_dokumen]'" 
                                   x-model="doc.judul"
                                   placeholder="Contoh: Foto Senyum Korban di Wisuda" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                        </div>

                        
                        <div class="flex-1 w-full">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Pilih Berkas (JPG, PNG, PDF maks 10MB)</label>
                            <input type="file" 
                                   :name="'dokumen[' + idx + '][berkas]'" 
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200">
                        </div>

                        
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
                     class="py-6 text-center border-2 border-dashed border-purple-200 rounded-xl bg-purple-50/20">
                    <p class="text-xs text-slate-500">Belum ada dokumen yang dilampirkan.</p>
                </div>
            </div>
        </div>
    </details>

    
    <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-200">
        <button type="reset" 
                class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-800 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition shadow-sm">
            Reset Formulir
        </button>
        <button type="submit" 
                class="inline-flex items-center px-6 py-2.5 text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-md shadow-amber-600/30 transition hover:shadow-lg active:scale-95">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Berkas Antemortem
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tugas\sms 5\WF\resources\views/antemortem/create.blade.php ENDPATH**/ ?>