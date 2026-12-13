<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi <?php echo e($pembayaran->no_kuitansi ?: '#'.$pembayaran->id_pembayaran); ?> — Kos Patra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #eef2f7; }
        @media print {
            body { background-color: #ffffff; }
            .no-print { display: none !important; }
            .receipt-card { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
            @page { margin: 12mm; }
        }
    </style>
</head>
<body class="py-8 px-4 md:py-12">
<?php
    $bulanIndo = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    $noKuitansi = $pembayaran->no_kuitansi ?: ('KP-' . date('Ymd', strtotime($pembayaran->tanggal_bayar ?? 'now')) . '-' . $pembayaran->id_pembayaran);
    $tglBayar = $pembayaran->tanggal_bayar ? date('d', strtotime($pembayaran->tanggal_bayar)) . ' ' . ($bulanIndo[(int) date('n', strtotime($pembayaran->tanggal_bayar))] ?? '') . ' ' . date('Y', strtotime($pembayaran->tanggal_bayar)) : '-';
    $lunas = ($pembayaran->status ?? '') === 'lunas';
    $verifyUrl = $pembayaran->qr_token ? route('kuitansi.verify.view', $pembayaran->qr_token) : null;
    $qrString = $verifyUrl ?: ($noKuitansi . ' | Kos Patra');
    $qrSrc = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=0&data=' . urlencode($qrString);
    // Gunakan tautan PDF publik berbasis token QR agar tetap dapat diunduh oleh pemilik,
    // admin, maupun siapa pun yang membuka kuitansi dari hasil pindai QR.
    $pdfUrl = $pembayaran->qr_token
        ? route('kuitansi.verify', $pembayaran->qr_token)
        : route('tagihan.kuitansi.pdf', $pembayaran->id_pembayaran);
    $backUrl = auth()->check() && auth()->user()->role !== 'admin' ? url('tagihan') : url('/');
?>

    <!-- Action Buttons (No Print) -->
    <div class="max-w-3xl mx-auto mb-5 flex flex-wrap justify-between items-center gap-3 no-print">
        <a href="<?php echo e($backUrl); ?>" class="text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl font-bold text-sm shadow-sm hover:bg-slate-50 transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">print</span> Cetak
            </button>
            <a href="<?php echo e(route('tagihan.kuitansi.pdf', $pembayaran->id_pembayaran)); ?>"
               class="bg-blue-600 text-white px-4 py-2 rounded-xl font-bold text-sm shadow-sm hover:bg-blue-700 transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">download</span> Unduh PDF
            </a>
        </div>
    </div>

    <!-- Receipt Card -->
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden receipt-card">

        <!-- Top accent -->
        <div class="h-2 w-full bg-gradient-to-r from-blue-600 via-blue-500 to-emerald-500"></div>

        <div class="p-7 md:p-10">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start gap-5 pb-7 border-b border-slate-100">
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[26px]">apartment</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight leading-none">KOS PATRA</h1>
                        <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">Jln. Cut Nyak Dien, Cijoho, Kuningan, Jawa Barat</p>
                        <p class="text-[11px] text-slate-500">WhatsApp: 0821-1712-5815</p>
                    </div>
                </div>
                <div class="sm:text-right w-full sm:w-auto">
                    <span class="inline-flex items-center gap-1 text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full <?php echo e($lunas ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200'); ?>">
                        <span class="material-symbols-outlined text-[14px]"><?php echo e($lunas ? 'verified' : 'schedule'); ?></span>
                        <?php echo e($lunas ? 'Lunas' : 'Belum Lunas'); ?>

                    </span>
                    <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mt-2">No. Kuitansi</p>
                    <p class="text-sm font-extrabold text-slate-800"><?php echo e($noKuitansi); ?></p>
                </div>
            </div>

            <!-- Meta & QR -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 py-7">
                <div class="sm:col-span-2 grid grid-cols-2 gap-5 text-sm">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Diterima Dari</p>
                        <p class="font-bold text-slate-900"><?php echo e($pembayaran->nama_lengkap ?: '-'); ?></p>
                        <?php if(!empty($pembayaran->nik)): ?>
                            <p class="text-xs text-slate-500 mt-0.5">NIK: <?php echo e($pembayaran->nik); ?></p>
                        <?php endif; ?>
                        <?php if(!empty($pembayaran->no_hp)): ?>
                            <p class="text-xs text-slate-500">HP: <?php echo e($pembayaran->no_hp); ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kamar</p>
                        <p class="font-bold text-slate-900"><?php echo e($pembayaran->kode_kamar ?: '-'); ?></p>
                        <p class="text-xs text-slate-500 mt-0.5">Periode <?php echo e($bulanIndo[(int) $pembayaran->periode_bulan] ?? '-'); ?> <?php echo e($pembayaran->periode_tahun); ?></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tanggal Bayar</p>
                        <p class="font-semibold text-slate-800"><?php echo e($tglBayar); ?></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Metode Pembayaran</p>
                        <p class="font-semibold text-slate-800 capitalize"><?php echo e(str_replace('_', ' ', $pembayaran->metode_bayar ?: 'Transfer')); ?></p>
                    </div>
                </div>

                <!-- QR -->
                <div class="flex sm:justify-end">
                    <div class="text-center">
                        <div class="p-2 bg-white border border-slate-200 rounded-2xl shadow-sm inline-block">
                            <img src="<?php echo e($qrSrc); ?>" alt="QR verifikasi" class="w-28 h-28" loading="lazy">
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2 max-w-[7rem] mx-auto leading-snug">Pindai untuk memverifikasi keaslian kuitansi ini.</p>
                    </div>
                </div>
            </div>

            <!-- Rincian -->
            <div class="rounded-2xl border border-slate-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="px-4 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-4 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 py-3.5 font-semibold text-slate-700">Biaya Sewa Kamar <?php echo e($pembayaran->kode_kamar ? '(' . $pembayaran->kode_kamar . ')' : ''); ?></td>
                            <td class="px-4 py-3.5 text-right font-bold text-slate-900">Rp <?php echo e(number_format($pembayaran->tagihan_sewa, 0, ',', '.')); ?></td>
                        </tr>
                        <?php if(($pembayaran->tagihan_wifi ?? 0) > 0): ?>
                        <tr>
                            <td class="px-4 py-3.5 font-semibold text-slate-700">Langganan WiFi</td>
                            <td class="px-4 py-3.5 text-right font-bold text-slate-900">Rp <?php echo e(number_format($pembayaran->tagihan_wifi, 0, ',', '.')); ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-blue-50/60">
                            <td class="px-4 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Total Dibayar</td>
                            <td class="px-4 py-4 text-right text-xl font-black text-blue-700">Rp <?php echo e(number_format($pembayaran->total_tagihan, 0, ',', '.')); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Footer -->
            <div class="mt-8 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 pt-6 border-t border-slate-100">
                <div>
                    <p class="text-xs font-medium text-slate-500 italic">"Terima kasih telah mempercayakan kenyamanan hunian Anda kepada Kos Patra."</p>
                    <p class="text-[10px] text-slate-400 mt-1.5">Kuitansi ini diterbitkan secara otomatis dan sah sebagai bukti pembayaran yang valid.</p>
                </div>
                <div class="text-center sm:text-right shrink-0">
                    <p class="text-[11px] text-slate-400">Diterbitkan oleh</p>
                    <p class="text-sm font-bold text-slate-800">Admin Kos Patra</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/user/kuitansi.blade.php ENDPATH**/ ?>