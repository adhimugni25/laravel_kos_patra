<?php $__env->startSection('title', 'Pemesanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pemesanan Kamar</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola permintaan pemesanan dan lihat riwayat statusnya.</p>
    </div>

    <form method="GET" action="<?php echo e(route('admin.pemesanan')); ?>" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 mb-5 flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
            <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama pemesan atau kode kamar..."
                class="pl-10 pr-4 py-2 w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
        <select name="status" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Status</option>
            <?php $__currentLoopData = ['menunggu' => 'Menunggu', 'aktif' => 'Aktif', 'dikonfirmasi' => 'Dikonfirmasi', 'dibatalkan' => 'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>" <?php echo e($status === $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Filter</button>
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="p-4 font-semibold">Nama User</th>
                        <th class="p-4 font-semibold">Kamar</th>
                        <th class="p-4 font-semibold">Tanggal Pesan</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php $__empty_1 = true; $__currentLoopData = $data_pesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $statusPesan = $row->status_pemesanan;
                        $badge = match ($statusPesan) {
                            'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'aktif', 'dikonfirmasi' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-slate-50 text-slate-600 border-slate-200',
                        };
                    ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4 font-semibold text-gray-800"><?php echo e($row->nama_lengkap ?: 'Pengguna dihapus'); ?></td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-700">
                                <?php echo e($row->kode_kamar ?: '-'); ?>

                            </span>
                        </td>
                        <td class="p-4 text-gray-500 text-xs"><?php echo e($row->created_at ? date('d M Y', strtotime($row->created_at)) : '-'); ?></td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border <?php echo e($badge); ?>"><?php echo e(ucfirst($statusPesan)); ?></span>
                        </td>
                        <td class="p-4">
                            <a href="<?php echo e(url('admin/pemesanan/'.$row->id_pemesanan)); ?>"
                               class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-700 transition">
                                <?php echo e($statusPesan === 'menunggu' ? 'Periksa Data' : 'Lihat Detail'); ?>

                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">Tidak ada pemesanan yang cocok dengan filter.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($data_pesanan->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-100">
            <?php echo e($data_pesanan->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/pemesanan.blade.php ENDPATH**/ ?>