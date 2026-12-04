# Konsolidasi Database Kos Patra Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Mengubah database Kos Patra dari 12 tabel menjadi 8 tabel, mereset seluruh data transaksi dan user menjadi satu admin baru, mempertahankan 100 kamar sebagai data master dengan status tersedia, serta membuat aplikasi tetap berjalan dengan skema baru.

**Architecture:** Skema final dibangun ulang dari migration dan seeder, bukan diimpor dari tabel lama. Database lama hanya dipakai sebagai sumber data master (gedung, fasilitas, kamar) yang diekspor ke seeder sebelum `migrate:fresh`. Controller, model, dan view disesuaikan agar memakai `ditempati`, kolom `pakai_wifi`, dan kuitansi yang menyatu di `pembayaran`.

**Tech Stack:** PHP 8.2, Laravel 12, MySQL, Blade, PHPUnit, DomPDF, Vite/Tailwind (tidak diubah di pekerjaan ini).

**Spec:** `docs/superpowers/specs/2026-12-04-konsolidasi-database-design.md`

## Global Constraints

- Skema final hanya berisi 8 tabel aplikasi: `users`, `gedung`, `kamar`, `fasilitas`, `pemesanan`, `penghuni`, `pembayaran`, `survei`, plus tabel `migrations`.
- Status kamar memakai satu kosakata: `tersedia`, `dipesan`, `ditempati`, `maintenance`. Jangan menulis `terisi`.
- Status survei: `pending`, `selesai`, `batal`.
- Harga WiFi diambil dari `fasilitas` dengan nama `WiFi`; nilainya Rp 30.000 per bulan.
- Setelah reset: `users` hanya berisi satu admin, `username = admin`, `email = admin@kosanpatra.com`, password `admin123` (di-hash), `role = admin`, `profil_lengkap = 1`.
- Setelah reset: `gedung` 4 baris, `fasilitas` 6 baris, `kamar` 100 baris, semuanya `tersedia`; `pemesanan`, `penghuni`, `pembayaran`, `survei` 0 baris.
- Data master kamar dipertahankan: kode, gedung, lantai, nomor urut, harga sewa Rp 450.000, catatan kondisi, dan foto khusus.
- Data lama tidak diimpor. Satu-satunya salinan data lama adalah backup di `database/backups/`.
- Upload pribadi (`storage/app/public/ktp`, `storage/app/public/bukti_bayar`, `public/Assets/uploads`) dihapus setelah backup; foto kamar di `public/Assets/img` dipertahankan.
- Test memakai database MySQL `kos_patra_test`, bukan SQLite, karena aplikasi memakai enum dan query MySQL.
- Tidak menambah package Composer atau npm baru.
- Gaya kode mengikuti proyek: controller memakai `DB` facade, model Eloquent sederhana, view Blade besar tetap dipertahankan.
- Repo belum berupa git repository. Task 1 menginisialisasi git agar setiap task punya checkpoint.

## Review Focus

Hal-hal yang tidak otomatis tercakup oleh test bahagia dan harus punya test sendiri:

1. Admin mengirim status kamar `terisi` atau nilai acak: harus ditolak validasi, bukan tersimpan sebagai string kosong.
2. Admin menekan terima dua kali pada pemesanan yang sama: tidak boleh membuat penghuni, pembayaran, atau kuitansi ganda.
3. Pemesanan tanpa WiFi: `tagihan_wifi` harus 0 dan `penghuni.pakai_wifi` false, bukan tetap 30.000.
4. Menghapus penghuni yang punya pembayaran: pembayaran harus tetap ada dengan `id_penghuni` NULL dan `id_pemesanan` tetap.
5. Upload KTP atau bukti bayar dengan tipe file salah: harus gagal validasi dan tidak menyimpan file.
6. Kuitansi milik penghuni yang sudah dihapus: token verifikasi tetap menghasilkan PDF dengan user dan kamar dari pemesanan.

## File Structure

**Dibuat:**

- `database/migrations/2026_12_04_000001_create_gedung_table.php`
- `database/migrations/2026_12_04_000002_create_fasilitas_table.php`
- `database/migrations/2026_12_04_000003_create_kamar_table.php`
- `database/migrations/2026_12_04_000004_create_survei_table.php`
- `database/migrations/2026_12_04_000005_create_pemesanan_table.php`
- `database/migrations/2026_12_04_000006_create_penghuni_table.php`
- `database/migrations/2026_12_04_000007_create_pembayaran_table.php`
- `database/seeders/AdminSeeder.php`
- `database/seeders/GedungSeeder.php`
- `database/seeders/FasilitasSeeder.php`
- `database/seeders/KamarSeeder.php`
- `database/seeders/data/kamar.json`
- `tests/Feature/DatabaseSchemaTest.php`
- `tests/Feature/SeederTest.php`
- `tests/Feature/ModelRelationsTest.php`
- `tests/Feature/AdminRoomTest.php`
- `tests/Feature/BookingFlowTest.php`
- `tests/Feature/TenantManagementTest.php`
- `tests/Feature/KuitansiTest.php`

**Diubah:**

- `.gitignore`
- `phpunit.xml`
- `tests/Feature/ExampleTest.php`
- `database/migrations/0001_01_01_000000_create_users_table.php`
- `database/seeders/DatabaseSeeder.php`
- `database/factories/UserFactory.php`
- `app/Models/User.php` (sesuaikan timestamps)
- `app/Models/Gedung.php`
- `app/Models/Fasilitas.php`
- `app/Models/Kamar.php`
- `app/Models/Pemesanan.php`
- `app/Models/Penghuni.php`
- `app/Models/Pembayaran.php`
- `app/Http/Controllers/Admin/AdminRoomController.php`
- `app/Http/Controllers/Admin/AdminBookingController.php`
- `app/Http/Controllers/Admin/AdminTenantController.php`
- `app/Http/Controllers/ProfileController.php`
- `app/Http/Controllers/RoomController.php`
- `resources/views/admin/tambah_kamar.blade.php`
- `resources/views/admin/edit_kamar.blade.php`
- `resources/views/admin/tambah_penghuni.blade.php`
- `resources/views/admin/edit_penghuni.blade.php`
- `resources/views/admin/penghuni.blade.php`
- `resources/views/user/pilihan_kamar.blade.php`
- `resources/views/user/pdf_kuitansi.blade.php`
- `resources/views/user/tagihan.blade.php`
- `resources/views/user/jadwal_survei.blade.php`
- `.env.example`
- `README.md`

**Dihapus:**

- `database/migrations/0001_01_01_000001_create_cache_table.php`
- `database/migrations/0001_01_01_000002_create_jobs_table.php`
- `app/Models/Notifikasi.php`

---

### Task 1: Safety Net, Git, dan Test Database

**Files:**
- Modify: `.gitignore`
- Modify: `phpunit.xml`
- Modify: `tests/Feature/ExampleTest.php`
- Create: `tests/Feature/DatabaseSchemaTest.php`

**Interfaces:**
- Produces: database backup di `database/backups/`, git baseline commit, database `kos_patra_test`, dan test schema yang gagal sampai migration dibuat.

- [ ] **Step 1: Backup database dan upload**

```powershell
$env:Path += ";C:\xampp\mysql\bin"
New-Item -ItemType Directory -Force database\backups | Out-Null
mysqldump -u root --result-file=database\backups\kos_patra_2026-12-04.sql kos_patra
Copy-Item -Recurse -Force storage\app\public database\backups\uploads_storage
Copy-Item -Recurse -Force public\Assets\uploads database\backups\uploads_assets
```

- [ ] **Step 2: Verifikasi backup**

```powershell
(Select-String -Path database\backups\kos_patra_2026-12-04.sql -Pattern "CREATE TABLE").Count
```

Expected: minimal 12. Bila kurang, jangan lanjut.

- [ ] **Step 3: Inisialisasi git dan commit baseline**

Tambahkan ke `.gitignore`:

```gitignore
/database/backups
/storage/app/public/ktp
/storage/app/public/bukti_bayar
/public/Assets/uploads
```

Lalu:

```powershell
git init
git add .
git commit -m "chore: baseline before database consolidation"
```

Expected: commit berhasil, `.env`, `vendor`, dan `database/backups` tidak ikut.

Repo ini hanya lokal. Jangan menambahkan remote dan jangan menjalankan `git push`;
remote diatur terpisah oleh pengguna nanti.

- [ ] **Step 4: Buat database test MySQL**

```powershell
$env:Path += ";C:\xampp\mysql\bin"
mysql -u root -e "CREATE DATABASE IF NOT EXISTS kos_patra_test CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
```

- [ ] **Step 5: Ubah `phpunit.xml` ke MySQL test database**

Ganti dua baris SQLite menjadi:

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_HOST" value="127.0.0.1"/>
<env name="DB_PORT" value="3306"/>
<env name="DB_DATABASE" value="kos_patra_test"/>
<env name="DB_USERNAME" value="root"/>
<env name="DB_PASSWORD" value=""/>
```

- [ ] **Step 6: Pastikan `ExampleTest` memakai `RefreshDatabase`**

Tambahkan `use Illuminate\Foundation\Testing\RefreshDatabase;` dan trait
`RefreshDatabase` pada `tests/Feature/ExampleTest.php`, karena halaman `/`
mengquery tabel `kamar` dan `gedung`.

- [ ] **Step 7: Tulis test schema yang gagal**

`tests/Feature/DatabaseSchemaTest.php`:

```php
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
```

- [ ] **Step 8: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=DatabaseSchemaTest
```

Expected: FAIL karena tabel final belum dibuat.

- [ ] **Step 9: Commit**

```powershell
git add .gitignore phpunit.xml tests/Feature/ExampleTest.php tests/Feature/DatabaseSchemaTest.php
git commit -m "test: add database schema contract"
```

---

### Task 2: Migration Tabel Master

**Files:**
- Replace: `database/migrations/0001_01_01_000000_create_users_table.php`
- Create: `database/migrations/2026_12_04_000001_create_gedung_table.php`
- Create: `database/migrations/2026_12_04_000002_create_fasilitas_table.php`
- Create: `database/migrations/2026_12_04_000003_create_kamar_table.php`
- Delete: `database/migrations/0001_01_01_000001_create_cache_table.php`
- Delete: `database/migrations/0001_01_01_000002_create_jobs_table.php`
- Modify: `tests/Feature/DatabaseSchemaTest.php`

**Interfaces:**
- Produces: tabel `users`, `gedung`, `fasilitas`, `kamar` dengan kolom dan foreign key final.

- [ ] **Step 1: Tambah assertion skema master ke test**

Tambahkan method berikut ke `DatabaseSchemaTest`:

```php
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
```

- [ ] **Step 2: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=DatabaseSchemaTest
```

Expected: FAIL pada kolom/tabel master.

- [ ] **Step 3: Tulis migration `users` final**

Ganti isi migration users dengan:

```php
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
```

`down()` cukup `Schema::dropIfExists('users')`.

- [ ] **Step 4: Tulis migration `gedung`, `fasilitas`, dan `kamar`**

Gunakan definisi berikut:

```php
// gedung
$table->increments('id_gedung');
$table->char('kode_gedung', 1)->unique();
$table->string('nama_gedung', 50);
$table->tinyInteger('jumlah_lantai');
$table->enum('jenis_kelamin', ['L', 'P', 'Umum']);
$table->integer('kapasitas_total')->default(0);
$table->text('deskripsi')->nullable();

// fasilitas
$table->increments('id_fasilitas');
$table->string('nama_fasilitas', 100)->unique();
$table->boolean('ada_biaya_tambahan')->default(false);
$table->decimal('biaya_tambahan', 10, 2)->default(0);
$table->text('keterangan')->nullable();

// kamar
$table->increments('id_kamar');
$table->unsignedInteger('id_gedung');
$table->tinyInteger('lantai');
$table->integer('nomor_urut');
$table->string('kode_kamar', 10)->unique();
$table->decimal('harga_sewa', 10, 2)->default(450000);
$table->enum('status', ['tersedia', 'dipesan', 'ditempati', 'maintenance'])->default('tersedia');
$table->text('catatan_kondisi')->nullable();
$table->string('foto_khusus', 255)->nullable();
$table->foreign('id_gedung')->references('id_gedung')->on('gedung')->cascadeOnUpdate()->restrictOnDelete();
$table->index('status');
```

- [ ] **Step 5: Hapus migration cache dan jobs**

```powershell
Remove-Item database\migrations\0001_01_01_000001_create_cache_table.php
Remove-Item database\migrations\0001_01_01_000002_create_jobs_table.php
```

- [ ] **Step 6: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=DatabaseSchemaTest
```

Expected: PASS untuk tabel master; tabel transaksi belum diuji di task ini.

- [ ] **Step 7: Commit**

```powershell
git add database/migrations tests/Feature/DatabaseSchemaTest.php
git commit -m "feat: add final master table migrations"
```

---

### Task 3: Migration Tabel Transaksi

**Files:**
- Create: `database/migrations/2026_12_04_000004_create_survei_table.php`
- Create: `database/migrations/2026_12_04_000005_create_pemesanan_table.php`
- Create: `database/migrations/2026_12_04_000006_create_penghuni_table.php`
- Create: `database/migrations/2026_12_04_000007_create_pembayaran_table.php`
- Modify: `tests/Feature/DatabaseSchemaTest.php`

**Interfaces:**
- Produces: tabel `survei`, `pemesanan`, `penghuni`, `pembayaran` dengan FK, unique, dan index final.

- [ ] **Step 1: Tambah assertion tabel transaksi**

```php
public function test_transaction_tables_exist(): void
{
    foreach (['survei', 'pemesanan', 'penghuni', 'pembayaran'] as $table) {
        $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada.");
    }
}

public function test_transaction_tables_have_final_columns(): void
{
    $this->assertTrue(Schema::hasColumns('survei', [
        'id_survei', 'id_user', 'nama_pendaftar', 'no_whatsapp',
        'tanggal_survei', 'jam_survei', 'catatan', 'status', 'created_at',
    ]));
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

public function test_survei_status_enum_is_lowercase(): void
{
    $type = \DB::selectOne("SHOW COLUMNS FROM survei WHERE Field = 'status'")->Type;

    $this->assertStringContainsString("'pending'", $type);
    $this->assertStringNotContainsString("'Pending'", $type);
}
```

- [ ] **Step 2: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=DatabaseSchemaTest
```

Expected: FAIL karena tabel transaksi belum ada.

- [ ] **Step 3: Tulis migration `survei`**

```php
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
```

- [ ] **Step 4: Tulis migration `pemesanan`**

```php
$table->increments('id_pemesanan');
$table->unsignedInteger('id_user');
$table->unsignedInteger('id_kamar');
$table->date('tanggal_pesan');
$table->date('tanggal_mulai');
$table->integer('lama_sewa');
$table->enum('status_pemesanan', ['menunggu', 'dikonfirmasi', 'aktif', 'dibatalkan', 'selesai'])->default('menunggu');
$table->text('catatan_penyewa')->nullable();
$table->text('catatan_admin')->nullable();
$table->unsignedInteger('dikonfirmasi_oleh')->nullable();
$table->boolean('pakai_wifi')->default(false);
$table->timestamp('created_at')->useCurrent();
$table->foreign('id_user')->references('id_user')->on('users')->cascadeOnUpdate()->restrictOnDelete();
$table->foreign('id_kamar')->references('id_kamar')->on('kamar')->cascadeOnUpdate()->restrictOnDelete();
$table->foreign('dikonfirmasi_oleh')->references('id_user')->on('users')->cascadeOnUpdate()->nullOnDelete();
$table->index(['status_pemesanan', 'created_at']);
```

- [ ] **Step 5: Tulis migration `penghuni`**

```php
$table->increments('id_penghuni');
$table->unsignedInteger('id_pemesanan')->nullable()->unique();
$table->unsignedInteger('id_user');
$table->unsignedInteger('id_kamar');
$table->date('tanggal_masuk');
$table->date('tanggal_keluar')->nullable();
$table->enum('status', ['aktif', 'keluar'])->default('aktif');
$table->boolean('pakai_wifi')->default(false);
$table->foreign('id_pemesanan')->references('id_pemesanan')->on('pemesanan')->cascadeOnUpdate()->nullOnDelete();
$table->foreign('id_user')->references('id_user')->on('users')->cascadeOnUpdate()->restrictOnDelete();
$table->foreign('id_kamar')->references('id_kamar')->on('kamar')->cascadeOnUpdate()->restrictOnDelete();
$table->index('status');
$table->index(['id_kamar', 'status']);
```

- [ ] **Step 6: Tulis migration `pembayaran`**

```php
$table->increments('id_pembayaran');
$table->unsignedInteger('id_penghuni')->nullable();
$table->unsignedInteger('id_pemesanan')->nullable();
$table->tinyInteger('periode_bulan');
$table->year('periode_tahun');
$table->decimal('tagihan_sewa', 10, 2)->default(450000);
$table->decimal('tagihan_wifi', 10, 2)->default(0);
$table->decimal('total_tagihan', 10, 2);
$table->decimal('jumlah_bayar', 10, 2)->nullable();
$table->date('tanggal_bayar')->nullable();
$table->enum('metode_bayar', ['transfer', 'tunai'])->nullable();
$table->string('bukti_bayar', 255)->nullable();
$table->enum('status', ['belum_lunas', 'lunas'])->default('belum_lunas');
$table->string('no_kuitansi', 30)->nullable()->unique();
$table->string('qr_token', 100)->nullable()->unique();
$table->date('tanggal_terbit')->nullable();
$table->unsignedInteger('diterbitkan_oleh')->nullable();
$table->timestamp('created_at')->useCurrent();
$table->foreign('id_penghuni')->references('id_penghuni')->on('penghuni')->cascadeOnUpdate()->nullOnDelete();
$table->foreign('id_pemesanan')->references('id_pemesanan')->on('pemesanan')->cascadeOnUpdate()->nullOnDelete();
$table->foreign('diterbitkan_oleh')->references('id_user')->on('users')->cascadeOnUpdate()->nullOnDelete();
$table->unique(['id_penghuni', 'periode_bulan', 'periode_tahun']);
$table->index(['status', 'tanggal_bayar']);
$table->index('id_pemesanan');
```

- [ ] **Step 7: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=DatabaseSchemaTest
```

Expected: PASS semua.

- [ ] **Step 8: Commit**

```powershell
git add database/migrations tests/Feature/DatabaseSchemaTest.php
git commit -m "feat: add final transaction table migrations"
```

---

### Task 4: Seeder Master Data dan Admin Baru

**Files:**
- Create: `database/seeders/data/kamar.json`
- Create: `database/seeders/AdminSeeder.php`
- Create: `database/seeders/GedungSeeder.php`
- Create: `database/seeders/FasilitasSeeder.php`
- Create: `database/seeders/KamarSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `app/Models/Gedung.php`
- Modify: `app/Models/Fasilitas.php`
- Modify: `app/Models/Kamar.php`
- Create: `tests/Feature/SeederTest.php`

**Interfaces:**
- Produces: `DatabaseSeeder::run()` membuat 1 admin, 4 gedung, 6 fasilitas, dan 100 kamar tersedia.
- Produces: `KamarSeeder` membaca `database/seeders/data/kamar.json` dan memetakan `kode_gedung` ke `id_gedung`.

- [ ] **Step 1: Ekspor 100 kamar ke JSON sebelum reset**

```powershell
New-Item -ItemType Directory -Force database\seeders\data | Out-Null
php artisan tinker --execute="file_put_contents(database_path('seeders/data/kamar.json'), json_encode(\DB::table('kamar as k')->join('gedung as g', 'k.id_gedung', '=', 'g.id_gedung')->orderBy('k.id_kamar')->get(['g.kode_gedung', 'k.kode_kamar', 'k.lantai', 'k.nomor_urut', 'k.harga_sewa', 'k.catatan_kondisi', 'k.foto_khusus']), JSON_PRETTY_PRINT));"
```

Expected: file berisi array 100 objek dengan `kode_gedung` A–D.

- [ ] **Step 2: Tulis test seeder yang gagal**

`tests/Feature/SeederTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_clean_master_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('gedung', 4);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
        $this->assertDatabaseCount('pemesanan', 0);
        $this->assertDatabaseCount('penghuni', 0);
        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertDatabaseCount('survei', 0);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('admin123', $admin->password));
        $this->assertSame(0, \DB::table('kamar')->where('status', '!=', 'tersedia')->count());
    }

    public function test_seeders_can_run_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('gedung', 4);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
    }
}
```

- [ ] **Step 3: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=SeederTest
```

Expected: FAIL karena seeder belum ada.

- [ ] **Step 4: Lengkapi fillable model master**

Model master saat ini belum memuat semua kolom yang ditulis seeder. Tambahkan:

- `Gedung::$fillable`: `jumlah_lantai`, `kapasitas_total`, `deskripsi`.
- `Fasilitas::$fillable`: `ada_biaya_tambahan`, `keterangan`.
- `Kamar::$fillable`: `nomor_urut`.

Tanpa langkah ini, `updateOrCreate`/`firstOrCreate` membuang atribut yang tidak
fillable dan insert gagal pada kolom `NOT NULL` seperti `jumlah_lantai`.

- [ ] **Step 5: Tulis `GedungSeeder` dan `FasilitasSeeder`**

Data exact:

```php
// GedungSeeder
[
    ['kode_gedung' => 'A', 'nama_gedung' => 'Gedung A', 'jumlah_lantai' => 3, 'jenis_kelamin' => 'L', 'kapasitas_total' => 36],
    ['kode_gedung' => 'B', 'nama_gedung' => 'Gedung B', 'jumlah_lantai' => 3, 'jenis_kelamin' => 'L', 'kapasitas_total' => 30],
    ['kode_gedung' => 'C', 'nama_gedung' => 'Gedung C', 'jumlah_lantai' => 2, 'jenis_kelamin' => 'P', 'kapasitas_total' => 20],
    ['kode_gedung' => 'D', 'nama_gedung' => 'Gedung D', 'jumlah_lantai' => 2, 'jenis_kelamin' => 'Umum', 'kapasitas_total' => 14],
]

// FasilitasSeeder
[
    ['nama_fasilitas' => 'Kasur & Bantal', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Sudah termasuk dalam sewa kamar'],
    ['nama_fasilitas' => 'Lemari', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Sudah termasuk dalam sewa kamar'],
    ['nama_fasilitas' => 'Kamar Mandi Dalam', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Sudah termasuk dalam sewa kamar'],
    ['nama_fasilitas' => 'Parkir', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Gratis untuk semua penghuni'],
    ['nama_fasilitas' => 'Air', 'ada_biaya_tambahan' => false, 'biaya_tambahan' => 0, 'keterangan' => 'Gratis, tidak ditagihkan'],
    ['nama_fasilitas' => 'WiFi', 'ada_biaya_tambahan' => true, 'biaya_tambahan' => 30000, 'keterangan' => 'Opsional, biaya tambahan per bulan'],
]
```

Gunakan `Gedung::updateOrCreate` dengan kunci `kode_gedung` dan
`Fasilitas::updateOrCreate` dengan kunci `nama_fasilitas`.

- [ ] **Step 6: Tulis `KamarSeeder`**

Baca JSON dengan `json_decode(file_get_contents(database_path('seeders/data/kamar.json')), true)`, lalu untuk setiap baris:

```php
$gedungId = \DB::table('gedung')->where('kode_gedung', $row['kode_gedung'])->value('id_gedung');

\App\Models\Kamar::firstOrCreate(
    ['kode_kamar' => $row['kode_kamar']],
    [
        'id_gedung' => $gedungId,
        'lantai' => $row['lantai'],
        'nomor_urut' => $row['nomor_urut'],
        'harga_sewa' => $row['harga_sewa'],
        'status' => 'tersedia',
        'catatan_kondisi' => $row['catatan_kondisi'],
        'foto_khusus' => $row['foto_khusus'],
    ]
);
```

- [ ] **Step 7: Tulis `AdminSeeder` dan `DatabaseSeeder`**

`AdminSeeder`:

```php
User::firstOrCreate(
    ['username' => 'admin'],
    [
        'email' => 'admin@kosanpatra.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'auth_provider' => 'local',
        'nama_lengkap' => 'Administrator Kosan',
        'profil_lengkap' => 1,
    ]
);
```

Pakai `firstOrCreate`, bukan `updateOrCreate`, supaya menjalankan ulang seeder tidak
mengembalikan password admin yang sudah diganti.

`DatabaseSeeder::run()` memanggil `AdminSeeder`, `GedungSeeder`, `FasilitasSeeder`, `KamarSeeder` dengan urutan itu.

- [ ] **Step 8: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=SeederTest
```

Expected: PASS.

- [ ] **Step 9: Commit**

```powershell
git add database/seeders app/Models/Gedung.php app/Models/Fasilitas.php app/Models/Kamar.php tests/Feature/SeederTest.php
git commit -m "feat: seed clean master data and admin account"
```

---

### Task 5: Model dan Factory

**Files:**
- Modify: `app/Models/Kamar.php`
- Modify: `app/Models/Pemesanan.php`
- Modify: `app/Models/Penghuni.php`
- Modify: `app/Models/Pembayaran.php`
- Delete: `app/Models/Notifikasi.php`
- Modify: `database/factories/UserFactory.php`
- Create: `tests/Feature/ModelRelationsTest.php`

**Interfaces:**
- Produces: relasi `Pembayaran::penghuni()`, `Pembayaran::penerbit()`, `Penghuni::pemesanan()`, `Penghuni::pembayaran()`, `Pemesanan::penghuni()`.
- Produces: `UserFactory` yang sesuai skema `users` dan state `admin()`.

- [ ] **Step 1: Tulis test relasi yang gagal**

`tests/Feature/ModelRelationsTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pemesanan;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_tenant_payment_relations(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $admin = User::where('username', 'admin')->firstOrFail();
        $kamar = Kamar::firstOrFail();

        $pemesanan = Pemesanan::create([
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_pesan' => now()->toDateString(),
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa' => 1,
            'status_pemesanan' => 'menunggu',
            'pakai_wifi' => true,
        ]);

        $penghuni = Penghuni::create([
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => now()->toDateString(),
            'status' => 'aktif',
            'pakai_wifi' => true,
        ]);

        $pembayaran = Pembayaran::create([
            'id_penghuni' => $penghuni->id_penghuni,
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'periode_bulan' => 12,
            'periode_tahun' => 2026,
            'tagihan_sewa' => 450000,
            'tagihan_wifi' => 30000,
            'total_tagihan' => 480000,
            'status' => 'lunas',
            'diterbitkan_oleh' => $admin->id_user,
        ]);

        $this->assertTrue($pemesanan->penghuni->is($penghuni));
        $this->assertTrue($penghuni->pemesanan->is($pemesanan));
        $this->assertTrue($pembayaran->penghuni->is($penghuni));
        $this->assertTrue($pembayaran->penerbit->is($admin));
        $this->assertTrue($penghuni->pakai_wifi);
    }
}
```

- [ ] **Step 2: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=ModelRelationsTest
```

Expected: FAIL karena fillable/relasi belum lengkap.

- [ ] **Step 3: Lengkapi model**

- `Pemesanan::$fillable` tambah `pakai_wifi`, `catatan_admin`, `dikonfirmasi_oleh`.
- `Pemesanan` tambah relasi `penghuni()` (`hasOne`).
- `Penghuni::$fillable` tambah `id_pemesanan`, `tanggal_masuk`, `tanggal_keluar`, `pakai_wifi`.
- `Penghuni` tambah relasi `pemesanan()` dan `pembayaran()` (`hasMany`).
- `Pembayaran::$fillable` tambah `id_penghuni`, `tanggal_bayar`, `no_kuitansi`, `qr_token`, `tanggal_terbit`, `diterbitkan_oleh`.
- `Pembayaran` tambah relasi `penghuni()` dan `penerbit()`.
- Cast `pakai_wifi` ke boolean pada `Pemesanan` dan `Penghuni`.
- Set `User::$timestamps = true` karena tabel final punya `created_at`/`updated_at`.
- Hapus `app/Models/Notifikasi.php`.

- [ ] **Step 4: Perbaiki `UserFactory`**

Ganti `definition()` agar sesuai kolom `users`:

```php
return [
    'username' => fake()->unique()->userName(),
    'email' => fake()->unique()->safeEmail(),
    'password' => static::$password ??= Hash::make('password'),
    'role' => 'penyewa',
    'auth_provider' => 'local',
    'profil_lengkap' => 0,
];
```

Tambahkan state:

```php
public function admin(): static
{
    return $this->state(fn () => [
        'role' => 'admin',
        'profil_lengkap' => 1,
    ]);
}
```

Hapus state `unverified()` yang memakai kolom `email_verified_at`, dan hapus import
`Illuminate\Support\Str` yang tidak lagi dipakai.

- [ ] **Step 5: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=ModelRelationsTest
```

Expected: PASS.

- [ ] **Step 6: Commit**

```powershell
git add app/Models database/factories/UserFactory.php tests/Feature/ModelRelationsTest.php
git commit -m "feat: align models and factory with final schema"
```

---

### Task 6: Status Kamar dan CRUD Kamar Admin

**Files:**
- Modify: `app/Http/Controllers/Admin/AdminRoomController.php`
- Modify: `resources/views/admin/tambah_kamar.blade.php`
- Modify: `resources/views/admin/edit_kamar.blade.php`
- Modify: `resources/views/user/pilihan_kamar.blade.php`
- Create: `tests/Feature/AdminRoomTest.php`

**Interfaces:**
- Produces: validasi status kamar hanya menerima `tersedia`, `dipesan`, `ditempati`, `maintenance`.
- Produces: kamar `ditempati` tidak bisa dihapus.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/AdminRoomTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('username', 'admin')->firstOrFail());
    }

    public function test_admin_can_create_room_with_ditempati_status(): void
    {
        $this->post('/admin/kamar', [
            'kode_kamar' => 'TES-1',
            'id_gedung' => 1,
            'lantai' => 1,
            'nomor_urut' => 1,
            'harga_sewa' => 450000,
            'status' => 'ditempati',
        ])->assertRedirect('/admin/kamar');

        $this->assertDatabaseHas('kamar', ['kode_kamar' => 'TES-1', 'status' => 'ditempati']);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->post('/admin/kamar', [
            'kode_kamar' => 'TES-2',
            'id_gedung' => 1,
            'lantai' => 1,
            'nomor_urut' => 2,
            'harga_sewa' => 450000,
            'status' => 'terisi',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('kamar', ['kode_kamar' => 'TES-2']);
    }

    public function test_occupied_room_cannot_be_deleted(): void
    {
        $kamar = \DB::table('kamar')->first();
        \DB::table('kamar')->where('id_kamar', $kamar->id_kamar)->update(['status' => 'ditempati']);

        $this->delete("/admin/kamar/{$kamar->id_kamar}/hapus")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar]);
    }
}
```

- [ ] **Step 2: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=AdminRoomTest
```

Expected: FAIL pada validasi status dan hapus kamar.

- [ ] **Step 3: Perbaiki `AdminRoomController`**

- `store`/`update` validasi:
  - `kode_kamar` required, unique (abaikan ID saat update).
  - `id_gedung` required, `exists:gedung,id_gedung`.
  - `lantai` required integer min 1.
  - `nomor_urut` required integer min 1.
  - `harga_sewa` required numeric min 0.
  - `status` required `in:tersedia,dipesan,ditempati,maintenance`.
- `store`/`update` menyimpan `nomor_urut`.
- `destroy`: blokir bila status `ditempati` atau `dipesan`.
- Pesan error memakai kata "ditempati", bukan "terisi".

- [ ] **Step 4: Perbaiki view**

- `tambah_kamar`: tambah input `nomor_urut`, dan `<option value="ditempati">Terisi / Ditempati</option>`.
- `edit_kamar`: tambah input `nomor_urut` dengan nilai lama, dan value `ditempati` selected bila `strtolower(old('status', $kamar->status)) === 'ditempati'`.
- `pilihan_kamar`: tambah cabang eksplisit `elseif ($status === 'ditempati')` dengan badge biru dan label `Terisi`.

- [ ] **Step 5: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=AdminRoomTest
```

Expected: PASS.

- [ ] **Step 6: Commit**

```powershell
git add app/Http/Controllers/Admin/AdminRoomController.php resources/views/admin/tambah_kamar.blade.php resources/views/admin/edit_kamar.blade.php resources/views/user/pilihan_kamar.blade.php tests/Feature/AdminRoomTest.php
git commit -m "fix: enforce final room status vocabulary"
```

---

### Task 7: Alur Pemesanan, Penerimaan, dan Pembayaran Pertama

**Files:**
- Modify: `app/Http/Controllers/RoomController.php`
- Modify: `app/Http/Controllers/Admin/AdminBookingController.php`
- Create: `tests/Feature/BookingFlowTest.php`

**Interfaces:**
- Produces: `RoomController::storePesanan()` menyimpan `pakai_wifi` dan memvalidasi upload.
- Produces: `AdminBookingController::accept()` hanya memproses status `menunggu`, membuat satu penghuni + satu pembayaran + kolom kuitansi.

- [ ] **Step 1: Tulis test alur pemesanan yang gagal**

`tests/Feature/BookingFlowTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
    }

    private function bookRoom(bool $wifi = true)
    {
        $user = User::factory()->create();
        $kamar = \DB::table('kamar')->where('status', 'tersedia')->first();

        $this->actingAs($user)->post('/pesan-kamar', [
            'id_kamar' => $kamar->id_kamar,
            'nama_lengkap' => 'Penyewa Test',
            'nik' => '3278010101010001',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'L',
            'status_pengguna' => 'mahasiswa',
            'universitas' => 'Universitas Test',
            'alamat_asal' => 'Kuningan',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa' => 1,
            'tambah_wifi' => $wifi ? '1' : '0',
            'metode_bayar' => 'transfer',
            'detail_bayar' => 'BCA 123',
            'foto_ktp' => UploadedFile::fake()->image('ktp.jpg'),
            'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/status-sewa');

        return [$user, $kamar, \DB::table('pemesanan')->latest('id_pemesanan')->first()];
    }

    public function test_booking_with_wifi_is_accepted_once(): void
    {
        [$user, $kamar, $pemesanan] = $this->bookRoom(true);

        $this->assertSame(1, (int) $pemesanan->pakai_wifi);
        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'status' => 'dipesan']);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)
            ->post("/admin/pemesanan/{$pemesanan->id_pemesanan}/terima", ['catatan_admin' => 'ok'])
            ->assertRedirect('/admin/pemesanan');

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'status' => 'ditempati']);
        $this->assertDatabaseCount('penghuni', 1);
        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertDatabaseHas('penghuni', ['pakai_wifi' => 1]);
        $this->assertDatabaseHas('pembayaran', ['tagihan_wifi' => 30000, 'status' => 'lunas']);

        $pembayaran = \DB::table('pembayaran')->first();
        $this->assertNotNull($pembayaran->qr_token);
        $this->assertNotNull($pembayaran->no_kuitansi);

        $this->actingAs($admin)
            ->post("/admin/pemesanan/{$pemesanan->id_pemesanan}/terima", ['catatan_admin' => 'lagi'])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('penghuni', 1);
        $this->assertDatabaseCount('pembayaran', 1);
    }

    public function test_booking_without_wifi_has_zero_wifi_bill(): void
    {
        [, , $pemesanan] = $this->bookRoom(false);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)->post("/admin/pemesanan/{$pemesanan->id_pemesanan}/terima");

        $this->assertDatabaseHas('penghuni', ['pakai_wifi' => 0]);
        $this->assertDatabaseHas('pembayaran', ['tagihan_wifi' => 0]);
    }

    public function test_invalid_ktp_upload_is_rejected(): void
    {
        $user = User::factory()->create();
        $kamar = \DB::table('kamar')->first();

        $this->actingAs($user)->post('/pesan-kamar', [
            'id_kamar' => $kamar->id_kamar,
            'nama_lengkap' => 'Penyewa Test',
            'nik' => '3278010101010001',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'L',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa' => 1,
            'foto_ktp' => UploadedFile::fake()->create('ktp.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('foto_ktp');

        $this->assertCount(0, Storage::disk('public')->files('ktp'));
    }

    public function test_invalid_payment_proof_upload_is_rejected(): void
    {
        $user = User::factory()->create();
        $kamar = \DB::table('kamar')->first();

        $this->actingAs($user)->post('/pesan-kamar', [
            'id_kamar' => $kamar->id_kamar,
            'nama_lengkap' => 'Penyewa Test',
            'nik' => '3278010101010001',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'L',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa' => 1,
            'bukti_bayar' => UploadedFile::fake()->create('bukti.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('bukti_bayar');

        $this->assertCount(0, Storage::disk('public')->files('bukti_bayar'));
    }
}
```

- [ ] **Step 2: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=BookingFlowTest
```

Expected: FAIL karena `pakai_wifi` belum disimpan, validasi upload belum ada, dan penerimaan belum memakai kolom baru.

- [ ] **Step 3: Perbaiki `RoomController::storePesanan`**

- Tambah validasi:
  - `id_kamar` required exists.
  - `nama_lengkap` required string max 100.
  - `nik` required digits:16.
  - `no_hp` required string max 15.
  - `jenis_kelamin` required in L,P.
  - `status_pengguna` nullable in mahasiswa,non_mahasiswa.
  - `universitas`, `alamat_asal` nullable string.
  - `tanggal_mulai` required date after_or_equal today.
  - `lama_sewa` required integer min 1.
  - `tambah_wifi` nullable boolean.
  - `foto_ktp` nullable image mimes jpg,jpeg,png max 2048.
  - `bukti_bayar` nullable file mimes jpg,jpeg,png,pdf max 2048.
- Simpan `'pakai_wifi' => $request->boolean('tambah_wifi')` pada insert `pemesanan`.
- Pertahankan penyimpanan info metode/bukti di `catatan_penyewa`; hapus ketergantungan pada teks `WiFi`.

- [ ] **Step 4: Perbaiki `AdminBookingController::accept`**

- Ambil pemesanan dengan `where('status_pemesanan', 'menunggu')`; bila tidak ada, redirect dengan error.
- `$tambah_wifi = (bool) $pemesanan->pakai_wifi;`
- Harga WiFi dari `fasilitas` nama `WiFi`.
- Insert `penghuni` dengan `pakai_wifi`.
- Insert/update `pembayaran` dengan `id_penghuni`, `id_pemesanan`, tagihan, total, status `lunas`, dan kolom kuitansi:
  - Gunakan `insertGetId` agar `id_pembayaran` tersedia untuk nomor kuitansi.
  - `no_kuitansi = 'KP-' . now()->format('Ymd') . '-' . $pembayaran->id_pembayaran`
  - `qr_token = Str::random(32)`
  - `tanggal_terbit = now()->toDateString()`
  - `diterbitkan_oleh = Auth::id()`
- Hapus semua akses ke tabel `kuitansi`.
- Ubah status kamar menjadi `ditempati`.
- `reject` hanya memproses `menunggu` dan mengembalikan kamar ke `tersedia`.

- [ ] **Step 5: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=BookingFlowTest
```

Expected: PASS.

- [ ] **Step 6: Commit**

```powershell
git add app/Http/Controllers/RoomController.php app/Http/Controllers/Admin/AdminBookingController.php tests/Feature/BookingFlowTest.php
git commit -m "feat: store wifi intent and merge receipt into payment"
```

---

### Task 8: Manajemen Penghuni dan WiFi

**Files:**
- Modify: `app/Http/Controllers/Admin/AdminTenantController.php`
- Modify: `resources/views/admin/penghuni.blade.php`
- Modify: `resources/views/admin/tambah_penghuni.blade.php`
- Modify: `resources/views/admin/edit_penghuni.blade.php`
- Create: `tests/Feature/TenantManagementTest.php`

**Interfaces:**
- Produces: `AdminTenantController::store()` bisa menambah penghuni tanpa `id_pemesanan`.
- Produces: `index`/`edit` membaca `penghuni.pakai_wifi` langsung.
- Produces: `destroy()` menghapus penghuni tanpa menghapus pembayaran.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/TenantManagementTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('username', 'admin')->firstOrFail());
    }

    public function test_admin_can_add_tenant_without_booking(): void
    {
        $user = User::factory()->create();
        $kamar = \DB::table('kamar')->where('status', 'tersedia')->first();

        $this->post('/admin/penghuni', [
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => now()->toDateString(),
            'tanggal_keluar' => now()->addMonth()->toDateString(),
            'wifi' => '1',
        ])->assertRedirect('/admin/penghuni');

        $this->assertDatabaseHas('penghuni', [
            'id_user' => $user->id_user,
            'id_pemesanan' => null,
            'pakai_wifi' => 1,
        ]);
        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'status' => 'ditempati']);
    }

    public function test_edit_tenant_toggles_wifi(): void
    {
        $user = User::factory()->create();
        $kamar = \DB::table('kamar')->first();
        $id = \DB::table('penghuni')->insertGetId([
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => now()->toDateString(),
            'status' => 'aktif',
            'pakai_wifi' => 1,
        ]);

        $this->put("/admin/penghuni/{$id}", [
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => now()->toDateString(),
            'tanggal_keluar' => now()->addMonth()->toDateString(),
            'status' => 'aktif',
        ])->assertRedirect('/admin/penghuni');

        $this->assertDatabaseHas('penghuni', ['id_penghuni' => $id, 'pakai_wifi' => 0]);
    }

    public function test_deleting_tenant_keeps_payment_history(): void
    {
        $user = User::factory()->create();
        $kamar = \DB::table('kamar')->first();
        $pemesananId = \DB::table('pemesanan')->insertGetId([
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_pesan' => now()->toDateString(),
            'tanggal_mulai' => now()->toDateString(),
            'lama_sewa' => 1,
            'status_pemesanan' => 'dikonfirmasi',
        ]);
        $id = \DB::table('penghuni')->insertGetId([
            'id_pemesanan' => $pemesananId,
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => now()->toDateString(),
            'status' => 'aktif',
        ]);
        $bayarId = \DB::table('pembayaran')->insertGetId([
            'id_penghuni' => $id,
            'id_pemesanan' => $pemesananId,
            'periode_bulan' => 12,
            'periode_tahun' => 2026,
            'tagihan_sewa' => 450000,
            'tagihan_wifi' => 0,
            'total_tagihan' => 450000,
            'status' => 'lunas',
        ]);

        $this->delete("/admin/penghuni/{$id}/hapus")->assertRedirect('/admin/penghuni');

        $this->assertDatabaseMissing('penghuni', ['id_penghuni' => $id]);
        $this->assertDatabaseHas('pembayaran', [
            'id_pembayaran' => $bayarId,
            'id_penghuni' => null,
            'id_pemesanan' => $pemesananId,
        ]);
    }
}
```

- [ ] **Step 2: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=TenantManagementTest
```

Expected: FAIL karena controller masih memakai tabel fasilitas tambahan dan `id_pemesanan` wajib.

- [ ] **Step 3: Perbaiki `AdminTenantController`**

- `index`: ganti subquery `fasilitas_tambahan_penghuni` dengan `'p.pakai_wifi'`.
- `edit`: ganti subquery dengan `'p.pakai_wifi'`.
- `store`: insert `pakai_wifi` dari `$request->boolean('wifi')`; jangan isi `id_pemesanan`; set kamar `ditempati`.
- `update`: update `pakai_wifi`; hapus insert/delete `fasilitas_tambahan_penghuni`; set kamar `ditempati`; saat status `keluar`, set kamar `tersedia`.
- `destroy`: hapus penghuni; set kamar `tersedia`; jangan hapus pembayaran.
- Pastikan semua status kamar memakai `ditempati`.

- [ ] **Step 4: Sesuaikan view**

- `admin/penghuni`: `$p->pakai_wifi` sudah benar; tidak ada perubahan struktur.
- `admin/tambah_penghuni`: checkbox `name="wifi"` tetap; controller yang memetakan ke `pakai_wifi`.
- `admin/edit_penghuni`: checkbox memakai `old('wifi', $penghuni->pakai_wifi)`.

- [ ] **Step 5: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=TenantManagementTest
```

Expected: PASS.

- [ ] **Step 6: Commit**

```powershell
git add app/Http/Controllers/Admin/AdminTenantController.php resources/views/admin/penghuni.blade.php resources/views/admin/tambah_penghuni.blade.php resources/views/admin/edit_penghuni.blade.php tests/Feature/TenantManagementTest.php
git commit -m "feat: simplify tenant wifi and preserve payment history"
```

---

### Task 9: Kuitansi di Halaman User dan PDF

**Files:**
- Modify: `app/Http/Controllers/ProfileController.php`
- Modify: `resources/views/user/pdf_kuitansi.blade.php`
- Modify: `resources/views/user/tagihan.blade.php` (bila perlu)
- Create: `tests/Feature/KuitansiTest.php`

**Interfaces:**
- Produces: `ProfileController::tagihan()` membaca `pembayaran.qr_token` tanpa join `kuitansi`.
- Produces: `ProfileController::verifyKuitansi()` mencari pembayaran lewat `qr_token` dan tetap bekerja setelah penghuni dihapus.

- [ ] **Step 1: Tulis test kuitansi yang gagal**

`tests/Feature/KuitansiTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KuitansiTest extends TestCase
{
    use RefreshDatabase;

    private function createPaidPayment(): array
    {
        $this->seed();
        $user = User::factory()->create();
        $kamar = \DB::table('kamar')->first();
        $pemesananId = \DB::table('pemesanan')->insertGetId([
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_pesan' => now()->toDateString(),
            'tanggal_mulai' => now()->toDateString(),
            'lama_sewa' => 1,
            'status_pemesanan' => 'dikonfirmasi',
        ]);
        $penghuniId = \DB::table('penghuni')->insertGetId([
            'id_pemesanan' => $pemesananId,
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => now()->toDateString(),
            'status' => 'aktif',
        ]);
        $pembayaranId = \DB::table('pembayaran')->insertGetId([
            'id_penghuni' => $penghuniId,
            'id_pemesanan' => $pemesananId,
            'periode_bulan' => 12,
            'periode_tahun' => 2026,
            'tagihan_sewa' => 450000,
            'tagihan_wifi' => 30000,
            'total_tagihan' => 480000,
            'status' => 'lunas',
            'no_kuitansi' => 'KP-20261204-1',
            'qr_token' => 'token-test-123',
            'tanggal_terbit' => now()->toDateString(),
            'diterbitkan_oleh' => User::where('username', 'admin')->value('id_user'),
        ]);

        return [$user, $pembayaranId, $penghuniId, $pemesananId];
    }

    public function test_user_sees_receipt_link_and_pdf(): void
    {
        [$user] = $this->createPaidPayment();

        $this->actingAs($user)->get('/tagihan')->assertOk()->assertSee('Kuitansi PDF');
        $this->get('/kuitansi/verify/token-test-123')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_invalid_token_returns_404(): void
    {
        $this->get('/kuitansi/verify/token-palsu')->assertNotFound();
    }

    public function test_receipt_still_works_after_tenant_deleted(): void
    {
        [$user, , $penghuniId] = $this->createPaidPayment();

        \DB::table('penghuni')->where('id_penghuni', $penghuniId)->delete();

        $this->get('/kuitansi/verify/token-test-123')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
```

- [ ] **Step 2: Jalankan test dan pastikan gagal**

```powershell
php artisan test --filter=KuitansiTest
```

Expected: FAIL karena controller masih join tabel `kuitansi` dan view memakai `$kuitansi`.

- [ ] **Step 3: Perbaiki `ProfileController`**

- `tagihan()`: hapus `leftJoin('kuitansi as kt', ...)` dan `select('b.*', 'k.kode_kamar', 'kt.qr_token')`; cukup `select('b.*', 'k.kode_kamar')`.
- `verifyKuitansi($token)`:
  - Ambil `pembayaran` dengan `where('qr_token', $token)->where('status', 'lunas')`.
  - Join `penghuni` dan `pemesanan` dengan `leftJoin`.
  - Join `users` memakai `COALESCE(ph.id_user, p.id_user)`.
  - Join `kamar` memakai `COALESCE(ph.id_kamar, p.id_kamar)`.
  - Select `b.*`, `u.nama_lengkap`, `k.kode_kamar`.
  - Bila tidak ditemukan, `abort(404)`.
  - Render `user.pdf_kuitansi` dengan `compact('pembayaran')`.

- [ ] **Step 4: Perbaiki `pdf_kuitansi.blade.php`**

Ganti semua `$kuitansi->tanggal_terbit`, `$kuitansi->no_kuitansi`, dan `$kuitansi->qr_token` menjadi `$pembayaran->tanggal_terbit`, `$pembayaran->no_kuitansi`, dan `$pembayaran->qr_token`.

- [ ] **Step 5: Jalankan test dan pastikan lulus**

```powershell
php artisan test --filter=KuitansiTest
```

Expected: PASS. Bila DomPDF menulis font ke storage, pastikan `storage/fonts` ada.

- [ ] **Step 6: Commit**

```powershell
git add app/Http/Controllers/ProfileController.php resources/views/user/pdf_kuitansi.blade.php resources/views/user/tagihan.blade.php tests/Feature/KuitansiTest.php
git commit -m "feat: serve receipts from payment records"
```

---

### Task 10: Bersihkan Referensi Tabel Lama

**Files:**
- Modify: file apa pun yang masih menyebut tabel lama.
- Modify: `resources/views/user/jadwal_survei.blade.php`
- Delete: `app/Models/Notifikasi.php` (bila belum terhapus di Task 5).

**Interfaces:**
- Produces: tidak ada lagi akses kode ke `kuitansi`, `fasilitas_tambahan_penghuni`, `foto_kamar`, atau `notifikasi`.
- Produces: view survei membandingkan status lowercase (`pending`, `selesai`, `batal`).

- [ ] **Step 1: Cari referensi tabel lama**

```powershell
Select-String -Path (Get-ChildItem app,resources\views -Recurse -File -Include *.php).FullName -Pattern "fasilitas_tambahan_penghuni|foto_kamar|notifikasi|DB::table\('kuitansi'\)|leftJoin\('kuitansi'"
```

Expected: tidak ada hasil.

- [ ] **Step 2: Cari status lama**

```powershell
Select-String -Path (Get-ChildItem app,resources\views -Recurse -File -Include *.php).FullName -Pattern "'terisi'|\"terisi\"|value=\"terisi\""
```

Expected: hanya sisa komentar atau tidak ada. Semua penulisan status harus `ditempati`.

- [ ] **Step 3: Samakan status survei dengan enum lowercase**

Ubah perbandingan di `resources/views/user/jadwal_survei.blade.php` dari
`'Pending'` / `'Selesai'` menjadi `'pending'` / `'selesai'`. Tampilkan label
dengan `ucfirst($row['status'])` agar tetap terbaca.

- [ ] **Step 4: Hapus model dan referensi yang tersisa**

Hapus `app/Models/Notifikasi.php` bila masih ada. Perbaiki referensi yang ditemukan.

- [ ] **Step 5: Jalankan seluruh test**

```powershell
php artisan test
```

Expected: semua test PASS.

- [ ] **Step 6: Commit**

```powershell
git add -A
git commit -m "chore: remove legacy table references"
```

---

### Task 11: Eksekusi Reset Database Nyata

**Files:**
- Tidak ada file kode baru.
- Database: `kos_patra`.

**Interfaces:**
- Consumes: backup dari Task 1, migration Task 2–3, seeder Task 4.
- Produces: database bersih dengan 8 tabel, 1 admin, 100 kamar tersedia.

- [ ] **Step 1: Backup ulang tepat sebelum reset**

```powershell
$env:Path += ";C:\xampp\mysql\bin"
mysqldump -u root --result-file=database\backups\kos_patra_pre_reset_2026-12-04.sql kos_patra
(Select-String -Path database\backups\kos_patra_pre_reset_2026-12-04.sql -Pattern "CREATE TABLE").Count
```

Expected: minimal 12. Jangan lanjut bila kurang.

- [ ] **Step 2: Pastikan seeder JSON berisi 100 kamar**

```powershell
(Get-Content database\seeders\data\kamar.json -Raw | ConvertFrom-Json).Count
```

Expected: 100.

- [ ] **Step 3: Jalankan reset**

```powershell
php artisan config:clear
php artisan migrate:fresh --seed
```

Expected: semua migration berjalan, seeder selesai tanpa error.

- [ ] **Step 4: Verifikasi database**

```powershell
$env:Path += ";C:\xampp\mysql\bin"
mysql -u root -e "USE kos_patra; SHOW TABLES; SELECT COUNT(*) users FROM users; SELECT role,COUNT(*) n FROM users GROUP BY role; SELECT COUNT(*) gedung FROM gedung; SELECT COUNT(*) fasilitas FROM fasilitas; SELECT status,COUNT(*) n FROM kamar GROUP BY status; SELECT COUNT(*) pemesanan FROM pemesanan; SELECT COUNT(*) penghuni FROM penghuni; SELECT COUNT(*) pembayaran FROM pembayaran; SELECT COUNT(*) survei FROM survei;"
```

Expected:
- 8 tabel aplikasi + `migrations`.
- users 1, role admin.
- gedung 4, fasilitas 6, kamar 100 dengan status `tersedia` 100.
- pemesanan, penghuni, pembayaran, survei 0.

- [ ] **Step 5: Bersihkan upload pribadi**

```powershell
Remove-Item -Recurse -Force storage\app\public\ktp -ErrorAction SilentlyContinue
Remove-Item -Recurse -Force storage\app\public\bukti_bayar -ErrorAction SilentlyContinue
Remove-Item -Recurse -Force public\Assets\uploads -ErrorAction SilentlyContinue
```

Expected: folder upload lama hilang; `public/Assets/img/kamar` tetap ada.

- [ ] **Step 6: Smoke test manual**

1. Buka `/login`, masuk dengan `admin` / `admin123`.
2. Buka `/admin/dashboard`, `/admin/kamar`, `/admin/penghuni`, `/admin/pembayaran`.
3. Buka `/`, `/pilihan-kamar`, `/detail-kamar/1`.
4. Pastikan 100 kamar tampil tersedia dan dashboard tidak error.

Tidak ada commit di task ini karena reset database tidak mengubah file. Perubahan
kode sudah di-commit di task sebelumnya.

---

### Task 12: Dokumentasi Setup dan Verifikasi Akhir

**Files:**
- Modify: `.env.example`
- Modify: `README.md`

**Interfaces:**
- Produces: instruksi setup yang sesuai skema baru dan kredensial admin.
- Produces: `.env.example` memakai MySQL dan driver `file`/`sync` agar instalasi baru tidak membutuhkan tabel `sessions`, `cache`, atau `jobs`.

- [ ] **Step 1: Perbarui `.env.example`**

Karena tabel `sessions`, `cache`, dan `jobs` tidak lagi dibuat, ubah:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kos_patra
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
QUEUE_CONNECTION=sync
CACHE_STORE=file
```

- [ ] **Step 2: Perbarui `README.md`**

Tambahkan bagian:

```markdown
## Setup

1. `composer install`
2. `npm install`
3. Salin `.env.example` ke `.env`, lalu `php artisan key:generate`
4. Buat database `kos_patra`
5. `php artisan migrate --seed`
6. `npm run build`
7. `php artisan serve`

## Akun Admin

- Username: `admin`
- Password: `admin123`
- Ganti password setelah login pertama.

## Test

Buat database `kos_patra_test`, lalu jalankan `php artisan test`.
```

- [ ] **Step 3: Jalankan seluruh test**

```powershell
php artisan test
```

Expected: semua PASS.

- [ ] **Step 4: Verifikasi migrasi dari nol lewat test**

```powershell
php artisan test --filter=DatabaseSchemaTest
```

Expected: PASS; `RefreshDatabase` membangun ulang database `kos_patra_test` dari nol.

- [ ] **Step 5: Commit**

```powershell
git add .env.example README.md
git commit -m "docs: update setup and admin credentials"
```

---

## Catatan Eksekusi

- Task 1–10 aman dijalankan pada database test; database nyata belum disentuh.
- Task 11 adalah satu-satunya langkah destruktif dan hanya dijalankan setelah semua test lulus serta backup terverifikasi.
- Bila Task 11 gagal di tengah jalan, restore `database/backups/kos_patra_pre_reset_2026-12-04.sql`.
- Password `admin123` hanya untuk akses awal; pengguna wajib menggantinya.
