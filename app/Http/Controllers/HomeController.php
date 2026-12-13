<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $facilities = [
            ["icon" => "local_parking", "title" => "Parkir Luas",    "desc" => "Motor & Mobil"],
            ["icon" => "security",      "title" => "Keamanan 24/7",  "desc" => "CCTV & Penjaga"],
            ["icon" => "restaurant",    "title" => "Kantin",          "desc" => "Beragam Pilihan Menu"],
            ["icon" => "mosque",        "title" => "Musala",          "desc" => "Tempat Ibadah Nyaman"],
        ];
        
        $locations = [
            ["icon" => "school",                    "text" => "Dekat dengan area kampus"],
            ["icon" => "two_wheeler",               "text" => "Titik jemput ojol mudah"],
            ["icon" => "local_convenience_store",   "text" => "Selangkah ke fasilitas publik"],
        ];

        $preview_rooms = DB::select("
            SELECT
                k.id_kamar,
                k.kode_kamar,
                k.harga_sewa,
                k.status,
                k.foto_khusus,
                k.catatan_kondisi,
                g.kode_gedung,
                g.nama_gedung,
                g.jenis_kelamin
            FROM kamar k
            JOIN gedung g ON k.id_gedung = g.id_gedung
            WHERE k.status = 'tersedia'
            GROUP BY g.id_gedung
            ORDER BY g.kode_gedung ASC
            LIMIT 3
        ");

        $preview_rooms = json_decode(json_encode($preview_rooms), true);

        $tipe_by_gedung = [
            'A' => 'Deluxe',
            'B' => 'Standard',
            'C' => 'Superior',
            'D' => 'Economy',
        ];
        
        $fasilitas_by_tipe = [
            'Deluxe'   => ['Kamar Mandi Dalam', 'AC', 'WiFi', 'Kasur Queen', 'Lemari Pakaian', 'Meja Belajar'],
            'Standard' => ['Kamar Mandi Dalam', 'AC', 'WiFi', 'Kasur Single', 'Lemari Pakaian'],
            'Superior' => ['Kamar Mandi Luar', 'Kipas Angin', 'WiFi', 'Kasur Single', 'Lemari'],
            'Economy'  => ['Kamar Mandi Luar', 'Kipas Angin', 'WiFi', 'Kasur Single'],
        ];
        
        $icon_fasilitas = [
            'AC'               => 'ac_unit',
            'WiFi'             => 'wifi',
            'Kasur Queen'      => 'bed',
            'Kasur Single'     => 'bed',
            'Lemari Pakaian'   => 'chair',
            'Lemari'           => 'chair',
            'Meja Belajar'     => 'desk',
            'Kamar Mandi Dalam'=> 'bathroom',
            'Kamar Mandi Luar' => 'bathtub',
            'Kipas Angin'      => 'mode_fan',
        ];
        
        $badge_by_tipe = [
            'Deluxe'   => 'bg-blue-600 text-white',
            'Standard' => 'bg-emerald-600 text-white',
            'Superior' => 'bg-violet-600 text-white',
            'Economy'  => 'bg-amber-500 text-white',
        ];
        
        $foto_default = 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=600&q=80';

        return view('user.beranda', compact(
            'facilities', 'locations', 'preview_rooms', 
            'tipe_by_gedung', 'fasilitas_by_tipe', 'icon_fasilitas', 
            'badge_by_tipe', 'foto_default'
        ));
    }

    public function bantuan()
    {
        return view('user.bantuan');
    }

    public function about()
    {
        $info = [
            'nama'      => 'Kos Patra',
            'versi'     => '2.0',
            'platform'  => 'Laravel ' . app()->version() . ' / PHP ' . PHP_VERSION,
            'alamat'    => 'Jln. Cut Nyak Dien, Cijoho, Kuningan, Jawa Barat',
            'whatsapp'  => '0821-1712-5815',
            'email'     => 'admin@kosanpatra.test',
        ];

        $fitur = [
            ['icon' => 'search',            'judul' => 'Pencarian & Detail Kamar', 'deskripsi' => 'Lihat ketersediaan kamar, fasilitas, harga, dan aturan gedung secara transparan.'],
            ['icon' => 'event_available',   'judul' => 'Jadwal Survei',            'deskripsi' => 'Ajukan jadwal kunjungan dan pantau status persetujuannya.'],
            ['icon' => 'assignment_ind',    'judul' => 'Pemesanan Online',         'deskripsi' => 'Pesan kamar setelah identitas lengkap, lengkap dengan bukti pembayaran.'],
            ['icon' => 'receipt_long',      'judul' => 'Kuitansi Digital',         'deskripsi' => 'Kuitansi dapat dilihat dan diunduh dalam format PDF serta diverifikasi lewat QR.'],
            ['icon' => 'admin_panel_settings', 'judul' => 'Panel Admin',           'deskripsi' => 'Kelola kamar, penghuni, pembayaran, pemesanan, dan survei dalam satu tempat.'],
            ['icon' => 'verified_user',     'judul' => 'Keamanan Akun',            'deskripsi' => 'Pembatasan percobaan login, validasi input, dan kontrol akses berbasis peran.'],
        ];

        return view('user.about', compact('info', 'fitur'));
    }
}
