<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('survei', function (Blueprint $table) {
        $table->increments('id_survei');
        $table->unsignedInteger('id_user')->nullable();
        $table->string('nama_pendaftar', 100);
        $table->string('no_whatsapp', 20);
        $table->date('tanggal_survei');
        $table->time('jam_survei');
        $table->text('catatan')->nullable();
        $table->enum('status', ['pending', 'selesai', 'batal'])->default('pending');
        $table->timestamp('created_at')->useCurrent();
        $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnUpdate()->nullOnDelete();
        $table->index(['status', 'created_at']);
    }); }
    public function down(): void { Schema::dropIfExists('survei'); }
};
