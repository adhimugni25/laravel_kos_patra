<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $__env->yieldContent('title', 'Dashboard | Kosan Patra'); ?></title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <link rel="stylesheet" href="<?php echo e(asset('Assets/CSS/dashboard.css')); ?>">
    <!-- We will need to adjust the path or create this file if it was loaded directly from the old directory, but since we copied Assets it's fine -->
    <script src="<?php echo e(asset('Assets/JS/dashboard.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('styles'); ?>
    
    <style>
        /* Animasi transisi halus saat konten berganti */
        .content-fade { animation: contentFadeIn 0.3s ease-in-out forwards; }
        @keyframes contentFadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-background font-body-md text-on-surface flex flex-col min-h-screen">

    <header class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-gutter h-16 bg-surface dark:bg-on-background shadow-[0px_4px_20px_rgba(26,115,232,0.08)] dark:shadow-none">
        <div class="flex items-center gap-md">
            <button type="button" id="mobileMenuBtn" class="md:hidden w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center" aria-label="Buka menu">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
            <span class="font-h3 text-h3 font-bold text-primary dark:text-primary-fixed">Kosan Patra</span>
            <nav class="hidden md:flex items-center gap-md ml-lg">
                <a class="font-label-md text-label-md pb-1 border-b-2 transition-colors <?php echo e(request()->is('/') || request()->is('dashboard') ? 'text-primary dark:text-primary-fixed border-primary' : 'text-on-surface-variant dark:text-outline-variant border-transparent hover:text-primary'); ?>" 
                   href="<?php echo e(url('/')); ?>">Beranda</a>
                <a class="font-label-md text-label-md pb-1 border-b-2 transition-colors <?php echo e(request()->is('pilihan-kamar') || request()->is('detail-kamar/*') ? 'text-primary dark:text-primary-fixed border-primary' : 'text-on-surface-variant dark:text-outline-variant border-transparent hover:text-primary'); ?>" 
                  href="<?php echo e(Auth::check() ? url('pilihan-kamar') : url('login?redirect_to=pilihan_kamar')); ?>">Pilihan Kamar</a>
                <a class="font-label-md text-label-md pb-1 border-b-2 transition-colors <?php echo e(request()->is('bantuan') ? 'text-primary dark:text-primary-fixed border-primary' : 'text-on-surface-variant dark:text-outline-variant border-transparent hover:text-primary'); ?>" href="<?php echo e(url('bantuan')); ?>">Bantuan</a>
                <a class="font-label-md text-label-md pb-1 border-b-2 transition-colors <?php echo e(request()->is('about') ? 'text-primary dark:text-primary-fixed border-primary' : 'text-on-surface-variant dark:text-outline-variant border-transparent hover:text-primary'); ?>" href="<?php echo e(url('about')); ?>">Tentang</a>
            </nav>
        </div>
        
        <div class="flex items-center gap-md">
            <div class="flex items-center gap-sm relative">
                <a href="<?php echo e(Auth::check() ? url('pilihan-kamar') : url('login?redirect_to=pilihan_kamar')); ?>" 
                   class="bg-primary text-white px-md py-2 rounded-lg font-label-md hover:bg-primary/90 transition-all scale-95 hidden md:block">
                   Pesan Sekarang
                </a>
                
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(url('login')); ?>" class="text-primary font-label-md hover:bg-primary/10 px-md py-2 rounded-lg transition-all border border-primary scale-95 flex items-center gap-2 bg-surface">
                        <span class="material-symbols-outlined text-[18px]">login</span> Masuk / Daftar
                    </a>
                <?php else: ?>
                    <button id="profileBtn" class="focus:outline-none ml-2 scale-95 transition-transform">
                        <img src="<?php echo e(Auth::user()->foto_profil ?: 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->nama_lengkap ?: Auth::user()->username).'&background=0062cc&color=fff&size=80'); ?>" 
                             alt="Profile" 
                             class="w-10 h-10 rounded-full border-2 border-outline-variant/30 hover:border-primary object-cover shadow-sm"
                             onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->nama_lengkap ?: Auth::user()->username)); ?>&background=0062cc&color=fff&size=80'">
                    </button>

                    <div id="profileDropdown" class="hidden absolute top-14 right-0 w-80 bg-surface-container-lowest shadow-[0px_12px_32px_rgba(0,0,0,0.15)] rounded-xl border border-outline-variant/30 p-4 z-50 transition-all origin-top-right">
                        
                        <div class="flex items-center gap-3 border-b border-outline-variant/30 pb-3 mb-3">
                           <img src="<?php echo e(Auth::user()->foto_profil ?: 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->nama_lengkap ?: Auth::user()->username).'&background=0062cc&color=fff&size=80'); ?>" 
                                alt="Profile" 
                                class="w-12 h-12 rounded-full border-2 border-primary object-cover shadow-sm"
                                onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->nama_lengkap ?: Auth::user()->username)); ?>&background=0062cc&color=fff&size=80'">
                            <div class="overflow-hidden">
                                <h4 class="font-label-md font-bold text-on-surface truncate"><?php echo e(Auth::user()->nama_lengkap ?: Auth::user()->username); ?></h4>
                                <p class="text-caption text-on-surface-variant truncate"><?php echo e(Auth::user()->email); ?></p>
                            </div>
                        </div>

                        <div class="mb-3 px-1">
                            <?php $isDataComplete = Auth::user()->isProfileComplete(); ?>
                            <div class="flex items-center justify-between mb-1">
                                <h5 class="text-[10px] uppercase tracking-wider font-bold text-on-surface-variant">Kelengkapan Berkas</h5>
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold <?php echo e($isDataComplete ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800 animate-pulse'); ?>">
                                    <?php echo e($isDataComplete ? 'Lengkap' : 'Belum Lengkap'); ?>

                                </span>
                            </div>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-outline-variant tracking-wider mb-1 px-2">Pengaturan Akun</p>
                                <div class="space-y-0.5">
                                    <a href="<?php echo e(url('profil')); ?>" class="flex items-center gap-3 px-2 py-2 rounded-lg text-on-surface hover:bg-primary/10 hover:text-primary transition-all">
                                        <span class="material-symbols-outlined text-[20px]">person</span>
                                        <span class="font-medium">Informasi Pribadi</span>
                                    </a>
                                    <a href="<?php echo e(url('verifikasi-identitas')); ?>" class="flex items-center gap-3 px-2 py-2 rounded-lg text-on-surface hover:bg-primary/10 hover:text-primary transition-all">
                                        <span class="material-symbols-outlined text-[20px]">settings</span>
                                        <span class="font-medium">Pengaturan Akun</span>
                                    </a>
                                </div>
                            </div>

                            <div>
                                <p class="text-[10px] uppercase font-bold text-outline-variant tracking-wider mb-1 px-2">Aktivitas Hunian</p>
                                <div class="space-y-0.5">
                                    <a href="<?php echo e(url('status-sewa')); ?>" class="flex items-center gap-3 px-2 py-2 rounded-lg text-on-surface hover:bg-primary/10 hover:text-primary transition-all">
                                        <span class="material-symbols-outlined text-[20px]">history_toggle_off</span>
                                        <span class="font-medium">Riwayat & Status Sewa</span>
                                    </a>
                                    <a href="<?php echo e(url('tagihan')); ?>" class="flex items-center gap-3 px-2 py-2 rounded-lg text-on-surface hover:bg-primary/10 hover:text-primary transition-all">
                                        <span class="material-symbols-outlined text-[20px]">payments</span>
                                        <span class="font-medium">Tagihan & Transaksi</span>
                                    </a>
                                    <a href="<?php echo e(url('jadwal-survei')); ?>" class="flex items-center gap-3 px-2 py-2 rounded-lg text-on-surface hover:bg-primary/10 hover:text-primary transition-all">
                                        <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                                        <span class="font-medium">Agenda Kunjungan</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-outline-variant/30 mt-3 pt-2">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full text-error font-semibold py-2 rounded-lg hover:bg-error/10 transition-all text-center flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[20px]">logout</span> Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Mobile navigation -->
    <div id="mobileMenu" class="hidden md:hidden fixed top-16 inset-x-0 z-40 bg-surface border-b border-outline-variant/30 shadow-lg">
        <nav class="px-4 py-3 space-y-1">
            <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-on-surface hover:bg-primary/10 hover:text-primary">
                <span class="material-symbols-outlined text-[20px]">home</span> Beranda
            </a>
            <a href="<?php echo e(Auth::check() ? url('pilihan-kamar') : url('login?redirect_to=pilihan_kamar')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-on-surface hover:bg-primary/10 hover:text-primary">
                <span class="material-symbols-outlined text-[20px]">hotel</span> Pilihan Kamar
            </a>
            <a href="<?php echo e(url('bantuan')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-on-surface hover:bg-primary/10 hover:text-primary">
                <span class="material-symbols-outlined text-[20px]">help</span> Bantuan
            </a>
            <a href="<?php echo e(url('about')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-on-surface hover:bg-primary/10 hover:text-primary">
                <span class="material-symbols-outlined text-[20px]">info</span> Tentang
            </a>
        </nav>
    </div>
    
    <main class="pt-16 pb-xl content-fade flex-1">
        <?php if(session('success')): ?>
            <div class="max-w-3xl mx-auto mt-4 px-4">
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800"><?php echo e(session('success')); ?></div>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="max-w-3xl mx-auto mt-4 px-4">
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800"><?php echo e(session('error')); ?></div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="w-full py-lg px-gutter flex flex-col md:flex-row justify-between items-center gap-md max-w-container-max mx-auto bg-surface-container-highest dark:bg-inverse-surface mt-xl rounded-t-xl">
        <div class="flex flex-col gap-sm items-center md:items-start">
            <span class="font-h3 text-h3 text-primary">Kosan Patra</span>
            <p class="font-caption text-caption text-on-surface-variant dark:text-outline-variant text-center md:text-left">© <?php echo e(date('Y')); ?> Kosan Patra. Exclusive Living Experience.</p>
        </div>
        <nav class="flex flex-wrap justify-center gap-md">
            <a class="font-body-md text-body-md text-on-surface-variant dark:text-outline-variant hover:text-primary underline transition-all" href="#">Tentang Kami</a>
            <a class="font-body-md text-body-md text-on-surface-variant dark:text-outline-variant hover:text-primary underline transition-all" href="#">Syarat & Ketentuan</a>
            <a class="font-body-md text-body-md text-on-surface-variant dark:text-outline-variant hover:text-primary underline transition-all" href="#">Hubungi Kami</a>
        </nav>
        <div class="flex gap-md">
            <a class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all" href="#">
                <span class="material-symbols-outlined">public</span>
            </a>
        </div>
    </footer>

    <nav class="fixed bottom-0 w-full z-50 flex justify-around items-center px-4 py-2 md:hidden bg-surface-container-lowest dark:bg-surface-dim shadow-[0px_-4px_16px_rgba(26,115,232,0.06)] rounded-t-xl">
        <a class="flex flex-col items-center justify-center rounded-xl p-2 scale-95 transition-all <?php echo e(request()->is('/') || request()->is('dashboard') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant'); ?>" href="<?php echo e(url('/')); ?>">
            <span class="material-symbols-outlined">home</span>
            <span class="font-caption text-caption">Beranda</span>
        </a>
        <a class="flex flex-col items-center justify-center rounded-xl p-2 scale-95 transition-all <?php echo e(request()->is('pilihan-kamar') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant'); ?>" href="<?php echo e(Auth::check() ? url('pilihan-kamar') : url('login?redirect_to=pilihan_kamar')); ?>">
            <span class="material-symbols-outlined">hotel</span>
            <span class="font-caption text-caption">Kamar</span>
        </a>
        <a class="flex flex-col items-center justify-center text-on-surface-variant p-2 transition-all <?php echo e(request()->is('survei') ? 'bg-primary-container text-on-primary-container rounded-xl' : ''); ?>"
           href="<?php echo e(Auth::check() ? route('survei.create') : url('login?redirect_to=survei')); ?>">
            <span class="material-symbols-outlined">calendar_today</span>
            <span class="font-caption text-caption">Survey</span>
        </a>
    </nav>

    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script>
        // --- SCRIPT UNTUK DROPDOWN PROFIL ---
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        if(profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profileDropdown.classList.toggle('hidden');
            });
            window.addEventListener('click', (e) => {
                if (!profileDropdown.contains(e.target) && !profileBtn.contains(e.target)) {
                    profileDropdown.classList.add('hidden');
                }
            });
        }

        // --- MOBILE MENU TOGGLE ---
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                mobileMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!mobileMenu.classList.contains('hidden')
                    && !mobileMenu.contains(e.target)
                    && !mobileMenuBtn.contains(e.target)) {
                    mobileMenu.classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/layouts/user.blade.php ENDPATH**/ ?>