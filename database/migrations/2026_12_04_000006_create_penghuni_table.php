<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('penghuni', function (Blueprint $table) {
        $table->increments('id_penghuni');
        $table->unsignedInteger('id_pemesanan')->nullable()->unique();
        $table->unsignedInteger('id_user'); $table->unsignedInteger('id_kamar');
        $table->date('tanggal_masuk'); $table->date('tanggal_keluar')->nullable();
        $table->enum('status', ['aktif', 'keluar'])->default('aktif'); $table->boolean('pakai_wifi')->default(false);
        $table->foreign('id_pemesanan')->references('id_pemesanan')->on('pemesanan')->cascadeOnUpdate()->nullOnDelete();
        $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnUpdate()->restrictOnDelete();
        $table->foreign('id_kamar')->references('id_kamar')->on('kamar')->cascadeOnUpdate()->restrictOnDelete();
        $table->index('status'); $table->index(['id_kamar', 'status']);
    }); }
    public function down(): void { Schema::dropIfExists('penghuni'); }
};
