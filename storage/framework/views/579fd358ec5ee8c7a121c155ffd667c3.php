

<?php $__env->startSection('title', 'Daftar Akun Pengguna - DAVA'); ?>

<?php $__env->startSection('header'); ?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Akun Pengguna</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola dan pantau akun yang terdaftar dalam sistem DAVA.</p>
    </div>
    <a href="<?php echo e(route('admin.users.create')); ?>"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm shadow-purple-600/20 hover:bg-purple-700 transition">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Akun
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <?php $__currentLoopData = [
            'all' => ['Semua Akun', 'text-slate-600', $roleCounts['all']],
            'admin' => ['Administrator', 'text-purple-600', $roleCounts['admin']],
            'petugas_forensik' => ['Petugas Forensik', 'text-rose-600', $roleCounts['petugas_forensik']],
            'petugas_administrasi' => ['Administrasi', 'text-amber-600', $roleCounts['petugas_administrasi']],
            'keluarga_pelapor' => ['Keluarga Pelapor', 'text-emerald-600', $roleCounts['keluarga_pelapor']],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500"><?php echo e($stat[0]); ?></p>
                <p class="mt-2 text-2xl font-extrabold <?php echo e($stat[1]); ?>"><?php echo e($stat[2]); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="<?php echo e(route('admin.users.index')); ?>" method="GET"
              class="grid grid-cols-1 md:grid-cols-[minmax(240px,1fr)_220px_auto] gap-3">
            <div>
                <label for="q" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Cari Akun</label>
                <input id="q" type="text" name="q" value="<?php echo e(request('q')); ?>"
                       placeholder="Nama, email, NIP/STR, atau telepon"
                       class="w-full rounded-xl border-slate-300 text-xs shadow-sm focus:border-purple-500 focus:ring-purple-200">
            </div>
            <div>
                <label for="role" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Peran</label>
                <select id="role" name="role"
                        class="w-full rounded-xl border-slate-300 text-xs shadow-sm focus:border-purple-500 focus:ring-purple-200">
                    <option value="">Semua Peran</option>
                    <?php $__currentLoopData = [
                        'admin' => 'Administrator',
                        'petugas_forensik' => 'Petugas Forensik',
                        'petugas_administrasi' => 'Petugas Administrasi',
                        'keluarga_pelapor' => 'Keluarga Pelapor',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(request('role') === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="w-full rounded-xl bg-purple-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-purple-700 transition">
                    Terapkan
                </button>
                <?php if(request()->anyFilled(['q', 'role'])): ?>
                    <a href="<?php echo e(route('admin.users.index')); ?>"
                       class="rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-200 transition">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-700">
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Peran</th>
                        <th class="px-5 py-3.5">Identitas Profesional</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-extrabold text-white
                                        <?php echo e($user->role === 'admin' ? 'bg-purple-600' : ''); ?>

                                        <?php echo e($user->role === 'petugas_forensik' ? 'bg-rose-600' : ''); ?>

                                        <?php echo e($user->role === 'petugas_administrasi' ? 'bg-amber-600' : ''); ?>

                                        <?php echo e($user->role === 'keluarga_pelapor' ? 'bg-emerald-600' : ''); ?>">
                                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900"><?php echo e($user->name); ?></p>
                                        <p class="mt-0.5 text-[11px] text-slate-500"><?php echo e($user->email); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold
                                    <?php echo e($user->role === 'admin' ? 'bg-purple-100 text-purple-800' : ''); ?>

                                    <?php echo e($user->role === 'petugas_forensik' ? 'bg-rose-100 text-rose-800' : ''); ?>

                                    <?php echo e($user->role === 'petugas_administrasi' ? 'bg-amber-100 text-amber-800' : ''); ?>

                                    <?php echo e($user->role === 'keluarga_pelapor' ? 'bg-emerald-100 text-emerald-800' : ''); ?>">
                                    <?php echo e($user->role_name); ?>

                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <?php if($user->nip_str): ?>
                                    <p class="font-mono font-semibold text-slate-700"><?php echo e($user->nip_str); ?></p>
                                <?php else: ?>
                                    <p class="text-slate-400">Tidak tersedia</p>
                                <?php endif; ?>
                                <?php if($user->spesialisasi): ?>
                                    <p class="mt-1 text-[10px] text-slate-500"><?php echo e($user->spesialisasi); ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                <?php echo e($user->no_telepon ?: '-'); ?>

                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                <?php echo e($user->created_at?->format('d M Y')); ?>

                                <span class="mt-0.5 block text-[10px]"><?php echo e($user->created_at?->format('H:i')); ?> WIB</span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-5 py-14 text-center">
                                <p class="font-bold text-slate-600">Akun tidak ditemukan</p>
                                <p class="mt-1 text-slate-400">Coba ubah kata kunci atau filter peran.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($users->hasPages()): ?>
            <div class="border-t border-slate-100 p-4">
                <?php echo e($users->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tugas\sms 5\WF\resources\views\admin\users\index.blade.php ENDPATH**/ ?>