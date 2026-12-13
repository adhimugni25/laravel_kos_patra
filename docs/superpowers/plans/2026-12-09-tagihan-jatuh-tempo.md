# Tagihan Bulanan & Jatuh Tempo — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [x]`) syntax for tracking.

**Goal:** Menambahkan tagihan bulanan berurutan, tanggal jatuh tempo, hitung mundur, pilihan WiFi per bulan, dan halaman tunggakan admin.

**Architecture:** Satu service `TagihanService` menghitung jadwal dari `penghuni.tanggal_masuk`, membuat tagihan berikutnya hanya ketika tagihan sebelumnya lunas, dan menurunkan status tampilan. Halaman penyewa dan admin memanggil service yang sama; halaman admin menyinkronkan penghuni aktif.

**Tech Stack:** Laravel 12, MySQL, Blade + Tailwind, PHPUnit feature tests.

**Spec:** `docs/superpowers/specs/2026-12-09-tagihan-jatuh-tempo-design.md`

## Global Constraints

- Tunggakan memakai opsi A: satu tagihan terbuka per penghuni; bulan berikutnya terkunci sampai lunas.
- Jatuh tempo = tanggal `penghuni.tanggal_masuk`, diulang tiap bulan; bulan pendek memakai hari terakhir.
- Batas hari jatuh tempo 23:59:59 Asia/Jakarta; perhitungan billing memakai `now()->timezone('Asia/Jakarta')`, timezone global tidak diubah.
- Jumlah tagihan = jumlah bulan dalam `[tanggal_masuk, tanggal_keluar)`.
- `tanggal_keluar` kosong → tidak membuat tagihan baru.
- Penghuni `keluar` → tidak membuat tagihan baru.
- WiFi hanya bisa diubah saat tagihan belum lunas dan belum ada bukti bayar.
- Harga sewa snapshot saat tagihan dibuat; pindah kamar tidak mengubah tagihan lama.
- Tidak ada denda, tidak ada pemblokiran akun.
- Semua teks antarmuka berbahasa Indonesia dan mengikuti gaya halaman yang sudah ada.

## Review Focus

- Tanggal masuk 31 di bulan 28/29 hari: tidak boleh error dan tidak boleh melompati bulan.
- Tagihan dobel saat halaman dibuka berulang kali atau dua request hampir bersamaan.
- Data lama `tanggal_jatuh_tempo = null` tetap tampil tanpa error.
- Penyewa tidak bisa membayar tagihan terkunci atau tagihan milik orang lain.
- Admin menandai lunas untuk pembayaran tunai: kuitansi harus menyebut “Tunai”, bukan “Transfer”.

---

### Task 1: Migration dan inti `TagihanService`

**Files:**
- Create: `database/migrations/2026_12_09_000001_add_tanggal_jatuh_tempo_to_pembayaran_table.php`
- Create: `app/Services/TagihanService.php`
- Test: `tests/Feature/TagihanJatuhTempoTest.php`

**Interfaces:**
- Produces:
  - `TagihanService::tanggalJatuhTempo(object $penghuni, int $bulan, int $tahun): \Carbon\Carbon`
  - `TagihanService::pastikanTagihanBerikutnya(object $penghuni): ?int`
  - `TagihanService::jadwalTagihan(object $penghuni): array`
  - `TagihanService::statusTagihan(object $pembayaran): array{key:string,label:string,sisa_hari:int,countdown_ts:int}`
  - `TagihanService::perbaruiJatuhTempo(object $penghuni): void`
  - `jadwalTagihan` row keys: `id_pembayaran`, `periode_bulan`, `periode_tahun`, `tanggal_jatuh_tempo`, `total_tagihan`, `tagihan_sewa`, `tagihan_wifi`, `status_key`, `status_label`, `sisa_hari`, `countdown_ts`, `terkunci`, `bisa_bayar`, `bukti_bayar`, `no_kuitansi`, `qr_token`.

- [x] **Step 1: Write failing tests** for due dates, next-bill generation, lock behavior, and status labels.

```php
public function test_jatuh_tempo_mengikuti_tanggal_masuk(): void
public function test_tanggal_31_memakai_hari_terakhir_bulan_pendek(): void
public function test_tagihan_berikutnya_dibuat_setelah_lunas(): void
public function test_belum_lunas_tidak_membuat_tagihan_berikutnya(): void
public function test_status_terlambat_dan_jatuh_tempo_hari_ini(): void
```

- [x] **Step 2: Run tests, expect failure** (`php artisan test --filter=TagihanJatuhTempoTest`).

- [x] **Step 3: Create migration** adding `tanggal_jatuh_tempo` date nullable + index `(status, tanggal_jatuh_tempo)`, and backfill existing rows in PHP using period + `tanggal_masuk`/`tanggal_mulai`, clamping day to month length.

- [x] **Step 4: Implement `TagihanService`** with the interfaces above. `pastikanTagihanBerikutnya` returns null when status bukan `aktif`, `tanggal_keluar` null, ada tagihan belum lunas, atau periode berikutnya mulai >= `tanggal_keluar`. Amount sewa from `kamar.harga_sewa`, WiFi from `fasilitas` when `penghuni.pakai_wifi`.

- [x] **Step 5: Run tests, expect pass.**

---

### Task 2: Halaman Tagihan penyewa

**Files:**
- Modify: `app/Http/Controllers/ProfileController.php` (`tagihan`)
- Modify: `resources/views/user/tagihan.blade.php`
- Test: `tests/Feature/TagihanJatuhTempoTest.php`

**Interfaces:**
- Consumes: `TagihanService::pastikanTagihanBerikutnya`, `jadwalTagihan`.
- Produces: view variables `$penghuniAktif`, `$tagihanBerikutnya` (array|null), `$mendatang` (Collection), `$riwayat` (Collection), `$riwayatLain` (Collection).

- [x] **Step 1: Write failing tests** asserting `/tagihan` shows “Pembayaran Berikutnya”, “Terkunci”, and a paid bill still shows “Lihat Kuitansi”/“PDF”.

- [x] **Step 2: Implement controller** to find active `penghuni` for the user, sync next bill, build schedule rows, partition into next/upcoming/history, and include payments from older tenancies in `$riwayatLain`.

- [x] **Step 3: Rewrite view** with three sections; countdown uses `data-countdown` timestamp and a small script updating every minute; WiFi toggle only on the open bill; upload form only on the open bill; locked rows gray.

- [x] **Step 4: Run tests, expect pass.**

---

### Task 3: Pilihan WiFi per bulan

**Files:**
- Modify: `app/Http/Controllers/ProfileController.php` (`updateWifi`)
- Modify: `routes/web.php`
- Test: `tests/Feature/TagihanJatuhTempoTest.php`

**Interfaces:**
- Produces: `POST /tagihan/{id}/wifi`, name `tagihan.wifi`, body `pakai_wifi` (0/1).

- [x] **Step 1: Write failing tests** for successful toggle changing `tagihan_wifi`/`total_tagihan` and `penghuni.pakai_wifi`, and rejection after `bukti_bayar` is present.

- [x] **Step 2: Implement `updateWifi`** with ownership check, `status = belum_lunas`, `bukti_bayar` null, recompute amounts, redirect back with success/error.

- [x] **Step 3: Run tests, expect pass.**

---

### Task 4: Halaman admin Tagihan & Tunggakan

**Files:**
- Create: `app/Http/Controllers/Admin/AdminTagihanController.php`
- Create: `resources/views/admin/tagihan.blade.php`
- Modify: `routes/web.php`
- Modify: `resources/views/layouts/admin.blade.php`
- Test: `tests/Feature/TagihanJatuhTempoTest.php`

**Interfaces:**
- Produces: `GET /admin/tagihan`, name `admin.tagihan`; view variables `$data_tagihan`, `$jumlah_terlambat`, `$total_tunggakan`, `$jatuh_tempo_7`, `$q`, `$status`, `$bulan`, `$tahun`.

- [x] **Step 1: Write failing tests** for admin page rendering, filter `status=terlambat`, and guest redirect.

- [x] **Step 2: Implement index** syncing active tenants, querying `belum_lunas` with joins, SQL filters for derived status (`terlambat`, `jatuh_tempo`, `mendekati`, `akan_datang`, `menunggu`), pagination 15, summary cards.

- [x] **Step 3: Create view** with summary cards, filter form, table, and “Tandai Lunas” POST to existing route.

- [x] **Step 4: Add sidebar nav item** “Tagihan”.

- [x] **Step 5: Run tests, expect pass.**

---

### Task 5: Integrasi alur yang sudah ada

**Files:**
- Modify: `app/Http/Controllers/Admin/AdminPaymentController.php` (`markLunas`)
- Modify: `app/Http/Controllers/Admin/AdminBookingController.php` (`accept`)
- Modify: `app/Http/Controllers/Admin/AdminTenantController.php` (`store`, `update`)
- Modify: `app/Http/Controllers/ProfileController.php` (`uploadBuktiBayar`)
- Test: `tests/Feature/TagihanJatuhTempoTest.php`

**Interfaces:**
- Consumes: `TagihanService::pastikanTagihanBerikutnya`, `perbaruiJatuhTempo`, `tanggalJatuhTempo`.

- [x] **Step 1: Write failing tests** for `markLunas` generating the next bill, cash payment storing `metode_bayar = 'tunai'`, first booking bill receiving a due date, and upload rejected for a locked bill.

- [x] **Step 2: Implement `markLunas`** to set method (`tunai` without proof, `transfer` with proof) and sync the next bill.

- [x] **Step 3: Implement `accept`** to store `tanggal_jatuh_tempo` on the first bill and sync the next bill (only when duration > 1 month).

- [x] **Step 4: Implement tenant `store`/`update`** due-date on first bill and recompute unpaid due dates when `tanggal_masuk` changes.

- [x] **Step 5: Restrict `uploadBuktiBayar`** to owned, `belum_lunas`, open bill.

- [x] **Step 6: Run tests, expect pass.**

---

### Task 6: Verifikasi penuh

- [x] **Step 1: Run `php artisan test`.** Expected: all tests pass.
- [x] **Step 2: Run `php artisan view:clear`.**
- [x] **Step 3: Smoke-test** `/tagihan` and `/admin/tagihan` with the seeded admin/tenant data.
- [x] **Step 4: Update the design doc status** to “Selesai diimplementasikan”.
