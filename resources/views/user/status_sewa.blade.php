@extends('layouts.user')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Riwayat & Status Sewa</h1>
        <p class="text-sm text-gray-500">Pantau pemesanan kos Anda dari sistem.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="p-4 font-bold text-gray-500">ID Pesan</th>
                    <th class="p-4 font-bold text-gray-500">Kode Kamar</th>
                    <th class="p-4 font-bold text-gray-500">Tgl Mulai Sewa</th>
                    <th class="p-4 font-bold text-gray-500">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @if(empty($riwayat))
                    <tr><td colspan="4" class="p-6 text-center text-gray-400">Belum ada pemesanan.</td></tr>
                @else
                    @foreach($riwayat as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-bold text-blue-600">#ORD-{{ $row['id_pemesanan'] }}</td>
                        <td class="p-4 font-semibold">{{ htmlspecialchars($row['kode_kamar']) }}</td>
                        <td class="p-4">{{ date('d M Y', strtotime($row['tanggal_mulai'])) }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize 
                                {{ $row['status_pemesanan'] == 'aktif' ? 'bg-emerald-100 text-emerald-800' : 
                                  ($row['status_pemesanan'] == 'menunggu' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $row['status_pemesanan'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
