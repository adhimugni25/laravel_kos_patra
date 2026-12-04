<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('pembayaran', function (Blueprint $table) {
        $table->increments('id_pembayaran');
        $table->unsignedInteger('id_penghuni')->nullable(); $table->unsignedInteger('id_pemesanan')->nullable();
        $table->tinyInteger('periode_bulan'); $table->year('periode_tahun');
        $table->decimal('tagihan_sewa', 10, 2)->default(450000); $table->decimal('tagihan_wifi', 10, 2)->default(0);
        $table->decimal('total_tagihan', 10, 2); $table->decimal('jumlah_bayar', 10, 2)->nullable();
        $table->date('tanggal_bayar')->nullable(); $table->enum('metode_bayar', ['transfer', 'tunai'])->nullable();
        $table->string('bukti_bayar', 255)->nullable(); $table->enum('status', ['belum_lunas', 'lunas'])->default('belum_lunas');
        $table->string('no_kuitansi', 30)->nullable()->unique(); $table->string('qr_token', 100)->nullable()->unique();
        $table->date('tanggal_terbit')->nullable(); $table->unsignedInteger('diterbitkan_oleh')->nullable();
        $table->timestamp('created_at')->useCurrent();
        $table->foreign('id_penghuni')->references('id_penghuni')->on('penghuni')->cascadeOnUpdate()->nullOnDelete();
        $table->foreign('id_pemesanan')->references('id_pemesanan')->on('pemesanan')->cascadeOnUpdate()->nullOnDelete();
        $table->foreign('diterbitkan_oleh')->references('id_user')->on('users')->cascadeOnUpdate()->nullOnDelete();
        $table->unique(['id_penghuni', 'periode_bulan', 'periode_tahun']);
        $table->index(['status', 'tanggal_bayar']); $table->index('id_pemesanan');
    }); }
    public function down(): void { Schema::dropIfExists('pembayaran'); }
};
