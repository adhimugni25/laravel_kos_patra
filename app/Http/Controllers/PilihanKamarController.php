<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PilihanKamarController extends Controller
{
    public function index()
    {
        // Query utama
        $rooms_raw = DB::select("
            SELECT id_kamar, kode_gedung, nama_gedung, jenis_kelamin_gedung,
                   lantai, nomor_urut, kode_kamar, harga_sewa, status,
                   catatan_kondisi, foto_khusus
            FROM kamar
            ORDER BY kode_gedung ASC, lantai ASC, nomor_urut ASC
        ");

        // Query ringkasan gedung untuk denah
        $gedung_list = DB::select("
            SELECT kode_gedung,
                   MAX(nama_gedung) AS nama_gedung,
                   MAX(jenis_kelamin_gedung) AS jenis_kelamin,
                   MAX(lantai) AS jumlah_lantai,
                   COUNT(*) AS total_kamar
            FROM kamar
            GROUP BY kode_gedung
            ORDER BY kode_gedung ASC
        ");

        $gedung_stats = [];
        foreach ($gedung_list as $g) {
            $g = (array) $g;
            $gedung_stats[strtoupper($g['kode_gedung'])] = $g;
        }

        $rooms = [];
        $gedung_map = [];

        $fasilitas_kamar = ['Kasur & Bantal', 'Lemari', 'Kamar Mandi Dalam', 'Parkir', 'Air'];
        $foto_default = 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=600&q=80';
        $base_url = asset('/');

        foreach ($rooms_raw as $row) {
            $row = (array) $row;
            $gedung_kode = strtoupper($row['kode_gedung'] ?? '');
            $gedung_nama = $row['nama_gedung'] ?? ('Gedung ' . ($gedung_kode !== '' ? $gedung_kode : '?'));

            $foto = $foto_default;
            if (!empty($row['foto_khusus'])) {
                $foto = $base_url . $row['foto_khusus'];
            } else {
                $kode_bersih = strtolower($gedung_kode);
                if (in_array($kode_bersih, ['a', 'b', 'c', 'd'])) {
                    $foto = $base_url . "Assets/img/kamar/gedung_" . $kode_bersih . ".png";
                }
            }

            $harga_raw    = $row['harga_sewa'] ?? 0;
            $harga_format = 'Rp ' . number_format((float)$harga_raw, 0, ',', '.');
            $gender = $row['jenis_kelamin_gedung'] ?? null;

            $rooms[] = [
                'id_kamar'    => $row['id_kamar'],
                'kode_kamar'  => $row['kode_kamar'],
                'gedung'      => $gedung_kode,
                'gedung_nama' => $gedung_nama,
                'lantai'      => $row['lantai'],
                'nomor'       => str_pad($row['nomor_urut'], 2, '0', STR_PAD_LEFT),
                'harga_sewa'  => $harga_format,
                'harga_raw'   => (float)$harga_raw,
                'status'      => $row['status'],
                'catatan'     => $row['catatan_kondisi'] ?? '',
                'gender'      => $gender,
                'foto_utama'  => $foto,
                'fasilitas'   => $fasilitas_kamar,
                'rating'      => 4.8,
            ];

            if (!empty($gedung_kode)) {
                if (!isset($gedung_map[$gedung_kode])) {
                    $stat = $gedung_stats[$gedung_kode] ?? [];
                    $gedung_map[$gedung_kode] = [
                        'nama'          => $gedung_nama,
                        'jenis_kelamin' => $stat['jenis_kelamin'] ?? $gender,
                        'jumlah_lantai' => (int)($stat['jumlah_lantai'] ?? $row['lantai'] ?? 1),
                        'kapasitas'     => (int)($stat['total_kamar'] ?? 0),
                        'kamar'         => [],
                    ];
                }
                $gedung_map[$gedung_kode]['kamar'][$row['kode_kamar']] = [
                    'status' => $row['status'],
                    'gender' => $gender,
                ];

                if ($row['lantai'] > $gedung_map[$gedung_kode]['jumlah_lantai']) {
                    $gedung_map[$gedung_kode]['jumlah_lantai'] = (int)$row['lantai'];
                }
            }
        }

        $gedung_count = [];
        foreach ($rooms as $r) {
            if (!empty($r['gedung'])) {
                $gedung_count[$r['gedung']] = ($gedung_count[$r['gedung']] ?? 0) + 1;
            }
        }

        ksort($gedung_map);

        return view('user.pilihan_kamar', compact('rooms', 'gedung_map', 'gedung_count'));
    }
}
