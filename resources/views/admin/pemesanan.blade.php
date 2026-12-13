@extends('layouts.admin')
@section('title', 'Pemesanan')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pemesanan Kamar</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola permintaan pemesanan dan lihat riwayat statusnya.</p>
    </div>

    <form method="GET" action="{{ route('admin.pemesanan') }}" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 mb-5 flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama pemesan atau kode kamar..."
                class="pl-10 pr-4 py-2 w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
        <select name="status" class="py-2 px-3 border border-gray-200 rounded-lg text-sm bg-white">
            <option value="">Semua Status</option>
            @foreach(['menunggu' => 'Menunggu', 'aktif' => 'Aktif', 'dikonfirmasi' => 'Dikonfirmasi', 'dibatalkan' => 'Dibatalkan'] as $val => $label)
                <option value="{{ $val }}" {{ $status === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Filter</button>
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="p-4 font-semibold">Nama User</th>
                        <th class="p-4 font-semibold">Kamar</th>
                        <th class="p-4 font-semibold">Tanggal Pesan</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($data_pesanan as $row)
                    @php
                        $statusPesan = $row->status_pemesanan;
                        $badge = match ($statusPesan) {
                            'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'aktif', 'dikonfirmasi' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-slate-50 text-slate-600 border-slate-200',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4 font-semibold text-gray-800">{{ $row->nama_lengkap ?: 'Pengguna dihapus' }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-700">
                                {{ $row->kode_kamar ?: '-' }}
                            </span>
                        </td>
                        <td class="p-4 text-gray-500 text-xs">{{ $row->created_at ? date('d M Y', strtotime($row->created_at)) : '-' }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badge }}">{{ ucfirst($statusPesan) }}</span>
                        </td>
                        <td class="p-4">
                            <a href="{{ url('admin/pemesanan/'.$row->id_pemesanan) }}"
                               class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-700 transition">
                                {{ $statusPesan === 'menunggu' ? 'Periksa Data' : 'Lihat Detail' }}
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">Tidak ada pemesanan yang cocok dengan filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data_pesanan->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $data_pesanan->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
