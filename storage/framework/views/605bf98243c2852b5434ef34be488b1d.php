<?php $__env->startSection('title', 'Audit Log - DAVA'); ?>

<?php $__env->startSection('header'); ?>
<div>
    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Audit Log</h1>
    <p class="text-sm text-slate-600 mt-1">Riwayat aktivitas dan akses pengguna.</p>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <form action="<?php echo e(route('admin.audit-log')); ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Cari Deskripsi / Pengguna / IP</label>
                <input type="text" 
                       name="q" 
                       value="<?php echo e(request('q')); ?>"
                       placeholder="Ketik kata kunci pencarian..." 
                       class="w-full text-xs rounded-xl border-slate-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
            </div>

            
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Modul Sistem</label>
                <select name="module" 
                        class="w-full text-xs rounded-xl border-slate-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                    <option value="">Semua Modul</option>
                    <?php $__currentLoopData = ['AUTH', 'ANTEMORTEM', 'POSTMORTEM', 'REKONSILIASI', 'SECURITY', 'ADMIN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($mod); ?>" <?php echo e(request('module') == $mod ? 'selected' : ''); ?>><?php echo e($mod); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="w-full py-2 px-4 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    Terapkan Filter
                </button>
                <?php if(request()->anyFilled(['q', 'module', 'action'])): ?>
                    <a href="<?php echo e(route('admin.audit-log')); ?>" 
                       class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 uppercase text-[10px] tracking-wider font-extrabold border-b border-slate-200">
                        <th class="py-3 px-4">Waktu (WIB)</th>
                        <th class="py-3 px-4">Pelaku / Pengguna</th>
                        <th class="py-3 px-4">Modul & Aksi</th>
                        <th class="py-3 px-4">Deskripsi Aktivitas</th>
                        <th class="py-3 px-4">IP Address & Agent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50 transition">
                            
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 font-mono text-[11px]">
                                <?php echo e($log->created_at?->format('d M Y H:i:s') ?? '-'); ?>

                            </td>

                            
                            <td class="py-3.5 px-4">
                                <?php if($log->user): ?>
                                    <div class="font-bold text-slate-900"><?php echo e($log->user->name); ?></div>
                                    <div class="text-[10px] text-slate-500"><?php echo e($log->user->email); ?></div>
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase
                                        <?php echo e($log->user->role === 'admin' ? 'bg-purple-100 text-purple-800' : ''); ?>

                                        <?php echo e($log->user->role === 'petugas_forensik' ? 'bg-rose-100 text-rose-800' : ''); ?>

                                        <?php echo e($log->user->role === 'petugas_administrasi' ? 'bg-amber-100 text-amber-800' : ''); ?>

                                        <?php echo e($log->user->role === 'keluarga_pelapor' ? 'bg-emerald-100 text-emerald-800' : ''); ?>">
                                        <?php echo e($log->user->role_name); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-400 italic">Sistem / Tamu</span>
                                <?php endif; ?>
                            </td>

                            
                            <?php
                                $actionBadgeClass = match (true) {
                                    $log->action === 'LOGIN' => 'bg-sky-100 text-sky-800',
                                    $log->action === 'ACCESS_DENIED' || $log->action === 'LOGIN_FAILED' => 'bg-rose-100 text-rose-800',
                                    str_starts_with($log->action, 'CREATE') => 'bg-emerald-100 text-emerald-800',
                                    $log->action === 'VERIFY_MATCH' => 'bg-indigo-100 text-indigo-800',
                                    $log->action === 'SYSTEM_INIT' => 'bg-purple-100 text-purple-800',
                                    default => 'bg-slate-100 text-slate-800',
                                };
                            ?>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider <?php echo e($actionBadgeClass); ?>">
                                    <?php echo e($log->action); ?>

                                </span>
                                <div class="text-[10px] font-mono text-slate-500 mt-0.5"><?php echo e($log->module); ?></div>
                            </td>

                            
                            <td class="py-3.5 px-4">
                                <p class="text-slate-800 font-medium"><?php echo e($log->description); ?></p>
                                <?php if(!empty($log->properties)): ?>
                                    <details class="mt-1">
                                        <summary class="text-[10px] font-semibold text-purple-600 cursor-pointer hover:underline">
                                            Lihat Metadata JSON
                                        </summary>
                                        <pre class="mt-1 p-2 bg-slate-900 text-slate-200 rounded-lg text-[10px] font-mono overflow-x-auto"><?php echo e(json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
                                    </details>
                                <?php endif; ?>
                            </td>

                            
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 text-[11px] font-mono">
                                <div><?php echo e($log->ip_address ?? '127.0.0.1'); ?></div>
                                <div class="text-[9px] text-slate-400 truncate max-w-[150px]" title="<?php echo e($log->user_agent); ?>">
                                    <?php echo e(Str::limit($log->user_agent, 25)); ?>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada catatan log aktivitas yang tercatat.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($logs->hasPages()): ?>
            <div class="p-4 border-t border-slate-100">
                <?php echo e($logs->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Tugas\sms 5\WF\resources\views\admin\audit-log.blade.php ENDPATH**/ ?>