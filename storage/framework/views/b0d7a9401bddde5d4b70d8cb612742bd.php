<?php $__env->startSection('title', 'Pilihan Kamar - Kosan Patra'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
<style>
    .custom-scrollbar::-webkit-scrollbar { height: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full bg-[#f4f7fc] text-gray-800 antialiased min-h-screen pt-6 pb-12">
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Cari & Filter Kamar</h1>
                <p class="text-xs text-gray-400 mt-0.5">
                    Menampilkan daftar kamar.
                </p>
            </div>

            <div class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-gray-400 text-[20px]">search</span>
                <input type="text" id="searchRoom" placeholder="Cari kode kamar (contoh: A1-02)..."
                       class="w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-full text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary shadow-sm transition-all">
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-gray-200/60">

            <!-- Sisi Kiri: Dropdown Filter & Tombol Denah -->
            <div class="flex items-center gap-2.5 w-full sm:w-auto">
                <div class="relative w-full sm:w-64" id="dropdownWrapper">
                    <!-- Trigger Button -->
                    <button type="button" onclick="toggleDropdown()"
                            class="w-full pl-10 pr-10 py-2 bg-white border border-gray-300 rounded-full text-xs font-bold text-gray-700 shadow-sm hover:border-[#0062cc] focus:outline-none focus:border-[#0062cc] focus:ring-1 focus:ring-[#0062cc] transition-all text-left cursor-pointer flex items-center"
                            id="dropdownButton">
                        <span class="material-symbols-outlined absolute left-3.5 text-gray-400 text-[18px] pointer-events-none">apps</span>
                        <span id="dropdownLabel">Semua Gedung</span>
                        <span class="material-symbols-outlined absolute right-3 text-gray-400 text-[18px] pointer-events-none" id="dropdownChevron">expand_more</span>
                    </button>

                    <!-- Dropdown List -->
                    <div id="dropdownMenu"
                         class="hidden absolute z-50 mt-2 w-full bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden">

                        <!-- Option: Semua -->
                        <button type="button"
                                onclick="selectBuilding('ALL', 'Tampilkan Semua Gedung (<?php echo e(count($rooms)); ?>)')"
                                class="dropdown-option w-full text-left px-4 py-2.5 text-xs font-bold text-gray-700 hover:bg-[#0062cc] hover:text-white transition-colors flex items-center gap-2"
                                data-value="ALL">
                            <span class="material-symbols-outlined text-[15px]">select_all</span>
                            Tampilkan Semua
                            <span class="ml-auto text-[10px] font-black text-gray-400"><?php echo e(count($rooms)); ?></span>
                        </button>

                        <div class="border-t border-gray-100 mx-3"></div>

                        <!-- Options: Per Gedung -->
                        <?php $__currentLoopData = $gedung_map; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gKode => $gInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $jumlah = $gedung_count[$gKode] ?? 0; ?>
                        <button type="button"
                                onclick="selectBuilding('<?php echo e($gKode); ?>', 'Kamar Blok <?php echo e($gKode); ?> (<?php echo e($jumlah); ?> Kamar)')"
                                class="dropdown-option w-full text-left px-4 py-2.5 text-xs font-semibold text-gray-600 hover:bg-[#0062cc] hover:text-white transition-colors flex items-center gap-2"
                                data-value="<?php echo e($gKode); ?>">
                            <span class="w-5 h-5 rounded-md bg-gray-100 flex items-center justify-center text-[10px] font-black text-gray-500 shrink-0"><?php echo e($gKode); ?></span>
                            Kamar Blok <?php echo e($gKode); ?>

                            <span class="ml-auto text-[10px] font-black text-gray-400"><?php echo e($jumlah); ?> kamar</span>
                        </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <div class="h-1.5"></div>
                    </div>
                </div>

                <button onclick="toggleMapSection()"
                        class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-md shadow-amber-500/10 transition-all shrink-0">
                    <span class="material-symbols-outlined text-[18px]">grid_view</span>
                    Denah Kamar
                </button>
            </div>
        </div>

        <div class="flex flex-wrap gap-4 mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100 text-xs font-semibold text-gray-600">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full border border-gray-300 bg-white"></span> Kosong (Tersedia)</div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Terisi</div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> Maintenance</div>
        </div>

        <!-- Denah Visual -->
        <section id="mapSection" class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm mb-8 hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
               <?php $__currentLoopData = $gedung_map; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gKode => $gInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                    $jk = strtoupper($gInfo['jenis_kelamin'] ?? 'U');
                    $labelJK = ($jk == 'L') ? 'Khusus Laki-laki' : (($jk == 'P') ? 'Khusus Perempuan' : 'Campuran');
                    $colorClass = ($jk == 'L') ? 'bg-blue-50 text-blue-700 border-blue-200' : (($jk == 'P') ? 'bg-pink-50 text-pink-700 border-pink-200' : 'bg-gray-100 text-gray-600 border-gray-300');
                    ?>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xs font-extrabold text-slate-700 bg-white border border-slate-300 px-2.5 py-1 rounded-lg shadow-sm">
                                <?php echo e($gInfo['nama']); ?>

                            </span>
                            <span class="text-[9px] font-bold px-2 py-1 rounded-md border <?php echo e($colorClass); ?>">
                                <?php echo e($labelJK); ?>

                            </span>
                        </div>
                        <div class="overflow-x-auto custom-scrollbar pb-1">
                            <div class="flex flex-col gap-2 min-w-[300px]">
                                <?php for($f = $gInfo['jumlah_lantai']; $f >= 1; $f--): ?>
                                    <div class="flex items-center gap-2">
                                        <div class="w-10 text-[11px] font-extrabold text-gray-400 text-right pr-1">Lt <?php echo e($f); ?></div>
                                        <div class="flex flex-wrap gap-1.5">
                                            <?php
                                            $kamar_lantai = array_filter($rooms, fn($r) => $r['gedung'] === $gKode && (int)$r['lantai'] === $f);
                                            ?>
                                            <?php $__currentLoopData = $kamar_lantai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                $status = strtolower(trim($kr['status']));
                                                if ($status === 'tersedia') {
                                                    $bg = '#ffffff'; $border = '#d1d5db'; $text = '#111827';
                                                } elseif ($status === 'maintenance' || $status === 'perbaikan') {
                                                    $bg = '#ef4444'; $border = '#b91c1c'; $text = '#ffffff';
                                                } elseif ($status === 'dipesan') {
                                                    $bg = '#fbbf24'; $border = '#d97706'; $text = '#ffffff';
                                                } else {
                                                    $bg = '#3b82f6'; $border = '#1d4ed8'; $text = '#ffffff';
                                                }

                                                $isDisabled = ($status === 'maintenance' || $status === 'perbaikan') ? 'disabled' : '';
                                                $cursor = ($status === 'maintenance' || $status === 'perbaikan') ? 'cursor-not-allowed' : 'cursor-pointer';
                                                $opacity = ($status === 'maintenance' || $status === 'perbaikan') ? 'opacity-50' : 'hover:opacity-80';
                                                ?>
                                                <button <?php echo e($isDisabled); ?> 
                                                        onclick="selectRoomFromMap('<?php echo e($kr['kode_kamar']); ?>')"
                                                        style="background-color: <?php echo e($bg); ?>; border: 1px solid <?php echo e($border); ?>; color: <?php echo e($text); ?>;"
                                                        class="w-8 h-7 rounded-md font-black text-[10px] shadow-sm transition-all <?php echo e($cursor); ?> <?php echo e($opacity); ?>"
                                                        title="Status: <?php echo e(ucfirst($status)); ?>">
                                                    <?php echo e((int)$kr['nomor']); ?> 
                                                </button>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <!-- Grid Kartu Kamar -->
        <div id="roomGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if(empty($rooms)): ?>
                <div class="col-span-full text-center py-16 bg-white border border-gray-200 rounded-2xl">
                    <span class="material-symbols-outlined text-gray-300 text-[48px] mb-2">inventory_2</span>
                    <p class="text-gray-500 font-medium">Tidak ada data kamar di database.</p>
                </div>
            <?php endif; ?>

            <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="room-item bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group"
                     data-code="<?php echo e($room['kode_kamar']); ?>"
                     data-building="<?php echo e($room['gedung']); ?>">

                    <!-- Foto Kamar -->
                    <div class="relative h-48 bg-gray-100 overflow-hidden">
                        <img src="<?php echo e($room['foto_utama']); ?>"
                             onerror="this.src='https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=600&q=80'"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             alt="Kamar <?php echo e($room['kode_kamar']); ?>">

                        <div class="absolute top-3 left-3 bg-gray-900/80 backdrop-blur-sm text-white px-2.5 py-1 rounded-lg text-xs font-bold">
                            <?php echo e($room['kode_kamar']); ?>

                        </div>
                        <div class="absolute bottom-3 left-3 bg-[#0062cc] text-white px-2.5 py-1 rounded-lg text-xs font-bold">
                            <?php echo e($room['harga_sewa']); ?><span class="text-[10px] font-normal">/bln</span>
                        </div>
                    </div>

                    <!-- Konten Kartu -->
                    <div class="p-4 flex flex-col flex-grow justify-between gap-3">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] uppercase font-extrabold text-gray-400">
                                    <?php echo e($room['gedung_nama']); ?> &bull; Lt. <?php echo e($room['lantai']); ?>

                                </span>

                                <?php
                                $status = strtolower($room['status']);
                                $gender = strtoupper($room['gender'] ?? 'L');

                                if ($status === 'tersedia') {
                                    $badgeClass = 'text-green-700 bg-green-50 border-green-200';
                                    $badgeLabel = '● Tersedia';
                                } elseif ($status === 'maintenance') {
                                    $badgeClass = 'text-red-700 bg-red-50 border-red-200';
                                    $badgeLabel = '● Perbaikan';
                                } elseif ($status === 'dipesan') {
                                    $badgeClass = 'text-amber-700 bg-amber-50 border-amber-200';
                                    $badgeLabel = '● Dipesan';
                                } else {
                                    $badgeClass = ($gender === 'P') 
                                        ? 'text-pink-700 bg-pink-50 border-pink-200' 
                                        : 'text-blue-700 bg-blue-50 border-blue-200';
                                    $badgeLabel = '● Terisi';
                                }
                                ?>
                                <span class="text-[10px] font-bold <?php echo e($badgeClass); ?> px-2 py-0.5 rounded-full border">
                                    <?php echo e($badgeLabel); ?>

                                </span>
                            </div>

                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Fasilitas:</p>
                            <div class="flex flex-wrap gap-1 mb-2">
                                <?php $__currentLoopData = $room['fasilitas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fsl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="text-[9px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded"><?php echo e($fsl); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <span class="text-[9px] bg-blue-50 text-blue-500 border border-blue-200 border-dashed px-2 py-0.5 rounded">
                                    WiFi (Opsional)
                                </span>
                            </div>

                            <?php if(!empty($room['catatan'])): ?>
                                <p class="text-[11px] text-amber-600 italic line-clamp-2 flex items-start gap-1">
                                    <span class="material-symbols-outlined text-[13px] mt-0.5">info</span>
                                    <?php echo e($room['catatan']); ?>

                                </p>
                            <?php else: ?>
                                <p class="text-[11px] text-gray-400 italic line-clamp-2">
                                    "Fasilitas lengkap, siap huni, dan area bersih."
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center justify-between pt-2 border-t border-gray-100 mt-auto">
                            <a href="<?php echo e(url('detail-kamar/'.$room['id_kamar'])); ?>"
                               class="text-xs font-bold text-[#0062cc] hover:underline">
                                Lihat Detail
                            </a>

                            <?php if($room['status'] === 'tersedia'): ?>
                                <a href="<?php echo e(Auth::check() ? url('pesan-kamar/'.$room['id_kamar']) : url('login?redirect_to=pilihan_kamar')); ?>"
                                   class="bg-gray-900 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg hover:bg-[#0062cc] transition-colors">
                                    Pilih Kamar
                                </a>
                            <?php elseif($room['status'] === 'dipesan'): ?>
                                <span class="text-[11px] font-bold text-amber-600 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-200">
                                    Sedang Dipesan
                                </span>
                            <?php else: ?>
                                <span class="text-[11px] font-bold text-gray-400 bg-gray-100 px-3 py-1.5 rounded-lg cursor-not-allowed">
                                    Tidak Tersedia
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div id="emptyState" class="hidden text-center py-16 bg-white border border-gray-200 rounded-2xl shadow-sm mt-4">
            <span class="material-symbols-outlined text-gray-300 text-[48px] mb-2">search_off</span>
            <p class="text-gray-500 font-medium text-sm">Kamar tidak ditemukan.</p>
            <p class="text-gray-400 text-xs mt-1">Coba ubah kata kunci atau pilih gedung lain.</p>
        </div>

    </main>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const mapSection  = document.getElementById('mapSection');
    const searchInput = document.getElementById('searchRoom');
    const roomItems   = document.querySelectorAll('.room-item');
    const emptyState  = document.getElementById('emptyState');

    let activeBuilding = 'ALL';
    let searchQuery    = '';

    function toggleMapSection() {
        if (mapSection.classList.contains('hidden')) {
            mapSection.classList.remove('hidden');
            mapSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            mapSection.classList.add('hidden');
        }
    }

    function selectRoomFromMap(roomCode) {
        searchInput.value = roomCode;
        searchQuery = roomCode;
        selectBuilding('ALL', 'Tampilkan Semua Gedung');
        applyFilterAndSearch();

        const matchedCard = Array.from(roomItems).find(
            item => item.getAttribute('data-code') === roomCode
        );
        if (matchedCard) {
            setTimeout(() => {
                matchedCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                matchedCard.classList.add('ring-2', 'ring-[#0062cc]', 'ring-offset-2');
                setTimeout(() => matchedCard.classList.remove('ring-2', 'ring-[#0062cc]', 'ring-offset-2'), 2000);
            }, 300);
        }
    }

    function filterBuilding(buildingId, apply = true) {
        activeBuilding = buildingId;
        if (apply) applyFilterAndSearch();
    }

    function applyFilterAndSearch() {
        let visibleCount = 0;
        const query = searchQuery.toLowerCase().trim();

        roomItems.forEach(item => {
            const itemCode     = item.getAttribute('data-code').toLowerCase();
            const itemBuilding = item.getAttribute('data-building');

            const matchesFilter = (activeBuilding === 'ALL' || itemBuilding === activeBuilding);
            const matchesSearch = itemCode.includes(query);

            if (matchesFilter && matchesSearch) {
                item.classList.remove('hidden');
                item.classList.add('flex');
                visibleCount++;
            } else {
                item.classList.remove('flex');
                item.classList.add('hidden');
            }
        });

        emptyState.classList.toggle('hidden', visibleCount > 0);
    }

    searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        applyFilterAndSearch();
    });

    const dropdownMenu    = document.getElementById('dropdownMenu');
    const dropdownLabel   = document.getElementById('dropdownLabel');
    const dropdownChevron = document.getElementById('dropdownChevron');

    function toggleDropdown() {
        const isHidden = dropdownMenu.classList.contains('hidden');
        dropdownMenu.classList.toggle('hidden', !isHidden);
        dropdownChevron.textContent = isHidden ? 'expand_less' : 'expand_more';
    }

    function selectBuilding(buildingId, label) {
        dropdownLabel.textContent = label;

        document.querySelectorAll('.dropdown-option').forEach(btn => {
            const isActive = btn.getAttribute('data-value') === buildingId;
            btn.classList.toggle('bg-[#0062cc]', isActive);
            btn.classList.toggle('text-white',    isActive);
            btn.classList.toggle('text-gray-600', !isActive);
            btn.classList.toggle('text-gray-700', !isActive && buildingId === 'ALL');
        });

        dropdownMenu.classList.add('hidden');
        dropdownChevron.textContent = 'expand_more';
        filterBuilding(buildingId);
    }

    document.addEventListener('click', (e) => {
        const wrapper = document.getElementById('dropdownWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            dropdownMenu.classList.add('hidden');
            dropdownChevron.textContent = 'expand_more';
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Adhi\Documents\backup web\laravel_kos_patra\resources\views/user/pilihan_kamar.blade.php ENDPATH**/ ?>