<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Agenda Kunjungan</h1>
        <p class="text-sm text-gray-500">Jadwal survei fisik ke Kosan Patra.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php if(empty($survei)): ?>
            <div class="col-span-full p-6 bg-white border border-gray-200 rounded-2xl text-center text-gray-400">Belum ada pengajuan survei.</div>
        <?php else: foreach($survei as $row): ?>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-4">
                <div class="flex justify-between items-start">
                    <span class="material-symbols-outlined text-blue-600">calendar_month</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border uppercase
                        <?= $row['status'] == 'pending' ? 'bg-amber-50 text-amber-800 border-amber-200' : 
                          ($row['status'] == 'selesai' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-gray-100 text-gray-600 border-gray-200'); ?>">
                        <?php echo e(ucfirst($row['status'])); ?>

                    </span>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900">Jadwal Survei</h3>
                    <?php if(!empty($row['catatan'])): ?>
                        <p class="text-xs text-gray-500"><?php echo e($row['catatan']); ?></p>
                    <?php endif; ?>
                </div>
                <div class="grid grid-cols-2 bg-gray-50 p-3 rounded-xl text-xs">
                    <div><span class="block text-gray-400">Tanggal</span><span class="font-semibold"><?php echo e(date('d M Y', strtotime($row['tanggal_survei']))); ?></span></div>
                    <div><span class="block text-gray-400">Jam</span><span class="font-semibold"><?php echo e(date('H:i', strtotime($row['jam_survei']))); ?> WIB</span></div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/user/jadwal_survei.blade.php ENDPATH**/ ?>