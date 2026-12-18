

<?php $__env->startSection('title', 'Buat Laporan Kehilangan - DAVA'); ?>

<?php $__env->startSection('header'); ?>
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
            <a href="<?php echo e(route('portal-keluarga.index')); ?>" class="hover:text-emerald-600">Laporan Saya</a>
            <span>/</span>
            <span class="text-slate-600 font-medium">Buat Laporan</span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Buat Laporan Kehilangan</h1>
        <p class="mt-1 text-sm text-slate-500">Satu akun dapat mengajukan satu atau beberapa laporan korban hilang.</p>
    </div>
    <a href="<?php echo e(route('portal-keluarga.index')); ?>"
       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
        Kembali
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<form action="<?php echo e(route('portal-keluarga.store')); ?>" method="POST" class="space-y-6">
    <?php echo csrf_field(); ?>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70">
            <h2 class="text-sm font-bold text-slate-900">Informasi Pelaporan</h2>
            <p class="mt-1 text-xs text-slate-500">Lengkapi data pelapor dan informasi terakhir korban terlihat.</p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="nomor_laporan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nomor Laporan</label>
                <input id="nomor_laporan" type="text" value="<?php echo e($nomorLaporan); ?>" readonly
                       class="w-full rounded-xl border-slate-300 bg-slate-100 text-sm text-slate-600 font-mono">
            </div>

            <div>
                <label for="nama_pelapor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nama Pelapor <span class="text-red-500">*</span></label>
                <input id="nama_pelapor" name="nama_pelapor" type="text" value="<?php echo e(old('nama_pelapor', auth()->user()->name)); ?>" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-200">
            </div>

            <div>
                <label for="hubungan_pelapor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Hubungan dengan Korban <span class="text-red-500">*</span></label>
                <select id="hubungan_pelapor" name="hubungan_pelapor" required
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-200">
                    <option value="">-- Pilih Hubungan --</option>
                    <?php $__currentLoopData = ['Orang Tua (Ayah/Ibu)', 'Anak Kandung', 'Suami/Istri', 'Saudara Kandung', 'Kerabat/Keluarga Lain', 'Teman/Kolega']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($relasi); ?>" <?php echo e(old('hubungan_pelapor') === $relasi ? 'selected' : ''); ?>><?php echo e($relasi); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label for="kontak_pelapor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nomor Kontak <span class="text-red-500">*</span></label>
                <input id="kontak_pelapor" name="kontak_pelapor" type="text" value="<?php echo e(old('kontak_pelapor', auth()->user()->no_telepon)); ?>" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-200">
            </div>

            <div>
                <label for="nama_korban_hilang" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nama Korban Hilang <span class="text-red-500">*</span></label>
                <input id="nama_korban_hilang" name="nama_korban_hilang" type="text" value="<?php echo e(old('nama_korban_hilang')); ?>" required
                       placeholder="Masukkan nama korban"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-200">
            </div>

            <div>
                <label for="tanggal_terakhir_dilihat" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Terakhir Dilihat <span class="text-red-500">*</span></label>
                <input id="tanggal_terakhir_dilihat" name="tanggal_terakhir_dilihat" type="datetime-local" value="<?php echo e(old('tanggal_terakhir_dilihat')); ?>" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-200">
            </div>

            <div class="md:col-span-2">
                <label for="tempat_terakhir_dilihat" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Lokasi Terakhir Dilihat <span class="text-red-500">*</span></label>
                <input id="tempat_terakhir_dilihat" name="tempat_terakhir_dilihat" type="text" value="<?php echo e(old('tempat_terakhir_dilihat')); ?>" required
                       placeholder="Contoh: Jalan raya Sektor C, dekat pos pengamatan"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-200">
            </div>

            <div class="md:col-span-2">
                <label for="catatan_pelaporan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Catatan Tambahan</label>
                <textarea id="catatan_pelaporan" name="catatan_pelaporan" rows="5"
                          placeholder="Informasi pakaian, ciri fisik, kondisi saat hilang, atau data tambahan"
                          class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-200"><?php echo e(old('catatan_pelaporan')); ?></textarea>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
        <a href="<?php echo e(route('portal-keluarga.index')); ?>"
           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
            Batal
        </a>
        <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 transition">
            Kirim Laporan
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tugas\sms 5\WF\resources\views\portal-keluarga\create.blade.php ENDPATH**/ ?>