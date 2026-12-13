<?php $__env->startSection('content'); ?>
<?php
date_default_timezone_set('Asia/Jakarta');
$hari_ini = date('l, d F Y');
$jam = date('H');
$sapaan = ($jam >= 5 && $jam < 12) ? 'Selamat Pagi' : (($jam >= 12 && $jam < 15) ? 'Selamat Siang' : (($jam >= 15 && $jam < 18) ? 'Selamat Sore' : 'Selamat Malam'));
?>

<div class="max-w-7xl mx-auto font-sans">
        
        <!-- Header Section -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold tracking-wide mb-3 shadow-sm">
                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                    <?php echo e($hari_ini); ?>

                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                    <?php echo e($sapaan); ?>, <?php echo e(Auth::user()->nama_lengkap); ?>

                </h1>
                <p class="text-sm text-slate-500 mt-1.5 font-medium">Pantau aktivitas hunian kos dan kelola permintaan masuk hari ini.</p>
            </div>
            
            <a href="<?php echo e(url('admin/kamar')); ?>" class="hidden md:flex items-center gap-2 bg-white border border-slate-200 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-indigo-600 transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">meeting_room</span>
                Kelola Kamar
            </a>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Kamar -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md hover:border-indigo-200 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl">key</span>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100 uppercase tracking-wider">Tersedia</span>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Kamar Kosong</p>
                <div class="flex items-baseline gap-2">
                    <p class="text-4xl font-black text-slate-800"><?php echo e($kamar_tersedia); ?></p>
                    <p class="text-sm font-bold text-slate-400">Unit</p>
                </div>
            </div>

            <!-- Penghuni -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md hover:border-blue-200 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl">group</span>
                    </div>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Penghuni Aktif</p>
                <div class="flex items-baseline gap-2">
                    <p class="text-4xl font-black text-slate-800"><?php echo e($total_penghuni); ?></p>
                    <p class="text-sm font-bold text-slate-400">Orang</p>
                </div>
            </div>

            <!-- Pendapatan -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md hover:border-emerald-200 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
                    </div>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pendapatan</p>
                <div class="flex items-baseline gap-2">
                    <p class="text-3xl font-black text-slate-800 tracking-tight">Rp <?php echo e(number_format($pendapatan, 0, ',', '.')); ?></p>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-10">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Grafik Pendapatan</h2>
                    <p class="text-xs text-slate-500 font-medium">Rekapitulasi pemasukan bulanan untuk tahun <?php echo e($tahun_berjalan); ?></p>
                </div>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>

        <!-- Task & Request Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Box 1: Pesanan Kamar -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-[500px]">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
                            <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800 leading-tight">Pesanan Masuk</h3>
                            <p class="text-xs text-slate-500 font-medium">Menunggu validasi pembayaran</p>
                        </div>
                    </div>
                    <?php if($pesanan->count() > 0): ?>
                        <span class="bg-rose-50 text-rose-600 text-[11px] font-extrabold px-3 py-1 rounded-full border border-rose-100 animate-pulse">
                            <?php echo e($pesanan->count()); ?> BARU
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="p-6 overflow-y-auto flex-1 custom-scrollbar">
                    <div class="flex flex-col gap-3">
                        <?php if($pesanan->count() > 0): ?>
                            <?php $__currentLoopData = $pesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $inisial = strtoupper(substr($row->nama_lengkap, 0, 1)); ?>
                                <div class="group p-4 bg-slate-50 border border-slate-100 rounded-xl hover:bg-white hover:border-blue-200 hover:shadow-md transition-all">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm shrink-0">
                                                <?php echo e($inisial); ?>

                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm"><?php echo e($row->nama_lengkap); ?></p>
                                                <div class="flex items-center gap-1.5 mt-1">
                                                    <span class="bg-slate-200 text-slate-600 px-2 py-0.5 rounded text-[10px] font-bold tracking-wider">KAMAR <?php echo e($row->kode_kamar); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="<?php echo e(url('admin/pemesanan')); ?>" class="inline-flex items-center gap-1 bg-white border border-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-colors shadow-sm">
                                            Proses
                                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="flex flex-col items-center justify-center h-full text-center py-10 opacity-60">
                                <span class="material-symbols-outlined text-slate-400 text-5xl mb-3">inbox</span>
                                <p class="text-slate-500 font-semibold text-sm">Tidak ada pesanan masuk</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Box 2: Jadwal Survei Menunggu -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-[500px]">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                            <span class="material-symbols-outlined text-[20px]">calendar_add_on</span>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800 leading-tight">Permintaan Survei</h3>
                            <p class="text-xs text-slate-500 font-medium">Jadwal kunjungan calon penghuni</p>
                        </div>
                    </div>
                    <?php if($survei->count() > 0): ?>
                        <span class="bg-amber-50 text-amber-600 text-[11px] font-extrabold px-3 py-1 rounded-full border border-amber-100">
                            <?php echo e($survei->count()); ?> PENDING
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="p-6 overflow-y-auto flex-1 custom-scrollbar">
                    <div class="flex flex-col gap-3">
                        <?php if($survei->count() > 0): ?>
                            <?php $__currentLoopData = $survei; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row_survei): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $inisial_survei = strtoupper(substr($row_survei->nama_pendaftar, 0, 1));
                                    $tgl_survei = date('d M Y', strtotime($row_survei->tanggal_survei));
                                    $jam_survei = date('H:i', strtotime($row_survei->jam_survei));

                                    $waSurvei = preg_replace('/\D+/', '', (string) $row_survei->no_whatsapp);
                                    if (str_starts_with($waSurvei, '0')) {
                                        $waSurvei = '62' . substr($waSurvei, 1);
                                    }

                                    $surveiData = [
                                        'id' => $row_survei->id_survei,
                                        'nama' => $row_survei->nama_pendaftar,
                                        'wa' => $waSurvei,
                                        'tanggal' => $tgl_survei,
                                        'jam' => $jam_survei,
                                        'catatan' => !empty($row_survei->catatan) ? $row_survei->catatan : 'Tidak ada catatan tambahan.',
                                        'dibuat' => date('d M Y, H:i', strtotime($row_survei->created_at))
                                    ];
                                    $surveiJson = json_encode($surveiData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                                ?>
                                <div class="group p-4 bg-slate-50 border border-slate-100 rounded-xl hover:bg-white hover:border-emerald-200 hover:shadow-md transition-all">
                                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                        
                                        <!-- Info User -->
                                        <div class="flex items-center gap-3 w-full">
                                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm shrink-0">
                                                <?php echo e($inisial_survei); ?>

                                            </div>
                                            <div class="flex-1">
                                                <p class="font-bold text-slate-800 text-sm truncate"><?php echo e($row_survei->nama_pendaftar); ?></p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500">
                                                        <span class="material-symbols-outlined text-[13px]">event</span>
                                                        <?php echo e($tgl_survei); ?> (<?php echo e($jam_survei); ?>)
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0 border-t sm:border-t-0 border-slate-200 pt-3 sm:pt-0">
                                            <button type="button" 
                                                    onclick="bukaModalSurvei(this)" 
                                                    data-survei='<?php echo e($surveiJson); ?>'
                                                    class="flex-1 sm:flex-none inline-flex justify-center items-center gap-1 bg-white border border-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-200 transition-colors shadow-sm">
                                                Detail
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="flex flex-col items-center justify-center h-full text-center py-10 opacity-60">
                                <span class="material-symbols-outlined text-slate-400 text-5xl mb-3">event_busy</span>
                                <p class="text-slate-500 font-semibold text-sm">Tidak ada jadwal survei</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

<!-- Modal Detail Survei -->
<div id="modalSurvei" class="fixed inset-0 z-[99] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-opacity duration-300">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="tutupModalSurvei()"></div>
    
    <!-- Modal Content -->
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md transform scale-95 transition-transform duration-300 overflow-hidden" id="modalSurveiContent">
        
        <!-- Modal Header -->
        <div class="bg-emerald-600 px-6 py-4 flex items-center justify-between">
            <h3 class="text-white font-bold text-lg flex items-center gap-2">
                <span class="material-symbols-outlined">assignment</span>
                Detail Permintaan Survei
            </h3>
            <button onclick="tutupModalSurvei()" class="text-emerald-100 hover:text-white bg-emerald-700/50 hover:bg-emerald-700 rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 space-y-5">
            <!-- Info Pengaju -->
            <div class="flex items-center gap-4 border-b border-slate-100 pb-4">
                <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl font-black uppercase" id="modalInisial">
                    A
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Nama Pendaftar</p>
                    <p class="text-lg font-bold text-slate-800" id="modalNama">Adhi Mugni</p>
                    <p class="text-xs text-slate-500 mt-0.5">Diajukan: <span id="modalDibuat" class="font-semibold">05 Jun 2026</span></p>
                </div>
            </div>

            <!-- Detail Jadwal -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <p class="text-[10px] text-slate-400 font-bold uppercase mb-1">Tanggal Rencana</p>
                    <p class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-emerald-500">calendar_month</span>
                        <span id="modalTanggal">-</span>
                    </p>
                </div>
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <p class="text-[10px] text-slate-400 font-bold uppercase mb-1">Jam Kunjungan</p>
                    <p class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-emerald-500">schedule</span>
                        <span id="modalJam">-</span> WIB
                    </p>
                </div>
            </div>

            <!-- Catatan Tambahan -->
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase mb-2">Catatan dari Pendaftar</p>
                <div class="bg-amber-50/50 border border-amber-100 p-4 rounded-xl text-sm text-slate-700 leading-relaxed font-medium" id="modalCatatan">
                    -
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-3">
            <a href="#" id="modalWaLink" target="_blank" class="flex-1 inline-flex justify-center items-center gap-2 bg-white border border-emerald-200 text-emerald-600 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-50 transition-colors shadow-sm">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                Hubungi WA
            </a>
            <form id="formSelesaiSurvei" action="<?php echo e(url('admin/survei')); ?>" method="POST" class="flex-1" onsubmit="return confirm('Tandai jadwal survei ini sebagai selesai?')">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full inline-flex justify-center items-center gap-1.5 bg-emerald-600 border border-emerald-600 text-white px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-700 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                    Tandai Selesai
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Scrollbar untuk Box List */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 20px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data untuk Chart dari Controller
    const chartData = <?php echo json_encode(array_values($chart_data), 15, 512) ?>;
    const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

    const ctx = document.getElementById('incomeChart').getContext('2d');
    const incomeChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: chartData,
                borderColor: '#10b981', // emerald-500
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#10b981',
                pointBorderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.raw;
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [4, 4], color: '#f1f5f9' },
                    ticks: {
                        callback: function(value) {
                            if(value >= 1000000) return 'Rp ' + (value / 1000000) + 'Jt';
                            if(value >= 1000) return 'Rp ' + (value / 1000) + 'Rb';
                            return 'Rp ' + value;
                        }
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Script Modal Survei
    const modal = document.getElementById('modalSurvei');
    const modalContent = document.getElementById('modalSurveiContent');

    function bukaModalSurvei(btn) {
        // Ambil data JSON dari attribute button
        const data = JSON.parse(btn.getAttribute('data-survei'));
        
        // Isi data ke dalam modal
        document.getElementById('modalInisial').innerText = data.nama.charAt(0).toUpperCase();
        document.getElementById('modalNama').innerText = data.nama;
        document.getElementById('modalDibuat').innerText = data.dibuat;
        document.getElementById('modalTanggal').innerText = data.tanggal;
        document.getElementById('modalJam').innerText = data.jam;
        document.getElementById('modalCatatan').innerText = data.catatan;
        
        // Setup Link Action
        document.getElementById('modalWaLink').href = "https://wa.me/" + data.wa;
        document.getElementById('formSelesaiSurvei').action = "<?php echo e(url('admin/survei')); ?>/" + data.id + "/selesai";

        // Tampilkan Modal dengan Animasi
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // Sedikit delay agar transisi CSS berjalan mulus
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
        }, 10);
    }

    function tutupModalSurvei() {
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300); // Sesuaikan dengan durasi transisi tailwind (duration-300)
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>