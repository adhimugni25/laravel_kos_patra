@extends('layouts.user')

@section('title', 'Kosan Patra - Hunian Eksklusif di area Kuningan')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endpush

@section('content')
<!-- ── HERO SECTION ──────────────────────────────────── -->
<section class="relative h-[600px] flex items-center justify-center overflow-hidden">
    <img class="slide-img absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out opacity-100"
         src="https://lh3.googleusercontent.com/aida-public/AB6AXuAQAvZqLp6-Yi_02g1tGIfOq0WQF7N138aSKTB6rIwMx9oQhLOGtKBEn__CjfeCks-vQIyveYTlmQLXf_VKUPmrBL6F8vNh-ycQIYBrW_TiCPK68HNPVqnHEocKaBWEC0ZBUhbn8O8Gb9YSyl_9cWE5Mqnp4EFhvk6iPXRnLmgjfgLlDxQIcUpvhpYff9Cgx7ayr9q3RZvHNgtuguPLWVvoSybGtMhO29nrkNS3H3hgPFSXnlN94KPIt7YqWRxSflURAamdQz9nZJI"
         alt="Hero 1">
    <img class="slide-img absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out opacity-0"
         src="{{ asset('Assets/img/beground1.jpeg') }}" alt="Hero 2">
    <img class="slide-img absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out opacity-0"
         src="{{ asset('Assets/img/background2.jpeg') }}" alt="Hero 3">

    <div class="absolute inset-0 bg-gradient-to-r from-on-background/60 to-transparent"></div>

    <div class="relative z-10 w-full max-w-container-max px-gutter">
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 text-white/80 mb-2">
                <span class="material-symbols-outlined text-[20px]">location_on</span>
                <span class="font-label-md">Cijoho, Kec. Kuningan, Kabupaten Kuningan</span>
            </div>
            <h1 class="font-h1 text-h1 text-white mb-md">
                Kosan Patra: Hunian Eksklusif di area Kuningan
            </h1>
            <p class="font-body-lg text-body-lg text-white/90 mb-lg">
                Nikmati kenyamanan tinggal di hunian modern dengan fasilitas mumpuni dan keamanan 24 jam.
                Pilihan terbaik bagi profesional muda dan mahasiswa.
            </p>
            <div class="flex flex-wrap gap-md">
                <a href="{{ Auth::check() ? route('survei.create') : url('login?redirect_to=survei') }}" 
                   class="bg-blue-600 text-white px-6 py-4 rounded-lg font-bold flex items-center justify-center gap-2 shadow-lg transition-all hover:bg-blue-700">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Jadwalkan Survey
                </a>
                <a href="https://wa.me/6282117125815" target="_blank" rel="noopener noreferrer"
                   class="bg-white/20 backdrop-blur-md text-white border border-white/30 px-6 py-4 rounded-lg font-label-md scale-98 transition-all hover:bg-white/30 flex items-center justify-center gap-2 whitespace-nowrap">
                    <span class="material-symbols-outlined !text-[22px] !leading-none align-middle">mail</span>
                    <span class="!leading-none">Hubungi Admin</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ── FASILITAS UMUM ────────────────────────────────── -->
<section class="max-w-container-max mx-auto px-gutter mt-xl">
    <div class="text-center mb-lg">
        <h2 class="font-h2 text-h2 text-on-surface">Fasilitas Umum Terlengkap</h2>
        <p class="text-on-surface-variant font-body-md mt-2">
            Kami menyediakan berbagai fasilitas untuk menunjang kenyamanan dan produktivitas Anda.
        </p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-md">
        @foreach ($facilities as $facility)
        <div class="bg-surface-container-low p-md rounded-xl text-center border border-outline-variant/30 hover:border-primary/30 transition-all group">
            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-3 group-hover:bg-primary group-hover:text-white transition-all">
                <span class="material-symbols-outlined">{{ $facility['icon'] }}</span>
            </div>
            <h3 class="font-label-md text-on-surface">{{ $facility['title'] }}</h3>
            <p class="text-caption text-on-surface-variant">{{ $facility['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>

<!-- ── PILIHAN KAMAR (Dinamis dari DB) ──────────────── -->
<section class="max-w-container-max mx-auto px-gutter mt-xl">

    <div class="flex items-center justify-between mb-md">
        <div>
            <h2 class="font-h2 text-h2 text-on-surface">Pilihan Kamar</h2>
            <p class="text-on-surface-variant font-body-md mt-1">
                Pilih kamar yang paling sesuai dengan kebutuhan Anda.
            </p>
        </div>
        <a href="{{ url('pilihan-kamar') }}"
           class="hidden sm:flex items-center gap-1.5 text-sm font-bold text-primary hover:underline shrink-0">
            Lihat Semua
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>

    @if (empty($preview_rooms))
        <!-- Fallback jika DB kosong -->
        <div class="col-span-3 text-center py-16 bg-white border border-gray-200 rounded-2xl">
            <span class="material-symbols-outlined text-gray-300 text-[48px] mb-2">inventory_2</span>
            <p class="text-gray-500 font-medium">Belum ada kamar tersedia saat ini.</p>
        </div>
    @else

    <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
        @foreach ($preview_rooms as $idx => $room)
            @php
                $gedung_kode  = strtoupper($room['kode_gedung'] ?? '');
                $tipe         = $tipe_by_gedung[$gedung_kode]  ?? 'Standard';
                $fasilitas    = $fasilitas_by_tipe[$tipe]       ?? $fasilitas_by_tipe['Standard'];
                $badge_class  = $badge_by_tipe[$tipe]           ?? 'bg-gray-600 text-white';
                $harga_format = 'Rp ' . number_format((float)$room['harga_sewa'], 0, ',', '.');

                // Foto: prioritas foto_khusus → lokal → default
                $foto = $foto_default;
                if (!empty($room['foto_khusus'])) {
                    $foto = asset($room['foto_khusus']);
                } else {
                    $kode_bersih = strtolower($gedung_kode);
                    if (in_array($kode_bersih, ['a','b','c','d'])) {
                        $foto = asset("Assets/img/kamar/gedung_{$kode_bersih}.png");
                    }
                }

                // Ambil maks 3 ikon fasilitas untuk preview
                $preview_icons = array_slice($fasilitas, 0, 3);
            @endphp

        <div class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">

            <!-- Gambar -->
            <div class="relative overflow-hidden bg-gray-100" style="aspect-ratio:4/3">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                     src="{{ $foto }}"
                     onerror="this.src='{{ $foto_default }}'"
                     alt="Kamar {{ $room['kode_kamar'] }}">

                <!-- Harga -->
                <div class="absolute bottom-3 left-3 bg-[#0062cc] text-white px-3 py-1 rounded-lg font-bold text-xs">
                    {{ $harga_format }}<span class="text-[10px] font-normal"> / bln</span>
                </div>

                <!-- Kode kamar -->
                <div class="absolute top-3 right-3 bg-gray-900/75 backdrop-blur-sm text-white px-2.5 py-1 rounded-lg text-xs font-bold">
                    {{ $room['kode_kamar'] }}
                </div>
            </div>

            <!-- Konten -->
            <div class="p-4 flex flex-col flex-1">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="text-[10px] uppercase font-extrabold text-gray-400 mb-0.5">
                            {{ $room['nama_gedung'] }}
                        </p>
                        <h3 class="font-bold text-gray-900 text-sm leading-tight">
                            Kamar {{ $room['kode_kamar'] }}
                            <span class="text-gray-400 font-normal">({{ $tipe }})</span>
                        </h3>
                    </div>
                    <span class="text-[10px] font-bold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full shrink-0">
                        ● Tersedia
                    </span>
                </div>

                <!-- Fasilitas preview -->
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach ($preview_icons as $fsl)
                        <span class="flex items-center gap-1 text-[9px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded">
                            <span class="material-symbols-outlined text-[11px]">{{ $icon_fasilitas[$fsl] ?? 'check' }}</span>
                            {{ $fsl }}
                        </span>
                    @endforeach
                    @if (count($fasilitas) > 3)
                        <span class="text-[9px] bg-gray-100 text-gray-400 px-2 py-0.5 rounded">
                            +{{ count($fasilitas) - 3 }} lainnya
                        </span>
                    @endif
                </div>

                <!-- Catatan / quote -->
                @if (!empty($room['catatan_kondisi']))
                    <p class="text-[11px] text-amber-600 italic line-clamp-1 flex items-start gap-1 mb-3">
                        <span class="material-symbols-outlined text-[13px] mt-0.5">info</span>
                        {{ $room['catatan_kondisi'] }}
                    </p>
                @else
                    <p class="text-[11px] text-gray-400 italic line-clamp-1 mb-3">
                        "Bersih, nyaman, dan strategis untuk mahasiswa."
                    </p>
                @endif

                <!-- Tombol -->
                <div class="flex items-center justify-between pt-2 border-t border-gray-100 mt-auto">
                    <a href="{{ url('detail-kamar/'.$room['id_kamar']) }}"
                       class="text-xs font-bold text-[#0062cc] hover:underline">
                        Lihat Detail
                    </a>
                    <a href="{{ Auth::check() ? url('pesan-kamar/'.$room['id_kamar']) : url('login?redirect_to=pilihan_kamar') }}"
                       class="bg-gray-900 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg hover:bg-[#0062cc] transition-colors">
                        Pesan
                    </a>
                </div>
            </div>
        </div>

        @endforeach
    </div>

    <!-- Tombol lihat semua (mobile) -->
    <div class="mt-5 text-center sm:hidden">
        <a href="{{ url('pilihan-kamar') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 text-gray-700 text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-gray-50 transition-all shadow-sm">
            <span class="material-symbols-outlined text-[18px]">grid_view</span>
            Lihat Semua Kamar
        </a>
    </div>

    @endif
</section>

<!-- ── LOKASI STRATEGIS ──────────────────────────────── -->
<section class="max-w-container-max mx-auto px-gutter mt-xl">
    <div class="bg-surface-container rounded-2xl p-md md:p-xl flex flex-col md:flex-row gap-lg items-center">
        <div class="flex-1 space-y-md">
            <h2 class="font-h2 text-h2 text-on-surface">Lokasi Strategis</h2>
            <p class="text-on-surface-variant font-body-md">
                Kosan Patra menawarkan kenyamanan dengan lokasi yang ramah bagi mahasiswa maupun pekerja.
                Akses jalan sangat mudah ditemukan oleh transportasi online, serta dikelilingi oleh berbagai
                fasilitas publik seperti minimarket, kafe, dan tempat makan.
            </p>
            <div class="space-y-sm">
                @foreach ($locations as $location)
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">{{ $location['icon'] }}</span>
                    <span class="text-label-md">{{ $location['text'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        <div class="flex-1 w-full aspect-video rounded-xl overflow-hidden relative z-0">
            <div id="map" class="absolute inset-0 w-full h-full"></div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Logika Peta Leaflet
        const mapContainer = document.getElementById('map');
        if (mapContainer) {
            const map = L.map('map').setView([-6.97316172223297, 108.50157117469591], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            L.marker([-6.97316172223297, 108.50157117469591]).addTo(map)
                .bindPopup('<b>Kosan Patra</b><br>Lokasi Hunian.')
                .openPopup();
        }

        // Logika Slide Gambar Hero
        const slides = document.querySelectorAll('.slide-img');
        if (slides.length > 1) {
            let currentSlide = 0;
            function nextSlide() {
                slides[currentSlide].classList.remove('opacity-100');
                slides[currentSlide].classList.add('opacity-0');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.remove('opacity-0');
                slides[currentSlide].classList.add('opacity-100');
            }
            setInterval(nextSlide, 5000);
        }
    });
</script>
@endpush
