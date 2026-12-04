<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('pemesanan', function (Blueprint $table) {
        $table->increments('id_pemesanan');
        $table->unsignedInteger('id_user'); $table->unsignedInteger('id_kamar');
        $table->date('tanggal_pesan'); $table->date('tanggal_mulai'); $table->integer('lama_sewa');
        $table->enum('status_pemesanan', ['menunggu', 'dikonfirmasi', 'aktif', 'dibatalkan', 'selesai'])->default('menunggu');
        $table->text('catatan_penyewa')->nullable(); $table->text('catatan_admin')->nullable();
        $table->unsignedInteger('dikonfirmasi_oleh')->nullable(); $table->boolean('pakai_wifi')->default(false);
        $table->timestamp('created_at')->useCurrent();
        $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnUpdate()->restrictOnDelete();
        $table->foreign('id_kamar')->references('id_kamar')->on('kamar')->cascadeOnUpdate()->restrictOnDelete();
        $table->foreign('dikonfirmasi_oleh')->references('id_user')->on('users')->cascadeOnUpdate()->nullOnDelete();
        $table->index(['status_pemesanan', 'created_at']);
    }); }
    public function down(): void { Schema::dropIfExists('pemesanan'); }
};
