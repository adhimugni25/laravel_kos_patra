<?php $__env->startSection('title', $tipe_kamar . ' - Kosan Patra'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-8">

    <!-- ── BREADCRUMB & JUDUL ──────────────────────────── -->
    <section class="mb-8">
        <div class="flex items-center gap-2 text-gray-500 text-sm mb-4 font-medium flex-wrap">
            <a href="<?php echo e(url('/')); ?>" class="hover:text-blue-600 transition-colors">Beranda</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <a href="<?php echo e(url('pilihan-kamar')); ?>" class="hover:text-blue-600 transition-colors">Pilihan Kamar</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-blue-600 font-semibold"><?php echo e($tipe_kamar); ?></span>
        </div>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-2 tracking-tight">
                    <?php echo e($tipe_kamar); ?>

                </h1>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                        Verified Unit
                    </span>
                    <div class="flex items-center gap-1 text-gray-600 text-sm font-medium">
                        <span class="material-symbols-outlined text-[18px] text-gray-400">location_on</span>
                        <?php echo e($lokasi); ?>

                    </div>
                </div>
            </div>

            <div class="flex gap-2">
                <!-- Tombol Bagikan -->
                <button id="btnBagikan"
                        onclick="shareKamar('<?php echo e(addslashes($tipe_kamar . ' — Kos ' . $lokasi)); ?>', '<?php echo e(url()->current()); ?>')"
                        class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all shadow-sm active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">share</span>
                    <span id="labelBagikan">Bagikan</span>
                </button>

                <!-- Tombol Simpan -->
                <button id="btnSimpan"
                        onclick="toggleSimpan(<?php echo e((int)$id_kamar); ?>, '<?php echo e(addslashes($tipe_kamar)); ?>')"
                        class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-red-50 hover:border-red-300 hover:text-red-500 transition-all shadow-sm active:scale-95">
                    <span class="material-symbols-outlined text-[18px]" id="ikonSimpan">favorite_border</span>
                    <span id="labelSimpan">Simpan</span>
                </button>
            </div>
        </div>
    </section>

    <!-- ── GALERI FOTO (3 panel) ───────────────────────── -->
    <section class="grid grid-cols-1 md:grid-cols-4 grid-rows-2 gap-3 h-[400px] md:h-[500px] mb-10 rounded-2xl overflow-hidden shadow-sm">

        <!-- Foto utama: kolom kiri, span 2 baris -->
        <div class="md:col-span-2 md:row-span-2 relative group overflow-hidden bg-gray-100">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                 src="<?php echo e($foto_aktif['utama']); ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80'"
                 alt="Foto Utama Gedung <?php echo e($gedung); ?>">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-6">
                <p class="text-white font-semibold">Gedung <?php echo e($gedung); ?></p>
            </div>
        </div>

        <!-- Interior 1: kolom kanan atas, span 2 kolom -->
        <div class="md:col-span-2 relative group overflow-hidden bg-gray-100">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                 src="<?php echo e($foto_aktif['interior_1']); ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?auto=format&fit=crop&w=600&q=80'"
                 alt="Interior Kamar 1">
        </div>

        <!-- Interior 2: kolom kanan bawah, span 2 kolom -->
        <div class="md:col-span-2 relative group overflow-hidden bg-gray-100">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                 src="<?php echo e($foto_aktif['interior_2']); ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80'"
                 alt="Interior Kamar 2">
        </div>

    </section>

    <!-- ── KONTEN UTAMA ────────────────────────────────── -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">

        <!-- KIRI: Info Detail -->
        <div class="lg:col-span-2 space-y-8">

            <!-- Statistik Singkat -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-gray-50 border border-gray-100 p-4 rounded-2xl text-center">
                    <span class="material-symbols-outlined text-blue-600 mb-2 text-[28px]">aspect_ratio</span>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Luas Kamar</p>
                    <p class="font-bold text-gray-900">4 × 4 m</p>
                </div>
                <div class="bg-gray-50 border border-gray-100 p-4 rounded-2xl text-center">
                    <span class="material-symbols-outlined text-blue-600 mb-2 text-[28px]">apartment</span>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Blok Gedung</p>
                    <p class="font-bold text-gray-900">Gedung <?php echo e($gedung); ?></p>
                </div>
                <div class="bg-gray-50 border border-gray-100 p-4 rounded-2xl text-center">
                    <span class="material-symbols-outlined text-blue-600 mb-2 text-[28px]">electric_bolt</span>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Listrik</p>
                    <p class="font-bold text-gray-900">Token Mandiri</p>
                </div>
                <div class="bg-gray-50 border border-gray-100 p-4 rounded-2xl text-center">
                    <span class="material-symbols-outlined text-blue-600 mb-2 text-[28px]">hotel</span>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                    <p class="font-bold <?php echo e($statusLabel['class']); ?>"><?php echo e($statusLabel['text']); ?></p>
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <h3 class="font-extrabold text-xl text-gray-900 mb-4">Deskripsi Lengkap</h3>
                <div class="text-gray-600 space-y-3 leading-relaxed text-sm">
                    <p>Kamar ini berada di Gedung <?php echo e($gedung); ?> dengan akses mudah ke fasilitas umum. Sangat cocok untuk mahasiswa atau pekerja profesional yang mencari ketenangan dan kenyamanan.</p>
                    <p>Fasilitas bangunan mencakup akses 24 jam dengan sistem keamanan CCTV dan penjaga kos. Area parkir luas tersedia untuk motor dan mobil.</p>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Fasilitas (dinamis dari DB) -->
            <div>
                <h3 class="font-extrabold text-xl text-gray-900 mb-1">Fasilitas Kamar</h3>
                <p class="text-xs text-gray-400 mb-5">
                    Tersedia di semua unit kamar. WiFi tersedia sebagai layanan tambahan opsional.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <!-- Fasilitas tetap (dari DB, non-WiFi) -->
                    <?php $__currentLoopData = $fasilitas_tetap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-4 p-4 border border-gray-200 rounded-2xl hover:border-blue-200 hover:bg-blue-50/30 transition-all">
                        <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]"><?php echo e($f['icon']); ?></span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm"><?php echo e($f['nama']); ?></h4>
                            <p class="text-xs text-gray-500"><?php echo e($f['desc']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <!-- WiFi: opsional, harga dari DB -->
                    <div class="flex items-center gap-4 p-4 border border-dashed border-blue-300 rounded-2xl bg-blue-50/40">
                        <div class="w-11 h-11 bg-blue-100 text-blue-500 rounded-xl flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">wifi</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                                Wi-Fi
                                <span class="text-[10px] bg-blue-600 text-white px-2 py-0.5 rounded-full font-bold">Opsional</span>
                            </h4>
                            <p class="text-xs text-gray-500">
                                +<?php echo e($harga_wifi_format); ?>/bln &middot; Dapat dipilih saat pemesanan
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- KANAN: Kartu Harga & Aksi -->
        <aside class="lg:sticky lg:top-24">
            <div class="bg-white border border-gray-200 rounded-3xl p-6 shadow-xl shadow-gray-200/50">

                <!-- Harga -->
                <div class="mb-5">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Harga Sewa</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-blue-600">
                            Rp <?php echo e(number_format($harga_asli, 0, ',', '.')); ?>

                        </span>
                        <span class="text-gray-500 text-sm font-medium">/ bulan</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">
                        Belum termasuk WiFi opsional (+<?php echo e($harga_wifi_format); ?>)
                    </p>
                </div>

                <hr class="border-gray-100 mb-5">

                <!-- Info ringkas -->
                <div class="space-y-3 mb-5">
                    <div class="flex items-start gap-3 text-sm text-gray-600">
                        <span class="material-symbols-outlined text-blue-400 text-[20px] shrink-0">calendar_today</span>
                        <span>Tanggal masuk dipilih saat proses pemesanan</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-gray-600">
                        <span class="material-symbols-outlined text-blue-400 text-[20px] shrink-0">wifi</span>
                        <span>Tambah WiFi (+<?php echo e($harga_wifi_format); ?>/bln) tersedia di halaman berikutnya</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-gray-600">
                        <span class="material-symbols-outlined text-blue-400 text-[20px] shrink-0">cancel</span>
                        <span>Pembatalan gratis hingga 24 jam setelah pemesanan</span>
                    </div>
                </div>

                <hr class="border-gray-100 mb-5">

                <!-- Tombol aksi sesuai status -->
                <?php if($status_kamar === 'tersedia'): ?>
                    <a href="<?php echo e(Auth::check() ? url('pesan-kamar/' . $id_kamar) : url('login?redirect_to=pesan_kamar&id=' . $id_kamar)); ?>"
                       class="w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold py-3.5 rounded-xl shadow-md transition-all text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">apartment</span>
                        Pesan Kamar Sekarang
                    </a>

                <?php elseif($status_kamar === 'dipesan'): ?>
                    <div class="w-full bg-amber-50 border border-amber-200 text-amber-700 font-bold py-3.5 rounded-xl text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
                        Sedang Dalam Pemesanan
                    </div>

                <?php else: ?>
                    <div class="w-full bg-gray-100 text-gray-400 font-bold py-3.5 rounded-xl text-sm flex items-center justify-center gap-2 cursor-not-allowed">
                        <span class="material-symbols-outlined text-[20px]">block</span>
                        Kamar Tidak Tersedia
                    </div>
                <?php endif; ?>

                <!-- WhatsApp -->
                <a href="https://wa.me/6282117125815?text=Halo%2C+saya+tertarik+dengan+<?php echo e(urlencode($tipe_kamar)); ?>+di+<?php echo e(urlencode($lokasi)); ?>"
                   target="_blank"
                   class="w-full mt-3 bg-white text-green-600 border-2 border-green-100 hover:bg-green-50 hover:border-green-300 active:scale-95 font-bold py-3 rounded-xl transition-all text-sm flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    Hubungi via WhatsApp
                </a>

            </div>
        </aside>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ── BAGIKAN (Web Share API + fallback clipboard) ───────
async function shareKamar(title, url) {
    const btn   = document.getElementById('btnBagikan');
    const label = document.getElementById('labelBagikan');

    if (navigator.share) {
        try {
            await navigator.share({ title, url });
        } catch (e) { /* user membatalkan */ }
    } else {
        try {
            await navigator.clipboard.writeText(url);
            label.textContent = 'Link Disalin!';
            btn.classList.add('bg-blue-50', 'border-blue-300', 'text-blue-600');
            btn.classList.remove('text-gray-700');
            setTimeout(() => {
                label.textContent = 'Bagikan';
                btn.classList.remove('bg-blue-50', 'border-blue-300', 'text-blue-600');
                btn.classList.add('text-gray-700');
            }, 2500);
        } catch (e) {
            alert('Salin link ini:\n' + url);
        }
    }
}

// ── SIMPAN / HAPUS (localStorage) ─────────────────────
function toggleSimpan(idKamar, namaKamar) {
    const key  = 'kamar_tersimpan';
    let saved  = JSON.parse(localStorage.getItem(key) || '[]');
    const idx  = saved.findIndex(k => k.id == idKamar);

    if (idx === -1) {
        saved.push({ id: idKamar, nama: namaKamar, waktu: Date.now() });
        setSimpanUI(true);
    } else {
        saved.splice(idx, 1);
        setSimpanUI(false);
    }
    localStorage.setItem(key, JSON.stringify(saved));
}

function setSimpanUI(isSaved) {
    const btn   = document.getElementById('btnSimpan');
    const ikon  = document.getElementById('ikonSimpan');
    const label = document.getElementById('labelSimpan');

    if (isSaved) {
        ikon.textContent  = 'favorite';
        label.textContent = 'Tersimpan';
        btn.classList.add('bg-red-50', 'border-red-300', 'text-red-500');
        btn.classList.remove('text-gray-700');
    } else {
        ikon.textContent  = 'favorite_border';
        label.textContent = 'Simpan';
        btn.classList.remove('bg-red-50', 'border-red-300', 'text-red-500');
        btn.classList.add('text-gray-700');
    }
}

// Cek status simpan saat halaman pertama dimuat
(function () {
    const saved = JSON.parse(localStorage.getItem('kamar_tersimpan') || '[]');
    if (saved.some(k => k.id == <?php echo e((int)($id_kamar ?: 0)); ?>)) {
        setSimpanUI(true);
    }
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/user/detail_kamar.blade.php ENDPATH**/ ?>