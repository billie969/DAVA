

<?php $__env->startSection('title', 'Tambah Akun Pengguna - DAVA'); ?>

<?php $__env->startSection('header'); ?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="mb-1 flex items-center gap-2 text-xs text-slate-400">
            <a href="<?php echo e(route('admin.users.index')); ?>" class="hover:text-purple-600">Daftar Akun</a>
            <span>/</span>
            <span class="font-medium text-slate-600">Tambah Akun</span>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Akun Pengguna</h1>
        <p class="mt-1 text-sm text-slate-600">Buat akun baru dan tentukan hak akses berdasarkan peran.</p>
    </div>
    <a href="<?php echo e(route('admin.users.index')); ?>"
       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
        Kembali
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<form action="<?php echo e(route('admin.users.store')); ?>" method="POST" class="space-y-6">
    <?php echo csrf_field(); ?>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-slate-50/70 px-6 py-4">
            <h2 class="text-sm font-bold text-slate-900">Informasi Akun</h2>
            <p class="mt-1 text-xs text-slate-500">Data wajib ditandai dengan simbol <span class="font-bold text-red-500">*</span>.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required
                       placeholder="Contoh: dr. Budi Santoso"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200 <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs font-medium text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Alamat Email <span class="text-red-500">*</span>
                </label>
                <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required
                       placeholder="nama@dava.go.id"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs font-medium text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Kata Sandi <span class="text-red-500">*</span>
                </label>
                <input id="password" name="password" type="password" required
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs font-medium text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Konfirmasi Kata Sandi <span class="text-red-500">*</span>
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       placeholder="Ulangi kata sandi"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200">
            </div>

            <div>
                <label for="role" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Peran Akun <span class="text-red-500">*</span>
                </label>
                <select id="role" name="role" required
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200 <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <option value="">-- Pilih Peran --</option>
                    <?php $__currentLoopData = [
                        'admin' => 'Administrator',
                        'petugas_forensik' => 'Petugas Forensik',
                        'petugas_administrasi' => 'Petugas Administrasi',
                        'keluarga_pelapor' => 'Keluarga Pelapor',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(old('role') === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs font-medium text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="no_telepon" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Nomor Telepon</label>
                <input id="no_telepon" name="no_telepon" type="text" value="<?php echo e(old('no_telepon')); ?>"
                       placeholder="081234567890"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200">
            </div>

            <div>
                <label for="nip_str" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">NIP / STR</label>
                <input id="nip_str" name="nip_str" type="text" value="<?php echo e(old('nip_str')); ?>"
                       placeholder="Opsional"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200">
            </div>

            <div>
                <label for="spesialisasi" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Spesialisasi / Jabatan</label>
                <input id="spesialisasi" name="spesialisasi" type="text" value="<?php echo e(old('spesialisasi')); ?>"
                       placeholder="Contoh: Spesialis Forensik"
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-200">
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="<?php echo e(route('admin.users.index')); ?>"
           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
            Batal
        </a>
        <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-purple-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-purple-600/20 hover:bg-purple-700 transition">
            Simpan Akun
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tugas\sms 5\WF\resources\views\admin\users\create.blade.php ENDPATH**/ ?>