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
}
