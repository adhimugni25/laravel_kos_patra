<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/kamar.json')), true, 512, JSON_THROW_ON_ERROR);

        $gedungMap = [
            'A' => ['nama_gedung' => 'Gedung A', 'jenis_kelamin_gedung' => 'L'],
            'B' => ['nama_gedung' => 'Gedung B', 'jenis_kelamin_gedung' => 'L'],
            'C' => ['nama_gedung' => 'Gedung C', 'jenis_kelamin_gedung' => 'P'],
            'D' => ['nama_gedung' => 'Gedung D', 'jenis_kelamin_gedung' => 'Umum'],
        ];

        foreach ($rows as $row) {
            $kode = strtoupper($row['kode_gedung']);
            $gedung = $gedungMap[$kode];

            Kamar::firstOrCreate(
                ['kode_kamar' => $row['kode_kamar']],
                [
                    'kode_gedung' => $kode,
                    'nama_gedung' => $gedung['nama_gedung'],
                    'jenis_kelamin_gedung' => $gedung['jenis_kelamin_gedung'],
                    'lantai' => $row['lantai'],
                    'nomor_urut' => $row['nomor_urut'],
                    'harga_sewa' => $row['harga_sewa'],
                    'status' => 'tersedia',
                    'catatan_kondisi' => $row['catatan_kondisi'],
                    'foto_khusus' => $row['foto_khusus'],
                ]
            );
        }
    }
}
