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
        foreach (['users', 'fasilitas', 'kamar'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada.");
        }

        foreach (['gedung', 'survei', 'kuitansi', 'fasilitas_tambahan_penghuni', 'foto_kamar', 'notifikasi'] as $table) {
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
        $this->assertTrue(Schema::hasColumns('fasilitas', [
            'id_fasilitas', 'nama_fasilitas', 'ada_biaya_tambahan',
            'biaya_tambahan', 'keterangan',
        ]));
        $this->assertTrue(Schema::hasColumns('kamar', [
            'id_kamar', 'kode_gedung', 'nama_gedung', 'jenis_kelamin_gedung',
            'lantai', 'nomor_urut', 'kode_kamar', 'harga_sewa', 'status',
            'catatan_kondisi', 'foto_khusus',
        ]));
        $this->assertFalse(Schema::hasColumn('kamar', 'id_gedung'));
    }

    public function test_kamar_status_enum_uses_ditempati(): void
    {
        $type = \DB::selectOne("SHOW COLUMNS FROM kamar WHERE Field = 'status'")->Type;

        $this->assertStringContainsString("'ditempati'", $type);
        $this->assertStringNotContainsString("'terisi'", $type);
    }

    public function test_transaction_tables_exist(): void
    {
        foreach (['jadwal_survei', 'pemesanan', 'penghuni', 'pembayaran'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada.");
        }
    }

    public function test_transaction_tables_have_final_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('jadwal_survei', [
            'id_jadwal_survei', 'id_user', 'tanggal_survei', 'jam_survei',
            'catatan', 'status', 'created_at', 'updated_at',
        ]));
        $this->assertFalse(Schema::hasColumn('jadwal_survei', 'nama_pendaftar'));
        $this->assertFalse(Schema::hasColumn('jadwal_survei', 'no_whatsapp'));

        $this->assertTrue(Schema::hasColumns('pemesanan', [
            'id_pemesanan', 'id_user', 'id_kamar', 'tanggal_pesan', 'tanggal_mulai',
            'lama_sewa', 'status_pemesanan', 'catatan_penyewa', 'catatan_admin',
            'dikonfirmasi_oleh', 'pakai_wifi', 'created_at',
        ]));
        $this->assertTrue(Schema::hasColumns('penghuni', [
            'id_penghuni', 'id_pemesanan', 'id_user', 'id_kamar', 'tanggal_masuk',
            'tanggal_keluar', 'status', 'pakai_wifi',
        ]));
        $this->assertTrue(Schema::hasColumns('pembayaran', [
            'id_pembayaran', 'id_penghuni', 'id_pemesanan', 'periode_bulan',
            'periode_tahun', 'tagihan_sewa', 'tagihan_wifi', 'total_tagihan',
            'jumlah_bayar', 'tanggal_bayar', 'metode_bayar', 'bukti_bayar',
            'status', 'no_kuitansi', 'qr_token', 'tanggal_terbit',
            'diterbitkan_oleh', 'created_at',
        ]));
    }

    public function test_optional_relations_are_nullable(): void
    {
        $penghuni = collect(Schema::getColumns('penghuni'))->keyBy('name');
        $pembayaran = collect(Schema::getColumns('pembayaran'))->keyBy('name');

        $this->assertTrue($penghuni['id_pemesanan']['nullable']);
        $this->assertTrue($pembayaran['id_penghuni']['nullable']);
        $this->assertTrue($pembayaran['id_pemesanan']['nullable']);
    }

    public function test_jadwal_survei_status_enum_is_lowercase(): void
    {
        $type = \DB::selectOne("SHOW COLUMNS FROM jadwal_survei WHERE Field = 'status'")->Type;

        $this->assertStringContainsString("'pending'", $type);
        $this->assertStringNotContainsString("'Pending'", $type);
    }
}
