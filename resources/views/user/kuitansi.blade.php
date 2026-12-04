<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Pembayaran #{{ $pembayaran->id_pembayaran }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        @media print {
            body { background-color: #ffffff; }
            .no-print { display: none !important; }
            .print-border { border: 1px solid #e2e8f0; border-radius: 12px; }
            .shadow-lg { box-shadow: none !important; }
        }
    </style>
</head>
<body class="py-10 px-4 md:px-0">

    <!-- Action Buttons (No Print) -->
    <div class="max-w-2xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ url('tagihan') }}" class="text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors flex items-center gap-1">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-bold text-sm shadow-sm hover:bg-blue-700 transition-colors flex items-center gap-2">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 8h-1V3H6v5H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zM8 5h8v3H8V5zm8 14H8v-5h8v5zm2-4v-2H6v2H4v-4c0-.55.45-1 1-1h14c.55 0 1 .45 1 1v4h-2z"/><circle cx="18" cy="11.5" r="1"/></svg>
            Cetak Kuitansi
        </button>
    </div>

    <!-- Receipt Container -->
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12 print-border">
        
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-gray-100 pb-8 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-blue-600 tracking-tight">KOS PATRA</h1>
                <p class="text-xs text-gray-500 mt-1 font-medium">Jl. Patra Kuningan No. 12, Jakarta Selatan</p>
                <p class="text-xs text-gray-500">Telp: 0821-1712-5815</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-black text-emerald-500 uppercase tracking-widest">LUNAS</p>
                <p class="text-sm font-bold text-gray-800 mt-1">#INV-{{ str_pad($pembayaran->id_pembayaran, 5, '0', STR_PAD_LEFT) }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ date('d F Y, H:i', strtotime($pembayaran->tanggal_bayar)) }}</p>
            </div>
        </div>

        <!-- Info Penerima & QR -->
        <div class="flex justify-between items-start mb-8">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Diterima Dari:</p>
                <p class="text-base font-bold text-gray-900">{{ htmlspecialchars($pembayaran->nama_lengkap) }}</p>
                <p class="text-sm text-gray-600 mt-1">
                    Sewa Kamar: <span class="font-bold text-gray-800">{{ htmlspecialchars($pembayaran->kode_kamar) }}</span>
                </p>
                <p class="text-sm text-gray-600">
                    Periode: <span class="font-bold text-gray-800">{{ $pembayaran->periode_bulan }} / {{ $pembayaran->periode_tahun }}</span>
                </p>
            </div>
            
            <!-- QR Code generated via QRServer API -->
            <div class="p-2 bg-white border border-gray-200 rounded-xl shadow-sm">
                @php
                    $qrData = urlencode("KOS PATRA | LUNAS | INV-" . str_pad($pembayaran->id_pembayaran, 5, '0', STR_PAD_LEFT) . " | " . $pembayaran->nama_lengkap . " | Rp " . number_format($pembayaran->total_tagihan, 0, ',', '.'));
                @endphp
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ $qrData }}&color=0f172a" alt="QR Code" class="w-24 h-24">
            </div>
        </div>

        <!-- Rincian Biaya -->
        <div class="mb-8">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-100">
                        <th class="py-3 text-xs font-bold text-gray-400 uppercase tracking-widest">Deskripsi Tagihan</th>
                        <th class="py-3 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="border-b border-gray-50">
                        <td class="py-4 font-semibold text-gray-700">Biaya Sewa Kamar ({{ htmlspecialchars($pembayaran->kode_kamar) }})</td>
                        <td class="py-4 text-right font-bold text-gray-900">Rp {{ number_format($pembayaran->tagihan_sewa, 0, ',', '.') }}</td>
                    </tr>
                    @if($pembayaran->tagihan_wifi > 0)
                    <tr class="border-b border-gray-50">
                        <td class="py-4 font-semibold text-gray-700">Biaya Tambahan (Langganan WiFi)</td>
                        <td class="py-4 text-right font-bold text-gray-900">Rp {{ number_format($pembayaran->tagihan_wifi, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr>
                        <td class="py-4 text-right text-sm font-bold text-gray-500 uppercase tracking-widest">Total Bayar</td>
                        <td class="py-4 text-right text-xl font-black text-blue-600">Rp {{ number_format($pembayaran->total_tagihan, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer -->
        <div class="text-center pt-8 border-t border-gray-100">
            <p class="text-xs font-medium text-gray-500 italic">"Terima kasih telah mempercayakan kenyamanan hunian Anda kepada Kos Patra."</p>
            <p class="text-[10px] text-gray-400 mt-2">Kuitansi ini dicetak secara otomatis dan sah sebagai bukti pembayaran yang valid.</p>
        </div>

    </div>
</body>
</html>
