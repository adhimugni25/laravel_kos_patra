<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama_fasilitas' => 'Kasur & Bantal', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Sudah termasuk dalam sewa kamar'],
            ['nama_fasilitas' => 'Lemari', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Sudah termasuk dalam sewa kamar'],
            ['nama_fasilitas' => 'Kamar Mandi Dalam', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Sudah termasuk dalam sewa kamar'],
            ['nama_fasilitas' => 'Parkir', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Gratis untuk semua penghuni'],
            ['nama_fasilitas' => 'Air', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Gratis, tidak ditagihkan'],
            ['nama_fasilitas' => 'WiFi', 'ada_biaya_tambahan' => true, 'biaya_tambahan' => 30000, 'keterangan' => 'Opsional, biaya tambahan per bulan'],
        ] as $fasilitas) {
            Fasilitas::updateOrCreate(['nama_fasilitas' => $fasilitas['nama_fasilitas']], $fasilitas);
        }
    }
}
