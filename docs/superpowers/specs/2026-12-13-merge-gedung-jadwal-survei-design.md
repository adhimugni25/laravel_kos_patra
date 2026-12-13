# Desain: Gabung `gedung` ke `kamar` dan Ganti `survei` menjadi `jadwal_survei`

Tanggal: 2026-12-13
Status: Menunggu persetujuan

## 1. Tujuan

Menyederhanakan skema database Kos Patra:

1. Menghapus tabel `gedung` dan menyimpan informasi gedung yang diperlukan langsung di tabel `kamar`.
2. Mengganti nama tabel `survei` menjadi `jadwal_survei`.
3. Mewajibkan login untuk mengajukan jadwal survei, sehingga identitas pengaju diambil dari tabel `users`, bukan diketik ulang di form.

Hasil akhirnya: 7 tabel aplikasi ditambah `migrations`.

## 2. Alasan

- `gedung` saat ini hanya berisi 4 baris master dan hampir selalu dibaca bersama `kamar`. Menggabungkannya menghilangkan join di banyak query dan membuat pengelolaan kamar lebih langsung.
- Form survei saat ini meminta nama dan nomor WhatsApp yang sudah tersimpan di `users`. Karena survei akan wajib login, data itu tidak perlu diduplikasi.
- `survei` tetap dipertahankan sebagai tabel tersendiri karena satu user dapat mengajukan survei lebih dari sekali. Menggabungkannya ke `users` akan membatasi satu user hanya punya satu slot survei dan menghilangkan riwayat.

## 3. Keputusan yang Sudah Diambil

- Nama tabel baru: `jadwal_survei`.
- Primary key baru: `id_jadwal_survei`.
- Nama route dan URL tetap (`/survei`, `survei.create`, `survei.store`, `admin.survei`, `admin.survei.selesai`) agar perubahan di view dan layout minimal.
- Tabel `gedung`, model `Gedung`, dan `GedungSeeder` dihapus.
- Tabel `survei` dihapus dan diganti `jadwal_survei`.
- Survei cukup membutuhkan login, nama, dan nomor HP. Profil lengkap (NIK, KTP, dan lainnya) tidak diwajibkan.
- Nama dan nomor HP yang masih kosong dapat diisi langsung di form survei dan disimpan ke `users`.
- Kode gedung baru harus unik; nama dan jenis kelamin gedung untuk gedung yang sudah ada selalu diambil ulang dari server.
- Kode gedung dinormalisasi menjadi huruf besar.
- Gedung baru di luar A–D memakai foto dan tipe kamar fallback generik.
- Kamar berstatus `ditempati` atau `dipesan` tidak boleh dipindah ke gedung lain.
- Menghapus kamar terakhir di sebuah gedung diperbolehkan; gedung otomatis hilang dari daftar.

## 4. Skema Akhir

### 4.1 `kamar`

```text
id_kamar               PK, auto increment
kode_gedung            string(10), indexed
nama_gedung            string(50)
jenis_kelamin_gedung   enum('L','P','Umum'), default 'Umum'
lantai                 tinyint
nomor_urut             integer
kode_kamar             string(10), unique
harga_sewa             decimal(10,2), default 450000
status                 enum('tersedia','dipesan','ditempati','maintenance')
catatan_kondisi        text, nullable
foto_khusus            string(255), nullable
```

Kolom yang tidak dibawa dari `gedung`:

- `jumlah_lantai` dihitung dari `MAX(lantai)` per `kode_gedung`.
- `kapasitas_total` dihitung dari `COUNT(*)` kamar per `kode_gedung`.
- `deskripsi` tidak dipakai di tampilan mana pun.

Kolom `id_gedung` dan foreign key ke `gedung` dihapus.

### 4.2 `jadwal_survei`

```text
id_jadwal_survei       PK, auto increment
id_user                FK ke users.id_user, not null, cascade on delete
tanggal_survei         date
jam_survei             time
catatan                text, nullable
status                 enum('pending','selesai','batal'), default 'pending'
created_at             timestamp
updated_at             timestamp
```

Kolom `nama_pendaftar` dan `no_whatsapp` dihapus. Nama dan WhatsApp dibaca dari `users.nama_lengkap` dan `users.no_hp` melalui join.

Index:

- `(id_user, created_at)`
- `(status, created_at)`

### 4.3 Daftar tabel final

```text
users
kamar
fasilitas
jadwal_survei
pemesanan
penghuni
pembayaran
migrations
```

## 5. Pendekatan yang Dipertimbangkan

### Gedung

| Pendekatan | Trade-off | Keputusan |
|---|---|---|
| Pertahankan tabel `gedung` | Ternormalisasi, tetapi menambah join di hampir semua query kamar | Ditolak pengguna |
| Gabung ke `kamar` | Data gedung berulang per kamar, tetapi query lebih sederhana dan sesuai permintaan | **Dipilih** |
| Tabel `gedung` + cache JSON di kamar | Dua sumber kebenaran, lebih rumit | Ditolak |

Konsekuensi denormalisasi: perubahan nama atau jenis kelamin gedung harus diterapkan ke seluruh kamar di gedung tersebut. Untuk mengurangi risiko, form edit kamar tidak digunakan untuk mengganti nama gedung; form hanya memilih gedung yang sudah ada. Penambahan gedung baru dilakukan lewat form tambah kamar dengan opsi "Gedung baru".

### Survei

| Pendekatan | Trade-off | Keputusan |
|---|---|---|
| Gabung ke `users` | Hanya satu survei per user, riwayat hilang | Ditolak |
| Simpan array JSON di `users` | Riwayat ada, tetapi sulit dicari, dipaginasi, dan diubah statusnya | Ditolak |
| Tabel terpisah `jadwal_survei` | Satu user banyak survei, admin mudah memfilter | **Dipilih** |

### Nama tabel

| Nama | Alasan |
|---|---|
| **`jadwal_survei`** | Cocok dengan menu "Jadwal Survei" dan isi tabel | **Dipilih** |
| `pengajuan_survei` | Lebih menekankan proses pengajuan | Alternatif |
| `kunjungan` | Terlalu umum | Ditolak |

## 6. Dampak per Bagian

### 6.1 Migration

- `2026_12_04_000001_create_gedung_table.php` dihapus.
- `2026_12_04_000003_create_kamar_table.php` diubah: kolom gedung ditambahkan, `id_gedung` dan foreign key dihapus.
- `2026_12_04_000004_create_survei_table.php` diganti menjadi `2026_12_04_000004_create_jadwal_survei_table.php`.
- Database dibangun ulang dengan `migrate:fresh --seed`.

Alasan mengedit migration langsung, bukan menambah migration baru: aplikasi masih lokal, seluruh tabel transaksi kosong, dan skema sedang dikonsolidasikan. Database lain (jika ada) harus dibangun ulang.

### 6.2 Model

- `app/Models/Gedung.php` dihapus.
- `app/Models/Kamar.php`: hapus relasi `gedung()`, tambah `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung` ke `$fillable`.
- Tidak perlu model baru untuk `jadwal_survei`; controller tetap memakai query builder seperti pola yang sudah ada.

### 6.3 Seeder

- `database/seeders/GedungSeeder.php` dihapus.
- `database/seeders/DatabaseSeeder.php`: hapus pemanggilan `GedungSeeder`.
- `database/seeders/KamarSeeder.php`: gunakan peta gedung:

```php
$gedungMap = [
    'A' => ['nama_gedung' => 'Gedung A', 'jenis_kelamin_gedung' => 'L'],
    'B' => ['nama_gedung' => 'Gedung B', 'jenis_kelamin_gedung' => 'L'],
    'C' => ['nama_gedung' => 'Gedung C', 'jenis_kelamin_gedung' => 'P'],
    'D' => ['nama_gedung' => 'Gedung D', 'jenis_kelamin_gedung' => 'Umum'],
];
```

`database/seeders/data/kamar.json` tetap dipakai; isinya sudah memiliki `kode_gedung`.

### 6.4 Controller

| File | Perubahan |
|---|---|
| `HomeController.php` | Hapus join `gedung`; ambil satu kamar per `kode_gedung` memakai subquery `MIN(id_kamar)` |
| `PilihanKamarController.php` | Hapus join; daftar gedung dibentuk dari `GROUP BY kode_gedung`; `jumlah_lantai` dari `MAX(lantai)` |
| `RoomController.php` | Hapus join; baca `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung` langsung dari `kamar` |
| `ProfileController.php` | `statusSewa()` memakai `k.nama_gedung` tanpa join |
| `AdminRoomController.php` | Hapus join; filter gedung memakai `kode_gedung`; validasi kolom gedung baru; daftar gedung dari `DISTINCT` |
| `SurveiController.php` | Route wajib login; simpan `id_user`; validasi tanggal, jam, catatan; lengkapi nama/no HP yang kosong |
| `AdminDashboardController.php` | Query `jadwal_survei` join `users`; kolom `id_jadwal_survei`, `nama_lengkap`, `no_hp` |
| `AdminTenantController.php` | Tidak berubah (tidak memakai `gedung`) |
| `AdminBookingController.php` | Tidak berubah (tidak memakai `gedung`) |
| `AdminPaymentController.php` | Tidak berubah (tidak memakai `gedung`) |

### 6.5 Route

- `GET /survei` dan `POST /survei` dipindah ke dalam middleware `auth`.
- Nama route tidak berubah.
- Guest yang membuka `/survei` diarahkan ke `/login`.

### 6.6 View

| File | Perubahan |
|---|---|
| `resources/views/survei.blade.php` | Nama dan WhatsApp terisi dari profil; hanya dapat diedit jika masih kosong |
| `resources/views/admin/survei.blade.php` | `$s->nama_lengkap`, `$s->no_hp`, `$s->id_jadwal_survei` |
| `resources/views/admin/dashboard.blade.php` | `$row_survei->id_jadwal_survei`, `nama_lengkap`, `no_hp` |
| `resources/views/user/jadwal_survei.blade.php` | Hapus baris "Diajukan oleh"; tetap tampilkan tanggal, jam, status |
| `resources/views/admin/kamar.blade.php` | Filter gedung memakai `kode_gedung`; tampilan tetap memakai `nama_gedung` |
| `resources/views/admin/tambah_kamar.blade.php` | Pilihan gedung + opsi gedung baru; input `kode_gedung`, `nama_gedung`, `jenis_kelamin_gedung` |
| `resources/views/admin/edit_kamar.blade.php` | Pilihan gedung yang sudah ada; nama dan jenis kelamin tidak diedit dari sini |
| `resources/views/user/survei.blade.php` | Dihapus karena duplikat tidak terpakai |

`resources/views/layouts/user.blade.php` tidak berubah karena nama route tetap.

### 6.7 Form tambah/edit kamar

Tambah kamar:

- Pilih gedung yang sudah ada dari dropdown, atau pilih "Gedung baru".
- Jika memilih gedung yang ada, `nama_gedung` dan `jenis_kelamin_gedung` diambil ulang dari server berdasarkan `kode_gedung`; nilai yang dikirim form tidak dipercaya.
- Jika memilih "Gedung baru", tampilkan input kode, nama, dan jenis kelamin gedung.
- `kode_gedung` dinormalisasi menjadi huruf besar dan harus unik saat membuat gedung baru. Jika kode sudah dipakai, permintaan ditolak dengan pesan validasi.

Edit kamar:

- Dropdown gedung hanya berisi gedung yang sudah ada.
- Mengubah pilihan gedung memindahkan kamar tersebut ke gedung lain.
- Kamar berstatus `ditempati` atau `dipesan` tidak boleh dipindah ke gedung lain.
- Nama dan jenis kelamin gedung tidak diubah dari form edit kamar, agar tidak terjadi data gedung yang tidak konsisten.
- Menghapus kamar terakhir di sebuah gedung diperbolehkan; gedung itu otomatis hilang dari daftar karena datanya hanya berasal dari kamar.

## 7. Alur Survei Baru

1. User harus login untuk membuka `/survei`.
2. Sistem memeriksa `users.nama_lengkap` dan `users.no_hp`.
   - Jika keduanya sudah ada, form menampilkan nama dan nomor HP sebagai informasi (tidak perlu diketik ulang).
   - Jika salah satu kosong, form menampilkan input nama dan/atau nomor HP yang wajib diisi.
3. User memilih tanggal, jam, dan catatan.
4. Saat disimpan, sistem:
   - Menyimpan baris `jadwal_survei` dengan `id_user` dari sesi login.
   - Mengisi `users.nama_lengkap` dan/atau `users.no_hp` yang sebelumnya kosong dari input form.
   - Tidak mengubah kolom profil lain dan tidak mewajibkan NIK, KTP, universitas, atau alamat.
5. User dapat melihat seluruh pengajuan di `/jadwal-survei`.
6. Admin melihat daftar di `/admin/survei`, mencari berdasarkan nama atau nomor HP, lalu menandai selesai.
7. Satu user boleh memiliki banyak baris `jadwal_survei`.

## 8. Rencana Reset dan Verifikasi

1. Backup database ke `database/backups/kos_patra_pre_merge_2026-12-13.sql`.
2. Jalankan `php artisan migrate:fresh --seed`.
3. Verifikasi:
   - 1 admin (`admin` / `admin123`).
   - 4 gedung unik dari kolom `kamar`.
   - 100 kamar, semuanya `tersedia`.
   - 6 fasilitas.
   - 0 pemesanan, 0 penghuni, 0 pembayaran, 0 jadwal survei.
   - Tidak ada tabel `gedung` dan `survei`.
4. Jalankan seluruh test.

## 9. Test yang Ditambah atau Diubah

- `DatabaseSchemaTest`: pastikan `gedung` dan `survei` tidak ada; `jadwal_survei` ada; kolom `kamar` baru ada; `id_gedung` tidak ada.
- `SeederTest`: 100 kamar, 4 gedung unik, tidak ada tabel `gedung`.
- `PageSmokeTest`: guest `/survei` redirect ke login; user login `/survei` 200.
- `AdminSurveyAndFilterTest`: insert ke `jadwal_survei` dengan `id_user`; pencarian memakai nama user.
- `BookingFlowTest`: ambil kamar dan aturan gender langsung dari `kamar`.
- `AdminRoomTest`: buat kamar dengan kolom gedung baru.
- Test baru `SurveyFlowTest`:
  - Guest tidak bisa mengirim survei.
  - User dengan profil lengkap bisa mengirim survei.
  - User yang belum punya nama/no HP dapat mengisinya di form survei dan datanya tersimpan ke `users`.
  - User bisa mengirim lebih dari satu survei.
  - Admin bisa menandai selesai.
  - User hanya melihat survei miliknya.

## 10. Non-Goals

- Tidak membuat CRUD gedung terpisah.
- Tidak mengubah logika WiFi, pembayaran, kuitansi, atau status kamar.
- Tidak mempertahankan data `survei` lama (tabel saat ini kosong).
- Tidak menambah package baru.
- Tidak mengubah UI di luar field yang terdampak.

## 11. Anti-Goals

- Tabel `gedung` muncul kembali sebagai sumber data kedua.
- Nama atau jenis kelamin gedung berbeda antar kamar di gedung yang sama.
- Survei bisa dikirim tanpa login.
- Satu user kehilangan riwayat survei karena datanya ditimpa.

## 12. Risiko dan Mitigasi

| Risiko | Mitigasi |
|---|---|
| Data gedung tidak konsisten antar kamar | Form edit kamar tidak mengubah nama/jenis kelamin gedung |
| Query lama masih memakai `id_gedung` | Cari ulang seluruh referensi `id_gedung` dan `gedung` sebelum test |
| Test lama memakai tabel `survei` | Perbarui semua test yang menyentuh survei |
| Reset database menghapus data | Backup sebelum reset; data transaksi saat ini kosong |
| Migration lama sudah tercatat di tabel `migrations` | `migrate:fresh` membangun ulang seluruh tabel |

## 13. Keputusan yang Diserahkan ke Pelaksana

- Susunan HTML/JS untuk opsi "Gedung baru" pada form kamar.
- Apakah `SurveiController` tetap memakai nama class yang sama (disarankan ya, agar route tidak berubah).
- Format pesan validasi dan pesan sukses.
- Apakah perlu model `JadwalSurvei` (disarankan tidak, cukup query builder).
