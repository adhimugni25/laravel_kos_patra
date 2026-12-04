@extends('layouts.user')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tagihan & Transaksi</h1>
        <p class="text-sm text-gray-500">Kelola pembayaran bulanan Anda.</p>
    </div>

    <div class="grid grid-cols-1 gap-4">
        <?php if(empty($tagihan)): ?>
            <div class="p-6 bg-white border border-gray-200 rounded-2xl text-center text-gray-400">Tidak ada tagihan tersedia.</div>
        <?php else: foreach($tagihan as $row): ?>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider 
                            {{ $row['status'] == 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ str_replace('_', ' ', $row['status']) }}
                        </span>
                        <span class="text-xs text-gray-400">Bulan {{ $row['periode_bulan'] . '/' . $row['periode_tahun'] }}</span>
                    </div>
                    <h3 class="font-bold text-gray-900">Kamar {{ htmlspecialchars($row['kode_kamar']) }}</h3>
                </div>
                <div class="text-right w-full sm:w-auto border-t sm:border-0 pt-3 sm:pt-0 flex flex-col items-end justify-center">
                    <div class="text-xs text-gray-400">Total Tagihan</div>
                    <div class="text-lg font-bold text-gray-900 mb-2">Rp {{ number_format($row['total_tagihan'], 0, ',', '.') }}</div>
                    <?php if($row['status'] == 'belum_lunas'): ?>
                        <button class="bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-blue-700 w-full sm:w-auto">Bayar</button>
                    <?php elseif($row['status'] == 'lunas'): ?>
                        @if(!empty($row['qr_token']))
                        <a href="{{ route('kuitansi.verify', ['token' => $row['qr_token']]) }}" target="_blank" class="bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold px-4 py-2 rounded-lg hover:bg-emerald-200 w-full sm:w-auto inline-flex items-center justify-center gap-1 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                            Kuitansi PDF
                        </a>
                        @else
                        <span class="text-xs text-gray-400 italic">Kuitansi diproses</span>
                        @endif
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>
@endsection
