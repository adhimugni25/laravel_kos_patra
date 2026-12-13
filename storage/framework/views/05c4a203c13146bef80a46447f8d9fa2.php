<?php $__env->startSection('title', 'Laporan Pembayaran'); ?>

<?php $__env->startSection('styles'); ?>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<style>
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { visibility: visible; }
        #printArea { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
$bulan_indo = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>

<div class="max-w-7xl mx-auto" id="printArea">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 no-print">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Pembayaran</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau ringkasan pemasukan kas kos dan unduh laporan transaksi.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 px-4 py-2 rounded-xl text-sm font-medium shadow-sm transition">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Print / PDF
            </button>
            <button onclick="exportToExcel()" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm font-medium shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Ekspor Excel
            </button>
        </div>
    </div>

    <!-- Header Print Only -->
    <div class="hidden print:block mb-6 border-b pb-4">
        <h1 class="text-2xl font-bold text-center text-gray-900 uppercase">Laporan Transaksi Pembayaran Kos Patra</h1>
        <p class="text-sm text-center text-gray-500">Tanggal Cetak: <?php echo e(date('d F Y H:i')); ?></p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Pendapatan (Lunas)</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5">Rp <?php echo e(number_format($total_pendapatan, 0, ',', '.')); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Transaksi Sukses</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5"><?php echo e($lunas_count); ?> Baris</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-yellow-50 text-yellow-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Menunggu Kelunasan</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5"><?php echo e($belum_lunas_count); ?> Transaksi</p>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?php echo e(route('admin.pembayaran')); ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5 flex flex-col md:flex-row gap-2 no-print">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
            <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama, kamar, atau no kuitansi..."
                class="pl-10 pr-4 py-2 w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
        <select name="status" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="lunas" <?php echo e($status === 'lunas' ? 'selected' : ''); ?>>Lunas</option>
            <option value="belum_lunas" <?php echo e($status === 'belum_lunas' ? 'selected' : ''); ?>>Belum Lunas</option>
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
    </form>

    <!-- Tabel Pembayaran -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap" id="tabelPembayaran">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                        <th class="p-4 font-semibold">ID Transaksi</th>
                        <th class="p-4 font-semibold">Nama Penghuni</th>
                        <th class="p-4 font-semibold">Kamar</th>
                        <th class="p-4 font-semibold">Periode</th>
                        <th class="p-4 font-semibold">Rincian Tagihan</th>
                        <th class="p-4 font-semibold">Total Bayar</th>
                        <th class="p-4 font-semibold">Metode</th>
                        <th class="p-4 font-semibold">Tgl Bayar</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    <?php $__empty_1 = true; $__currentLoopData = $data_bayar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4 font-medium text-gray-900">#PAY-<?php echo e($b->id_pembayaran); ?></td>
                        <td class="p-4"><p class="font-semibold text-gray-800"><?php echo e($b->nama_lengkap ?: 'Umum / Anonim'); ?></p></td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold bg-gray-100 text-gray-700"><?php echo e($b->kode_kamar ?: '-'); ?></span>
                        </td>
                        <td class="p-4 text-xs font-medium text-gray-600"><?php echo e($bulan_indo[(int)$b->periode_bulan]); ?> <?php echo e($b->periode_tahun); ?></td>
                        <td class="p-4 text-xs space-y-0.5 text-gray-500">
                            <p>Sewa: Rp <?php echo e(number_format($b->tagihan_sewa, 0, ',', '.')); ?></p>
                            <p>WiFi: Rp <?php echo e(number_format($b->tagihan_wifi, 0, ',', '.')); ?></p>
                        </td>
                        <td class="p-4 font-bold text-gray-800">Rp <?php echo e(number_format($b->total_tagihan, 0, ',', '.')); ?></td>
                        <td class="p-4 text-xs capitalize text-gray-600"><?php echo e($b->metode_bayar ?: 'Transfer'); ?></td>
                        <td class="p-4 text-xs text-gray-600"><?php echo e($b->tanggal_bayar ? date('d M Y', strtotime($b->tanggal_bayar)) : '-'); ?></td>
                        <td class="p-4">
                            <?php if($b->status === 'lunas'): ?>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200">Lunas</span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Belum Lunas</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-center no-print">
                            <div class="flex items-center justify-center gap-2">
                                <?php if($b->bukti_bayar): ?>
                                    <a href="<?php echo e(asset('storage/' . ltrim($b->bukti_bayar, '/'))); ?>" target="_blank" class="text-xs font-bold text-blue-600 hover:underline">Bukti</a>
                                <?php endif; ?>
                                <?php if($b->status !== 'lunas'): ?>
                                    <form method="POST" action="<?php echo e(route('admin.pembayaran.lunas', $b->id_pembayaran)); ?>" onsubmit="return confirm('Tandai pembayaran ini sebagai lunas?')">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-emerald-700 transition">Tandai Lunas</button>
                                    </form>
                                <?php elseif($b->qr_token): ?>
                                    <a href="<?php echo e(route('kuitansi.verify.view', $b->qr_token)); ?>" target="_blank" class="text-xs font-bold text-emerald-600 hover:underline">Kuitansi</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="p-8 text-center text-gray-500">Belum ada riwayat transaksi pembayaran yang cocok.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($data_bayar->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-100 no-print">
            <?php echo e($data_bayar->links()); ?>

        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function exportToExcel() {
    var table = document.getElementById("tabelPembayaran");
    var wb = XLSX.utils.table_to_book(table, {sheet: "Laporan Pembayaran"});
    XLSX.writeFile(wb, "Laporan_Pembayaran_KosPatra_" + new Date().toISOString().slice(0,10) + ".xlsx");
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/pembayaran.blade.php ENDPATH**/ ?>