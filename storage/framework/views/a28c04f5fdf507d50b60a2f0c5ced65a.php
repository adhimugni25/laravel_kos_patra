<?php $__env->startSection('title', 'Verifikasi Dokumen Pemesanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Verifikasi Dokumen Pemesanan</h1>
        <a href="<?php echo e(url('admin/pemesanan')); ?>" class="text-sm font-medium text-blue-600 hover:underline flex items-center gap-1">
            ← Kembali ke Daftar
        </a>
    </div>

    <?php if(session('error')): ?>
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Identitas Pemesan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><p class="text-gray-500">Nama Lengkap</p><p class="font-semibold text-gray-800 mt-0.5"><?php echo e($data->nama_lengkap); ?></p></div>
                    <div><p class="text-gray-500">NIK (Nomor Induk Kependudukan)</p><p class="font-semibold text-gray-800 mt-0.5"><?php echo e($data->nik); ?></p></div>
                    <div><p class="text-gray-500">No. WhatsApp</p><p class="font-semibold text-gray-800 mt-0.5"><?php echo e($data->no_hp); ?></p></div>
                    <div><p class="text-gray-500">Kamar Pilihan</p><p class="font-bold text-blue-600 mt-0.5">Kamar <?php echo e($data->kode_kamar); ?></p></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Foto KTP Elektronik</span>
                    <?php $ktp = $data->foto_ktp ?? '' ?>
                    <?php if($ktp): ?>
                    <div class="group relative overflow-hidden rounded-xl border border-gray-200 bg-gray-50 cursor-pointer" onclick="openModal('<?php echo e(asset($ktp)); ?>')">
                        <img src="<?php echo e(asset($ktp)); ?>" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300" alt="KTP" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none" class="items-center justify-center h-48 text-gray-500 text-sm p-4 text-center">Gambar KTP tidak dapat dimuat. <a href="<?php echo e(asset($ktp)); ?>" target="_blank" class="text-blue-600 underline ml-1">Buka file</a></div>
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition text-white text-xs font-medium">Perbesar Gambar</div>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center justify-center h-48 rounded-xl border border-dashed border-gray-300 bg-gray-50 text-gray-400 text-sm">Foto KTP belum diunggah</div>
                    <?php endif; ?>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Bukti Transfer Bank</span>
                    <?php
                        $bukti = $data->bukti_bayar ?? '';
                        $buktiIsPdf = $bukti && strtolower(pathinfo($bukti, PATHINFO_EXTENSION)) === 'pdf';
                    ?>
                    <?php if($bukti && $buktiIsPdf): ?>
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 h-48 flex flex-col items-center justify-center text-center">
                            <span class="material-symbols-outlined text-rose-500 text-[40px]">picture_as_pdf</span>
                            <p class="text-xs font-semibold text-gray-600 mt-2">Bukti pembayaran berupa PDF</p>
                            <a href="<?php echo e(asset($bukti)); ?>" target="_blank" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:underline">
                                <span class="material-symbols-outlined text-[16px]">open_in_new</span> Buka dokumen
                            </a>
                        </div>
                    <?php elseif($bukti): ?>
                    <div class="group relative overflow-hidden rounded-xl border border-gray-200 bg-gray-50 cursor-pointer" onclick="openModal('<?php echo e(asset($bukti)); ?>')">
                        <img src="<?php echo e(asset($bukti)); ?>" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300" alt="Bukti Transfer" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none" class="items-center justify-center h-48 text-gray-500 text-sm p-4 text-center">Gambar bukti tidak dapat dimuat. <a href="<?php echo e(asset($bukti)); ?>" target="_blank" class="text-blue-600 underline ml-1">Buka file</a></div>
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition text-white text-xs font-medium">Perbesar Gambar</div>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center justify-center h-48 rounded-xl border border-dashed border-gray-300 bg-gray-50 text-gray-400 text-sm">Bukti transfer belum diunggah</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit space-y-4">
            <h3 class="text-base font-bold text-gray-800">Tindakan Validasi</h3>
            <p class="text-xs text-gray-500 leading-relaxed">Periksa kesesuaian nominal transfer mutasi bank Anda sebelum mengubah status transaksi ini.</p>
            
            <form action="<?php echo e(url('admin/pemesanan/'.$data->id_pemesanan.'/terima')); ?>" method="POST" id="form-terima" class="hidden">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="catatan_admin" class="catatan-terima">
            </form>

            <form action="<?php echo e(url('admin/pemesanan/'.$data->id_pemesanan.'/tolak')); ?>" method="POST" id="form-tolak" class="hidden">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="catatan_admin" class="catatan-tolak">
            </form>

            <?php if($data->status_pemesanan === 'menunggu'): ?>
            <div class="space-y-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Catatan Admin (Opsional)</label>
                    <textarea id="catatan_admin" rows="3" class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 resize-none" placeholder="Contoh: Pembayaran valid, kamar siap dihuni..."></textarea>
                </div>

                <div class="grid grid-cols-1 gap-2 pt-2">
                    <button type="button" onclick="submitForm('terima')" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-xl text-sm transition">
                        Setujui & Tandai Lunas
                    </button>
                    <button type="button" onclick="submitForm('tolak')" class="w-full bg-white hover:bg-red-50 text-red-600 border border-red-200 font-semibold py-3 px-4 rounded-xl text-sm transition">
                        Tolak Pemesanan
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status Pemesanan</p>
                <p class="text-sm font-bold text-slate-800 mt-1"><?php echo e(ucfirst($data->status_pemesanan)); ?></p>
                <?php if(!empty($data->catatan_admin)): ?>
                    <p class="text-xs text-slate-500 mt-2">Catatan admin: <?php echo e($data->catatan_admin); ?></p>
                <?php endif; ?>
                <p class="text-[11px] text-slate-400 mt-2">Pemesanan ini sudah diproses sehingga tombol validasi tidak ditampilkan.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="imageModal" class="fixed inset-0 bg-black/80 hidden z-50 flex items-center justify-center p-4 cursor-zoom-out" onclick="closeModal()">
    <img id="modalImg" class="max-h-[85vh] max-w-full rounded-xl shadow-2xl object-contain animate-fadeIn">
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function openModal(src) {
    document.getElementById('modalImg').src = src;
    document.getElementById('imageModal').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('imageModal').classList.add('hidden');
}
function submitForm(aksi) {
    const catatan = document.getElementById('catatan_admin').value;
    if (aksi === 'terima') {
        document.querySelector('.catatan-terima').value = catatan;
        document.getElementById('form-terima').submit();
    } else {
        document.querySelector('.catatan-tolak').value = catatan;
        document.getElementById('form-tolak').submit();
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/detail_pemesanan.blade.php ENDPATH**/ ?>