<?php

namespace Database\Seeders;

use App\Models\Gedung;
use Illuminate\Database\Seeder;

class GedungSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['kode_gedung' => 'A', 'nama_gedung' => 'Gedung A', 'jumlah_lantai' => 3, 'jenis_kelamin' => 'L', 'kapasitas_total' => 36],
            ['kode_gedung' => 'B', 'nama_gedung' => 'Gedung B', 'jumlah_lantai' => 3, 'jenis_kelamin' => 'L', 'kapasitas_total' => 30],
            ['kode_gedung' => 'C', 'nama_gedung' => 'Gedung C', 'jumlah_lantai' => 2, 'jenis_kelamin' => 'P', 'kapasitas_total' => 20],
            ['kode_gedung' => 'D', 'nama_gedung' => 'Gedung D', 'jumlah_lantai' => 2, 'jenis_kelamin' => 'Umum', 'kapasitas_total' => 14],
        ] as $gedung) {
            Gedung::updateOrCreate(['kode_gedung' => $gedung['kode_gedung']], $gedung);
        }
    }
}
