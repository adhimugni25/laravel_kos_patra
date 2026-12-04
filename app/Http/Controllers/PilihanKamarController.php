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
            SELECT 
                k.id_kamar,
                k.id_gedung,
                k.lantai,
                k.nomor_urut,
                k.kode_kamar,
                k.harga_sewa,
                k.status,
                k.catatan_kondisi,
                k.foto_khusus,
                g.kode_gedung,
                g.nama_gedung,
                g.jumlah_lantai,
                g.jenis_kelamin,
                g.kapasitas_total
            FROM kamar k
            LEFT JOIN gedung g ON k.id_gedung = g.id_gedung
            ORDER BY g.kode_gedung ASC, k.lantai ASC, k.nomor_urut ASC
        ");

        // Query gedung untuk filter
        $gedung_list = DB::select("
            SELECT 
                g.id_gedung,
                g.kode_gedung,
                g.nama_gedung,
                g.jumlah_lantai,
                g.jenis_kelamin,
                g.kapasitas_total,
                COUNT(k.id_kamar) as total_kamar
            FROM gedung g
            LEFT JOIN kamar k ON g.id_gedung = k.id_gedung
            GROUP BY g.id_gedung, g.kode_gedung, g.nama_gedung, g.jumlah_lantai, g.jenis_kelamin, g.kapasitas_total
            ORDER BY g.kode_gedung ASC
        ");

        $rooms = [];
        $gedung_map = [];

        $fasilitas_kamar = ['Kasur & Bantal', 'Lemari', 'Kamar Mandi Dalam', 'Parkir', 'Air'];
        $foto_default = 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=600&q=80';
        $base_url = asset('/');

        foreach ($rooms_raw as $row) {
            $row = (array) $row;
            $gedung_nama = $row['nama_gedung'] ?? 'Gedung ' . ($row['id_gedung'] ?? '?');
            $gedung_kode = strtoupper($row['kode_gedung'] ?? '');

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
            $gender = $row['jenis_kelamin'] ?? null;

            $rooms[] = [
                'id_kamar'    => $row['id_kamar'],
                'kode_kamar'  => $row['kode_kamar'],
                'gedung'      => $gedung_kode,
                'gedung_nama' => $gedung_nama,
                'id_gedung'   => $row['id_gedung'],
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
                    $gedung_map[$gedung_kode] = [
                        'nama'          => $gedung_nama,
                        'jenis_kelamin' => $row['jenis_kelamin'],
                        'jumlah_lantai' => (int)($row['jumlah_lantai'] ?? 3),
                        'kapasitas'     => (int)($row['kapasitas_total'] ?? 12),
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
