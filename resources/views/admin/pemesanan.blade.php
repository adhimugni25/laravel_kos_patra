@extends('layouts.admin')
@section('title', 'Pemesanan')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Konfirmasi Pemesanan</h1>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs tracking-wider">
                <tr>
                    <th class="p-4 font-semibold">Nama User</th>
                    <th class="p-4 font-semibold">Kamar</th>
                    <th class="p-4 font-semibold">Tanggal Pesan</th>
                    <th class="p-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @if($data_pesanan->count() > 0)
                    @foreach ($data_pesanan as $row)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4 font-semibold text-gray-800">{{ $row->nama_lengkap }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-700">
                                {{ $row->kode_kamar }}
                            </span>
                        </td>
                        <td class="p-4 text-gray-500 text-xs">{{ date('d M Y', strtotime($row->created_at)) }}</td>
                        <td class="p-4">
                            <a href="{{ url('admin/pemesanan/'.$row->id_pemesanan) }}"
                               class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-700 transition">
                                Periksa Data
                            </a>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">Tidak ada pesanan menunggu.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection