<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->increments('id_kamar');
            $table->string('kode_gedung', 10)->index();
            $table->string('nama_gedung', 50);
            $table->enum('jenis_kelamin_gedung', ['L', 'P', 'Umum'])->default('Umum');
            $table->tinyInteger('lantai');
            $table->integer('nomor_urut');
            $table->string('kode_kamar', 10)->unique();
            $table->decimal('harga_sewa', 10, 2)->default(450000);
            $table->enum('status', ['tersedia', 'dipesan', 'ditempati', 'maintenance'])->default('tersedia');
            $table->text('catatan_kondisi')->nullable();
            $table->string('foto_khusus', 255)->nullable();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
