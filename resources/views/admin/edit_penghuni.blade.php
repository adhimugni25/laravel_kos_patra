@extends('layouts.admin')
@section('title', 'Edit Data Penghuni')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-800">Edit Data Penghuni</h1>
        <a href="{{ url('admin/penghuni') }}" class="text-sm text-blue-600 hover:underline">← Kembali</a>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ url('admin/penghuni/' . $penghuni->id_penghuni) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-semibold text-gray-500 mb-1">Nama Penghuni</label>
                <input type="text" disabled value="{{ $penghuni->nama_lengkap }}" class="w-full p-3 text-sm border border-gray-100 bg-gray-50 rounded-xl font-medium text-gray-700">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Kamar Kos</label>
                <select name="id_kamar" required class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                    @foreach($kamars as $k)
                        <option value="{{ $k->id_kamar }}" {{ old('id_kamar', $penghuni->id_kamar) == $k->id_kamar ? 'selected' : '' }}>
                            Kamar {{ $k->kode_kamar }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $penghuni->tanggal_masuk) }}" required class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" value="{{ old('tanggal_keluar', $penghuni->tanggal_keluar) }}" required class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Hunian</label>
                <select name="status" class="w-full p-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                    <option value="aktif" {{ old('status', $penghuni->status) == 'aktif' ? 'selected' : '' }}>Aktif Menempati</option>
                    <option value="keluar" {{ old('status', $penghuni->status) == 'keluar' ? 'selected' : '' }}>Sudah Keluar (Check Out)</option>
                </select>
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="wifi" class="sr-only peer" {{ old('wifi', $penghuni->pakai_wifi > 0) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 relative"></div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Berlangganan Fasilitas WiFi</span>
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition shadow-sm">
                    Perbarui Data Penghuni
                </button>
            </div>
        </form>
    </div>
</div>
@endsection