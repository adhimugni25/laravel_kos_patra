@extends('layouts.user')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Informasi Pribadi</h1>
        <p class="text-sm text-gray-500">Kelola informasi dasar akun Anda sesuai identitas asli.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
            
            <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-gray-100">
                <img src="{{ !empty($user['foto_profil']) ? $user['foto_profil'] : 'Assets/img/default-avatar.png' }}" class="w-24 h-24 rounded-full object-cover border-4 border-gray-100 shadow-sm">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Ganti Foto Profil</label>
                    <input type="file" name="foto_profil" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ htmlspecialchars($user['nama_lengkap'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Email (Readonly)</label>
                    <input type="email" value="{{ htmlspecialchars($user['email'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5 bg-gray-50" readonly>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ htmlspecialchars($user['no_hp'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ htmlspecialchars($user['tanggal_lahir'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5">
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5">
                        <option value="L" {{ ($user['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ ($user['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700">Alamat Asal</label>
                <textarea name="alamat_asal" rows="3" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5">{{ htmlspecialchars($user['alamat_asal'] ?? '') }}</textarea>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" name="btn_update_profil" class="bg-blue-600 text-white font-semibold text-sm px-6 py-2.5 rounded-xl hover:bg-blue-700 transition-all shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
