@extends('layouts.admin')
@section('title', 'Edit Data Kamar')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ url('admin/kamar') }}" class="text-gray-400 hover:text-gray-600 transition" title="Kembali ke Manajemen Kamar">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Edit Data Kamar</h2>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ url('admin/kamar/' . $kamar->id_kamar) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700">Kode Kamar</label>
            <input type="text" name="kode_kamar" required value="{{ old('kode_kamar', $kamar->kode_kamar) }}"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Gedung</label>
            <select name="kode_gedung" required class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                @foreach ($gedung as $g)
                    <option value="{{ $g->kode_gedung }}" {{ (string) old('kode_gedung', $kamar->kode_gedung) === (string) $g->kode_gedung ? 'selected' : '' }}>
                        {{ $g->nama_gedung }} (Blok {{ $g->kode_gedung }})
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-1">Nama dan aturan gender gedung mengikuti data gedung yang sudah ada.</p>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Gedung</label>
                <input type="text" readonly value="{{ $kamar->nama_gedung }}"
                       class="w-full mt-1 p-2.5 border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Jenis Kelamin Gedung</label>
                <input type="text" readonly value="{{ $kamar->jenis_kelamin_gedung }}"
                       class="w-full mt-1 p-2.5 border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-600">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Lantai</label>
            <input type="number" name="lantai" required value="{{ old('lantai', $kamar->lantai) }}"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Harga Sewa (Rp)</label>
            <input type="number" name="harga_sewa" required value="{{ old('harga_sewa', $kamar->harga_sewa) }}"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Nomor Urut</label>
            <input type="number" name="nomor_urut" required min="1" value="{{ old('nomor_urut', $kamar->nomor_urut) }}"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Status Kamar</label>
            <select name="status" class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                <option value="tersedia" {{ strtolower(old('status', $kamar->status)) == 'tersedia' ? 'selected' : '' }}>Tersedia (Kosong)</option>
                <option value="maintenance" {{ in_array(strtolower(old('status', $kamar->status)), ['maintenance', 'perbaikan']) ? 'selected' : '' }}>Maintenance (Perbaikan)</option>
                <option value="dipesan" {{ strtolower(old('status', $kamar->status)) == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                <option value="ditempati" {{ strtolower(old('status', $kamar->status)) === 'ditempati' ? 'selected' : '' }}>Ditempati</option>
            </select>
        </div>

        <div class="flex gap-3 pt-4">
            <a href="{{ url('admin/kamar') }}" class="w-1/3 text-center bg-gray-100 text-gray-700 py-2.5 rounded-lg font-semibold hover:bg-gray-200 transition text-sm flex items-center justify-center">
                Batal
            </a>
            <button type="submit" class="w-2/3 bg-blue-600 text-white py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition text-sm shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
