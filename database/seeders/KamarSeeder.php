<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/kamar.json')), true, 512, JSON_THROW_ON_ERROR);

        foreach ($rows as $row) {
            $gedungId = DB::table('gedung')->where('kode_gedung', $row['kode_gedung'])->value('id_gedung');

            Kamar::firstOrCreate(
                ['kode_kamar' => $row['kode_kamar']],
                [
                    'id_gedung' => $gedungId,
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
