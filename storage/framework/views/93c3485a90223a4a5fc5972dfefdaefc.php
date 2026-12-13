<?php $__env->startSection('title', 'Tagihan & Tunggakan'); ?>

<?php $__env->startSection('content'); ?>
<?php
$bulan_indo = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$badge = [
    'menunggu'    => 'bg-blue-50 text-blue-700 border-blue-200',
    'terlambat'   => 'bg-rose-50 text-rose-700 border-rose-200',
    'jatuh_tempo' => 'bg-rose-50 text-rose-700 border-rose-200',
    'mendekati'   => 'bg-amber-50 text-amber-700 border-amber-200',
    'akan_datang' => 'bg-slate-50 text-slate-700 border-slate-200',
];
?>

<div class="max-w-7xl mx-auto">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Tagihan & Tunggakan</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau tagihan bulanan yang belum lunas, tunggakan, dan jatuh tempo terdekat.</p>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-rose-50 text-rose-600 rounded-xl">
                <span class="material-symbols-outlined">running_with_errors</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tagihan Terlambat</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5"><?php echo e($jumlah_terlambat); ?> Tagihan</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <span class="material-symbols-outlined">payments</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Tunggakan</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5">Rp <?php echo e(number_format($total_tunggakan, 0, ',', '.')); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <span class="material-symbols-outlined">event_upcoming</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jatuh Tempo 7 Hari</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5"><?php echo e($jatuh_tempo_7); ?> Tagihan</p>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?php echo e(route('admin.tagihan')); ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5 flex flex-col md:flex-row gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
            <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama, no HP, atau kamar..."
                class="pl-10 pr-4 py-2 w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
        <select name="status" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="terlambat" <?php echo e($status === 'terlambat' ? 'selected' : ''); ?>>Terlambat</option>
            <option value="jatuh_tempo" <?php echo e($status === 'jatuh_tempo' ? 'selected' : ''); ?>>Jatuh Tempo Hari Ini</option>
            <option value="mendekati" <?php echo e($status === 'mendekati' ? 'selected' : ''); ?>>Mendekati (7 Hari)</option>
            <option value="akan_datang" <?php echo e($status === 'akan_datang' ? 'selected' : ''); ?>>Akan Datang</option>
            <option value="menunggu" <?php echo e($status === 'menunggu' ? 'selected' : ''); ?>>Menunggu Verifikasi</option>
        </select>
        <select name="bulan" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Bulan</option>
            <?php $__currentLoopData = $bulan_indo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($num); ?>" <?php echo e((string) $bulan === (string) $num ? 'selected' : ''); ?>><?php echo e($nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="tahun" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Tahun</option>
            <?php $__currentLoopData = $tahun_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $th): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($th); ?>" <?php echo e((string) $tahun === (string) $th ? 'selected' : ''); ?>><?php echo e($th); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Filter</button>
        <?php if($q !== '' || $status !== '' || $bulan !== '' || $tahun !== ''): ?>
            <a href="<?php echo e(route('admin.tagihan')); ?>" class="inline-flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg text-sm font-semibold transition">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Tabel Tagihan -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                        <th class="p-4 font-semibold">Penghuni</th>
                        <th class="p-4 font-semibold">Kamar</th>
                        <th class="p-4 font-semibold">Periode</th>
                        <th class="p-4 font-semibold">Jatuh Tempo</th>
                        <th class="p-4 font-semibold">Rincian</th>
                        <th class="p-4 font-semibold">Total</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    <?php $__empty_1 = true; $__currentLoopData = $data_tagihan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4">
                            <p class="font-semibold text-gray-800"><?php echo e($b->nama_lengkap ?: 'Umum / Anonim'); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e($b->no_hp ?: '-'); ?></p>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold bg-gray-100 text-gray-700"><?php echo e($b->kode_kamar ?: '-'); ?></span>
                        </td>
                        <td class="p-4 text-xs font-medium text-gray-600"><?php echo e($bulan_indo[(int)$b->periode_bulan] ?? $b->periode_bulan); ?> <?php echo e($b->periode_tahun); ?></td>
                        <td class="p-4 text-xs text-gray-600">
                            <?php echo e($b->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($b->tanggal_jatuh_tempo)->translatedFormat('d M Y') : '-'); ?>

                        </td>
                        <td class="p-4 text-xs space-y-0.5 text-gray-500">
                            <p>Sewa: Rp <?php echo e(number_format($b->tagihan_sewa, 0, ',', '.')); ?></p>
                            <p>WiFi: Rp <?php echo e(number_format($b->tagihan_wifi, 0, ',', '.')); ?></p>
                        </td>
                        <td class="p-4 font-bold text-gray-800">Rp <?php echo e(number_format($b->total_tagihan, 0, ',', '.')); ?></td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border <?php echo e($badge[$b->status_key] ?? 'bg-gray-50 text-gray-600 border-gray-200'); ?>">
                                <?php echo e($b->status_label); ?>

                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <?php if($b->bukti_bayar): ?>
                                    <a href="<?php echo e(asset('storage/' . ltrim($b->bukti_bayar, '/'))); ?>" target="_blank" class="text-xs font-bold text-blue-600 hover:underline">Bukti</a>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo e(route('admin.pembayaran.lunas', $b->id_pembayaran)); ?>" onsubmit="return confirm('Tandai tagihan ini sebagai lunas?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-emerald-700 transition">Tandai Lunas</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-500">Tidak ada tagihan yang cocok dengan filter.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($data_tagihan->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-100">
            <?php echo e($data_tagihan->links()); ?>

        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/tagihan.blade.php ENDPATH**/ ?>