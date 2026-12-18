<?php $__env->startSection('title', 'Input Data Postmortem (PM) - DAVA'); ?>

<?php $__env->startSection('header'); ?>
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <div class="flex items-center space-x-2 text-sm text-slate-500 mb-1">
            <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-sky-600 transition">Dashboard</a>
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
        <a href="<?php echo e(route('rekonsiliasi.index')); ?>" 
           class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 shadow-sm transition">
            <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 4h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Buka Matriks Rekonsiliasi
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $oldTemuan = json_decode(old('ciri_khusus_fisik', '[]'), true);
    if (!is_array($oldTemuan)) {
        $oldTemuan = [];
    }
?>
<form action="<?php echo e(route('postmortem.store')); ?>" 
      method="POST" 
      enctype="multipart/form-data"
      x-data="postmortemForm(<?php echo \Illuminate\Support\Js::from($oldTemuan)->toHtml() ?>)" 
      class="space-y-8">
    <?php echo csrf_field(); ?>

    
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
            
            <div>
                <label for="nomor_jenazah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nomor / Label Jenazah <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nomor_jenazah" 
                       name="nomor_jenazah" 
                       value="<?php echo e(old('nomor_jenazah', 'JN-PM-' . date('Ymd') . '-' . rand(100, 999))); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 <?php $__errorArgs = ['nomor_jenazah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required readonly>
                <?php $__errorArgs = ['nomor_jenazah'];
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
                <label for="kantong_jenazah_kode" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Label Kantong Jenazah (Body Bag) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="kantong_jenazah_kode" 
                       name="kantong_jenazah_kode" 
                       value="<?php echo e(old('kantong_jenazah_kode', 'BAG-' . chr(rand(65, 90)) . '-' . rand(101, 999))); ?>"
                       placeholder="Contoh: BAG-A-101"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 <?php $__errorArgs = ['kantong_jenazah_kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['kantong_jenazah_kode'];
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
                <label for="waktu_penemuan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Waktu Penemuan di Lapangan <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" 
                       id="waktu_penemuan" 
                       name="waktu_penemuan" 
                       value="<?php echo e(old('waktu_penemuan', date('Y-m-d\TH:i'))); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 <?php $__errorArgs = ['waktu_penemuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['waktu_penemuan'];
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
                <label for="lokasi_penemuan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Lokasi Penemuan (Sektor / Koordinat) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="lokasi_penemuan" 
                       name="lokasi_penemuan" 
                       value="<?php echo e(old('lokasi_penemuan')); ?>"
                       placeholder="Contoh: Bantaran Sungai Opak, Sektor 3, Jarak 4 km dari jembatan"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 <?php $__errorArgs = ['lokasi_penemuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['lokasi_penemuan'];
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
                <label for="petugas_evakuasi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Petugas / Unit SAR Evakuasi
                </label>
                <input type="text" 
                       id="petugas_evakuasi" 
                       name="petugas_evakuasi" 
                       value="<?php echo e(old('petugas_evakuasi')); ?>"
                       placeholder="Contoh: Tim SAR Gabungan Regu B"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
            </div>

            
            <div>
                <label for="kondisi_jenazah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kondisi Fisik Jenazah <span class="text-red-500">*</span>
                </label>
                <select id="kondisi_jenazah" 
                        name="kondisi_jenazah" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200 <?php $__errorArgs = ['kondisi_jenazah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required>
                    <option value="utuh" <?php echo e(old('kondisi_jenazah') == 'utuh' ? 'selected' : ''); ?>>Utuh (Intact)</option>
                    <option value="rusak_ringan" <?php echo e(old('kondisi_jenazah') == 'rusak_ringan' ? 'selected' : ''); ?>>Rusak Ringan (Minor Damage)</option>
                    <option value="dekomposisi_lanjut" <?php echo e(old('kondisi_jenazah') == 'dekomposisi_lanjut' ? 'selected' : ''); ?>>Dekomposisi Lanjut (Advanced)</option>
                    <option value="terbakar" <?php echo e(old('kondisi_jenazah') == 'terbakar' ? 'selected' : ''); ?>>Terbakar (Charred)</option>
                    <option value="kerangka" <?php echo e(old('kondisi_jenazah') == 'kerangka' ? 'selected' : ''); ?>>Kerangka (Skeletonized)</option>
                    <option value="bagian_tubuh" <?php echo e(old('kondisi_jenazah') == 'bagian_tubuh' ? 'selected' : ''); ?>>Bagian Tubuh (Body Parts)</option>
                </select>
                <?php $__errorArgs = ['kondisi_jenazah'];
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
                <label for="jenis_kelamin_dugaan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Dugaan Jenis Kelamin (Awal) <span class="text-red-500">*</span>
                </label>
                <select id="jenis_kelamin_dugaan" 
                        name="jenis_kelamin_dugaan" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200"
                        required>
                    <option value="laki_laki" <?php echo e(old('jenis_kelamin_dugaan') == 'laki_laki' ? 'selected' : ''); ?>>Laki-laki</option>
                    <option value="perempuan" <?php echo e(old('jenis_kelamin_dugaan') == 'perempuan' ? 'selected' : ''); ?>>Perempuan</option>
                    <option value="tidak_dapat_ditentukan" <?php echo e(old('jenis_kelamin_dugaan') == 'tidak_dapat_ditentukan' ? 'selected' : ''); ?>>Tidak Dapat Ditentukan</option>
                </select>
            </div>

            
            <div>
                <label for="status_jenazah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Status Jenazah <span class="text-red-500">*</span>
                </label>
                <select id="status_jenazah" 
                        name="status_jenazah" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
                    <option value="belum_teridentifikasi" <?php echo e(old('status_jenazah') == 'belum_teridentifikasi' ? 'selected' : ''); ?>>Belum Teridentifikasi</option>
                    <option value="teridentifikasi" <?php echo e(old('status_jenazah') == 'teridentifikasi' ? 'selected' : ''); ?>>Teridentifikasi (Match)</option>
                    <option value="diserahkan_keluarga" <?php echo e(old('status_jenazah') == 'diserahkan_keluarga' ? 'selected' : ''); ?>>Telah Diserahkan ke Keluarga</option>
                </select>
            </div>
        </div>
    </div>

    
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
            
            <div>
                <label for="kode_postmortem" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kode Postmortem (PM) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="kode_postmortem" 
                       name="kode_postmortem" 
                       value="<?php echo e(old('kode_postmortem', 'PM-' . date('Y') . '-' . rand(1000, 9999))); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 <?php $__errorArgs = ['kode_postmortem'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required readonly>
                <?php $__errorArgs = ['kode_postmortem'];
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
                    Dokter Spesialis Forensik Pemeriksa <span class="text-red-500">*</span>
                </label>
                <select id="penanggung_jawab_medis_id" 
                        name="penanggung_jawab_medis_id" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 <?php $__errorArgs = ['penanggung_jawab_medis_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required>
                    <option value="">-- Pilih Dokter Forensik --</option>
                    <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($doc->id); ?>" <?php echo e(old('penanggung_jawab_medis_id') == $doc->id ? 'selected' : ''); ?>>
                            <?php echo e($doc->name); ?> (<?php echo e($doc->spesialisasi ?? 'Dokter Forensik'); ?>)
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
                <label for="tanggal_pemeriksaan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Tanggal & Jam Pemeriksaan <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" 
                       id="tanggal_pemeriksaan" 
                       name="tanggal_pemeriksaan" 
                       value="<?php echo e(old('tanggal_pemeriksaan', date('Y-m-d\TH:i'))); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 <?php $__errorArgs = ['tanggal_pemeriksaan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['tanggal_pemeriksaan'];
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
                    Jenis Kelamin Hasil Medis <span class="text-red-500">*</span>
                </label>
                <select id="jenis_kelamin" 
                        name="jenis_kelamin" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200"
                        required>
                    <option value="laki_laki" <?php echo e(old('jenis_kelamin') == 'laki_laki' ? 'selected' : ''); ?>>Laki-laki</option>
                    <option value="perempuan" <?php echo e(old('jenis_kelamin') == 'perempuan' ? 'selected' : ''); ?>>Perempuan</option>
                    <option value="tidak_dapat_ditentukan" <?php echo e(old('jenis_kelamin') == 'tidak_dapat_ditentukan' ? 'selected' : ''); ?>>Tidak Dapat Ditentukan</option>
                </select>
            </div>

            
            <div>
                <label for="golongan_darah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Golongan Darah Lab
                </label>
                <select id="golongan_darah" 
                        name="golongan_darah" 
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">
                    <option value="">-- Menunggu Hasil Serologi --</option>
                    <?php $__currentLoopData = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $goldar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($goldar); ?>" <?php echo e(old('golongan_darah') == $goldar ? 'selected' : ''); ?>><?php echo e($goldar); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            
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
                           value="<?php echo e(old('tinggi_badan')); ?>"
                           placeholder="Contoh: 172.00"
                           class="w-full rounded-xl border-slate-300 pr-12 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 <?php $__errorArgs = ['tinggi_badan'];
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
                    Berat Badan Jenazah
                </label>
                <div class="relative">
                    <input type="number" 
                           step="0.01" 
                           min="2" 
                           max="300" 
                           id="berat_badan" 
                           name="berat_badan" 
                           value="<?php echo e(old('berat_badan')); ?>"
                           placeholder="Contoh: 67.80"
                           class="w-full rounded-xl border-slate-300 pr-12 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 <?php $__errorArgs = ['berat_badan'];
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
                <label for="perkiraan_waktu_kematian" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Perkiraan Waktu Kematian (TOD)
                </label>
                <input type="datetime-local" 
                       id="perkiraan_waktu_kematian" 
                       name="perkiraan_waktu_kematian" 
                       value="<?php echo e(old('perkiraan_waktu_kematian')); ?>"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">
            </div>

            
            <div class="md:col-span-3">
                <label for="penyebab_kematian" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Penyebab Kematian (Cause of Death)
                </label>
                <input type="text" 
                       id="penyebab_kematian" 
                       name="penyebab_kematian" 
                       value="<?php echo e(old('penyebab_kematian')); ?>"
                       placeholder="Contoh: Asfiksia mekanik akibat tenggelam (drowning) disertai trauma tumpul toraks"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200">
            </div>
        </div>
    </div>

    
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" <?php if($errors->any() || count($oldTemuan) > 0): ?> open <?php endif; ?>>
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

                        
                        <div class="w-full md:w-56">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lokasi Anatomis Jenazah</label>
                            <input type="text" 
                                   x-model="item.lokasi" 
                                   placeholder="Misal: Regio deltoid dextra / Kuadran kanan bawah" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                        </div>

                        
                        <div class="flex-1 w-full">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Deskripsi Hasil Pemeriksaan</label>
                            <input type="text" 
                                   x-model="item.deskripsi" 
                                   placeholder="Misal: Ditemukan tato burung elang 10x8 cm, sikatriks linear 6.2 cm" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                        </div>

                        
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

    
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" <?php if($errors->any() || old('data_odontologi') || old('profil_dna') || old('catatan_autopsi')): ?> open <?php endif; ?>>
        <summary class="bg-emerald-50/70 px-6 py-4 border-b border-emerald-100 cursor-pointer">
            <span class="font-bold text-slate-900">Odontologi, DNA & catatan autopsi</span>
            <span class="ml-2 text-xs text-slate-500">Opsional</span>
        </summary>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div>
                <label for="data_odontologi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Formula Odontogram Postmortem
                </label>
                <textarea id="data_odontologi" 
                          name="data_odontologi" 
                          rows="4"
                          placeholder="Contoh: Elemen 47 restorasi resin komposit oklusal. Elemen 24 rotasi mesiolingual 15 derajat. Seluruh molar ketiga telah erupsi sempurna..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200"><?php echo e(old('data_odontologi')); ?></textarea>
                <span class="text-[11px] text-slate-500">Hasil pemeriksaan visual dan rontgen rahang kamar jenazah.</span>
            </div>

            
            <div>
                <label for="profil_dna" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Hasil Ekstraksi Profil DNA (STR Loci)
                </label>
                <textarea id="profil_dna" 
                          name="profil_dna" 
                          rows="4"
                          placeholder="Contoh: D3S1358: 15,16; TH01: 7,9; D21S11: 29,31.2; FGA: 21,24; VWA: 16,18..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200"><?php echo e(old('profil_dna')); ?></textarea>
                <span class="text-[11px] text-slate-500">Sampel DNA diambil dari tulang femur / jaringan otot dalam.</span>
            </div>

            
            <div class="md:col-span-2">
                <label for="catatan_autopsi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Ringkasan Hasil Autopsi (Pemeriksaan Luar & Dalam)
                </label>
                <textarea id="catatan_autopsi" 
                          name="catatan_autopsi" 
                          rows="3"
                          placeholder="Deskripsi temuan autopsi toraks, abdomen, kepala, atau barang bawaan..."
                          class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200"><?php echo e(old('catatan_autopsi')); ?></textarea>
            </div>
        </div>
    </details>

    
    <details class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" <?php if($errors->any()): ?> open <?php endif; ?>>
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

                        
                        <div class="w-full md:w-64">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Judul Dokumen</label>
                            <input type="text" 
                                   :name="'dokumen[' + idx + '][judul_dokumen]'" 
                                   x-model="doc.judul"
                                   placeholder="Contoh: Foto Odontogram Rahang Atas" 
                                   class="w-full rounded-lg border-slate-300 text-xs shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
                        </div>

                        
                        <div class="flex-1 w-full">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Pilih Berkas</label>
                            <input type="file" 
                                   :name="'dokumen[' + idx + '][berkas]'" 
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-100 file:text-rose-700 hover:file:bg-rose-200">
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
                     class="py-6 text-center border-2 border-dashed border-rose-200 rounded-xl bg-rose-50/20">
                    <p class="text-xs text-slate-500">Belum ada dokumen postmortem yang dilampirkan.</p>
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
                class="inline-flex items-center px-6 py-2.5 text-sm font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-md shadow-rose-600/30 transition hover:shadow-lg active:scale-95">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Berkas Postmortem
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tugas\sms 5\WF\resources\views\postmortem\create.blade.php ENDPATH**/ ?>