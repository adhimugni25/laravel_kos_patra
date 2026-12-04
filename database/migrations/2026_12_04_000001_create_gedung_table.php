<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gedung', function (Blueprint $table) {
            $table->increments('id_gedung');
            $table->char('kode_gedung', 1)->unique();
            $table->string('nama_gedung', 50);
            $table->tinyInteger('jumlah_lantai');
            $table->enum('jenis_kelamin', ['L', 'P', 'Umum']);
            $table->integer('kapasitas_total')->default(0);
            $table->text('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gedung');
    }
};
