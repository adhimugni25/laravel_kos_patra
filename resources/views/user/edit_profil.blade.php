@extends('layouts.user')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Informasi Pribadi</h1>
        <p class="text-sm text-gray-500">Kelola identitas Anda. Data ini otomatis dipakai saat memesan kamar.</p>
    </div>

    @if(!empty($missing))
        <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-sm font-bold text-amber-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">warning</span>
                Data berikut masih belum lengkap
            </p>
            <p class="text-xs text-amber-700 mt-1">{{ implode(', ', $missing) }}. Lengkapi agar Anda dapat melanjutkan pemesanan kamar.</p>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-4">
            <ul class="list-disc list-inside text-sm text-rose-700 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-gray-100">
                @php
                    $avatar = $user['foto_profil'] ?? '';
                    $avatarUrl = $avatar
                        ? (str_starts_with($avatar, 'http') ? $avatar : asset('storage/' . ltrim($avatar, '/')))
                        : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama_lengkap'] ?: ($user['username'] ?? 'User')) . '&background=0062cc&color=fff&size=120';
                @endphp
                <img src="{{ $avatarUrl }}" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($user['nama_lengkap'] ?: ($user['username'] ?? 'User')) }}&background=0062cc&color=fff&size=120'" class="w-24 h-24 rounded-full object-cover border-4 border-gray-100 shadow-sm">
                <div class="space-y-2 text-center sm:text-left">
                    <label class="block text-sm font-semibold text-gray-700">Ganti Foto Profil</label>
                    <input type="file" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                    <p class="text-[11px] text-gray-400">JPG/PNG/WEBP, maksimal 2 MB.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user['nama_lengkap'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Email</label>
                    <input type="email" value="{{ $user['email'] ?? '' }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5 bg-gray-50" readonly>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">NIK <span class="text-rose-500">*</span></label>
                    <input type="text" name="nik" inputmode="numeric" maxlength="16" value="{{ old('nik', $user['nik'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Nomor HP / WhatsApp <span class="text-rose-500">*</span></label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user['no_hp'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user['tanggal_lahir'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5">
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Jenis Kelamin <span class="text-rose-500">*</span></label>
                    <select name="jenis_kelamin" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin', $user['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $user['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Status Pengguna <span class="text-rose-500">*</span></label>
                    <select name="status_pengguna" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                        <option value="">-- Pilih --</option>
                        <option value="mahasiswa" {{ old('status_pengguna', $user['status_pengguna'] ?? '') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="non_mahasiswa" {{ old('status_pengguna', $user['status_pengguna'] ?? '') == 'non_mahasiswa' ? 'selected' : '' }}>Pekerja / Non-Mahasiswa</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">Nama Universitas / Perusahaan <span class="text-rose-500">*</span></label>
                    <input type="text" name="universitas" value="{{ old('universitas', $user['universitas'] ?? '') }}" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700">Alamat Asal (Sesuai KTP) <span class="text-rose-500">*</span></label>
                <textarea name="alamat_asal" rows="3" class="w-full rounded-xl border-gray-300 text-sm py-2.5 px-3.5" required>{{ old('alamat_asal', $user['alamat_asal'] ?? '') }}</textarea>
            </div>

            <div class="space-y-3">
                <label class="block text-sm font-semibold text-gray-700">Foto KTP <span class="text-rose-500">*</span></label>
                @if(!empty($user['foto_ktp']))
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-3 bg-emerald-50 border border-emerald-100 rounded-xl">
                        <img src="{{ asset('storage/' . ltrim($user['foto_ktp'], '/')) }}" alt="Foto KTP" class="w-40 h-24 object-cover rounded-lg border border-emerald-200 bg-white">
                        <div>
                            <p class="text-xs font-bold text-emerald-700">Foto KTP sudah tersimpan</p>
                            <p class="text-[11px] text-emerald-600">Pilih file baru di bawah jika ingin menggantinya.</p>
                        </div>
                    </div>
                @else
                    <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl text-xs text-amber-700">
                        Foto KTP belum diunggah. Unggah foto KTP yang jelas untuk melanjutkan pemesanan.
                    </div>
                @endif
                <input type="file" name="foto_ktp" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                <p class="text-[11px] text-gray-400">JPG/PNG/WEBP, maksimal 5 MB. Pastikan seluruh data pada KTP terbaca.</p>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 text-white font-semibold text-sm px-6 py-2.5 rounded-xl hover:bg-blue-700 transition-all shadow-sm inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
