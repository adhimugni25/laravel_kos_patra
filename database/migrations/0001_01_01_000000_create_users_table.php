<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('username', 50)->nullable()->unique();
            $table->string('email', 100)->unique();
            $table->string('password', 255)->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->enum('role', ['admin', 'penyewa'])->default('penyewa');
            $table->enum('auth_provider', ['local', 'google'])->default('local');
            $table->string('google_id', 100)->nullable()->unique();
            $table->string('foto_profil', 255)->nullable();
            $table->string('nama_lengkap', 100)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('foto_ktp', 255)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat_asal')->nullable();
            $table->enum('status_pengguna', ['mahasiswa', 'non_mahasiswa'])->nullable();
            $table->string('universitas', 150)->nullable();
            $table->boolean('profil_lengkap')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
