<?php $__env->startSection('title', 'Jadwal Survei'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Jadwal Survei</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola permintaan kunjungan calon penghuni.</p>
    </div>

    <form method="GET" action="<?php echo e(route('admin.survei')); ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5 flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
            <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama atau nomor WhatsApp..."
                class="pl-10 pr-4 py-2 w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
        <select name="status" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="pending" <?php echo e($status === 'pending' ? 'selected' : ''); ?>>Pending</option>
            <option value="selesai" <?php echo e($status === 'selesai' ? 'selected' : ''); ?>>Selesai</option>
            <option value="batal" <?php echo e($status === 'batal' ? 'selected' : ''); ?>>Batal</option>
        </select>
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Filter</button>
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="p-4 font-semibold">Nama Pendaftar</th>
                        <th class="p-4 font-semibold">WhatsApp</th>
                        <th class="p-4 font-semibold">Jadwal</th>
                        <th class="p-4 font-semibold">Catatan</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php $__empty_1 = true; $__currentLoopData = $survei; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $badge = match ($s->status) {
                            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-rose-50 text-rose-700 border-rose-200',
                        };
                        $wa = preg_replace('/\D+/', '', (string) $s->no_whatsapp);
                        if (str_starts_with($wa, '0')) { $wa = '62' . substr($wa, 1); }
                    ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4 font-semibold text-gray-800"><?php echo e($s->nama_pendaftar); ?></td>
                        <td class="p-4 text-gray-600"><?php echo e($s->no_whatsapp); ?></td>
                        <td class="p-4 text-gray-600"><?php echo e(date('d M Y', strtotime($s->tanggal_survei))); ?> &bull; <?php echo e(date('H:i', strtotime($s->jam_survei))); ?> WIB</td>
                        <td class="p-4 text-gray-500 max-w-xs truncate" title="<?php echo e($s->catatan); ?>"><?php echo e($s->catatan ?: '-'); ?></td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border <?php echo e($badge); ?>"><?php echo e(ucfirst($s->status)); ?></span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="https://wa.me/<?php echo e($wa); ?>" target="_blank" class="text-xs font-bold text-emerald-600 hover:underline">WA</a>
                                <?php if($s->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('admin.survei.selesai', $s->id_survei)); ?>" onsubmit="return confirm('Tandai jadwal survei ini selesai?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-emerald-700 transition">Selesai</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500">Tidak ada jadwal survei yang cocok.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($survei->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-100">
            <?php echo e($survei->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/survei.blade.php ENDPATH**/ ?>