<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function detailKamar($id)
    {
        $id_kamar = $id;
        $gedung = 'DEFAULT';
        $tipe_kamar = "Kamar Standard";
        $lokasi = "Cijoho, Kec. Kuningan, Kabupaten Kuningan";
        $harga_asli = 0;
        $status_kamar = 'tersedia';

        $detail = DB::table('kamar as k')
            ->join('gedung as g', 'k.id_gedung', '=', 'g.id_gedung')
            ->where('k.id_kamar', $id_kamar)
            ->select('k.*', 'g.nama_gedung', 'g.kode_gedung')
            ->first();

        if ($detail) {
            $tipe_kamar = "Kamar " . $detail->kode_kamar;
            $gedung = $detail->kode_gedung;
            $harga_asli = (float) $detail->harga_sewa;
            $status_kamar = $detail->status ?? 'tersedia';
        }

        $fasilitas_tetap = [];
        $harga_wifi = 30000;

        $icon_map = [
            'Kasur & Bantal'    => 'bed',
            'Lemari'            => 'chair',
            'Kamar Mandi Dalam' => 'bathroom',
            'Parkir'            => 'local_parking',
            'Air'               => 'water_drop',
            'WiFi'              => 'wifi',
        ];

        try {
            $fasilitas_db = DB::table('fasilitas')->orderBy('id_fasilitas', 'asc')->get();
            foreach ($fasilitas_db as $fas) {
                $nama = $fas->nama_fasilitas;
                $icon = $icon_map[$nama] ?? 'check_circle';

                if ($nama === 'WiFi') {
                    $harga_wifi = (float) $fas->biaya_tambahan;
                    continue;
                }

                $fasilitas_tetap[] = [
                    'icon' => $icon,
                    'nama' => $nama,
                    'desc' => $fas->keterangan ?? '',
                ];
            }
        } catch (\Exception $e) {
            $fasilitas_tetap = [
                ['icon' => 'bed',           'nama' => 'Kasur & Bantal',    'desc' => 'Sudah termasuk dalam sewa kamar'],
                ['icon' => 'chair',         'nama' => 'Lemari',            'desc' => 'Sudah termasuk dalam sewa kamar'],
                ['icon' => 'bathroom',      'nama' => 'Kamar Mandi Dalam', 'desc' => 'Kloset jongkok, tanpa shower'],
                ['icon' => 'local_parking', 'nama' => 'Parkir',            'desc' => 'Gratis untuk semua penghuni'],
                ['icon' => 'water_drop',    'nama' => 'Air',               'desc' => 'Gratis, tidak ditagihkan'],
            ];
        }

        $harga_wifi_format = 'Rp ' . number_format($harga_wifi, 0, ',', '.');

        $galeri_foto = [
            'A' => [
                'utama'      => asset('Assets/img/kamar/gedung_a.png'),
                'interior_1' => asset('Assets/img/kamar/gedung_a2.png'),
                'interior_2' => asset('Assets/img/kamar/gedung_a3.png'),
            ],
            'B' => [
                'utama'      => asset('Assets/img/kamar/gedung_b.png'),
                'interior_1' => asset('Assets/img/kamar/gedung_b2.png'),
                'interior_2' => asset('Assets/img/kamar/wc1.png'),
            ],
            'C' => [
                'utama'      => asset('Assets/img/kamar/gedung_c.png'),
                'interior_1' => asset('Assets/img/kamar/lemari1.png'),
                'interior_2' => asset('Assets/img/kamar/wc2.png'),
            ],
            'D' => [
                'utama'      => asset('Assets/img/kamar/gedung_d.png'),
                'interior_1' => asset('Assets/img/kamar/lemari2.png'),
                'interior_2' => asset('Assets/img/kamar/wc2.png'),
            ],
            'DEFAULT' => [
                'utama'      => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80',
                'interior_1' => 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?auto=format&fit=crop&w=600&q=80',
                'interior_2' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        $foto_aktif = $galeri_foto[$gedung] ?? $galeri_foto['DEFAULT'];

        $statusLabel = match($status_kamar) {
            'tersedia'    => ['text' => 'Tersedia',  'class' => 'text-green-600'],
            'dipesan'     => ['text' => 'Dipesan',   'class' => 'text-amber-600'],
            'maintenance' => ['text' => 'Perbaikan', 'class' => 'text-red-500'],
            default       => ['text' => 'Terisi',    'class' => 'text-gray-500'],
        };

        return view('user.detail_kamar', compact(
            'id_kamar', 'gedung', 'tipe_kamar', 'lokasi', 'harga_asli', 'status_kamar',
            'fasilitas_tetap', 'harga_wifi_format', 'foto_aktif', 'statusLabel'
        ));
    }

    public function pesanKamar($id)
    {
        $id_kamar = (int) $id;
        $id_user = auth()->id();

        $kamar = DB::table('kamar as k')
            ->join('gedung as g', 'k.id_gedung', '=', 'g.id_gedung')
            ->where('k.id_kamar', $id_kamar)
            ->where('k.status', 'tersedia')
            ->select('k.*', 'g.nama_gedung', 'g.kode_gedung', 'g.jenis_kelamin')
            ->first();

        if (!$kamar) {
            return redirect()->route('pilihan-kamar')->with('error', 'kamar_tidak_tersedia');
        }

        $hasActiveBooking = DB::table('pemesanan')
            ->where('id_user', $id_user)
            ->whereIn('status_pemesanan', ['menunggu', 'dikonfirmasi', 'aktif'])
            ->exists();

        if ($hasActiveBooking) {
            return redirect()->route('status-sewa')->with('error', 'sudah_aktif');
        }

        $harga_wifi = 30000;
        $id_fasilitas_wifi = null;

        $wifiRow = DB::table('fasilitas')->where('nama_fasilitas', 'WiFi')->first();
        if ($wifiRow) {
            $harga_wifi = (float) $wifiRow->biaya_tambahan;
            $id_fasilitas_wifi = $wifiRow->id_fasilitas;
        }

        $user = (array) DB::table('users')->where('id_user', $id_user)->first(); 
        $kamar = (array) $kamar;
 
        $harga_sewa = (float) $kamar['harga_sewa'];
        $harga_wifi_fmt = 'Rp ' . number_format($harga_wifi, 0, ',', '.');
        $harga_sewa_fmt = 'Rp ' . number_format($harga_sewa, 0, ',', '.');

        $rekening = [
            ['bank' => 'BCA',     'no' => '1234567890',  'nama' => 'Kosan Patra', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg'],
            ['bank' => 'BRI',     'no' => '0987654321',  'nama' => 'Kosan Patra', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_2020.svg'],
            ['bank' => 'Mandiri', 'no' => '1122334455',  'nama' => 'Kosan Patra', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg'],
        ];

        $ewallet = [
            ['nama' => 'DANA',      'no' => '0821-1712-5815', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg', 'is_qris' => false],
            ['nama' => 'OVO',       'no' => '0821-1712-5815', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/e/eb/Logo_ovo_purple.svg', 'is_qris' => false],
            ['nama' => 'ShopeePay', 'no' => '0821-1712-5815', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/f/fe/Shopee.svg', 'is_qris' => false],
            ['nama' => 'GoPay',     'no' => '0821-1712-5815', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg', 'is_qris' => false],
            ['nama' => 'QRIS',      'no' => '',               'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg', 'is_qris' => true, 'qris_image' => 'https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg'],
        ];

        return view('user.pesan_kamar', compact(
            'id_kamar', 'kamar', 'user', 'harga_wifi', 'id_fasilitas_wifi',
            'harga_sewa', 'harga_wifi_fmt', 'harga_sewa_fmt', 'rekening', 'ewallet'
        ));
    }

    public function storePesanan(Request $request)
    {
        $id_user  = auth()->id();
        $request->validate([
            'id_kamar' => 'required|exists:kamar,id_kamar', 'nama_lengkap' => 'required|string|max:100',
            'nik' => 'required|digits:16', 'no_hp' => 'required|string|max:15',
            'jenis_kelamin' => 'required|in:L,P', 'status_pengguna' => 'nullable|in:mahasiswa,non_mahasiswa',
            'universitas' => 'nullable|string', 'alamat_asal' => 'nullable|string',
            'tanggal_mulai' => 'required|date|after_or_equal:today', 'lama_sewa' => 'required|integer|min:1',
            'tambah_wifi' => 'nullable|boolean', 'foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
        $id_kamar = (int) $request->input('id_kamar');

        // --- Validasi kamar masih tersedia ---
        DB::beginTransaction();
        $kamar = DB::table('kamar')->where('id_kamar', $id_kamar)->where('status', 'tersedia')->lockForUpdate()->first();
        if (!$kamar) {
            DB::rollBack();
            return redirect()->route('pilihan.kamar')->with('error', 'Kamar sudah tidak tersedia.');
        }

        // --- Upload Foto KTP ---
        $foto_ktp_path = null;
        if ($request->hasFile('foto_ktp')) {
            $foto_ktp_path = $request->file('foto_ktp')->store('ktp', 'public');
        }

        // --- Upload Bukti Bayar (disimpan di catatan sementara) ---
        $bukti_bayar_path = null;
        if ($request->hasFile('bukti_bayar')) {
            $bukti_bayar_path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }

        // --- Simpan/Update data user ---
        DB::table('users')->where('id_user', $id_user)->update([
            'nama_lengkap'    => $request->input('nama_lengkap'),
            'nik'             => $request->input('nik'),
            'no_hp'           => $request->input('no_hp'),
            'jenis_kelamin'   => $request->input('jenis_kelamin'),
            'status_pengguna' => $request->input('status_pengguna'),
            'universitas'     => $request->input('universitas'),
            'alamat_asal'     => $request->input('alamat_asal'),
            'updated_at'      => now(),
        ]);
        if ($foto_ktp_path) {
            DB::table('users')->where('id_user', $id_user)->update(['foto_ktp' => $foto_ktp_path]);
        }

        // --- Hitung lama sewa ---
        $tanggal_mulai   = $request->input('tanggal_mulai');
        $lama_sewa       = (int) $request->input('lama_sewa', 1);

        // --- Catatan: gabungkan catatan penyewa + info pembayaran ---
        $metode          = $request->input('metode_bayar', 'transfer');
        $detail          = $request->input('detail_bayar', '');
        $catatan_tambahan = $request->input('catatan_penyewa', '');
        $catatan_final   = trim($catatan_tambahan);
        // Simpan info bukti bayar & metode di catatan jika belum ada tabel terpisah
        $info_bayar = "[Metode: {$metode} | {$detail}]";
        if ($bukti_bayar_path) {
            $info_bayar .= " [Bukti: {$bukti_bayar_path}]";
        }
        $catatan_final = $catatan_final ? $catatan_final . "\n" . $info_bayar : $info_bayar;

        // --- Buat record Pemesanan (sesuai struktur tabel asli) ---
        $id_pemesanan = DB::table('pemesanan')->insertGetId([
            'id_user'          => $id_user,
            'id_kamar'         => $id_kamar,
            'tanggal_pesan'    => date('Y-m-d'),
            'tanggal_mulai'    => $tanggal_mulai,
            'lama_sewa'        => $lama_sewa,
            'status_pemesanan' => 'menunggu',
            'pakai_wifi' => $request->boolean('tambah_wifi'),
            'catatan_penyewa'  => $catatan_final,
            'created_at'       => now(),
        ]);

        // --- Update status kamar jadi 'dipesan' ---
        DB::table('kamar')->where('id_kamar', $id_kamar)->update(['status' => 'dipesan']);
        DB::commit();

        return redirect()->route('status-sewa')->with('success', 'Pemesanan berhasil dikirim! Admin akan memverifikasi dan mengonfirmasi pesanan Anda.');
    }
}
