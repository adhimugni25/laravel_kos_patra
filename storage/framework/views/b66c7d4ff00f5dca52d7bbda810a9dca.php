<?php $__env->startSection('title', 'Tambah Penghuni Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-800">Tambah Penghuni Baru</h1>
        <a href="<?php echo e(url('admin/penghuni')); ?>" class="text-sm text-blue-600 hover:underline">← Kembali</a>
    </div>

    <?php if(session('error')): ?>
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="<?php echo e(url('admin/penghuni')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Akun User</label>
                <select name="id_user" required class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih User (Penyewa) --</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($u->id_user); ?>" <?php echo e(old('id_user') == $u->id_user ? 'selected' : ''); ?>><?php echo e($u->nama_lengkap); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kamar Kosong</label>
                <select name="id_kamar" required class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Kamar Tersedia --</option>
                    <?php $__currentLoopData = $kamar_tersedia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->id_kamar); ?>" <?php echo e(old('id_kamar') == $k->id_kamar ? 'selected' : ''); ?>>Kamar <?php echo e($k->kode_kamar); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" required value="<?php echo e(old('tanggal_masuk')); ?>" class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" required value="<?php echo e(old('tanggal_keluar')); ?>" class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="wifi" class="sr-only peer" <?php echo e(old('wifi') ? 'checked' : ''); ?>>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 relative"></div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Berlangganan Fasilitas WiFi (+ Biaya Wifi)</span>
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition shadow-sm">
                    Simpan Data Penghuni
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/tambah_penghuni.blade.php ENDPATH**/ ?>