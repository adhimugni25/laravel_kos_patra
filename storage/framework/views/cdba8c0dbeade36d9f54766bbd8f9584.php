<?php $__env->startSection('title', 'Data Kamar'); ?>

<?php $__env->startSection('content'); ?>
<?php
$denah = [];
foreach ($semua_kamar as $k) {
    $denah[$k->nama_gedung ?: 'Tanpa Gedung'][$k->lantai][] = $k;
}
?>

<div class="max-w-7xl mx-auto">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Kamar</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau ketersediaan dan kelola data kamar kos.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
            <form method="GET" action="<?php echo e(route('admin.kamar')); ?>" class="flex flex-col sm:flex-row gap-2 w-full">
                <div class="relative flex-1 sm:flex-none">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
                    <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari kode / gedung / penghuni..."
                        class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm w-full sm:w-60">
                </div>
                <select name="status" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = ['tersedia' => 'Tersedia', 'dipesan' => 'Dipesan', 'ditempati' => 'Ditempati', 'maintenance' => 'Maintenance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($val); ?>" <?php echo e($status === $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="gedung" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
                    <option value="">Semua Gedung</option>
                    <?php $__currentLoopData = $gedung_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($g->kode_gedung); ?>" <?php echo e((string) $gedung === (string) $g->kode_gedung ? 'selected' : ''); ?>><?php echo e($g->nama_gedung); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">Filter</button>
            </form>
            <a href="<?php echo e(url('admin/kamar/tambah')); ?>"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition flex items-center justify-center gap-1 shrink-0">
                <span class="material-symbols-outlined text-[18px]">add</span> Tambah Kamar
            </a>
        </div>
    </div>

    <!-- Legenda Warna -->
    <div class="flex flex-wrap gap-4 mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100 text-xs font-semibold text-gray-600">
        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full border border-gray-300 bg-white"></span> Kosong (Tersedia)</div>
        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Dihuni Laki-laki</div>
        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-pink-500"></span> Dihuni Perempuan</div>
        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> Maintenance</div>
    </div>

    <!-- Denah Kamar per Gedung -->
    <div class="mb-10 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php $__currentLoopData = $denah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama_gedung => $lantai_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
            <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-600">apartment</span>
                <?php echo e($nama_gedung); ?>

            </h3>
            <div class="space-y-4">
                <?php $__currentLoopData = $lantai_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lantai => $kamars): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    usort($kamars, function($a, $b) {
                        $partsA = explode('-', $a->kode_kamar);
                        $partsB = explode('-', $b->kode_kamar);
                        return (int)end($partsA) - (int)end($partsB);
                    });
                ?>
                <div class="flex gap-4 items-start">
                    <div class="w-12 shrink-0 pt-1">
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-50 px-2 py-0.5 rounded uppercase">Lt. <?php echo e($lantai); ?></span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <?php $__currentLoopData = $kamars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $status = strtolower($k->status);
                            $gndr = strtolower($k->gender_penghuni ?: $k->gender_gedung ?: 'l');
                            $is_female = in_array($gndr, ['p', 'perempuan']);
                            $parts = explode('-', $k->kode_kamar);
                            $nomor_tampil = end($parts);
                            $colorClass = 'border-gray-200 bg-white text-gray-600';
                            if ($status === 'maintenance' || $status === 'perbaikan') {
                                $colorClass = 'border-red-200 bg-red-50 text-red-500';
                            } elseif ($status === 'dipesan') {
                                $colorClass = 'border-amber-200 bg-amber-50 text-amber-600';
                            } elseif ($status !== 'tersedia') {
                                $colorClass = $is_female ? 'border-pink-200 bg-pink-50 text-pink-600' : 'border-blue-200 bg-blue-50 text-blue-600';
                            }
                        ?>
                        <div class="w-10 h-8 flex items-center justify-center border rounded-lg text-xs font-bold transition-all cursor-help <?php echo e($colorClass); ?> kamar-grid-item"
                             data-kode="<?php echo e(strtolower($k->kode_kamar)); ?>"
                             title="<?php echo e($k->kode_kamar); ?>: <?php echo e(ucfirst($status)); ?>">
                            <?php echo e($nomor_tampil); ?>

                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Tabel Daftar Kamar -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-gray-400">table_rows</span> Daftar Lengkap Kamar
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left" id="kamarTable">
                <thead class="bg-gray-50/50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="p-4 font-semibold">Kode Kamar</th>
                        <th class="p-4 font-semibold">Gedung & Lantai</th>
                        <th class="p-4 font-semibold">Status Visual</th>
                        <th class="p-4 font-semibold">Harga Sewa</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php $__currentLoopData = $data_kamar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $status = strtolower($k->status);
                        $gndr = strtolower($k->gender_penghuni ?: $k->gender_gedung ?: 'l');
                        $is_f = in_array($gndr, ['p', 'perempuan']);
                    ?>
                    <tr class="kamar-row hover:bg-gray-50/50 transition" data-kode="<?php echo e(strtolower($k->kode_kamar)); ?>">
                        <td class="p-4 font-bold text-gray-800"><?php echo e($k->kode_kamar); ?></td>
                        <td class="p-4 text-gray-600">Gedung <?php echo e($k->nama_gedung ?: '-'); ?> (Lt. <?php echo e($k->lantai); ?>)</td>
                        <td class="p-4">
                            <?php if($status === 'tersedia'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-300 shadow-sm"><span class="w-2 h-2 rounded-full bg-green-500"></span> Tersedia</span>
                            <?php elseif($status === 'maintenance' || $status === 'perbaikan'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200"><span class="w-2 h-2 rounded-full bg-red-500"></span> Maintenance</span>
                            <?php else: ?>
                                <?php $badgeClass = $is_f ? 'bg-pink-50 text-pink-700 border-pink-200' : 'bg-blue-50 text-blue-700 border-blue-200'; $dotClass = $is_f ? 'bg-pink-500' : 'bg-blue-500'; ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($badgeClass); ?>"><span class="w-2 h-2 rounded-full <?php echo e($dotClass); ?>"></span> <?php echo e(ucfirst($status)); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 font-medium text-gray-700">Rp <?php echo e(number_format($k->harga_sewa, 0, ',', '.')); ?></td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-3">
                                <a href="<?php echo e(url('admin/kamar/'.$k->id_kamar.'/edit')); ?>" class="text-gray-400 hover:text-blue-600 transition" title="Edit Data">
                                    <span class="material-symbols-outlined text-[20px]">edit_square</span>
                                </a>
                                <form method="POST" action="<?php echo e(url('admin/kamar/'.$k->id_kamar.'/hapus')); ?>" onsubmit="return confirm('Yakin ingin menghapus kamar <?php echo e($k->kode_kamar); ?>?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus Data">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($data_kamar->isEmpty()): ?>
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">Tidak ada kamar yang cocok dengan pencarian/filter.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($data_kamar->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-100">
            <?php echo e($data_kamar->links()); ?>

        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/kamar.blade.php ENDPATH**/ ?>