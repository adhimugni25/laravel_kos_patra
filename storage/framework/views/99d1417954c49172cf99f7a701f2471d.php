<?php $__env->startSection('title', 'Data Penghuni'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Penghuni</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data penghuni kos, masa sewa, dan fasilitas aktif.</p>
        </div>
        <a href="<?php echo e(url('admin/penghuni/tambah')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition text-center">
            + Tambah Penghuni
        </a>
    </div>

    <form method="GET" action="<?php echo e(route('admin.penghuni')); ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5 flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
            <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama, no HP, atau kamar..."
                class="pl-10 pr-4 py-2 w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
        <select name="status" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="aktif" <?php echo e($status === 'aktif' ? 'selected' : ''); ?>>Aktif</option>
            <option value="keluar" <?php echo e($status === 'keluar' ? 'selected' : ''); ?>>Sudah Keluar</option>
        </select>
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Filter</button>
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                        <th class="p-4 font-semibold">Identitas Penghuni</th>
                        <th class="p-4 font-semibold">Kamar</th>
                        <th class="p-4 font-semibold">Periode Sewa</th>
                        <th class="p-4 font-semibold text-center">Fasilitas</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(count($data_penghuni) > 0): ?>
                        <?php $__currentLoopData = $data_penghuni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isFemale = ($p->jenis_kelamin === 'P' || strtolower($p->jenis_kelamin) === 'perempuan');
                            $avatarBg = $isFemale ? 'bg-pink-100 text-pink-600' : 'bg-blue-100 text-blue-600';
                        ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full <?php echo e($avatarBg); ?> flex items-center justify-center font-bold">
                                        <?php echo e(strtoupper(substr($p->nama_lengkap, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <p class="font-semibold text-gray-800 text-sm"><?php echo e($p->nama_lengkap); ?></p>
                                            <?php if($isFemale): ?>
                                                <span class="material-symbols-outlined text-[14px] text-pink-500 font-bold" title="Perempuan">female</span>
                                            <?php else: ?>
                                                <span class="material-symbols-outlined text-[14px] text-blue-500 font-bold" title="Laki-laki">male</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5"><?php echo e($p->no_hp ?: '-'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-700">
                                    Kamar <?php echo e($p->kode_kamar); ?>

                                </span>
                            </td>
                            <td class="p-4">
                                <p class="text-sm text-gray-800"><?php echo e(date('d M Y', strtotime($p->tanggal_masuk))); ?></p>
                                <p class="text-xs text-gray-400 mt-0.5">s/d <?php echo e(date('d M Y', strtotime($p->tanggal_keluar))); ?></p>
                            </td>
                            <td class="p-4 text-center">
                                <?php if($p->pakai_wifi > 0): ?>
                                    <span class="inline-flex items-center justify-center p-1.5 bg-blue-50 text-blue-600 rounded-lg border border-blue-100" title="Pakai WiFi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path></svg>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-300 text-xs">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <?php if($p->status == 'aktif'): ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">Aktif Menempati</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">Sudah Keluar</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="<?php echo e(url('admin/penghuni/'.$p->id_penghuni.'/edit')); ?>" class="text-blue-500 hover:text-blue-700 transition" title="Edit Data">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form method="POST" action="<?php echo e(url('admin/penghuni/'.$p->id_penghuni.'/hapus')); ?>" onsubmit="return confirm('Yakin ingin menghapus data penghuni ini? (Kamar akan kembali kosong)')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Hapus Data">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">Belum ada data penghuni aktif.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($data_penghuni->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-100">
            <?php echo e($data_penghuni->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/penghuni.blade.php ENDPATH**/ ?>