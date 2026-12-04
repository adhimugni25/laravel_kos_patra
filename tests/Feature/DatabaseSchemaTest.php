<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_tables_exist(): void
    {
        foreach (['users', 'gedung', 'fasilitas', 'kamar'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada.");
        }

        foreach (['kuitansi', 'fasilitas_tambahan_penghuni', 'foto_kamar', 'notifikasi'] as $table) {
            $this->assertFalse(Schema::hasTable($table), "Tabel lama {$table} masih ada.");
        }
    }

    public function test_master_tables_have_final_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'id_user', 'username', 'email', 'password', 'role', 'auth_provider',
            'google_id', 'nama_lengkap', 'nik', 'no_hp', 'jenis_kelamin',
            'status_pengguna', 'universitas', 'alamat_asal', 'foto_ktp',
            'foto_profil', 'profil_lengkap', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('gedung', [
            'id_gedung', 'kode_gedung', 'nama_gedung', 'jumlah_lantai',
            'jenis_kelamin', 'kapasitas_total', 'deskripsi',
        ]));
        $this->assertTrue(Schema::hasColumns('fasilitas', [
            'id_fasilitas', 'nama_fasilitas', 'ada_biaya_tambahan',
            'biaya_tambahan', 'keterangan',
        ]));
        $this->assertTrue(Schema::hasColumns('kamar', [
            'id_kamar', 'id_gedung', 'lantai', 'nomor_urut', 'kode_kamar',
            'harga_sewa', 'status', 'catatan_kondisi', 'foto_khusus',
        ]));
    }

    public function test_kamar_status_enum_uses_ditempati(): void
    {
        $type = \DB::selectOne("SHOW COLUMNS FROM kamar WHERE Field = 'status'")->Type;

        $this->assertStringContainsString("'ditempati'", $type);
        $this->assertStringNotContainsString("'terisi'", $type);
    }
}
