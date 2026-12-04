@extends('layouts.user')

@section('content')
<style>
    /* ── Step Indicator ── */
    .step-bar { display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:2rem; }
    .step-item { display:flex; flex-direction:column; align-items:center; gap:4px; position:relative; }
    .step-circle {
        width:36px; height:36px; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        font-size:13px; font-weight:700; transition:all .3s;
        border:2px solid #e2e8f0; background:#f8fafc; color:#94a3b8;
    }
    .step-circle.active  { background:#0062cc; border-color:#0062cc; color:#fff; box-shadow:0 0 0 4px #0062cc22; }
    .step-circle.done    { background:#10b981; border-color:#10b981; color:#fff; }
    .step-label { font-size:10px; font-weight:600; color:#94a3b8; white-space:nowrap; }
    .step-label.active   { color:#0062cc; }
    .step-label.done     { color:#10b981; }
    .step-line { width:60px; height:2px; background:#e2e8f0; margin-bottom:14px; transition:all .3s; }
    .step-line.done { background:#10b981; }

    /* ── Panel ── */
    .step-panel { display:none; }
    .step-panel.active { display:block; animation: fadeUp .3s ease; }
    @keyframes fadeUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }

    /* ── Payment tabs ── */
    .pay-tab { cursor:pointer; padding:10px 16px; border-radius:10px; border:2px solid #e2e8f0;
               font-size:12px; font-weight:700; color:#64748b; transition:all .2s; background:#fff; }
    .pay-tab.active { border-color:#0062cc; background:#eff6ff; color:#0062cc; }

    .bank-card { border:2px solid #e2e8f0; border-radius:14px; padding:14px 16px; cursor:pointer;
                 transition:all .2s; background:#fff; }
    .bank-card.selected { border-color:#0062cc; background:#eff6ff; }
    .bank-card:hover { border-color:#93c5fd; }

    .ewallet-card { border:2px solid #e2e8f0; border-radius:14px; padding:16px 14px; cursor:pointer;
                    transition:all .2s; background:#fff; text-align:center; display:flex; flex-direction:column; justify-content:space-between; }
    .ewallet-card.selected { border-color:#0062cc; background:#eff6ff; }
    .ewallet-card:hover { border-color:#93c5fd; }

    /* Upload area */
    .upload-zone { border:2px dashed #cbd5e1; border-radius:16px; padding:24px 20px;
                   text-align:center; cursor:pointer; transition:all .2s; background:#f8fafc; }
    .upload-zone:hover, .upload-zone.drag { border-color:#0062cc; background:#eff6ff; }
    .upload-zone.has-file { border-color:#10b981; background:#f0fdf4; }
</style>

<div class="max-w-3xl mx-auto px-4 py-8">

    <!-- Tombol Kembali -->
    <div class="mb-4">
        <a href="{{ url('detail_kamar/' . $id_kamar) }}" class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-semibold text-gray-500 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:text-blue-600 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Detail Kamar
        </a>
    </div>

    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-xs text-gray-400 mb-6">
        <a href="{{ url('/') }}" class="hover:text-blue-600">Beranda</a>
        <span>›</span>
        <a href="{{ url('pilihan-kamar') }}" class="hover:text-blue-600">Pilihan Kamar</a>
        <span>›</span>
        <a href="{{ url('detail_kamar/' . $id_kamar) }}" class="hover:text-blue-600">Detail Kamar</a>
        <span>›</span>
        <span class="text-blue-600 font-semibold">Pemesanan</span>
    </div>

    <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Formulir Pemesanan Kamar</h1>
    <p class="text-sm text-gray-400 mb-8">
        Kamar <strong class="text-gray-700">{{ htmlspecialchars($kamar['kode_kamar']) }}</strong> — {{ htmlspecialchars($kamar['nama_gedung']) }}
        <!-- Badge Aturan Gedung -->
        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold ml-1 {{ strtolower($kamar['jenis_kelamin']) === 'putra' ? 'bg-blue-50 text-blue-700 border border-blue-200' : (strtolower($kamar['jenis_kelamin']) === 'putri' ? 'bg-pink-50 text-pink-700 border border-pink-200' : 'bg-purple-50 text-purple-700 border border-purple-200') }}">
            Khusus {{ ucfirst(htmlspecialchars($kamar['jenis_kelamin'])) }}
        </span>
    </p>

    <!-- ── Step Indicator ───────────────────────────── -->
    <div class="step-bar" id="stepBar">
        <div class="step-item">
            <div class="step-circle active" id="sc1">1</div>
            <span class="step-label active" id="sl1">Profil & Jadwal</span>
        </div>
        <div class="step-line" id="line1"></div>
        <div class="step-item">
            <div class="step-circle" id="sc2">2</div>
            <span class="step-label" id="sl2">Fasilitas</span>
        </div>
        <div class="step-line" id="line2"></div>
        <div class="step-item">
            <div class="step-circle" id="sc3">3</div>
            <span class="step-label" id="sl3">Pembayaran</span>
        </div>
        <div class="step-line" id="line3"></div>
        <div class="step-item">
            <div class="step-circle" id="sc4">4</div>
            <span class="step-label" id="sl4">Konfirmasi</span>
        </div>
    </div>

    <!-- ── FORM ─────────────────────────────────────── -->
    <form id="formPesan" method="POST" action="{{ url('pesan-kamar') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id_kamar"   value="{{ $id_kamar }}">
        <input type="hidden" name="tambah_wifi" id="inp_wifi"    value="0">
        <input type="hidden" name="id_fasilitas_wifi" value="{{ $id_fasilitas_wifi ?? '' }}">
        <input type="hidden" name="metode_bayar" id="inp_metode" value="">
        <input type="hidden" name="detail_bayar" id="inp_detail" value="">

        <!-- ══════════════════════════════════════════
             STEP 1 — Data Pemesan Lengkap
        ══════════════════════════════════════════ -->
        <div class="step-panel active" id="panel1">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 text-base mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">person_pin</span>
                    Data Identitas Penghuni (Sesuai Database)
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required
                               value="{{ htmlspecialchars($user['nama_lengkap'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" name="nik" required maxlength="16" placeholder="Masukkan 16 digit NIK"
                               value="{{ htmlspecialchars($user['nik'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">No. WhatsApp / HP</label>
                        <input type="text" name="no_hp" required placeholder="Contoh: 082117125815"
                               value="{{ htmlspecialchars($user['no_hp'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                    
                    <!-- INPUT BARU: JENIS KELAMIN -->
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" required
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ (isset($user['jenis_kelamin']) && ($user['jenis_kelamin'] === 'L' || $user['jenis_kelamin'] === 'Laki-laki')) ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ (isset($user['jenis_kelamin']) && ($user['jenis_kelamin'] === 'P' || $user['jenis_kelamin'] === 'Perempuan')) ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Status Pengguna</label>
                        <select name="status_pengguna" id="status_pengguna" required onchange="toggleCivitasField()"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                            <option value="mahasiswa" {{ ($user['status_pengguna'] ?? '') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="non_mahasiswa" {{ ($user['status_pengguna'] ?? '') === 'non_mahasiswa' ? 'selected' : '' }}>Pekerja / Non-Mahasiswa</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2" id="univ_container">
                        <label id="label_univ" class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Nama Universitas / Perusahaan</label>
                        <input type="text" name="universitas" id="universitas" placeholder="Nama Kampus atau Tempat Kerja"
                               value="{{ htmlspecialchars($user['universitas'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Alamat Asal (Sesuai KTP)</label>
                        <textarea name="alamat_asal" required rows="2" placeholder="Tuliskan alamat lengkap asal Anda..."
                                  class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none">{{ htmlspecialchars($user['alamat_asal'] ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Input Foto KTP -->
                <div class="mt-4">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Foto KTP / Kartu Identitas</label>
                    <div class="upload-zone" id="zoneKtp" onclick="document.getElementById('foto_ktp').click()">
                        <div id="ktpPlaceholder">
                            <span class="material-symbols-outlined text-gray-400 text-[32px] mb-1 block">badge</span>
                            <p class="text-xs font-semibold text-gray-500">Upload Foto KTP Anda</p>
                            <p class="text-[10px] text-gray-400">Format JPG/PNG (Maks 5MB)</p>
                        </div>
                        <div id="ktpPreview" class="hidden">
                            <span class="material-symbols-outlined text-green-500 text-[28px] mb-1 block">check_circle</span>
                            <p class="text-xs font-bold text-green-700" id="ktpFilename">—</p>
                        </div>
                    </div>
                    <input type="file" id="foto_ktp" name="foto_ktp" accept=".jpg,.jpeg,.png" class="hidden" onchange="previewKtp(this)">
                    <?php if(!empty($user['foto_ktp'])): ?>
                        <p class="text-[11px] text-blue-600 mt-1 italic">✓ KTP Anda sudah tersimpan di sistem sebelumnya.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 text-base mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">calendar_month</span>
                    Jadwal Sewa
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Tanggal Mulai Masuk</label>
                        <input type="date" name="tanggal_mulai" id="tgl_mulai" required
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1 block">Lama Sewa</label>
                        <select name="lama_sewa" id="lama_sewa" required
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                            <option value="1">1 Bulan</option>
                            <option value="3">3 Bulan</option>
                            <option value="6">6 Bulan</option>
                            <option value="12" selected>12 Bulan (1 Tahun)</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 p-4 bg-blue-50 rounded-xl border border-blue-100">
                    <p class="text-xs text-blue-600 font-semibold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">info</span>
                        Tanggal keluar estimasi: <span id="tgl_keluar_preview" class="font-bold">—</span>
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 text-base mb-3 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">notes</span>
                    Catatan Tambahan <span class="text-gray-400 font-normal text-xs">(opsional)</span>
                </h2>
                <textarea name="catatan_penyewa" rows="3" placeholder="Misal: saya membawa kendaraan roda dua, rencana pindahan sore hari, dll."
                          class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none"></textarea>
            </div>

            <div class="flex justify-end">
                <button type="button" onclick="nextStep(2)"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl flex items-center gap-2 shadow-md transition-all active:scale-95">
                    Lanjut <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>
        </div>

        <!-- ══════════════════════════════════════════
             STEP 2 — Pilih Fasilitas Tambahan (WiFi)
        ══════════════════════════════════════════ -->
        <div class="step-panel" id="panel2">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 text-base mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">wifi</span>
                    Tambahan Fasilitas Opsional
                </h2>
                <p class="text-xs text-gray-400 mb-6">Fasilitas utama kamar kos sudah bawaan standar. Anda bisa memilih layanan internet tambahan berikut ini:</p>

                <!-- WiFi Toggle Card -->
                <div id="wifiCard" onclick="toggleWifi()"
                     class="flex items-center gap-4 p-5 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer transition-all hover:border-blue-300 bg-gray-50 hover:bg-blue-50/40">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">wifi</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">Wi-Fi Premium Internet</p>
                        <p class="text-xs text-gray-500">Akses kuota unlimited berkecepatan tinggi</p>
                        <p class="text-xs font-bold text-blue-600 mt-1">+{{ $harga_wifi_fmt }} / bulan</p>
                    </div>
                    <div id="wifiToggle" class="w-12 h-6 bg-gray-300 rounded-full relative transition-all shrink-0 select-none">
                        <div id="wifiThumb" class="absolute w-5 h-5 bg-white rounded-full top-0.5 left-0.5 shadow transition-all"></div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan kalkulasi biaya bulanan -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h3 class="font-bold text-gray-900 text-sm mb-4">Estimasi Rincian Biaya</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Sewa kamar</span>
                        <span class="font-semibold">{{ $harga_sewa_fmt }} / bln</span>
                    </div>
                    <div class="flex justify-between text-gray-400 text-xs" id="wifiRow" style="display:none!important">
                        <span>Layanan Wi-Fi (Fasilitas Tambahan)</span>
                        <span>+{{ $harga_wifi_fmt }} / bln</span>
                    </div>
                    <div class="border-t border-gray-100 pt-2 flex justify-between font-bold text-gray-900">
                        <span>Total per Bulan</span>
                        <span id="totalPerBulan" class="text-blue-600">{{ $harga_sewa_fmt }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400">
                        <span>Durasi sewa (<span id="lamaSewaLabel">1</span> bulan)</span>
                        <span id="totalKeseluruhan" class="font-bold text-gray-600"></span>
                    </div>
                </div>
            </div>

            <div class="flex justify-between">
                <button type="button" onclick="nextStep(1)"
                        class="bg-white border border-gray-300 text-gray-700 font-bold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-gray-50 transition-all">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali
                </button>
                <button type="button" onclick="nextStep(3)"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl flex items-center gap-2 shadow-md transition-all active:scale-95">
                    Lanjut <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>
        </div>

        <!-- ══════════════════════════════════════════
             STEP 3 — Pembayaran & Upload Bukti
        ══════════════════════════════════════════ -->
        <div class="step-panel" id="panel3">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 text-base mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">payments</span>
                    Metode Pembayaran
                </h2>

                <div class="flex gap-2 mb-5">
                    <button type="button" class="pay-tab active" id="tab-transfer" onclick="switchPayTab('transfer')">
                        <span class="material-symbols-outlined align-middle text-[16px] mr-1">account_balance</span> Transfer Bank
                    </button>
                    <button type="button" class="pay-tab" id="tab-ewallet" onclick="switchPayTab('ewallet')">
                        <span class="material-symbols-outlined align-middle text-[16px] mr-1">qr_code_scanner</span> E-Wallet / QRIS
                    </button>
                </div>

                <!-- LIST TRANSFER BANK -->
                <div id="section-transfer">
                    <p class="text-xs text-gray-400 mb-3">Pilih rekening tujuan transfer:</p>
                    <div class="space-y-3">
                        <?php foreach ($rekening as $i => $rek): ?>
                        <div class="bank-card {{ $i===0?'selected':'' }}"
                             onclick="selectBank(this, '{{ $rek['bank'] }}', '{{ $rek['no'] }}')"
                             data-bank="{{ $rek['bank'] }}" data-no="{{ $rek['no'] }}">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-8 flex items-center justify-center shrink-0">
                                    <img src="{{ $rek['logo'] }}" alt="{{ $rek['bank'] }}" class="max-h-full max-w-full object-contain">
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $rek['bank'] }}</p>
                                    <p class="text-xs text-gray-500 font-mono">{{ $rek['no'] }} — {{ $rek['nama'] }}</p>
                                </div>
                                <span class="ml-auto material-symbols-outlined text-blue-600 text-[20px] check-icon {{ $i===0?'':'opacity-0' }}">check_circle</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- LIST E-WALLET / QRIS -->
                <div id="section-ewallet" class="hidden">
                    <p class="text-xs text-gray-400 mb-3">Pilih platform e-wallet / QRIS:</p>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                        <?php foreach ($ewallet as $ew): ?>
                        <div class="ewallet-card"
                             onclick="selectEwallet(this, '{{ $ew['nama'] }}', '{{ $ew['no'] }}', {{ $ew['is_qris'] ? 'true' : 'false' }}, '{{ $ew['qris_image'] ?? '' }}')"
                             data-nama="{{ $ew['nama'] }}">
                            <div class="h-10 w-full mb-2 flex items-center justify-center">
                                <img src="{{ $ew['logo'] }}" alt="{{ $ew['nama'] }}" class="max-h-full max-w-full object-contain">
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-gray-800">{{ $ew['nama'] }}</p>
                                <?php if ($ew['no']): ?>
                                <p class="text-[9px] text-gray-500 font-mono mt-1">{{ $ew['no'] }}</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Tempat tampung display informasi QRIS dinamis -->
                    <div id="ewallet-info" class="hidden mt-4 p-4 bg-blue-50 rounded-xl border border-blue-100 transition-all">
                        <div id="ewallet-text-info">
                            <p class="text-xs font-bold text-blue-700 mb-1">Transfer ke:</p>
                            <p class="text-sm font-mono font-bold text-blue-900" id="ewallet-no"></p>
                            <p class="text-xs text-blue-600" id="ewallet-nama"></p>
                        </div>
                        
                        <!-- Area Desain QR Code Otomatis -->
                        <div id="qris-display-container" class="hidden flex flex-col items-center justify-center py-4 bg-white rounded-xl border border-gray-200 mt-2 p-4 shadow-sm">
                            <p class="text-xs font-bold text-gray-700 mb-2 uppercase tracking-wider">Scan QRIS Resmi Kosan Patra</p>
                            <div class="w-48 h-48 border border-gray-100 p-2 rounded-lg bg-gray-50 flex items-center justify-center">
                                <img id="qris-image-target" src="" alt="QRIS Code Kosan Patra" class="max-w-full max-h-full object-contain">
                            </div>
                            <p class="text-[10px] text-gray-400 mt-2 text-center">Silakan simpan/screenshot kode QR di atas untuk melakukan pembayaran melalui e-wallet.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <p class="text-xs font-bold text-amber-700 mb-1">Nominal yang Harus Dibayar (Bulan Pertama)</p>
                    <p class="text-xl font-extrabold text-amber-900" id="nominalBayar">—</p>
                </div>
            </div>

            <!-- Upload Bukti Transfer -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 text-base mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">upload_file</span>
                    Upload Bukti Transaksi Pembayaran
                </h2>
                <div class="upload-zone" id="uploadZone" onclick="document.getElementById('bukti_bayar').click()">
                    <div id="uploadPlaceholder">
                        <span class="material-symbols-outlined text-gray-400 text-[40px] mb-2 block">cloud_upload</span>
                        <p class="text-sm font-semibold text-gray-500">Klik atau seret file transaksi ke sini</p>
                        <p class="text-xs text-gray-400 mt-1">Format gambar JPG/PNG/PDF — maks. 5MB</p>
                    </div>
                    <div id="uploadPreview" class="hidden">
                        <span class="material-symbols-outlined text-green-500 text-[36px] mb-2 block">check_circle</span>
                        <p class="text-sm font-bold text-green-700" id="uploadFilename">—</p>
                    </div>
                </div>
                <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="previewUpload(this)">
            </div>

            <div class="flex justify-between">
                <button type="button" onclick="nextStep(2)"
                        class="bg-white border border-gray-300 text-gray-700 font-bold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-gray-50 transition-all">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali
                </button>
                <button type="button" onclick="goToConfirm()"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl flex items-center gap-2 shadow-md transition-all active:scale-95">
                    Lanjut <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>
        </div>

        <!-- ══════════════════════════════════════════
             STEP 4 — Finalisasi Ringkasan & Kirim
        ══════════════════════════════════════════ -->
        <div class="step-panel" id="panel4">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 text-base mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-[20px]">fact_check</span>
                    Validasi Akhir Data Pemesanan
                </h2>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Kamar Rekomendasi</span>
                        <span class="font-bold text-gray-900">{{ htmlspecialchars($kamar['kode_kamar']) }} — {{ htmlspecialchars($kamar['nama_gedung']) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Nama Penghuni</span>
                        <span class="font-bold text-gray-900" id="sum_nama">—</span>
                    </div>
                    <!-- FIELD RINGKASAN BARU: GENDER -->
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Jenis Kelamin</span>
                        <span class="font-bold text-gray-900" id="sum_jk">—</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">NIK Pemesan</span>
                        <span class="font-bold text-gray-900" id="sum_nik">—</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Tanggal Mulai Masuk</span>
                        <span class="font-bold text-gray-900" id="sum_tgl_masuk">—</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Fasilitas Tambahan (Wi-Fi)</span>
                        <span id="sum_wifi" class="font-bold">—</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Metode Bayar</span>
                        <span class="font-bold text-gray-900" id="sum_metode">—</span>
                    </div>
                    <div class="flex justify-between py-3 bg-blue-50 rounded-xl px-3 mt-2">
                        <span class="font-bold text-gray-900">Total Tagihan Bulan Pertama</span>
                        <span class="font-extrabold text-blue-600 text-base" id="sum_total">—</span>
                    </div>
                </div>
            </div>

            <label class="flex items-start gap-3 mb-6 cursor-pointer">
                <input type="checkbox" id="cbSetuju" class="mt-0.5 w-4 h-4 accent-blue-600" required>
                <span class="text-sm text-gray-600">
                    Saya menyatakan semua data identitas yang dimasukkan sudah valid sesuai dengan database sistem Kosan Patra.
                </span>
            </label>

            <div class="flex justify-between">
                <button type="button" onclick="nextStep(3)"
                        class="bg-white border border-gray-300 text-gray-700 font-bold px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-gray-50 transition-all">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali
                </button>
                <button type="submit" id="btnSubmit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-3 rounded-xl flex items-center gap-2 shadow-md transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                    Kirim Pemesanan
                </button>
            </div>
        </div>

    </form>
</div>

<script>
// ── State Management ──────────────────────────────────
let currentStep  = 1;
let wifiAktif    = false;
let activePayTab = 'transfer';
let selectedBank = { bank: '{{ $rekening[0]['bank'] }}', no: '{{ $rekening[0]['no'] }}' };
let selectedEwallet = null;

const hargaSewa = {{ $harga_sewa }};
const hargaWifi = {{ $harga_wifi }};

// Dynamically handle label text switching
function toggleCivitasField() {
    const status = document.getElementById('status_pengguna').value;
    const label = document.getElementById('label_univ');
    const input = document.getElementById('universitas');
    if (status === 'mahasiswa') {
        label.textContent = "Nama Universitas / Perguruan Tinggi";
        input.placeholder = "Contoh: Universitas Diponegoro";
    } else {
        label.textContent = "Nama Perusahaan / Bidang Pekerjaan";
        input.placeholder = "Contoh: PT. Adhi Karya (Persero) / Wirausaha";
    }
}
document.addEventListener("DOMContentLoaded", toggleCivitasField);

// ── Step Navigation ───────────────────────────────────
function nextStep(step) {
    if (step > currentStep && !validateStep(currentStep)) return;

    document.getElementById('panel' + currentStep).classList.remove('active');
    document.getElementById('panel' + step).classList.add('active');

    for (let i = 1; i <= 4; i++) {
        const sc = document.getElementById('sc' + i);
        const sl = document.getElementById('sl' + i);
        sc.className = 'step-circle';
        sl.className = 'step-label';
        if (i < step)       { sc.classList.add('done');   sl.classList.add('done');   sc.innerHTML = '✓'; }
        else if (i === step){ sc.classList.add('active');  sl.classList.add('active'); sc.innerHTML = i; }
        else                { sc.innerHTML = i; }
    }
    for (let i = 1; i <= 3; i++) {
        const ln = document.getElementById('line' + i);
        ln.className = 'step-line' + (i < step ? ' done' : '');
    }

    currentStep = step;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function validateStep(step) {
    if (step === 1) {
        const nama = document.querySelector('[name=nama_lengkap]').value.trim();
        const nik  = document.querySelector('[name=nik]').value.trim();
        const hp   = document.querySelector('[name=no_hp]').value.trim();
        const jk   = document.getElementById('jenis_kelamin').value; // Ambil nilai gender
        const tgl  = document.getElementById('tgl_mulai').value;
        const alamat = document.querySelector('[name=alamat_asal]').value.trim();
        
        if (!nama || !nik || !hp || !jk || !tgl || !alamat) { 
            alert('Harap lengkapi semua data wajib pada kolom identitas database.'); 
            return false; 
        }
        if (nik.length < 16) {
            alert('Nomor NIK harus berjumlah 16 digit sesuai ketentuan.');
            return false;
        }

        // VALIDASI CERDAS: Aturan Gedung vs Jenis Kelamin Pendaftar
        const aturanGedung = "{{ strtolower($kamar['jenis_kelamin']) }}";
        if (aturanGedung === 'putra' && jk === 'P') {
            alert('Maaf, kamar ini berada di Gedung Khusus Putra. Jenis kelamin Anda tidak sesuai.');
            return false;
        }
        if (aturanGedung === 'putri' && jk === 'L') {
            alert('Maaf, kamar ini berada di Gedung Khusus Putri. Jenis kelamin Anda tidak sesuai.');
            return false;
        }
    }
    if (step === 3) {
        const file = document.getElementById('bukti_bayar').files[0];
        if (!file) { alert('Harap lampirkan foto/berkas bukti pembayaran.'); return false; }
    }
    return true;
}

// Preview Upload KTP
function previewKtp(input) {
    const file = input.files[0];
    if (!file) return;
    document.getElementById('ktpPlaceholder').classList.add('hidden');
    document.getElementById('ktpPreview').classList.remove('hidden');
    document.getElementById('ktpFilename').textContent = file.name;
}

// ── Tanggal Keluar Preview ────────────────────────────
function updateTglKeluar() {
    const tglMulai = document.getElementById('tgl_mulai').value;
    const lama     = parseInt(document.getElementById('lama_sewa').value);
    if (!tglMulai) return;

    const d = new Date(tglMulai);
    d.setMonth(d.getMonth() + lama);
    const opts = { day:'numeric', month:'long', year:'numeric' };
    document.getElementById('tgl_keluar_preview').textContent = d.toLocaleDateString('id-ID', opts);
    updateTotal();
}
document.getElementById('tgl_mulai').addEventListener('change', updateTglKeluar);
document.getElementById('lama_sewa').addEventListener('change', updateTglKeluar);

// ── WiFi Activation Switch ────────────────────────────
function toggleWifi() {
    wifiAktif = !wifiAktif;
    const card   = document.getElementById('wifiCard');
    const toggle = document.getElementById('wifiToggle');
    const thumb  = document.getElementById('wifiThumb');
    const row    = document.getElementById('wifiRow');

    document.getElementById('inp_wifi').value = wifiAktif ? '1' : '0';

    if (wifiAktif) {
        card.classList.add('border-blue-400','bg-blue-50/60');
        card.classList.remove('border-gray-200','bg-gray-50');
        toggle.style.background = '#0062cc';
        thumb.style.transform   = 'translateX(24px)';
        row.style.setProperty('display','flex','important');
    } else {
        card.classList.remove('border-blue-400','bg-blue-50/60');
        card.classList.add('border-gray-200','bg-gray-50');
        toggle.style.background = '#d1d5db';
        thumb.style.transform   = 'translateX(0)';
        row.style.setProperty('display','none','important');
    }
    updateTotal();
}

function updateTotal() {
    const lama  = parseInt(document.getElementById('lama_sewa').value) || 1;
    const total = hargaSewa + (wifiAktif ? hargaWifi : 0);
    const fmt   = n => 'Rp ' + n.toLocaleString('id-ID');

    document.getElementById('totalPerBulan').textContent   = fmt(total);
    document.getElementById('lamaSewaLabel').textContent   = lama;
    document.getElementById('totalKeseluruhan').textContent = '= ' + fmt(total * lama);
    document.getElementById('nominalBayar').textContent    = fmt(total);
}
updateTotal();

// ── Payment Logics ────────────────────────────────────
function switchPayTab(tab) {
    activePayTab = tab;
    document.getElementById('tab-transfer').classList.toggle('active', tab === 'transfer');
    document.getElementById('tab-ewallet').classList.toggle('active', tab === 'ewallet');
    document.getElementById('section-transfer').classList.toggle('hidden', tab !== 'transfer');
    document.getElementById('section-ewallet').classList.toggle('hidden', tab !== 'ewallet');

    if (tab === 'transfer') {
        document.getElementById('inp_metode').value = 'transfer';
        document.getElementById('inp_detail').value = selectedBank.bank + ' — ' + selectedBank.no;
    } else {
        document.getElementById('inp_metode').value = 'ewallet';
        document.getElementById('inp_detail').value = selectedEwallet ? selectedEwallet.nama : '';
    }
}
switchPayTab('transfer');

function selectBank(el, bank, no) {
    document.querySelectorAll('.bank-card').forEach(c => {
        c.classList.remove('selected');
        c.querySelector('.check-icon').classList.add('opacity-0');
    });
    el.classList.add('selected');
    el.querySelector('.check-icon').classList.remove('opacity-0');
    selectedBank = { bank, no };
    document.getElementById('inp_metode').value = 'transfer';
    document.getElementById('inp_detail').value = bank + ' — ' + no;
}

function selectEwallet(el, nama, no, isQris, qrisImage) {
    document.querySelectorAll('.ewallet-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    selectedEwallet = { nama, no };
    document.getElementById('inp_metode').value = 'ewallet';
    document.getElementById('inp_detail').value = nama + (no ? ' — ' + no : '');

    const info = document.getElementById('ewallet-info');
    const textInfo = document.getElementById('ewallet-text-info');
    const qrisDisplay = document.getElementById('qris-display-container');
    const qrisImgTarget = document.getElementById('qris-image-target');
    
    info.classList.remove('hidden');

    if (isQris) {
        textInfo.classList.add('hidden');
        qrisDisplay.classList.remove('hidden');
        qrisImgTarget.src = qrisImage;
    } else {
        textInfo.classList.remove('hidden');
        qrisDisplay.classList.add('hidden');
        document.getElementById('ewallet-no').textContent   = no;
        document.getElementById('ewallet-nama').textContent = 'a.n. Kosan Patra — ' + nama;
    }
}

function previewUpload(input) {
    const file = input.files[0];
    if (!file) return;
    document.getElementById('uploadPlaceholder').classList.add('hidden');
    document.getElementById('uploadPreview').classList.remove('hidden');
    document.getElementById('uploadFilename').textContent = file.name;
    document.getElementById('uploadZone').classList.add('has-file');
}

// ── Summary Confirmation Bind ─────────────────────────
function goToConfirm() {
    if (!validateStep(3)) return;

    const total  = hargaSewa + (wifiAktif ? hargaWifi : 0);
    const fmt    = n => 'Rp ' + n.toLocaleString('id-ID');
    const tgl    = document.getElementById('tgl_mulai').value;
    const tglFmt = tgl ? new Date(tgl).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'}) : '—';
    const metode = activePayTab === 'transfer' ? 'Transfer ' + selectedBank.bank : 'E-Wallet — ' + (selectedEwallet?.nama || '—');
    const jkFmt  = document.getElementById('jenis_kelamin').value === 'L' ? 'Laki-laki' : 'Perempuan';

    document.getElementById('sum_nama').textContent      = document.querySelector('[name=nama_lengkap]').value;
    document.getElementById('sum_nik').textContent       = document.querySelector('[name=nik]').value;
    document.getElementById('sum_jk').textContent        = jkFmt; // Tampilkan di konfirmasi
    document.getElementById('sum_tgl_masuk').textContent = tglFmt;
    document.getElementById('sum_wifi').textContent      = wifiAktif ? '✓ Aktif (+ ' + fmt(hargaWifi) + '/bln)' : '✗ Tidak Diaktifkan';
    document.getElementById('sum_wifi').className        = wifiAktif ? 'font-bold text-blue-600' : 'font-bold text-gray-400';
    document.getElementById('sum_metode').textContent    = metode;
    document.getElementById('sum_total').textContent     = fmt(total);

    nextStep(4);
}

document.getElementById('formPesan').addEventListener('submit', function(e) {
    if (!document.getElementById('cbSetuju').checked) {
        e.preventDefault();
        alert('Centang konfirmasi data sebelum submit.');
        return;
    }
    document.getElementById('btnSubmit').disabled = true;
    document.getElementById('btnSubmit').innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">refresh</span> Memproses...';
});
</script>
@endsection
