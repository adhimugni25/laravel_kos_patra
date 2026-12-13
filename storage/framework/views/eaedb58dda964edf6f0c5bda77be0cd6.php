<?php $__env->startSection('title', 'Pengaturan Akun'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pengaturan Akun</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola kredensial login keamanan untuk panel administrator utama Anda.</p>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <form method="POST" action="<?php echo e(url('admin/pengaturan')); ?>" class="p-6 md:p-8 space-y-6">
            <?php echo csrf_field(); ?>

            <!-- Username -->
            <div>
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Kredensial Log In</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Username Admin</label>
                        <div class="relative mt-1">
                            <span class="material-symbols-outlined text-[20px] text-gray-400 absolute left-3 top-1/2 -translate-y-1/2">person</span>
                            <input type="text" name="username" required
                                   value="<?php echo e($admin->username); ?>"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Password -->
            <div>
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Ubah Password</h3>
                <p class="text-xs text-gray-400 mb-4 bg-blue-50/50 border border-blue-100/50 p-3 rounded-lg leading-relaxed">
                    Biarkan kolom <span class="font-semibold">Password Baru</span> kosong jika Anda hanya ingin mengubah username admin saja.
                </p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Password Baru</label>
                        <div class="relative mt-1">
                            <span class="material-symbols-outlined text-[20px] text-gray-400 absolute left-3 top-1/2 -translate-y-1/2">lock</span>
                            <input type="password" name="password_baru" placeholder="Masukkan password baru (opsional)"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Konfirmasi Password Baru</label>
                        <div class="relative mt-1">
                            <span class="material-symbols-outlined text-[20px] text-gray-400 absolute left-3 top-1/2 -translate-y-1/2">enhanced_encryption</span>
                            <input type="password" name="konfirmasi_password" placeholder="Ulangi password baru"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Verifikasi -->
            <div>
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Verifikasi Otoritas</h3>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password Sekarang <span class="text-red-500">*</span></label>
                    <div class="relative mt-1">
                        <span class="material-symbols-outlined text-[20px] text-gray-400 absolute left-3 top-1/2 -translate-y-1/2">lock_open</span>
                        <input type="password" name="password_lama" required placeholder="Wajib memasukkan password saat ini untuk menyimpan perubahan"
                               class="w-full pl-10 pr-4 py-2.5 border border-amber-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-amber-50/20">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Simpan Perubahan Akun
                </button>
            </div>
        </form>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/pengaturan.blade.php ENDPATH**/ ?>