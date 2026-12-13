<?php $__env->startSection('title', 'Scan QR Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Scan QR Pembayaran</h1>
        <p class="text-sm text-gray-500 mt-1">Pindai QR pada kuitansi atau masukkan token secara manual untuk memvalidasi pembayaran.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm font-medium"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>
    <?php if(!empty($scanError)): ?>
        <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm font-medium"><?php echo e($scanError); ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <div id="reader" class="w-full rounded-xl overflow-hidden bg-slate-900 min-h-[240px]"></div>
        <p class="text-xs text-gray-400 mt-2">Kamera memerlukan koneksi aman (HTTPS) atau akses melalui localhost.</p>

        <div class="flex flex-col sm:flex-row gap-2 mt-4">
            <button type="button" id="btnStart" class="bg-blue-600 text-white px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition">Mulai Kamera</button>
            <button type="button" id="btnStop" class="bg-slate-100 text-slate-700 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-200 transition">Hentikan</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <h2 class="text-sm font-bold text-gray-700 mb-3">Validasi Manual</h2>
        <form method="POST" action="<?php echo e(route('admin.scan.validate')); ?>" class="flex flex-col sm:flex-row gap-2">
            <?php echo csrf_field(); ?>
            <input type="text" name="token" id="tokenInput" value="<?php echo e(old('token', $token)); ?>"
                   placeholder="Tempel URL kuitansi atau masukkan token / no. kuitansi"
                   class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
            <button type="submit" class="bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-900 transition">Validasi</button>
        </form>
    </div>

    <?php if($hasil): ?>
    <div class="bg-white rounded-2xl border border-emerald-200 shadow-sm overflow-hidden">
        <div class="bg-emerald-600 px-6 py-4 flex items-center justify-between">
            <h2 class="text-white font-bold">Data Pembayaran Ditemukan</h2>
            <span class="text-[11px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full <?php echo e($hasil->status === 'lunas' ? 'bg-white text-emerald-700' : 'bg-amber-300 text-amber-900'); ?>">
                <?php echo e($hasil->status === 'lunas' ? 'Lunas' : 'Belum Lunas'); ?>

            </span>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><p class="text-xs text-gray-400 font-bold uppercase">Nama</p><p class="font-semibold text-gray-800"><?php echo e($hasil->nama_lengkap ?: '-'); ?></p></div>
            <div><p class="text-xs text-gray-400 font-bold uppercase">Kamar</p><p class="font-semibold text-gray-800"><?php echo e($hasil->kode_kamar ?: '-'); ?></p></div>
            <div><p class="text-xs text-gray-400 font-bold uppercase">No. Kuitansi</p><p class="font-semibold text-gray-800"><?php echo e($hasil->no_kuitansi ?: '-'); ?></p></div>
            <div><p class="text-xs text-gray-400 font-bold uppercase">Total Tagihan</p><p class="font-bold text-gray-900">Rp <?php echo e(number_format($hasil->total_tagihan, 0, ',', '.')); ?></p></div>
            <div><p class="text-xs text-gray-400 font-bold uppercase">Periode</p><p class="font-semibold text-gray-800"><?php echo e($hasil->periode_bulan); ?>/<?php echo e($hasil->periode_tahun); ?></p></div>
            <div><p class="text-xs text-gray-400 font-bold uppercase">Tanggal Bayar</p><p class="font-semibold text-gray-800"><?php echo e($hasil->tanggal_bayar ? date('d M Y', strtotime($hasil->tanggal_bayar)) : '-'); ?></p></div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex flex-wrap justify-end gap-2">
            <?php if($hasil->qr_token): ?>
                <a href="<?php echo e(route('kuitansi.verify.view', $hasil->qr_token)); ?>" target="_blank" class="bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-xl text-sm font-bold hover:bg-gray-50 transition">Lihat Kuitansi</a>
            <?php endif; ?>
            <?php if($hasil->status !== 'lunas'): ?>
                <form method="POST" action="<?php echo e(route('admin.pembayaran.lunas', $hasil->id_pembayaran)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-emerald-700 transition">Tandai Lunas</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let scanner = null;

    function submitScanned(value) {
        const input = document.getElementById('tokenInput');
        input.value = value;
        input.form.submit();
    }

    document.getElementById('btnStart').addEventListener('click', async function () {
        const reader = document.getElementById('reader');
        if (typeof Html5Qrcode === 'undefined') {
            alert('Pustaka pemindai QR gagal dimuat. Gunakan validasi manual.');
            return;
        }

        try {
            scanner = new Html5Qrcode('reader');
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                (decodedText) => {
                    scanner.stop().catch(() => {});
                    submitScanned(decodedText.trim());
                },
                () => {}
            );
        } catch (error) {
            alert('Tidak dapat mengakses kamera. Pastikan izin kamera aktif atau gunakan validasi manual.');
        }
    });

    document.getElementById('btnStop').addEventListener('click', async function () {
        if (scanner) {
            try { await scanner.stop(); } catch (e) {}
            scanner = null;
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/scan_qr.blade.php ENDPATH**/ ?>