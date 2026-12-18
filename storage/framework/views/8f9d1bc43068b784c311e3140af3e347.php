<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sistem Informasi DAVA'); ?> — Disaster Victim Identification</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Bundled Assets (Tailwind CSS + Alpine.js + DAVA Components) -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="h-full font-sans text-slate-800 antialiased selection:bg-sky-500 selection:text-white bg-slate-50"
      x-data="{ sidebarOpen: false }">

    <div class="flex h-full">
        <!-- ============================================================= -->
        <!-- SIDEBAR — Desktop (always visible) & Mobile (slide-over)     -->
        <!-- ============================================================= -->

        <!-- Mobile overlay -->
        <div x-show="sidebarOpen" 
             x-cloak
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="sidebar-overlay fixed inset-0 z-40 lg:hidden"></div>

        <!-- Sidebar panel -->
        <aside class="fixed inset-y-0 left-0 z-50 w-[280px] bg-white border-r border-slate-200/80 flex flex-col transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:z-auto"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- Brand header -->
            <div class="flex items-center justify-between px-5 py-5 border-b border-slate-100">
                <a href="<?php echo e(auth()->check() && auth()->user()->isKeluargaPelapor() ? route('portal-keluarga.index') : route('dashboard')); ?>" 
                   class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-sky-500/20 group-hover:scale-105 transition duration-200">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-extrabold text-slate-900 tracking-tight">DAVA</span>
                    </div>
                </a>
                <!-- Close button (mobile only) -->
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <?php if(auth()->guard()->check()): ?>
            <!-- Navigation links -->
            <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-1">
                
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Menu Utama</p>

                
                <?php if(!auth()->user()->isKeluargaPelapor()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" 
                       class="nav-item <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?php echo e(request()->routeIs('dashboard') ? 'text-sky-700 bg-sky-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'); ?> transition">
                        <div class="w-8 h-8 rounded-lg <?php echo e(request()->routeIs('dashboard') ? 'bg-sky-100 text-sky-600' : 'bg-slate-100 text-slate-500'); ?> flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </div>
                        <span>Dashboard</span>
                    </a>
                <?php endif; ?>

                
                <?php if(auth()->user()->isKeluargaPelapor() || auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('portal-keluarga.index')); ?>" 
                       class="nav-item <?php echo e(request()->routeIs('portal-keluarga.*') ? 'active' : ''); ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?php echo e(request()->routeIs('portal-keluarga.*') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'); ?> transition">
                        <div class="w-8 h-8 rounded-lg <?php echo e(request()->routeIs('portal-keluarga.*') ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500'); ?> flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <span>Portal Laporan Saya</span>
                    </a>
                <?php endif; ?>

                <?php if(!auth()->user()->isKeluargaPelapor()): ?>
                    <p class="px-3 pt-5 text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Modul Kerja</p>

                    
                    <?php if(auth()->user()->isAdmin() || auth()->user()->isPetugasAdministrasi()): ?>
                        <a href="<?php echo e(route('antemortem.create')); ?>" 
                           class="nav-item <?php echo e(request()->routeIs('antemortem.*') ? 'active' : ''); ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?php echo e(request()->routeIs('antemortem.*') ? 'text-amber-700 bg-amber-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'); ?> transition">
                            <div class="w-8 h-8 rounded-lg <?php echo e(request()->routeIs('antemortem.*') ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-500'); ?> flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <span>Input Antemortem</span>
                            </div>
                        </a>
                    <?php endif; ?>

                    
                    <?php if(auth()->user()->isAdmin() || auth()->user()->isPetugasForensik()): ?>
                        <a href="<?php echo e(route('postmortem.create')); ?>" 
                           class="nav-item <?php echo e(request()->routeIs('postmortem.*') ? 'active' : ''); ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?php echo e(request()->routeIs('postmortem.*') ? 'text-rose-700 bg-rose-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'); ?> transition">
                            <div class="w-8 h-8 rounded-lg <?php echo e(request()->routeIs('postmortem.*') ? 'bg-rose-100 text-rose-600' : 'bg-slate-100 text-slate-500'); ?> flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                            <div>
                                <span>Input Postmortem</span>
                            </div>
                        </a>
                    <?php endif; ?>

                    
                    <a href="<?php echo e(route('rekonsiliasi.index')); ?>" 
                       class="nav-item <?php echo e(request()->routeIs('rekonsiliasi.*') ? 'active' : ''); ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?php echo e(request()->routeIs('rekonsiliasi.*') ? 'text-teal-700 bg-teal-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'); ?> transition">
                        <div class="w-8 h-8 rounded-lg <?php echo e(request()->routeIs('rekonsiliasi.*') ? 'bg-teal-100 text-teal-600' : 'bg-slate-100 text-slate-500'); ?> flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <span>Rekonsiliasi</span>
                        </div>
                    </a>

                    
                    <?php if(auth()->user()->isAdmin()): ?>
                        <p class="px-3 pt-5 text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Administrasi</p>

                        <a href="<?php echo e(route('admin.users.index')); ?>"
                           class="nav-item <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?php echo e(request()->routeIs('admin.users.*') ? 'text-purple-700 bg-purple-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'); ?> transition">
                            <div class="w-8 h-8 rounded-lg <?php echo e(request()->routeIs('admin.users.*') ? 'bg-purple-100 text-purple-600' : 'bg-slate-100 text-slate-500'); ?> flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <span>Daftar Akun</span>
                        </a>

                        <a href="<?php echo e(route('admin.audit-log')); ?>" 
                           class="nav-item <?php echo e(request()->routeIs('admin.audit-log') ? 'active' : ''); ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?php echo e(request()->routeIs('admin.audit-log') ? 'text-purple-700 bg-purple-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'); ?> transition">
                            <div class="w-8 h-8 rounded-lg <?php echo e(request()->routeIs('admin.audit-log') ? 'bg-purple-100 text-purple-600' : 'bg-slate-100 text-slate-500'); ?> flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <span>Audit Log</span>
                            </div>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <!-- User profile card at bottom -->
            <div class="border-t border-slate-100 p-4">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition group">
                    <!-- Avatar -->
                    <div class="avatar-ring rounded-full flex-shrink-0">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm
                            <?php echo e(auth()->user()->role === 'admin' ? 'bg-purple-600' : ''); ?>

                            <?php echo e(auth()->user()->role === 'petugas_forensik' ? 'bg-rose-600' : ''); ?>

                            <?php echo e(auth()->user()->role === 'petugas_administrasi' ? 'bg-amber-600' : ''); ?>

                            <?php echo e(auth()->user()->role === 'keluarga_pelapor' ? 'bg-emerald-600' : ''); ?>">
                            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?><?php echo e(strtoupper(substr(explode(' ', auth()->user()->name)[1] ?? '', 0, 1))); ?>

                        </div>
                    </div>
                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-800 truncate"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-[10px] font-semibold truncate
                            <?php echo e(auth()->user()->role === 'admin' ? 'text-purple-600' : ''); ?>

                            <?php echo e(auth()->user()->role === 'petugas_forensik' ? 'text-rose-600' : ''); ?>

                            <?php echo e(auth()->user()->role === 'petugas_administrasi' ? 'text-amber-600' : ''); ?>

                            <?php echo e(auth()->user()->role === 'keluarga_pelapor' ? 'text-emerald-600' : ''); ?>">
                            <?php echo e(auth()->user()->role_name); ?>

                        </p>
                    </div>
                    <!-- Logout -->
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="flex-shrink-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" 
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold text-rose-600 hover:bg-rose-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </aside>

        <!-- ============================================================= -->
        <!-- MAIN CONTENT AREA                                              -->
        <!-- ============================================================= -->
        <div class="flex-1 flex flex-col min-w-0 overflow-auto">
            <!-- Top bar (mobile hamburger + page context) -->
            <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-slate-200/80 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Mobile hamburger -->
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Right side items -->
                    <div class="flex items-center gap-3">
                        <!-- System status indicator -->
                        <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-[10px] font-semibold text-emerald-700">Sistem Aktif</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <!-- Page Header / Breadcrumb -->
                <?php if(View::hasSection('header')): ?>
                    <div class="mb-6">
                        <?php echo $__env->yieldContent('header'); ?>
                    </div>
                <?php endif; ?>

                <!-- Global Flash Messages & Server Validation Errors -->
                <?php echo $__env->make('components.flash-messages', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <!-- Page Specific Content -->
                <?php echo $__env->yieldContent('content'); ?>
            </main>

        </div>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Tugas\sms 5\WF\resources\views/layouts/app.blade.php ENDPATH**/ ?>