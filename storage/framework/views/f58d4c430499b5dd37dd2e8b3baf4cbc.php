<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Daftar Akun — Sistem Informasi DAVA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-full bg-slate-900 font-sans antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-lg space-y-6">
            <header class="text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-xl shadow-sky-500/20">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h1 class="mt-3 text-xl font-extrabold tracking-tight text-white">DAVA</h1>
                <p class="mt-1 text-xs text-slate-400">Disaster Victim Identification</p>
            </header>

            <section class="rounded-2xl border border-slate-700 bg-slate-800 p-6 shadow-xl sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-white">Buat Akun Baru</h2>
                    <p class="mt-1 text-sm text-slate-400">Daftar untuk mengajukan dan memantau laporan kehilangan keluarga.</p>
                </div>

                <?php if($errors->any()): ?>
                    <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-300" role="alert">
                        <p class="font-semibold">Periksa kembali data pendaftaran:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('register.post')); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label for="name" class="mb-1.5 block text-xs font-semibold text-slate-300">Nama Lengkap <span class="text-rose-400">*</span></label>
                        <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required autofocus autocomplete="name"
                               placeholder="Nama sesuai identitas"
                               class="w-full rounded-xl border border-slate-600 bg-slate-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-300">Alamat Email <span class="text-rose-400">*</span></label>
                        <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autocomplete="email"
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border border-slate-600 bg-slate-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    </div>

                    <div>
                        <label for="no_telepon" class="mb-1.5 block text-xs font-semibold text-slate-300">Nomor Telepon</label>
                        <input id="no_telepon" name="no_telepon" type="text" value="<?php echo e(old('no_telepon')); ?>" autocomplete="tel"
                               placeholder="Contoh: 081234567890"
                               class="w-full rounded-xl border border-slate-600 bg-slate-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-semibold text-slate-300">Kata Sandi <span class="text-rose-400">*</span></label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="w-full rounded-xl border border-slate-600 bg-slate-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold text-slate-300">Konfirmasi Kata Sandi <span class="text-rose-400">*</span></label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               placeholder="Masukkan kembali kata sandi"
                               class="w-full rounded-xl border border-slate-600 bg-slate-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    </div>

                    <button type="submit"
                            class="mt-2 w-full rounded-xl bg-sky-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 focus:ring-offset-slate-800">
                        Daftar
                    </button>
                </form>

                <p class="mt-6 border-t border-slate-700 pt-5 text-center text-sm text-slate-400">
                    Sudah memiliki akun?
                    <a href="<?php echo e(route('login')); ?>" class="font-semibold text-sky-400 hover:text-sky-300">Masuk</a>
                </p>
            </section>

            <p class="text-center text-[11px] text-slate-500">Pendaftaran mandiri hanya tersedia untuk keluarga pelapor.</p>
        </div>
    </main>
</body>
</html>
<?php /**PATH C:\Tugas\sms 5\WF\resources\views\auth\register.blade.php ENDPATH**/ ?>