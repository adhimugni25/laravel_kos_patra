<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Pembayaran</title>
    <style>
        @page {
            margin: 15px;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fffdf0;
        }
        .container {
            width: 100%;
            border: 2px solid #000;
            padding: 25px 30px 20px 30px;
            box-sizing: border-box;
            background: #fffdf0;
            position: relative;
            overflow: hidden;
        }
        .header {
            width: 100%;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header td {
            vertical-align: top;
        }
        .title {
            font-size: 26px;
            font-weight: bold;
            color: #000;
            margin: 0;
            letter-spacing: 2px;
        }
        .address {
            font-size: 11px;
            margin: 3px 0 0 0;
        }
        .receipt-no {
            font-size: 12px;
            font-weight: bold;
            text-align: right;
        }
        .content-table {
            width: 100%;
            line-height: 1.8;
            font-size: 13px;
        }
        .content-table td {
            vertical-align: bottom;
            padding: 2px 0;
        }
        .label {
            width: 140px;
            font-weight: bold;
        }
        .value {
            border-bottom: 1px dashed #000;
            padding-left: 8px;
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            width: 100%;
            margin-top: 15px;
        }
        .footer td {
            vertical-align: top;
        }
        .amount-box {
            margin-top: 10px;
            border: 2px solid #000;
            padding: 8px 12px;
            width: 220px;
            font-size: 16px;
            font-weight: bold;
            background: #fff;
            display: inline-block;
        }
        .qr-code {
            margin-top: 10px;
        }
        .signature {
            text-align: center;
            font-size: 12px;
        }
        .signature-line {
            border-bottom: 1px solid #000;
            margin-top: 50px;
            margin-bottom: 5px;
            width: 180px;
            margin-left: auto;
            margin-right: auto;
        }
        .stamp {
            position: absolute;
            bottom: 60px;
            right: 160px;
            border: 3px solid #333;
            padding: 4px 12px;
            transform: rotate(-15deg);
            color: #333;
            font-size: 16px;
            font-weight: bold;
            opacity: 0.7;
            letter-spacing: 1px;
        }
        .note {
            text-align: center;
            font-size: 9px;
            color: #666;
            margin-top: 10px;
            font-style: italic;
        }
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
                    $temp = " ". $huruf[$nilai];
                } else if ($nilai <20) {
                    $temp = penyebut($nilai - 10). " belas";
                } else if ($nilai < 100) {
                    $temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
                } else if ($nilai < 200) {
                    $temp = " seratus" . penyebut($nilai - 100);
                } else if ($nilai < 1000) {
                    $temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
                } else if ($nilai < 2000) {
                    $temp = " seribu" . penyebut($nilai - 1000);
                } else if ($nilai < 1000000) {
                    $temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
                } else if ($nilai < 1000000000) {
                    $temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
                }
                return $temp;
            }
        }
        
        if (!function_exists('terbilang')) {
            function terbilang($nilai) {
                if($nilai<0) {
                    $hasil = "minus ". trim(penyebut($nilai));
                } else {
                    $hasil = trim(penyebut($nilai));
                }           
                return ucwords($hasil) . " Rupiah";
            }
        }

        $bulanIndo = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $tglTerbit = date('d', strtotime($kuitansi->tanggal_terbit)) . ' ' . ($bulanIndo[(int)date('n', strtotime($kuitansi->tanggal_terbit))] ?? '') . ' ' . date('Y', strtotime($kuitansi->tanggal_terbit));
    ?>

    <div class="container">
        
        <table class="header">
            <tr>
                <td width="65%">
                    <h1 class="title">KOS PATRA</h1>
                    <p class="address">Jln. Cut Nyak Dien, Cijoho Kuningan Jabar</p>
                </td>
                <td width="35%" class="receipt-no">
                    No. <?php echo e($kuitansi->no_kuitansi); ?>

                </td>
            </tr>
        </table>

        <table class="content-table">
            <tr>
                <td class="label">Telah terima dari</td>
                <td width="10">:</td>
                <td class="value" style="font-size: 16px;"><?php echo e(htmlspecialchars($pembayaran->nama_lengkap)); ?></td>
            </tr>
            <tr>
                <td class="label">Uang sejumlah</td>
                <td width="10">:</td>
                <td class="value" style="font-style: italic; font-size: 13px;"># <?php echo e(terbilang($pembayaran->total_tagihan)); ?> #</td>
            </tr>
            <tr>
                <td class="label">Untuk pembayaran</td>
                <td width="10">:</td>
                <td class="value">Sewa Kamar <?php echo e(htmlspecialchars($pembayaran->kode_kamar)); ?> — Bulan <?php echo e($pembayaran->periode_bulan); ?>/<?php echo e($pembayaran->periode_tahun); ?></td>
            </tr>
        </table>

        <table class="footer">
            <tr>
                <td width="55%" style="vertical-align: top;">
                    <div class="amount-box">
                        Rp. <?php echo e(number_format($pembayaran->total_tagihan, 0, ',', '.')); ?>,-
                    </div>
                    <div class="qr-code">
                        <?php
                            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=' . urlencode(url('/kuitansi/verify/' . $kuitansi->qr_token)) . '&color=000000';
                            try {
                                $qrImage = base64_encode(file_get_contents($qrUrl));
                            } catch (\Exception $e) {
                                $qrImage = '';
                            }
                        ?>
                        <?php if($qrImage): ?>
                            <img src="data:image/png;base64, <?php echo e($qrImage); ?>" width="80" height="80" alt="QR Code">
                        <?php else: ?>
                            <div style="width:80px;height:80px;border:1px solid #000;text-align:center;line-height:80px;font-size:10px;">QR Code</div>
                        <?php endif; ?>
                    </div>
                </td>
                <td width="45%" style="vertical-align: top; text-align: right;">
                    <div class="signature">
                        <div>Kuningan, <?php echo e($tglTerbit); ?></div>
                        <div class="signature-line"></div>
                        <div>Penerima</div>
                    </div>
                </td>
            </tr>
        </table>
        
        <div class="stamp">
            LUNAS — KOS PATRA
        </div>

        <div class="note">
            Kuitansi ini dicetak secara otomatis dan sah sebagai bukti pembayaran.
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\Users\Adhi\Documents\backup web\laravel_kos_patra\resources\views/user/pdf_kuitansi.blade.php ENDPATH**/ ?>