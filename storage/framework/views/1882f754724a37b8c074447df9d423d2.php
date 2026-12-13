<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — Kos Patra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#005bbf',
                        'primary-fixed': '#d8e2ff',
                        'on-primary-fixed-variant': '#004493',
                        'secondary-container': '#86f898',
                        'on-secondary-container': '#00722f',
                        'tertiary-fixed': '#ffdea0',
                        'on-tertiary-fixed-variant': '#5c4300',
                        surface: '#f7f9ff',
                        'surface-container-lowest': '#ffffff',
                        'surface-container': '#ebeef4',
                        'outline-variant': '#c1c6d6',
                        'on-surface': '#181c20',
                        'on-surface-variant': '#414754',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body class="bg-slate-50 text-slate-800">

<!-- ===== MOBILE TOP BAR ===== -->
<header class="md:hidden fixed top-0 inset-x-0 h-16 bg-white border-b border-slate-100 z-30 flex items-center justify-between px-4">
    <button type="button" onclick="toggleAdminSidebar(true)" class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center" aria-label="Buka menu">
        <span class="material-symbols-outlined">menu</span>
    </button>
    <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white">
            <span class="material-symbols-outlined text-[18px]">domain</span>
        </div>
        <span class="font-bold text-slate-800">Kos Patra</span>
    </div>
    <a href="<?php echo e(url('admin/dashboard')); ?>" class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center" aria-label="Dashboard">
        <span class="material-symbols-outlined">dashboard</span>
    </a>
</header>

<!-- ===== OVERLAY ===== -->
<div id="adminOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden md:hidden" onclick="toggleAdminSidebar(false)"></div>

<!-- ===== SIDEBAR ===== -->
<aside id="adminSidebar" class="fixed left-0 top-0 h-screen w-64 bg-white border-r border-slate-100 flex flex-col shadow-sm z-50 md:z-30 -translate-x-full md:translate-x-0 transition-transform duration-300">
    <div class="p-6 border-b border-slate-50 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-sm">
                <span class="material-symbols-outlined text-[20px]">domain</span>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800 leading-none">Kos Patra</h2>
                <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase mt-1 block">Admin Panel</span>
            </div>
        </div>
        <button type="button" onclick="toggleAdminSidebar(false)" class="md:hidden w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
    </div>

    <?php
        $navItems = [
            ['route' => 'admin.dashboard', 'match' => 'admin/dashboard*', 'icon' => 'dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.kamar', 'match' => 'admin/kamar*', 'icon' => 'bed', 'label' => 'Data Kamar'],
            ['route' => 'admin.penghuni', 'match' => 'admin/penghuni*', 'icon' => 'group', 'label' => 'Data Penghuni'],
            ['route' => 'admin.pemesanan', 'match' => 'admin/pemesanan*', 'icon' => 'bookmark_added', 'label' => 'Pemesanan'],
            ['route' => 'admin.pembayaran', 'match' => 'admin/pembayaran*', 'icon' => 'payments', 'label' => 'Pembayaran'],
            ['route' => 'admin.tagihan', 'match' => 'admin/tagihan*', 'icon' => 'receipt_long', 'label' => 'Tagihan'],
            ['route' => 'admin.survei', 'match' => 'admin/survei*', 'icon' => 'calendar_month', 'label' => 'Jadwal Survei'],
            ['route' => 'admin.scan', 'match' => 'admin/scan-qr*', 'icon' => 'qr_code_scanner', 'label' => 'Scan QR'],
            ['route' => 'admin.pengaturan', 'match' => 'admin/pengaturan*', 'icon' => 'settings', 'label' => 'Pengaturan'],
        ];
    ?>

    <nav class="flex-1 mt-6 px-4 space-y-1 overflow-y-auto custom-scrollbar">
        <ul>
            <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="mb-1">
                <a href="<?php echo e(route($item['route'])); ?>" onclick="toggleAdminSidebar(false)"
                   class="flex items-center px-4 py-3 text-sm rounded-xl transition-all duration-200 group <?php echo e(request()->is($item['match']) ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'); ?>">
                    <span class="material-symbols-outlined text-[20px] mr-3 <?php echo e(request()->is($item['match']) ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'); ?>"><?php echo e($item['icon']); ?></span>
                    <?php echo e($item['label']); ?>

                </a>
            </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <li class="mb-1">
                <a href="<?php echo e(route('about')); ?>" target="_blank" class="flex items-center px-4 py-3 text-sm rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-all group">
                    <span class="material-symbols-outlined text-[20px] mr-3 text-slate-400 group-hover:text-slate-600">info</span>
                    Tentang Sistem
                </a>
            </li>
        </ul>
    </nav>

    <div class="p-4 border-t border-slate-50">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-xl font-medium transition-all duration-200 group">
                <span class="material-symbols-outlined text-[20px] mr-3 text-red-500 group-hover:text-red-600">logout</span>
                Keluar
            </button>
        </form>
    </div>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="pt-20 md:pt-8 pb-20 md:pb-12 px-4 md:pl-72 md:pr-6 bg-slate-50 min-h-screen font-sans">
    <?php if(session('success')): ?>
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="py-6 text-center border-t border-gray-100 bg-white md:ml-72">
    <p class="text-sm text-gray-500">
        &copy; <?php echo e(date('Y')); ?> Kos Patra Admin Panel. <a href="<?php echo e(route('about')); ?>" class="text-blue-600 hover:underline">Tentang Sistem</a>
    </p>
</footer>

<script>
    function toggleAdminSidebar(open) {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('adminOverlay');
        if (!sidebar || !overlay) return;

        if (open) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }
</script>

<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/layouts/admin.blade.php ENDPATH**/ ?>