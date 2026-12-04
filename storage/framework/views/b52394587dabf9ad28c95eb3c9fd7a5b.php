<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — Kos Patra</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts + Material Symbols -->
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

<!-- ===== SIDEBAR ===== -->
<aside class="fixed left-0 top-0 h-screen w-64 bg-white border-r border-slate-100 hidden md:flex flex-col shadow-sm z-30">
    <!-- Logo -->
    <div class="p-6 border-b border-slate-50 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-sm">
            <span class="material-symbols-outlined text-[20px]">domain</span>
        </div>
        <div>
            <h2 class="text-base font-bold text-slate-800 leading-none">Kos Patra</h2>
            <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase mt-1 block">Admin Panel</span>
        </div>
    </div>

    <!-- Nav Menu -->
    <nav class="flex-1 mt-6 px-4 space-y-1 overflow-y-auto">
        <ul>
            <li class="mb-1">
                <a href="<?php echo e(url('admin/dashboard')); ?>"
                   class="flex items-center px-4 py-3 text-sm rounded-xl transition-all duration-200 group <?php echo e(request()->is('admin/dashboard*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'); ?>">
                    <span class="material-symbols-outlined text-[20px] mr-3 transition-colors <?php echo e(request()->is('admin/dashboard*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'); ?>">dashboard</span>
                    Dashboard
                </a>
            </li>
            <li class="mb-1">
                <a href="<?php echo e(url('admin/kamar')); ?>"
                   class="flex items-center px-4 py-3 text-sm rounded-xl transition-all duration-200 group <?php echo e(request()->is('admin/kamar*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'); ?>">
                    <span class="material-symbols-outlined text-[20px] mr-3 transition-colors <?php echo e(request()->is('admin/kamar*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'); ?>">bed</span>
                    Data Kamar
                </a>
            </li>
            <li class="mb-1">
                <a href="<?php echo e(url('admin/penghuni')); ?>"
                   class="flex items-center px-4 py-3 text-sm rounded-xl transition-all duration-200 group <?php echo e(request()->is('admin/penghuni*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'); ?>">
                    <span class="material-symbols-outlined text-[20px] mr-3 transition-colors <?php echo e(request()->is('admin/penghuni*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'); ?>">group</span>
                    Data Penghuni
                </a>
            </li>
            <li class="mb-1">
                <a href="<?php echo e(url('admin/pembayaran')); ?>"
                   class="flex items-center px-4 py-3 text-sm rounded-xl transition-all duration-200 group <?php echo e(request()->is('admin/pembayaran*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'); ?>">
                    <span class="material-symbols-outlined text-[20px] mr-3 transition-colors <?php echo e(request()->is('admin/pembayaran*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'); ?>">payments</span>
                    Pembayaran
                </a>
            </li>
            <li class="mb-1">
                <a href="<?php echo e(url('admin/pemesanan')); ?>"
                   class="flex items-center px-4 py-3 text-sm rounded-xl transition-all duration-200 group <?php echo e(request()->is('admin/pemesanan*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'); ?>">
                    <span class="material-symbols-outlined text-[20px] mr-3 transition-colors <?php echo e(request()->is('admin/pemesanan*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'); ?>">bookmark_added</span>
                    Pemesanan
                </a>
            </li>
            <li class="mb-1">
                <a href="<?php echo e(url('admin/pengaturan')); ?>"
                   class="flex items-center px-4 py-3 text-sm rounded-xl transition-all duration-200 group <?php echo e(request()->is('admin/pengaturan*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'); ?>">
                    <span class="material-symbols-outlined text-[20px] mr-3 transition-colors <?php echo e(request()->is('admin/pengaturan*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'); ?>">settings</span>
                    Pengaturan
                </a>
            </li>
        </ul>
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-slate-50">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-xl font-medium transition-all duration-200 group">
                <span class="material-symbols-outlined text-[20px] mr-3 text-red-500 group-hover:text-red-600 transition-colors">logout</span>
                Keluar
            </button>
        </form>
    </div>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="pt-24 pb-20 md:pb-12 md:pl-72 pr-6 bg-slate-50 min-h-screen font-sans">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- ===== FOOTER ===== -->
<footer class="py-6 text-center border-t border-gray-100 bg-white md:ml-64">
    <p class="text-sm text-gray-500">
        &copy; <?php echo e(date('Y')); ?> Kos Patra Admin Panel. All rights reserved.
    </p>
</footer>

<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\Adhi\Documents\backup web\laravel_kos_patra\resources\views/layouts/admin.blade.php ENDPATH**/ ?>