@extends('layouts.user')
@section('title', 'Tagihan & Transaksi | Kosan Patra')

@section('content')
@php
    $bulanIndo = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    $badge = [
        'lunas'       => 'bg-emerald-100 text-emerald-800',
        'menunggu'    => 'bg-blue-100 text-blue-800',
        'terlambat'   => 'bg-rose-100 text-rose-800',
        'jatuh_tempo' => 'bg-rose-100 text-rose-800',
        'mendekati'   => 'bg-amber-100 text-amber-800',
        'akan_datang' => 'bg-slate-100 text-slate-700',
        'terkunci'    => 'bg-gray-100 text-gray-500',
    ];
    $bisaBayarSekarang = $tagihanBerikutnya && in_array($tagihanBerikutnya['status_key'], ['terlambat', 'jatuh_tempo', 'mendekati', 'akan_datang'], true);
@endphp

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tagihan & Transaksi</h1>
        <p class="text-sm text-gray-500">Kelola pembayaran bulanan dan unduh kuitansi Anda.</p>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">{{ $errors->first() }}</div>
    @endif

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">{{ session('error') }}</div>
    @endif

    {{-- Pembayaran berikutnya --}}
    @if($tagihanBerikutnya)
        @php $row = $tagihanBerikutnya; @endphp
        <div class="mb-8">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Pembayaran Berikutnya</h2>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider {{ $badge[$row['status_key']] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $row['status_label'] }}
                            </span>
                            <span class="text-xs text-gray-400">Periode {{ $bulanIndo[$row['periode_bulan']] ?? $row['periode_bulan'] }} {{ $row['periode_tahun'] }}</span>
                        </div>
                        <h3 class="font-bold text-gray-900">Kamar {{ $penghuniAktif->kode_kamar ?? '-' }}</h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Jatuh tempo
                            <span class="font-semibold text-gray-700">
                                {{ $row['tanggal_jatuh_tempo'] ? \Carbon\Carbon::parse($row['tanggal_jatuh_tempo'])->translatedFormat('d F Y') : '-' }}
                            </span>
                        </p>
                        @if($row['status_key'] !== 'menunggu')
                            <p class="text-xs text-gray-400 mt-1" data-countdown="{{ $row['countdown_ts'] }}">
                                {{ $row['status_label'] }}
                            </p>
                        @endif
                    </div>

                    <div class="text-left sm:text-right shrink-0">
                        <div class="text-xs text-gray-400">Total Tagihan</div>
                        <div class="text-lg font-bold text-gray-900">Rp {{ number_format($row['total_tagihan'], 0, ',', '.') }}</div>
                        <div class="text-[11px] text-gray-400 mt-0.5">
                            Sewa Rp {{ number_format($row['tagihan_sewa'], 0, ',', '.') }}
                            @if($row['tagihan_wifi'] > 0)
                                &bull; WiFi Rp {{ number_format($row['tagihan_wifi'], 0, ',', '.') }}
                            @endif
                        </div>
                    </div>
                </div>

                @if($row['status_key'] !== 'menunggu')
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <form action="{{ route('tagihan.wifi', $row['id_pembayaran']) }}" method="POST" class="flex items-center gap-3">
                            @csrf
                            <input type="hidden" name="pakai_wifi" value="0">
                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-gray-700 cursor-pointer">
                                <input type="checkbox" name="pakai_wifi" value="1" onchange="this.form.submit()"
                                       @checked($row['tagihan_wifi'] > 0)
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                Pakai WiFi bulan ini
                            </label>
                            <span class="text-xs text-gray-400">Ubah pilihan sebelum mengunggah bukti bayar.</span>
                        </form>
                    </div>
                @endif

                <div class="mt-4 pt-4 border-t border-gray-100">
                    @if($row['status_key'] === 'menunggu')
                        <span class="inline-flex items-center gap-1.5 text-blue-700 text-sm font-semibold">
                            <span class="material-symbols-outlined text-[18px]">hourglass_top</span>
                            Bukti pembayaran sudah diunggah. Menunggu verifikasi admin.
                        </span>
                    @elseif($bisaBayarSekarang)
                        <form action="{{ route('tagihan.bayar', $row['id_pembayaran']) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 sm:items-center">
                            @csrf
                            <input type="file" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" required
                                   class="flex-1 text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                            <button type="submit" class="bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors whitespace-nowrap">
                                Kirim Bukti
                            </button>
                        </form>
                        <p class="text-[11px] text-gray-400 mt-1.5">Format JPG/PNG/PDF, maksimal 5 MB. Admin akan memverifikasi pembayaran Anda.</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Tagihan mendatang yang masih terkunci --}}
    @if($mendatang->isNotEmpty())
        <div class="mb-8">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Tagihan Mendatang</h2>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm divide-y divide-gray-100">
                @foreach($mendatang as $row)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider bg-gray-100 text-gray-500">Terkunci</span>
                                <span class="text-sm font-semibold text-gray-700">Periode {{ $bulanIndo[$row['periode_bulan']] ?? $row['periode_bulan'] }} {{ $row['periode_tahun'] }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                Jatuh tempo {{ $row['tanggal_jatuh_tempo'] ? \Carbon\Carbon::parse($row['tanggal_jatuh_tempo'])->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>
                        <div class="text-left sm:text-right">
                            <div class="text-xs text-gray-400">Perkiraan</div>
                            <div class="text-sm font-bold text-gray-500">Rp {{ number_format($row['total_tagihan'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="text-[11px] text-gray-400 mt-2">Tagihan berikutnya terbuka otomatis setelah tagihan sebelumnya lunas.</p>
        </div>
    @endif

    {{-- Riwayat pembayaran --}}
    @php $semuaRiwayat = $riwayat->concat($riwayatLain); @endphp
    @if($semuaRiwayat->isNotEmpty())
        <div>
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Riwayat Pembayaran</h2>
            <div class="grid grid-cols-1 gap-4">
                @foreach($semuaRiwayat as $row)
                    @php $lunas = $row['status_key'] === 'lunas'; @endphp
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider {{ $badge[$row['status_key']] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $row['status_label'] }}
                                    </span>
                                    <span class="text-xs text-gray-400">Periode {{ $bulanIndo[$row['periode_bulan']] ?? $row['periode_bulan'] }} {{ $row['periode_tahun'] }}</span>
                                </div>
                                <h3 class="font-bold text-gray-900">Kamar {{ $row['kode_kamar'] ?? ($penghuniAktif->kode_kamar ?? '-') }}</h3>
                                <p class="text-xs text-gray-500 mt-1">
                                    Sewa: Rp {{ number_format($row['tagihan_sewa'], 0, ',', '.') }}
                                    @if(($row['tagihan_wifi'] ?? 0) > 0)
                                        &bull; WiFi: Rp {{ number_format($row['tagihan_wifi'], 0, ',', '.') }}
                                    @endif
                                </p>
                                @if(!empty($row['no_kuitansi']))
                                    <p class="text-[11px] text-gray-400 mt-1">No. Kuitansi: {{ $row['no_kuitansi'] }}</p>
                                @endif
                            </div>

                            <div class="text-left sm:text-right shrink-0">
                                <div class="text-xs text-gray-400">Total</div>
                                <div class="text-lg font-bold text-gray-900">Rp {{ number_format($row['total_tagihan'], 0, ',', '.') }}</div>
                            </div>
                        </div>

                        @if($lunas && (!empty($row['qr_token']) || !empty($row['no_kuitansi'])))
                            <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center gap-2">
                                <a href="{{ route('tagihan.kuitansi', $row['id_pembayaran']) }}"
                                   class="bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold px-4 py-2 rounded-lg hover:bg-emerald-200 inline-flex items-center gap-1.5 transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                                    Lihat Kuitansi
                                </a>
                                <a href="{{ route('tagihan.kuitansi.pdf', $row['id_pembayaran']) }}"
                                   class="bg-slate-800 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-slate-900 inline-flex items-center gap-1.5 transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">download</span>
                                    PDF
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(!$tagihanBerikutnya && $mendatang->isEmpty() && $semuaRiwayat->isEmpty())
        <div class="p-10 bg-white border border-gray-200 rounded-2xl text-center text-gray-400">
            <span class="material-symbols-outlined text-[40px] mb-2 block">receipt_long</span>
            Belum ada tagihan tersedia.
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-countdown]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-countdown'), 10) * 1000;
        if (!target) return;

        function tick() {
            var sisa = target - Date.now();
            if (sisa <= 0) {
                el.textContent = 'Batas jatuh tempo telah lewat.';
                return;
            }
            var hari = Math.floor(sisa / 86400000);
            var jam = Math.floor((sisa % 86400000) / 3600000);
            var menit = Math.floor((sisa % 3600000) / 60000);
            el.textContent = 'Sisa ' + hari + ' hari ' + jam + ' jam ' + menit + ' menit';
        }

        tick();
        setInterval(tick, 60000);
    });
</script>
@endpush
