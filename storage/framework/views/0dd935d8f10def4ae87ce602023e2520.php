<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Pembayaran</title>
    <style>
        @page { margin: 10px; }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #1e293b;
        }
        .container {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
        }
        .accent { height: 6px; background: #1d4ed8; width: 100%; }
        .pad { padding: 16px 20px 12px 20px; }
        table { border-collapse: collapse; }
        .header td { vertical-align: top; }
        .logo-badge {
            display: inline-block;
            width: 34px; height: 34px;
            background: #1d4ed8; color: #ffffff;
            text-align: center; line-height: 34px;
            font-size: 18px; font-weight: bold; border-radius: 8px;
        }
        .title { font-size: 20px; font-weight: bold; color: #0f172a; letter-spacing: 1px; margin: 0; }
        .address { font-size: 9px; color: #64748b; margin: 2px 0 0 0; }
        .badge {
            display: inline-block; font-size: 9px; font-weight: bold;
            letter-spacing: 1px; text-transform: uppercase;
            padding: 4px 10px; border-radius: 10px;
        }
        .badge-lunas { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
        .badge-belum { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }
        .meta-label { font-size: 8px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 2px 0; font-weight: bold; }
        .meta-value { font-size: 11px; color: #0f172a; font-weight: bold; margin: 0; }
        .meta-sub { font-size: 9px; color: #64748b; margin: 1px 0 0 0; }
        .divider { border-top: 1px solid #e2e8f0; }
        .detail-table { width: 100%; }
        .detail-table th {
            background: #f1f5f9; color: #475569; font-size: 8px;
            text-transform: uppercase; letter-spacing: 0.5px;
            padding: 7px 10px; text-align: left;
        }
        .detail-table th.right, .detail-table td.right { text-align: right; }
        .detail-table td {
            padding: 8px 10px; font-size: 10px; color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }
        .detail-table td.strong { font-weight: bold; color: #0f172a; }
        .total-row td {
            background: #eff6ff; padding: 10px;
            font-size: 9px; text-transform: uppercase;
            color: #475569; font-weight: bold; border-bottom: none;
        }
        .total-amount { font-size: 15px; font-weight: bold; color: #1d4ed8; }
        .qr-box { border: 1px solid #e2e8f0; border-radius: 8px; padding: 4px; display: inline-block; }
        .note { font-size: 8px; color: #64748b; margin-top: 2px; }
        .signature { font-size: 9px; color: #475569; text-align: center; }
        .signature-space { height: 38px; }
        .signature-line {
            border-top: 1px solid #94a3b8; width: 140px;
            margin: 0 auto 3px auto; padding-top: 3px;
            font-size: 9px; font-weight: bold; color: #0f172a;
        }
        .terbilang { font-size: 9px; font-style: italic; color: #475569; background: #f8fafc; border: 1px dashed #cbd5e1; padding: 6px 10px; border-radius: 6px; }
        .footer-note { text-align: center; font-size: 7.5px; color: #94a3b8; margin-top: 8px; }
    </style>
</head>
<body>
    <?php
        if (!function_exists('penyebut')) {
            function penyebut($nilai) {
                $nilai = abs($nilai);
                $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
                $temp = "";
                if ($nilai < 12) {
                    $temp = " " . $huruf[$nilai];
                } elseif ($nilai < 20) {
                    $temp = penyebut($nilai - 10) . " belas";
                } elseif ($nilai < 100) {
                    $temp = penyebut($nilai / 10) . " puluh" . penyebut($nilai % 10);
                } elseif ($nilai < 200) {
                    $temp = " seratus" . penyebut($nilai - 100);
                } elseif ($nilai < 1000) {
                    $temp = penyebut($nilai / 100) . " ratus" . penyebut($nilai % 100);
                } elseif ($nilai < 2000) {
                    $temp = " seribu" . penyebut($nilai - 1000);
                } elseif ($nilai < 1000000) {
                    $temp = penyebut($nilai / 1000) . " ribu" . penyebut($nilai % 1000);
                } elseif ($nilai < 1000000000) {
                    $temp = penyebut($nilai / 1000000) . " juta" . penyebut($nilai % 1000000);
                }
                return $temp;
            }
        }

        if (!function_exists('terbilang')) {
            function terbilang($nilai) {
                $hasil = $nilai < 0 ? "minus " . trim(penyebut($nilai)) : trim(penyebut($nilai));
                return ucwords($hasil) . " Rupiah";
            }
        }

        $bulanIndo = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $tglTerbit = $pembayaran->tanggal_terbit
            ? date('d', strtotime($pembayaran->tanggal_terbit)) . ' ' . ($bulanIndo[(int) date('n', strtotime($pembayaran->tanggal_terbit))] ?? '') . ' ' . date('Y', strtotime($pembayaran->tanggal_terbit))
            : date('d') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');
        $tglBayar = $pembayaran->tanggal_bayar
            ? date('d', strtotime($pembayaran->tanggal_bayar)) . ' ' . ($bulanIndo[(int) date('n', strtotime($pembayaran->tanggal_bayar))] ?? '') . ' ' . date('Y', strtotime($pembayaran->tanggal_bayar))
            : '-';
        $noKuitansi = $pembayaran->no_kuitansi ?: ('KP-' . date('Ymd') . '-' . $pembayaran->id_pembayaran);
        $lunas = ($pembayaran->status ?? '') === 'lunas';

        $qrImage = '';
        if (!empty($pembayaran->qr_token)) {
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&margin=0&data=' . urlencode(url('/kuitansi/verify/' . $pembayaran->qr_token));
            try {
                $qrImage = base64_encode(file_get_contents($qrUrl));
            } catch (\Throwable $e) {
                $qrImage = '';
            }
        }
    ?>

    <div class="container">
        <div class="accent"></div>
        <div class="pad">

            <!-- Header -->
            <table class="header" width="100%">
                <tr>
                    <td width="62%">
                        <table>
                            <tr>
                                <td style="padding-right:8px;"><span class="logo-badge">KP</span></td>
                                <td>
                                    <h1 class="title">KOS PATRA</h1>
                                    <p class="address">Jln. Cut Nyak Dien, Cijoho, Kuningan, Jawa Barat</p>
                                    <p class="address">WhatsApp: 0821-1712-5815</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td width="38%" style="text-align:right;">
                        <span class="badge <?php echo e($lunas ? 'badge-lunas' : 'badge-belum'); ?>"><?php echo e($lunas ? 'LUNAS' : 'BELUM LUNAS'); ?></span>
                        <p class="meta-label" style="margin-top:6px;">No. Kuitansi</p>
                        <p class="meta-value"><?php echo e($noKuitansi); ?></p>
                    </td>
                </tr>
            </table>

            <div class="divider" style="margin:12px 0;"></div>

            <!-- Meta + QR -->
            <table width="100%">
                <tr>
                    <td width="66%" style="vertical-align:top;">
                        <table width="100%">
                            <tr>
                                <td width="55%" style="padding-bottom:8px;">
                                    <p class="meta-label">Diterima Dari</p>
                                    <p class="meta-value"><?php echo e($pembayaran->nama_lengkap ?: '-'); ?></p>
                                    <?php if(!empty($pembayaran->nik)): ?><p class="meta-sub">NIK: <?php echo e($pembayaran->nik); ?></p><?php endif; ?>
                                    <?php if(!empty($pembayaran->no_hp)): ?><p class="meta-sub">HP: <?php echo e($pembayaran->no_hp); ?></p><?php endif; ?>
                                </td>
                                <td width="45%" style="padding-bottom:8px;">
                                    <p class="meta-label">Kamar / Periode</p>
                                    <p class="meta-value"><?php echo e($pembayaran->kode_kamar ?: '-'); ?></p>
                                    <p class="meta-sub"><?php echo e($bulanIndo[(int) $pembayaran->periode_bulan] ?? '-'); ?> <?php echo e($pembayaran->periode_tahun); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding-bottom:8px;">
                                    <p class="meta-label">Tanggal Bayar</p>
                                    <p class="meta-value"><?php echo e($tglBayar); ?></p>
                                </td>
                                <td style="padding-bottom:8px;">
                                    <p class="meta-label">Metode Pembayaran</p>
                                    <p class="meta-value" style="text-transform:capitalize;"><?php echo e(str_replace('_', ' ', $pembayaran->metode_bayar ?: 'Transfer')); ?></p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td width="34%" style="text-align:right; vertical-align:top;">
                        <div class="qr-box">
                            <?php if($qrImage): ?>
                                <img src="data:image/png;base64,<?php echo e($qrImage); ?>" width="90" height="90" alt="QR">
                            <?php else: ?>
                                <div style="width:90px;height:90px;line-height:90px;text-align:center;font-size:8px;color:#94a3b8;">QR Code</div>
                            <?php endif; ?>
                        </div>
                        <p class="note">Pindai untuk verifikasi</p>
                    </td>
                </tr>
            </table>

            <!-- Rincian -->
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Deskripsi</th>
                        <th class="right" style="width:140px;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sewa Kamar <?php echo e($pembayaran->kode_kamar ? '(' . $pembayaran->kode_kamar . ')' : ''); ?></td>
                        <td class="right strong">Rp <?php echo e(number_format($pembayaran->tagihan_sewa, 0, ',', '.')); ?></td>
                    </tr>
                    <?php if(($pembayaran->tagihan_wifi ?? 0) > 0): ?>
                    <tr>
                        <td>Langganan WiFi</td>
                        <td class="right strong">Rp <?php echo e(number_format($pembayaran->tagihan_wifi, 0, ',', '.')); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr class="total-row">
                        <td class="right">Total Dibayar</td>
                        <td class="right"><span class="total-amount">Rp <?php echo e(number_format($pembayaran->total_tagihan, 0, ',', '.')); ?></span></td>
                    </tr>
                </tbody>
            </table>

            <p class="terbilang"># <?php echo e(terbilang($pembayaran->total_tagihan)); ?> #</p>

            <!-- Signature -->
            <table width="100%" style="margin-top:14px;">
                <tr>
                    <td width="60%" style="vertical-align:bottom;">
                        <p class="footer-note" style="text-align:left;">Kuitansi ini diterbitkan secara otomatis dan sah sebagai bukti pembayaran yang valid.</p>
                    </td>
                    <td width="40%" class="signature">
                        <div>Kuningan, <?php echo e($tglTerbit); ?></div>
                        <div class="signature-space"></div>
                        <div class="signature-line">Admin Kos Patra</div>
                    </td>
                </tr>
            </table>

        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/user/pdf_kuitansi.blade.php ENDPATH**/ ?>