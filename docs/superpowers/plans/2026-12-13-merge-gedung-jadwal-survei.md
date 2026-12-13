# Gabung Gedung ke Kamar dan Ganti Survei menjadi Jadwal Survei — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menghapus tabel `gedung` dengan menyimpan data gedung di `kamar`, dan mengganti `survei` menjadi `jadwal_survei` yang wajib login.

**Architecture:** Skema diubah langsung di migration karena database masih lokal dan transaksi kosong. Seluruh query yang memakai `JOIN gedung` diganti membaca kolom gedung dari `kamar`. Survei memakai `users` sebagai identitas pengaju dan tetap berupa tabel terpisah agar satu user bisa memiliki banyak pengajuan.

**Tech Stack:** Laravel 12, PHP 8.x, MySQL (`kos_patra`, `kos_patra_test`), PHPUnit, Blade, Tailwind.

**Spec:** `docs/superpowers/specs/2026-12-13-merge-gedung-jadwal-survei-design.md`

## Global Constraints

- Tabel aplikasi final: `users`, `kamar`, `fasilitas`, `jadwal_survei`, `pemesanan`, `penghuni`, `pembayaran`, plus `migrations`.
- Tabel `gedung` dan `survei` tidak boleh ada.
- Status kamar hanya `tersedia`, `dipesan`, `ditempati`, `maintenance`.
- Status survei hanya `pending`, `selesai`, `batal`.
- `kode_gedung` dinormalisasi menjadi huruf besar dan tidak boleh kosong.
- Nama dan jenis kelamin gedung untuk gedung yang sudah ada selalu diambil ulang dari server.
- Survey wajib login; nama dan No HP boleh dilengkapi di form survei.
- Jangan menambah package baru.
- Test memakai MySQL `kos_patra_test`.
- Git lokal saja; jangan menambah remote atau melakukan push.
- Setiap task diakhiri dengan test yang dijalankan dan commit.

## Review Focus

1. Guest membuka `/survei` harus diarahkan ke `/login`, bukan error 500.
2. User dengan `nama_lengkap` atau `no_hp` kosong harus bisa mengisinya di form survei, dan nilainya tersimpan ke `users`.
3. Admin membuat kamar dengan kode gedung huruf kecil harus dinormalisasi ke huruf besar, dan nama/jenis kelamin gedung diambil dari data gedung yang ada.
4. Kamar berstatus `ditempati` atau `dipesan` tidak boleh dipindah ke gedung lain.
5. Halaman beranda harus menampilkan maksimal satu kamar per gedung tanpa duplikat akibat grouping.

---

### Task 1: Skema final `kamar` dan `jadwal_survei`

**Files:**
- Modify: `database/migrations/2026_12_04_000003_create_kamar_table.php`
- Delete: `database/migrations/2026_12_04_000001_create_gedung_table.php`
- Delete: `database/migrations/2026_12_04_000004_create_survei_table.php`
- Create: `database/migrations/2026_12_04_000004_create_jadwal_survei_table.php`
- Modify: `tests/Feature/DatabaseSchemaTest.php`

**Interfaces:**
- Produces: tabel `kamar` dengan kolom `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung`, tanpa `id_gedung`.
- Produces: tabel `jadwal_survei` dengan PK `id_jadwal_survei`, FK `id_user`.

- [ ] **Step 1: Tulis test skema gagal**

Ganti isi `tests/Feature/DatabaseSchemaTest.php` dengan kontrak final:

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
        foreach (['users', 'fasilitas', 'kamar'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada.");
        }

        foreach (['gedung', 'survei', 'kuitansi', 'fasilitas_tambahan_penghuni', 'foto_kamar', 'notifikasi'] as $table) {
            $this->assertFalse(Schema::hasTable($table), "Tabel lama {$table} masih ada.");
        }
    }

    public function test_kamar_holds_building_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('kamar', [
            'id_kamar', 'kode_gedung', 'nama_gedung', 'jenis_kelamin_gedung',
            'lantai', 'nomor_urut', 'kode_kamar', 'harga_sewa', 'status',
            'catatan_kondisi', 'foto_khusus',
        ]));
        $this->assertFalse(Schema::hasColumn('kamar', 'id_gedung'));
    }

    public function test_jadwal_survei_table_has_final_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('jadwal_survei', [
            'id_jadwal_survei', 'id_user', 'tanggal_survei', 'jam_survei',
            'catatan', 'status', 'created_at', 'updated_at',
        ]));
        $this->assertFalse(Schema::hasColumn('jadwal_survei', 'nama_pendaftar'));
        $this->assertFalse(Schema::hasColumn('jadwal_survei', 'no_whatsapp'));
    }

    public function test_kamar_status_enum_uses_ditempati(): void
    {
        $type = \DB::selectOne("SHOW COLUMNS FROM kamar WHERE Field = 'status'")->Type;

        $this->assertStringContainsString("'ditempati'", $type);
        $this->assertStringNotContainsString("'terisi'", $type);
    }

    public function test_jadwal_survei_status_enum_is_lowercase(): void
    {
        $type = \DB::selectOne("SHOW COLUMNS FROM jadwal_survei WHERE Field = 'status'")->Type;

        $this->assertStringContainsString("'pending'", $type);
        $this->assertStringNotContainsString("'Pending'", $type);
    }

    public function test_transaction_tables_exist(): void
    {
        foreach (['jadwal_survei', 'pemesanan', 'penghuni', 'pembayaran'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada.");
        }
    }
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=DatabaseSchemaTest`
Expected: FAIL karena `kamar` masih memiliki `id_gedung` dan tabel `gedung` masih ada.

- [ ] **Step 3: Tulis ulang migration `kamar`**

`database/migrations/2026_12_04_000003_create_kamar_table.php`:

```php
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
```

- [ ] **Step 4: Hapus migration `gedung` dan buat migration `jadwal_survei`**

Hapus `database/migrations/2026_12_04_000001_create_gedung_table.php`.
Hapus `database/migrations/2026_12_04_000004_create_survei_table.php`.

Buat `database/migrations/2026_12_04_000004_create_jadwal_survei_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_survei', function (Blueprint $table) {
            $table->increments('id_jadwal_survei');
            $table->unsignedInteger('id_user');
            $table->date('tanggal_survei');
            $table->time('jam_survei');
            $table->text('catatan')->nullable();
            $table->enum('status', ['pending', 'selesai', 'batal'])->default('pending');
            $table->timestamps();
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->index(['id_user', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_survei');
    }
};
```

- [ ] **Step 5: Jalankan test skema**

Run: `php artisan test --filter=DatabaseSchemaTest`
Expected: PASS, 6 tests.

- [ ] **Step 6: Commit**

```bash
git add database/migrations tests/Feature/DatabaseSchemaTest.php
git commit -m "feat: merge building into rooms and rename survey table"
```

---

### Task 2: Seeder dan model mengikuti skema baru

**Files:**
- Delete: `app/Models/Gedung.php`
- Modify: `app/Models/Kamar.php`
- Delete: `database/seeders/GedungSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `database/seeders/KamarSeeder.php`
- Modify: `tests/Feature/SeederTest.php`

**Interfaces:**
- Consumes: kolom `kamar.kode_gedung`, `kamar.nama_gedung`, `kamar.jenis_kelamin_gedung` dari Task 1.
- Produces: 100 kamar dengan 4 gedung unik dan tanpa tabel `gedung`.

- [ ] **Step 1: Tulis test seeder gagal**

Ganti `tests/Feature/SeederTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_clean_master_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
        $this->assertDatabaseCount('pemesanan', 0);
        $this->assertDatabaseCount('penghuni', 0);
        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertDatabaseCount('jadwal_survei', 0);
        $this->assertFalse(Schema::hasTable('gedung'));

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('admin123', $admin->password));
        $this->assertSame(0, DB::table('kamar')->where('status', '!=', 'tersedia')->count());
    }

    public function test_seeders_store_building_data_on_rooms(): void
    {
        $this->seed();

        $this->assertSame(4, DB::table('kamar')->distinct()->count('kode_gedung'));
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'A', 'nama_gedung' => 'Gedung A', 'jenis_kelamin_gedung' => 'L']);
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'B', 'nama_gedung' => 'Gedung B', 'jenis_kelamin_gedung' => 'L']);
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'C', 'nama_gedung' => 'Gedung C', 'jenis_kelamin_gedung' => 'P']);
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'D', 'nama_gedung' => 'Gedung D', 'jenis_kelamin_gedung' => 'Umum']);
    }

    public function test_seeders_can_run_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
    }
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=SeederTest`
Expected: FAIL karena `KamarSeeder` masih membaca tabel `gedung`.

- [ ] **Step 3: Perbarui model dan hapus model `Gedung`**

Hapus `app/Models/Gedung.php`. Pada `app/Models/Kamar.php`:

- Hapus method `gedung()`.
- Tambahkan `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung` ke `$fillable`.
- Hapus `id_gedung` dari `$fillable`.

- [ ] **Step 4: Perbarui seeder**

Hapus `database/seeders/GedungSeeder.php`.
Pada `database/seeders/DatabaseSeeder.php`, hapus `GedungSeeder::class` dari array `$this->call([...])`.

Ganti isi `database/seeders/KamarSeeder.php`:

```php
<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/kamar.json')), true, 512, JSON_THROW_ON_ERROR);

        $gedungMap = [
            'A' => ['nama_gedung' => 'Gedung A', 'jenis_kelamin_gedung' => 'L'],
            'B' => ['nama_gedung' => 'Gedung B', 'jenis_kelamin_gedung' => 'L'],
            'C' => ['nama_gedung' => 'Gedung C', 'jenis_kelamin_gedung' => 'P'],
            'D' => ['nama_gedung' => 'Gedung D', 'jenis_kelamin_gedung' => 'Umum'],
        ];

        foreach ($rows as $row) {
            $kode = strtoupper($row['kode_gedung']);
            $gedung = $gedungMap[$kode];

            Kamar::firstOrCreate(
                ['kode_kamar' => $row['kode_kamar']],
                [
                    'kode_gedung' => $kode,
                    'nama_gedung' => $gedung['nama_gedung'],
                    'jenis_kelamin_gedung' => $gedung['jenis_kelamin_gedung'],
                    'lantai' => $row['lantai'],
                    'nomor_urut' => $row['nomor_urut'],
                    'harga_sewa' => $row['harga_sewa'],
                    'status' => 'tersedia',
                    'catatan_kondisi' => $row['catatan_kondisi'],
                    'foto_khusus' => $row['foto_khusus'],
                ]
            );
        }
    }
}
```

- [ ] **Step 5: Jalankan test seeder**

Run: `php artisan test --filter=SeederTest`
Expected: PASS, 3 tests.

- [ ] **Step 6: Commit**

```bash
git add app/Models database/seeders tests/Feature/SeederTest.php
git commit -m "feat: seed building data on rooms"
```

---

### Task 3: Query publik dan booking tanpa join gedung

**Files:**
- Modify: `app/Http/Controllers/HomeController.php`
- Modify: `app/Http/Controllers/PilihanKamarController.php`
- Modify: `app/Http/Controllers/RoomController.php`
- Modify: `app/Http/Controllers/ProfileController.php`
- Modify: `resources/views/user/pesan_kamar.blade.php`
- Modify: `tests/Feature/PageSmokeTest.php`
- Modify: `tests/Feature/BookingFlowTest.php`

**Interfaces:**
- Consumes: kolom gedung di `kamar` dari Task 1.
- Produces: array kamar dengan kunci `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung`; tidak ada `id_gedung`.

- [ ] **Step 1: Tulis test gagal**

Pada `tests/Feature/PageSmokeTest.php`, ganti query di `test_user_pages_render()`:

```php
$kamar = DB::table('kamar')
    ->where('status', 'tersedia')
    ->whereIn('jenis_kelamin_gedung', ['L', 'P'])
    ->firstOrFail();

$expected = strtolower((string) $kamar->jenis_kelamin_gedung) === 'p' ? 'P' : 'L';
```

Pada `tests/Feature/BookingFlowTest.php`, ganti `availableRoom()`:

```php
private function availableRoom(): object
{
    return DB::table('kamar')
        ->where('status', 'tersedia')
        ->whereIn('jenis_kelamin_gedung', ['L', 'P'])
        ->firstOrFail();
}
```

Ganti dua pemakaian gender:

```php
$gender = strtolower((string) $kamar->jenis_kelamin_gedung) === 'p' ? 'P' : 'L';
```

```php
$gender = strtolower((string) $kamar->jenis_kelamin_gedung) === 'p' ? 'L' : 'P';
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter="PageSmokeTest|BookingFlowTest"`
Expected: FAIL karena controller masih memakai `JOIN gedung` dan `id_gedung`.

- [ ] **Step 3: Perbarui `HomeController`**

Ganti query `$preview_rooms` menjadi satu kamar per gedung tanpa join:

```php
$preview_rooms = DB::select("
    SELECT k.id_kamar, k.kode_kamar, k.harga_sewa, k.status, k.foto_khusus,
           k.catatan_kondisi, k.kode_gedung, k.nama_gedung, k.jenis_kelamin_gedung
    FROM kamar k
    JOIN (
        SELECT kode_gedung, MIN(id_kamar) AS id_kamar
        FROM kamar
        WHERE status = 'tersedia'
        GROUP BY kode_gedung
    ) x ON x.id_kamar = k.id_kamar
    ORDER BY k.kode_gedung ASC
    LIMIT 3
");
```

- [ ] **Step 4: Perbarui `PilihanKamarController`**

Query kamar tidak memakai join:

```php
$rooms_raw = DB::select("
    SELECT id_kamar, kode_gedung, nama_gedung, jenis_kelamin_gedung,
           lantai, nomor_urut, kode_kamar, harga_sewa, status,
           catatan_kondisi, foto_khusus
    FROM kamar
    ORDER BY kode_gedung ASC, lantai ASC, nomor_urut ASC
");
```

Daftar gedung:

```php
$gedung_list = DB::select("
    SELECT kode_gedung,
           MAX(nama_gedung) AS nama_gedung,
           MAX(jenis_kelamin_gedung) AS jenis_kelamin,
           MAX(lantai) AS jumlah_lantai,
           COUNT(*) AS total_kamar
    FROM kamar
    GROUP BY kode_gedung
    ORDER BY kode_gedung ASC
");
```

Pada loop, gunakan `$row['kode_gedung']`, `$row['nama_gedung']`, `$row['jenis_kelamin_gedung']`. Hapus `'id_gedung'` dari array `$rooms`. Ganti `$row['jenis_kelamin']` menjadi `$row['jenis_kelamin_gedung']`.

- [ ] **Step 5: Perbarui `RoomController`**

`detailKamar()`:

```php
$detail = DB::table('kamar')
    ->where('id_kamar', $id_kamar)
    ->first();
```

Gunakan `$detail->kode_gedung`, `$detail->nama_gedung`, `$detail->jenis_kelamin_gedung`.

`pesanKamar()`:

```php
$kamar = DB::table('kamar')
    ->where('id_kamar', $id_kamar)
    ->where('status', 'tersedia')
    ->first();
```

Hapus `JOIN gedung`. Pastikan hasil select menyertakan `jenis_kelamin_gedung`.

`storePesanan()`:

```php
$kamar = DB::table('kamar')
    ->where('id_kamar', $id_kamar)
    ->where('status', 'tersedia')
    ->lockForUpdate()
    ->first();
```

Ganti `$kamar->jenis_kelamin_gedung` sebagai aturan gender.

- [ ] **Step 6: Perbarui `ProfileController::statusSewa()`**

Hapus `join('gedung as g', ...)`. Ganti select menjadi:

```php
->select('p.*', 'k.kode_kamar', 'k.nama_gedung')
```

- [ ] **Step 7: Perbarui view `pesan_kamar.blade.php`**

Ganti `$kamar['jenis_kelamin']` pada baris badge gender menjadi `$kamar['jenis_kelamin_gedung']`.

- [ ] **Step 8: Jalankan test**

Run: `php artisan test --filter="PageSmokeTest|BookingFlowTest"`
Expected: PASS.

- [ ] **Step 9: Commit**

```bash
git add app/Http/Controllers resources/views/user/pesan_kamar.blade.php tests/Feature/PageSmokeTest.php tests/Feature/BookingFlowTest.php
git commit -m "refactor: read building data directly from rooms"
```

---

### Task 4: CRUD kamar admin dengan gedung di `kamar`

**Files:**
- Modify: `app/Http/Controllers/Admin/AdminRoomController.php`
- Modify: `resources/views/admin/kamar.blade.php`
- Modify: `resources/views/admin/tambah_kamar.blade.php`
- Modify: `resources/views/admin/edit_kamar.blade.php`
- Modify: `tests/Feature/AdminRoomTest.php`

**Interfaces:**
- Consumes: kolom gedung di `kamar`.
- Produces: form kontrak `building_mode` = `existing|new`; `kode_gedung` selalu huruf besar.

- [ ] **Step 1: Tulis test gagal**

Ganti `tests/Feature/AdminRoomTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_admin_can_create_room_in_existing_building(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'existing',
            'kode_gedung' => 'a',
            'kode_kamar' => 'TES-1',
            'lantai' => 1,
            'nomor_urut' => 1,
            'harga_sewa' => 450000,
            'status' => 'ditempati',
        ])->assertRedirect('/admin/kamar');

        $this->assertDatabaseHas('kamar', [
            'kode_kamar' => 'TES-1',
            'kode_gedung' => 'A',
            'nama_gedung' => 'Gedung A',
            'jenis_kelamin_gedung' => 'L',
        ]);
    }

    public function test_admin_can_create_room_in_new_building(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'new',
            'kode_gedung' => 'e',
            'nama_gedung' => 'Gedung E',
            'jenis_kelamin_gedung' => 'P',
            'kode_kamar' => 'E1-1',
            'lantai' => 1,
            'nomor_urut' => 1,
            'harga_sewa' => 500000,
            'status' => 'tersedia',
        ])->assertRedirect('/admin/kamar');

        $this->assertDatabaseHas('kamar', [
            'kode_kamar' => 'E1-1',
            'kode_gedung' => 'E',
            'nama_gedung' => 'Gedung E',
            'jenis_kelamin_gedung' => 'P',
        ]);
    }

    public function test_duplicate_new_building_code_is_rejected(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'new',
            'kode_gedung' => 'A',
            'nama_gedung' => 'Gedung Palsu',
            'jenis_kelamin_gedung' => 'P',
            'kode_kamar' => 'TES-3',
            'lantai' => 1,
            'nomor_urut' => 1,
            'harga_sewa' => 450000,
            'status' => 'tersedia',
        ])->assertSessionHasErrors('kode_gedung');

        $this->assertDatabaseMissing('kamar', ['kode_kamar' => 'TES-3']);
    }

    public function test_occupied_room_cannot_move_building(): void
    {
        $kamar = DB::table('kamar')->where('kode_gedung', 'A')->first();
        DB::table('kamar')->where('id_kamar', $kamar->id_kamar)->update(['status' => 'ditempati']);

        $this->put("/admin/kamar/{$kamar->id_kamar}", [
            'kode_gedung' => 'B',
            'kode_kamar' => $kamar->kode_kamar,
            'lantai' => $kamar->lantai,
            'nomor_urut' => $kamar->nomor_urut,
            'harga_sewa' => $kamar->harga_sewa,
            'status' => 'ditempati',
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'kode_gedung' => 'A']);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'existing',
            'kode_gedung' => 'A',
            'kode_kamar' => 'TES-2',
            'lantai' => 1,
            'nomor_urut' => 2,
            'harga_sewa' => 450000,
            'status' => 'terisi',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('kamar', ['kode_kamar' => 'TES-2']);
    }

    public function test_occupied_room_cannot_be_deleted(): void
    {
        $kamar = DB::table('kamar')->first();
        DB::table('kamar')->where('id_kamar', $kamar->id_kamar)->update(['status' => 'ditempati']);

        $this->delete("/admin/kamar/{$kamar->id_kamar}/hapus")->assertSessionHas('error');

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar]);
    }
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=AdminRoomTest`
Expected: FAIL karena controller masih memakai `id_gedung` dan validasi lama.

- [ ] **Step 3: Perbarui `AdminRoomController::index()`**

- Hapus `leftJoin('gedung as g', ...)`.
- Select `k.kode_gedung`, `k.nama_gedung`, `k.jenis_kelamin_gedung as gender_gedung`.
- Pencarian gedung memakai `k.nama_gedung`.
- Filter `$gedung` memakai `k.kode_gedung`.
- `$gedung_list`:

```php
$gedung_list = DB::table('kamar')
    ->select('kode_gedung', 'nama_gedung')
    ->distinct()
    ->orderBy('kode_gedung')
    ->get();
```

- [ ] **Step 4: Perbarui `AdminRoomController::store()`**

Normalisasi sebelum validasi:

```php
$request->merge(['kode_gedung' => strtoupper(trim((string) $request->input('kode_gedung')))]);
```

Aturan validasi:

```php
$rules = [
    'building_mode' => 'required|in:existing,new',
    'kode_kamar' => 'required|unique:kamar,kode_kamar',
    'kode_gedung' => 'required|string|max:10',
    'lantai' => 'required|integer|min:1',
    'nomor_urut' => 'required|integer|min:1',
    'harga_sewa' => 'required|numeric|min:0',
    'status' => 'required|in:tersedia,dipesan,ditempati,maintenance',
];

if ($request->input('building_mode') === 'existing') {
    $rules['kode_gedung'] .= '|exists:kamar,kode_gedung';
} else {
    $rules['nama_gedung'] = 'required|string|max:50';
    $rules['jenis_kelamin_gedung'] = 'required|in:L,P,Umum';
}
$request->validate($rules);
```

Untuk mode `new`, tolak kode yang sudah ada:

```php
if ($request->input('building_mode') === 'new'
    && DB::table('kamar')->where('kode_gedung', $request->kode_gedung)->exists()) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'kode_gedung' => 'Kode gedung sudah digunakan.',
    ]);
}
```

Ambil data gedung:

```php
$building = DB::table('kamar')->where('kode_gedung', $request->kode_gedung)->first();

$namaGedung = $request->input('building_mode') === 'existing'
    ? $building->nama_gedung
    : $request->nama_gedung;

$jenisKelamin = $request->input('building_mode') === 'existing'
    ? $building->jenis_kelamin_gedung
    : $request->jenis_kelamin_gedung;
```

Insert dengan `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung`.

- [ ] **Step 5: Perbarui `AdminRoomController::edit()` dan `update()`**

`edit()`: `$gedung` diambil dari daftar distinct seperti index.

`update()`:

```php
$request->merge(['kode_gedung' => strtoupper(trim((string) $request->input('kode_gedung')))]);
$request->validate([
    'kode_gedung' => 'required|string|max:10|exists:kamar,kode_gedung',
    'kode_kamar' => 'required|unique:kamar,kode_kamar,' . $id . ',id_kamar',
    'lantai' => 'required|integer|min:1',
    'nomor_urut' => 'required|integer|min:1',
    'harga_sewa' => 'required|numeric|min:0',
    'status' => 'required|in:tersedia,dipesan,ditempati,maintenance',
]);

$kamar = DB::table('kamar')->where('id_kamar', $id)->first();

if (!$kamar) {
    return redirect('admin/kamar')->with('error', 'Data kamar tidak ditemukan!');
}

if (in_array($kamar->status, ['ditempati', 'dipesan'], true) && $kamar->kode_gedung !== $request->kode_gedung) {
    return back()->withInput()->with('error', 'Kamar yang sedang dihuni atau dipesan tidak dapat dipindah gedung.');
}

$building = DB::table('kamar')->where('kode_gedung', $request->kode_gedung)->first();
```

Update dengan `nama_gedung` dan `jenis_kelamin_gedung` dari `$building`.

- [ ] **Step 6: Perbarui view admin kamar**

`resources/views/admin/kamar.blade.php`:

- Dropdown filter: value `kode_gedung`, label `nama_gedung`.
- Perbandingan selected memakai `kode_gedung`.

`resources/views/admin/tambah_kamar.blade.php`:

- Tambahkan pilihan `building_mode` (`existing`/`new`).
- Mode existing: dropdown `kode_gedung` berisi gedung unik.
- Mode new: input `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung`.
- Field lain tetap.

`resources/views/admin/edit_kamar.blade.php`:

- Dropdown `kode_gedung` berisi gedung unik.
- Tampilkan `nama_gedung` dan `jenis_kelamin_gedung` sebagai teks readonly.
- Field lain tetap.

- [ ] **Step 7: Jalankan test**

Run: `php artisan test --filter=AdminRoomTest`
Expected: PASS, 6 tests.

- [ ] **Step 8: Commit**

```bash
git add app/Http/Controllers/Admin/AdminRoomController.php resources/views/admin tests/Feature/AdminRoomTest.php
git commit -m "feat: manage rooms with building data inline"
```

---

### Task 5: Survei wajib login dan memakai data user

**Files:**
- Modify: `routes/web.php`
- Modify: `app/Http/Controllers/SurveiController.php`
- Modify: `app/Http/Controllers/ProfileController.php`
- Modify: `resources/views/survei.blade.php`
- Modify: `resources/views/user/jadwal_survei.blade.php`
- Delete: `resources/views/user/survei.blade.php`
- Create: `tests/Feature/SurveyFlowTest.php`
- Modify: `tests/Feature/PageSmokeTest.php`

**Interfaces:**
- Consumes: tabel `jadwal_survei` dari Task 1, `users.nama_lengkap`, `users.no_hp`.
- Produces: route `/survei` hanya untuk user login; form mengirim `nama`/`no_hp` hanya bila kosong.

- [ ] **Step 1: Tulis test gagal**

Buat `tests/Feature/SurveyFlowTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SurveyFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_cannot_open_or_submit_survey(): void
    {
        $this->get('/survei')->assertRedirect('/login');
        $this->post('/survei', [])->assertRedirect('/login');
    }

    public function test_user_with_name_and_phone_can_submit_survey(): void
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Budi',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($user)->post('/survei', [
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '10:00',
            'catatan' => 'Mau lihat kamar',
        ])->assertRedirect(route('survei.create'));

        $this->assertDatabaseHas('jadwal_survei', [
            'id_user' => $user->id_user,
            'status' => 'pending',
            'catatan' => 'Mau lihat kamar',
        ]);
    }

    public function test_user_without_name_or_phone_can_fill_them_on_survey_form(): void
    {
        $user = User::factory()->create([
            'nama_lengkap' => null,
            'no_hp' => null,
        ]);

        $this->actingAs($user)->post('/survei', [
            'nama' => 'Siti',
            'no_hp' => '081200001111',
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '10:00',
        ])->assertRedirect(route('survei.create'));

        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama_lengkap' => 'Siti',
            'no_hp' => '081200001111',
        ]);
        $this->assertDatabaseHas('jadwal_survei', ['id_user' => $user->id_user]);
    }

    public function test_user_can_submit_more_than_one_survey(): void
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Budi',
            'no_hp' => '081234567890',
        ]);

        foreach (['10:00', '14:00'] as $jam) {
            $this->actingAs($user)->post('/survei', [
                'tanggal' => now()->addDay()->toDateString(),
                'jam' => $jam,
            ])->assertRedirect(route('survei.create'));
        }

        $this->assertDatabaseCount('jadwal_survei', 2);
    }

    public function test_user_only_sees_own_survey_history(): void
    {
        $user = User::factory()->create(['nama_lengkap' => 'Budi', 'no_hp' => '081234567890']);
        $other = User::factory()->create(['nama_lengkap' => 'Andi', 'no_hp' => '081200002222']);

        DB::table('jadwal_survei')->insert([
            'id_user' => $other->id_user,
            'tanggal_survei' => now()->addDay()->toDateString(),
            'jam_survei' => '14:00',
            'catatan' => 'Catatan orang lain',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)->get('/jadwal-survei')
            ->assertOk()
            ->assertDontSee('Catatan orang lain');
    }
}
```

Pada `PageSmokeTest::test_public_pages_render()`, hapus baris `$this->get('/survei')->assertOk();` dan tambahkan:

```php
$this->get('/survei')->assertRedirect('/login');
```

Pada `PageSmokeTest::test_user_pages_render()`, tambahkan:

```php
$this->get('/survei')->assertOk();
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter="SurveyFlowTest|PageSmokeTest"`
Expected: FAIL karena `/survei` masih publik dan masih memakai tabel `survei`.

- [ ] **Step 3: Pindahkan route survei ke middleware auth**

Pada `routes/web.php`, hapus dua route publik:

```php
Route::get('/survei', [SurveiController::class, 'create'])->name('survei.create');
Route::post('/survei', [SurveiController::class, 'store'])->name('survei.store');
```

Tambahkan ke dalam `Route::middleware('auth')->group(...)`:

```php
Route::get('/survei', [SurveiController::class, 'create'])->name('survei.create');
Route::post('/survei', [SurveiController::class, 'store'])->name('survei.store');
```

- [ ] **Step 4: Tulis ulang `SurveiController`**

`create()` mengirim data user:

```php
public function create()
{
    $user = auth()->user();

    return view('survei', [
        'nama' => $user->nama_lengkap,
        'no_hp' => $user->no_hp,
        'alert_message' => session('alert_message', ''),
        'alert_type' => session('alert_type', ''),
    ]);
}
```

`store()`:

```php
public function store(Request $request)
{
    $user = auth()->user();

    $rules = [
        'tanggal' => 'required|date|after_or_equal:today',
        'jam' => 'required|date_format:H:i',
        'catatan' => 'nullable|string|max:1000',
    ];

    if (blank($user->nama_lengkap)) {
        $rules['nama'] = 'required|string|max:100';
    }
    if (blank($user->no_hp)) {
        $rules['no_hp'] = 'required|string|max:20';
    }

    $data = $request->validate($rules);

    DB::transaction(function () use ($user, $data) {
        $updates = [];
        if (blank($user->nama_lengkap)) {
            $updates['nama_lengkap'] = $data['nama'];
        }
        if (blank($user->no_hp)) {
            $updates['no_hp'] = $data['no_hp'];
        }
        if ($updates !== []) {
            DB::table('users')->where('id_user', $user->id_user)->update($updates);
        }

        DB::table('jadwal_survei')->insert([
            'id_user' => $user->id_user,
            'tanggal_survei' => $data['tanggal'],
            'jam_survei' => $data['jam'],
            'catatan' => $data['catatan'] ?? '',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    });

    return redirect()->route('survei.create')
        ->with('alert_type', 'sukses')
        ->with('alert_message', 'Jadwal survei Anda berhasil disimpan! Admin kami akan segera menghubungi Anda.');
}
```

- [ ] **Step 5: Perbarui `ProfileController::jadwalSurvei()`**

```php
$survei = DB::table('jadwal_survei')
    ->where('id_user', auth()->id())
    ->orderByDesc('tanggal_survei')
    ->get()
    ->map(fn ($item) => (array) $item)
    ->all();
```

- [ ] **Step 6: Perbarui view survei**

`resources/views/survei.blade.php`:

- Jika `$nama` terisi, tampilkan sebagai teks; jika kosong, tampilkan input `name="nama"` required.
- Jika `$no_hp` terisi, tampilkan sebagai teks; jika kosong, tampilkan input `name="no_hp"` required.
- Hapus input nama/WhatsApp lama.
- Pertahankan field tanggal, jam, catatan, dan alert.

`resources/views/user/jadwal_survei.blade.php`:

- Hapus baris "Diajukan oleh: ...".
- Tanggal, jam, dan status tetap.

Hapus `resources/views/user/survei.blade.php`.

- [ ] **Step 7: Jalankan test**

Run: `php artisan test --filter="SurveyFlowTest|PageSmokeTest"`
Expected: PASS.

- [ ] **Step 8: Commit**

```bash
git add routes/web.php app/Http/Controllers/SurveiController.php app/Http/Controllers/ProfileController.php resources/views/survei.blade.php resources/views/user/jadwal_survei.blade.php tests/Feature/SurveyFlowTest.php tests/Feature/PageSmokeTest.php
git commit -m "feat: require login for survey requests"
```

---

### Task 6: Admin melihat dan menyelesaikan jadwal survei

**Files:**
- Modify: `app/Http/Controllers/Admin/AdminDashboardController.php`
- Modify: `resources/views/admin/survei.blade.php`
- Modify: `resources/views/admin/dashboard.blade.php`
- Modify: `tests/Feature/AdminSurveyAndFilterTest.php`

**Interfaces:**
- Consumes: `jadwal_survei` dan `users` dari Task 5.
- Produces: query join `jadwal_survei as s` + `users as u`, kolom `nama_lengkap`, `no_hp`.

- [ ] **Step 1: Tulis test gagal**

Ganti `makeSurvey()` pada `tests/Feature/AdminSurveyAndFilterTest.php`:

```php
private function makeSurvey(string $status = 'pending'): int
{
    $user = User::factory()->create([
        'nama_lengkap' => 'Calon Penghuni',
        'no_hp' => '081200001111',
    ]);

    return DB::table('jadwal_survei')->insertGetId([
        'id_user' => $user->id_user,
        'tanggal_survei' => now()->addDay()->toDateString(),
        'jam_survei' => '10:00:00',
        'catatan' => 'Ingin melihat kamar.',
        'status' => $status,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}
```

Ganti assertion:

```php
$this->assertDatabaseHas('jadwal_survei', ['id_jadwal_survei' => $id, 'status' => 'selesai']);
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=AdminSurveyAndFilterTest`
Expected: FAIL karena controller masih memakai `survei`, `nama_pendaftar`, dan `no_whatsapp`.

- [ ] **Step 3: Perbarui `AdminDashboardController`**

`index()`:

```php
$survei = DB::table('jadwal_survei as s')
    ->join('users as u', 's.id_user', '=', 'u.id_user')
    ->where('s.status', 'pending')
    ->orderByDesc('s.created_at')
    ->limit(20)
    ->select('s.*', 'u.nama_lengkap', 'u.no_hp')
    ->get();
```

`surveiIndex()`:

```php
$survei = DB::table('jadwal_survei as s')
    ->join('users as u', 's.id_user', '=', 'u.id_user')
    ->when($q !== '', function ($query) use ($q) {
        $query->where(function ($w) use ($q) {
            $w->where('u.nama_lengkap', 'like', '%' . $q . '%')
                ->orWhere('u.no_hp', 'like', '%' . $q . '%');
        });
    })
    ->when(in_array($status, ['pending', 'selesai', 'batal'], true), function ($query) use ($status) {
        $query->where('s.status', $status);
    })
    ->orderByDesc('s.created_at')
    ->select('s.*', 'u.nama_lengkap', 'u.no_hp')
    ->paginate(15)
    ->withQueryString();
```

`selesaiSurvei()`:

```php
$updated = DB::table('jadwal_survei')
    ->where('id_jadwal_survei', (int) $id)
    ->where('status', 'pending')
    ->update(['status' => 'selesai', 'updated_at' => now()]);
```

- [ ] **Step 4: Perbarui view admin survei**

`resources/views/admin/survei.blade.php`:

- `$s->nama_lengkap` dan `$s->no_hp`.
- Route selesai memakai `$s->id_jadwal_survei`.

- [ ] **Step 5: Perbarui view dashboard admin**

`resources/views/admin/dashboard.blade.php`:

- `$row_survei->id_jadwal_survei`, `$row_survei->nama_lengkap`, `$row_survei->no_hp`.
- Inisial memakai `nama_lengkap`.

- [ ] **Step 6: Jalankan test**

Run: `php artisan test --filter=AdminSurveyAndFilterTest`
Expected: PASS.

- [ ] **Step 7: Commit**

```bash
git add app/Http/Controllers/Admin/AdminDashboardController.php resources/views/admin tests/Feature/AdminSurveyAndFilterTest.php
git commit -m "feat: show survey requests from user profiles"
```

---

### Task 7: Bersihkan referensi lama dan jalankan seluruh test

**Files:**
- Modify: file apa pun yang masih menyebut `gedung`, `id_gedung`, `survei`, `nama_pendaftar`, atau `no_whatsapp`.
- Test: seluruh suite.

- [ ] **Step 1: Cari referensi lama**

Run:

```powershell
rg -n "gedung|id_gedung|nama_pendaftar|no_whatsapp|DB::table\('survei'\)|id_survei" app database resources routes tests
```

Expected: hanya sisa yang memang bagian dari teks UI atau komentar; tidak boleh ada query ke tabel `gedung`/`survei`.

- [ ] **Step 2: Perbaiki sisa referensi**

- Ganti query `survei` menjadi `jadwal_survei`.
- Ganti `id_survei` menjadi `id_jadwal_survei`.
- Ganti join `gedung` dengan kolom `kamar`.
- Hapus import/model `Gedung` yang tidak terpakai.

- [ ] **Step 3: Bersihkan view cache**

Run: `php artisan view:clear`

- [ ] **Step 4: Jalankan seluruh test**

Run: `php artisan test`
Expected: PASS, 0 failures.

- [ ] **Step 5: Commit**

```bash
git add -A
git commit -m "chore: remove remaining building and survey references"
```

---

### Task 8: Backup, reset database utama, dan verifikasi

**Files:**
- Create: `database/backups/kos_patra_pre_merge_2026-12-13.sql`
- Modify: `docs/superpowers/specs/2026-12-04-konsolidasi-database-design.md` (tambahkan catatan superseded)

- [ ] **Step 1: Backup database utama**

Run:

```powershell
$env:Path += ";C:\xampp\mysql\bin"
mysqldump -u root --result-file=database\backups\kos_patra_pre_merge_2026-12-13.sql kos_patra
```

Verifikasi:

```powershell
(Select-String -Path database\backups\kos_patra_pre_merge_2026-12-13.sql -Pattern "CREATE TABLE").Count
```

Expected: jumlah tabel sebelum reset.

- [ ] **Step 2: Bangun ulang database**

Run: `php artisan migrate:fresh --seed`
Expected: semua migration berjalan dan seeder selesai tanpa error.

- [ ] **Step 3: Verifikasi isi database**

Run:

```powershell
$env:Path += ";C:\xampp\mysql\bin"
mysql -u root -e "USE kos_patra; SHOW TABLES; SELECT COUNT(*) users FROM users; SELECT role,username,email FROM users; SELECT COUNT(DISTINCT kode_gedung) gedung FROM kamar; SELECT status,COUNT(*) jumlah FROM kamar GROUP BY status; SELECT COUNT(*) fasilitas FROM fasilitas; SELECT COUNT(*) pemesanan FROM pemesanan; SELECT COUNT(*) penghuni FROM penghuni; SELECT COUNT(*) pembayaran FROM pembayaran; SELECT COUNT(*) jadwal_survei FROM jadwal_survei;"
```

Expected:

- Tabel: `users`, `kamar`, `fasilitas`, `jadwal_survei`, `pemesanan`, `penghuni`, `pembayaran`, `migrations`. Tidak ada `gedung` atau `survei`.
- 1 admin `admin` / `admin@kosanpatra.com`.
- 4 gedung unik.
- 100 kamar, semuanya `tersedia`.
- 6 fasilitas.
- 0 pemesanan, 0 penghuni, 0 pembayaran, 0 jadwal survei.

- [ ] **Step 4: Jalankan seluruh test sekali lagi**

Run: `php artisan test`
Expected: PASS, 0 failures.

- [ ] **Step 5: Tandai spec lama sebagai superseded**

Tambahkan di bagian atas `docs/superpowers/specs/2026-12-04-konsolidasi-database-design.md`:

```markdown
> **Superseded:** Desain tabel `gedung` dan `survei` pada dokumen ini digantikan oleh `docs/superpowers/specs/2026-12-13-merge-gedung-jadwal-survei-design.md`.
```

- [ ] **Step 6: Commit**

```bash
git add -A
git commit -m "chore: reset database for merged building schema"
```
