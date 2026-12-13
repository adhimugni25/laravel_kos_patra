@extends('layouts.user')
@section('title', 'Tentang Sistem | Kosan Patra')

@section('content')
<section class="max-w-5xl mx-auto px-gutter py-8 md:py-12">
    <!-- Header -->
    <div class="text-center mb-12">
        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
            <span class="material-symbols-outlined text-[32px]">apartment</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3 tracking-tight">Tentang Kosan Patra</h1>
        <p class="text-gray-500 font-medium max-w-2xl mx-auto">
            Sistem informasi pengelolaan kos terpadu yang menghubungkan calon penghuni, penyewa, dan admin
            dalam satu platform yang mudah, transparan, dan aman.
        </p>
    </div>

    <!-- Info Sistem -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-12">
        <div class="lg:col-span-3 bg-white border border-gray-200 rounded-2xl shadow-sm p-6 md:p-8">
            <h2 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-600">info</span>
                Informasi Sistem
            </h2>
            <dl class="divide-y divide-gray-100 text-sm">
                <div class="flex items-center justify-between py-3 gap-4">
                    <dt class="text-gray-500">Nama Sistem</dt>
                    <dd class="font-semibold text-gray-900 text-right">{{ $info['nama'] }}</dd>
                </div>
                <div class="flex items-center justify-between py-3 gap-4">
                    <dt class="text-gray-500">Versi</dt>
                    <dd class="font-semibold text-gray-900 text-right">v{{ $info['versi'] }}</dd>
                </div>
                <div class="flex items-center justify-between py-3 gap-4">
                    <dt class="text-gray-500">Platform</dt>
                    <dd class="font-semibold text-gray-900 text-right break-all">{{ $info['platform'] }}</dd>
                </div>
                <div class="flex items-center justify-between py-3 gap-4">
                    <dt class="text-gray-500">Alamat</dt>
                    <dd class="font-semibold text-gray-900 text-right">{{ $info['alamat'] }}</dd>
                </div>
                <div class="flex items-center justify-between py-3 gap-4">
                    <dt class="text-gray-500">WhatsApp</dt>
                    <dd class="font-semibold text-gray-900 text-right">
                        <a href="https://wa.me/62{{ preg_replace('/\D+/', '', $info['whatsapp']) }}" target="_blank" class="text-emerald-600 hover:underline">{{ $info['whatsapp'] }}</a>
                    </dd>
                </div>
                <div class="flex items-center justify-between py-3 gap-4">
                    <dt class="text-gray-500">Email</dt>
                    <dd class="font-semibold text-gray-900 text-right">
                        <a href="mailto:{{ $info['email'] }}" class="text-blue-600 hover:underline">{{ $info['email'] }}</a>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-2 bg-gradient-to-br from-blue-600 to-blue-800 text-white rounded-2xl shadow-sm p-6 md:p-8 flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-[26px]">verified_user</span>
                </div>
                <h2 class="text-lg font-bold mb-2">Dibangun untuk Keamanan</h2>
                <p class="text-sm text-blue-100 leading-relaxed">
                    Validasi input, kontrol akses berbasis peran, pembatasan percobaan login,
                    serta kuitansi dengan kode QR yang dapat diverifikasi.
                </p>
            </div>
            <a href="{{ url('bantuan') }}" class="mt-6 inline-flex items-center justify-center gap-2 bg-white text-blue-700 text-sm font-bold px-4 py-2.5 rounded-xl hover:bg-blue-50 transition-colors">
                <span class="material-symbols-outlined text-[18px]">support_agent</span>
                Butuh Bantuan?
            </a>
        </div>
    </div>

    <!-- Fitur -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">auto_awesome</span>
            Fitur Utama
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($fitur as $item)
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 hover:border-blue-300 hover:shadow-md transition-all">
                <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-[24px]">{{ $item['icon'] }}</span>
                </div>
                <h3 class="font-bold text-gray-900 mb-1.5">{{ $item['judul'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $item['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Cara Kerja -->
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 md:p-8">
        <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">route</span>
            Alur Pemesanan
        </h2>
        <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $langkah = [
                    ['icon' => 'person_add', 'judul' => 'Lengkapi Profil', 'teks' => 'Isi identitas dan unggah foto KTP pada menu Informasi Pribadi.'],
                    ['icon' => 'meeting_room', 'judul' => 'Pilih Kamar', 'teks' => 'Tentukan kamar, tanggal mulai, dan durasi sewa.'],
                    ['icon' => 'upload_file', 'judul' => 'Kirim Pembayaran', 'teks' => 'Unggah bukti transfer untuk diverifikasi admin.'],
                    ['icon' => 'receipt_long', 'judul' => 'Terima Kuitansi', 'teks' => 'Setelah disetujui, kuitansi digital dapat diunduh dan diverifikasi.'],
                ];
            @endphp
            @foreach($langkah as $i => $step)
            <li class="relative bg-gray-50 border border-gray-100 rounded-xl p-4">
                <span class="absolute top-3 right-3 text-xs font-extrabold text-gray-300">0{{ $i + 1 }}</span>
                <div class="w-10 h-10 bg-white border border-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined text-[22px]">{{ $step['icon'] }}</span>
                </div>
                <h3 class="text-sm font-bold text-gray-900 mb-1">{{ $step['judul'] }}</h3>
                <p class="text-xs text-gray-500 leading-relaxed">{{ $step['teks'] }}</p>
            </li>
            @endforeach
        </ol>
    </div>
</section>
@endsection
