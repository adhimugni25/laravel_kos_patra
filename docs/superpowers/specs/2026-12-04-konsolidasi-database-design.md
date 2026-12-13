# Desain: Konsolidasi Database Kos Patra

> **Superseded:** Desain tabel `gedung` dan `survei` pada dokumen ini digantikan oleh `docs/superpowers/specs/2026-12-13-merge-gedung-jadwal-survei-design.md`.

Tanggal: 2026-12-04
Status: Menunggu persetujuan

## 1. Tujuan

Merapikan skema database aplikasi Kos Patra dari 12 tabel menjadi 8 tabel inti,
menghapus tabel yang tidak dipakai, menggabungkan tabel yang berlebihan, dan
memperbaiki data yang rusak. Semua data yang ada harus tetap aman.

Yang dimaksud "efisien" di sini:

- tidak ada tabel mati atau tabel yang isinya salah sasaran;
- tidak ada status kamar yang tersimpan kosong karena enum tidak cocok;
- pencatatan WiFi tidak lagi bergantung pada teks catatan atau tabel bantu yang keliru;
- skema bisa dibuat ulang dari nol lewat migration, tanpa bergantung pada data lama.

## 2. Kondisi saat ini

Database `kos_patra` berisi 12 tabel, tanpa tabel `migrations`, sehingga skema
hanya hidup di database lokal dan tidak bisa dibangun ulang dari repo.

| Tabel | Baris | Dipakai | Keputusan |
|---|---:|---|---|
| `users` | 23 | Ya | Dipertahankan |
| `gedung` | 4 | Ya | Dipertahankan |
| `kamar` | 100 | Ya | Dipertahankan, status diperbaiki |
| `fasilitas` | 6 | Hanya harga WiFi yang dibaca | Dipertahankan sebagai master data |
| `pemesanan` | 16 | Ya | Dipertahankan, tambah `pakai_wifi` |
| `penghuni` | 12 | Ya | Dipertahankan, tambah `pakai_wifi` |
| `pembayaran` | 18 | Ya | Dipertahankan, menerima data kuitansi |
| `survei` | 1 | Ya | Dipertahankan, status dinormalisasi |
| `kuitansi` | 17 | Ya | Digabung ke `pembayaran`, tabel dihapus |
| `fasilitas_tambahan_penghuni` | 6 | Ya, tetapi salah | Diganti kolom `penghuni.pakai_wifi`, tabel dihapus |
| `foto_kamar` | 4 | Tidak ada referensi | Dihapus setelah diarsipkan |
| `notifikasi` | 11 | Hanya model, tidak pernah dibaca/ditulis | Dihapus setelah diarsipkan |

### Data yang bermasalah

1. **12 kamar berstatus kosong.** Enum `kamar.status` berisi
   `tersedia, dipesan, ditempati, maintenance`, tetapi kode menulis `terisi`.
   MySQL non-strict menyimpannya sebagai string kosong. Ke-12 kamar itu semuanya
   punya penghuni aktif, jadi seharusnya `ditempati`.
2. **Pencatatan WiFi salah.** Semua baris `fasilitas_tambahan_penghuni` menunjuk
   `id_fasilitas = 1` (Kasur & Bantal), bukan WiFi (id 6). Dua baris statusnya
   kosong. Sumber kebenaran yang lebih akurat adalah
   `pembayaran.tagihan_wifi > 0` (11 baris pembayaran, 8 di antaranya milik
   penghuni yang masih ada), bukan tabel ini.
3. **Kuitansi 1:1 dengan pembayaran.** Ada unique `id_pembayaran` di `kuitansi`,
   dan 17 dari 18 pembayaran punya kuitansi. Tidak ada alasan menyimpannya di
   tabel terpisah.
4. **Model tidak cocok dengan skema.** `Notifikasi` memakai primary key
   `id_notifikasi`, sedangkan kolom aslinya `id_notif`. Model `Pembayaran` dan
   `Pemesanan` juga belum memuat beberapa kolom yang dipakai controller.
5. **Pembayaran yatim dan riwayat pemesanan lama.** Pembayaran 6, 7, 8
   menunjuk `id_penghuni` 1, 2, 3 yang sudah tidak ada, tetapi masih terhubung
   ke pemesanan 11, 12, 13. Pemesanan itu berstatus `dikonfirmasi` tanpa baris
   `penghuni`, sementara kamar 1, 2, 3 sudah ditempati penghuni lain.
   Pemesanan 26 juga masih `menunggu` untuk kamar yang sudah ditempati.
   Semua data ini akan **dihapus** saat reset, jadi tidak perlu diimpor atau
   diperbaiki. Catatan ini disimpan sebagai alasan kenapa skema dirapikan.
6. **Tambah Penghuni manual tidak punya pemesanan.** Form admin memasukkan
   `penghuni` tanpa `id_pemesanan`, sedangkan kolom lama `NOT NULL` dan unik.
   Alur ini sudah rusak sekarang dan akan diperbaiki dengan membuat
   `penghuni.id_pemesanan` nullable.

## 3. Tujuan dan batas

### Goals

- 8 tabel final: `users`, `gedung`, `kamar`, `fasilitas`, `pemesanan`,
  `penghuni`, `pembayaran`, `survei`.
- Migration lengkap untuk skema final, sehingga `php artisan migrate` di
  database kosong menghasilkan skema yang sama.
- Data master (`gedung`, `fasilitas`, 100 kamar) dipertahankan.
- Semua data transaksi dan seluruh user penyewa dihapus; hanya satu admin baru
  yang tersisa. Kamar dikembalikan ke status `tersedia`.
- Status kamar konsisten memakai satu kosakata: `ditempati`.
- WiFi tersimpan sebagai kolom boolean, bukan tabel bantu atau teks catatan.
- Kuitansi menjadi bagian dari `pembayaran`, tetap bisa diverifikasi lewat QR.

### Non-goals

- Tidak merombak UI atau desain halaman.
- Tidak mengganti seluruh query ke Eloquent.
- Tidak membuat generator tagihan bulanan otomatis.
- Tidak memperbaiki login Google atau masalah keamanan lain di luar database.
- Tidak mempertahankan data transaksi lama; data itu hanya ada di file backup.

### Anti-goals

- Kehilangan data master kamar, gedung, atau fasilitas.
- Tidak ada akun admin yang bisa login setelah reset.
- Aplikasi berhenti bisa memproses pemesanan baru setelah migrasi.
- Ada kode yang masih menulis nilai enum yang tidak ada di skema.

## 4. Pendekatan yang dipertimbangkan

### A. Konservatif

Pertahankan semua tabel; hanya perbaiki enum dan isi data kosong.

- Kelebihan: risiko paling kecil.
- Kekurangan: tabel mati dan duplikasi tetap ada; masalah utama tidak selesai.

### B. Konsolidasi (dipilih)

Gabungkan `kuitansi` ke `pembayaran`, ganti `fasilitas_tambahan_penghuni`
dengan kolom `pakai_wifi`, hapus `foto_kamar` dan `notifikasi`, perbaiki enum
dan data, lalu buat migration lengkap.

- Kelebihan: hasil rapi, join berkurang, data WiFi benar, skema bisa dibangun ulang.
- Kekurangan: menyentuh controller, view, dan proses migrasi data; butuh backup
  dan verifikasi baris.

### C. Rebuild penuh

Selain langkah B, lebur `penghuni` ke `pemesanan` dan ubah semua akses ke Eloquent.

- Kelebihan: paling bersih secara teori.
- Kekurangan: menyentuh hampir seluruh aplikasi dan memperbesar risiko tanpa
  manfaat langsung untuk kebutuhan saat ini.

**Keputusan: B.**

## 5. Skema final

Urutan pembuatan: `users` -> `gedung` -> `fasilitas` -> `kamar` -> `survei` ->
`pemesanan` -> `penghuni` -> `pembayaran`.

### users

Tetap seperti sekarang: PK `id_user`, kolom profil, `role`, `auth_provider`,
`google_id`, `profil_lengkap`, timestamps. Unique: `email`, `username`, `nik`,
`google_id`. Tidak ada perubahan struktur.

### gedung

Tetap. Unique `kode_gedung`.

### fasilitas

Tetap. Tambah unique `nama_fasilitas` agar pencarian harga WiFi tidak ambigu.

### kamar

- `status` enum final: `tersedia`, `dipesan`, `ditempati`, `maintenance`.
- FK `id_gedung`.
- Index: `(id_gedung)`, `(status)`.
- Unique `kode_kamar`.

### survei

- `status` enum final: `pending`, `selesai`, `batal`, default `pending`
  (sebelumnya `Pending/Selesai/Batal`).
- FK `id_user` nullable, `ON DELETE SET NULL`.
- Index `(status, created_at)`.

### pemesanan

- Tambah `pakai_wifi` boolean default 0: niat berlangganan WiFi saat memesan.
- Kolom lain tetap: `id_user`, `id_kamar`, `tanggal_pesan`, `tanggal_mulai`,
  `lama_sewa`, `status_pemesanan`, `catatan_penyewa`, `catatan_admin`,
  `dikonfirmasi_oleh`, `created_at`.
- FK `id_user`, `id_kamar`, `dikonfirmasi_oleh` (nullable).
- Index `(status_pemesanan, created_at)`.

### penghuni

- Tambah `pakai_wifi` boolean default 0.
- `id_pemesanan` menjadi **nullable** dan unik; alur Tambah Penghuni manual tidak
  mewajibkan pemesanan. FK `ON DELETE SET NULL`.
- Kolom lain tetap: `id_user`, `id_kamar`, `tanggal_masuk`, `tanggal_keluar`,
  `status`.
- FK `id_user`, `id_kamar`.
- Index `(status)`, `(id_kamar, status)`.

### pembayaran

- `id_penghuni` dan `id_pemesanan` menjadi **nullable**. Pembayaran lama yang
  penghuninya sudah dihapus tetap tersimpan, dan penghuni manual bisa ditagih
  tanpa pemesanan. Keduanya FK `ON DELETE SET NULL` agar riwayat keuangan tidak
  ikut terhapus saat data penghuni dihapus.
- Tambah kolom kuitansi:
  - `no_kuitansi` varchar(30) nullable, unique.
  - `qr_token` varchar(100) nullable, unique.
  - `tanggal_terbit` date nullable.
  - `diterbitkan_oleh` int nullable, FK ke `users`.
- Kolom lama tetap: periode, tagihan sewa/wifi, total, jumlah bayar,
  `tanggal_bayar`, `metode_bayar`, `bukti_bayar`, status, `created_at`.
- FK `id_penghuni` dan `id_pemesanan` nullable `ON DELETE SET NULL`;
  `diterbitkan_oleh` nullable `ON DELETE SET NULL`.
- Unique `(id_penghuni, periode_bulan, periode_tahun)` untuk pembayaran milik
  penghuni. Pembayaran lama tanpa penghuni tidak dibuat ulang dan tidak diedit.
- Index `(status, tanggal_bayar)`, `(id_pemesanan)`.

### Tabel yang tidak lagi ada

`kuitansi`, `fasilitas_tambahan_penghuni`, `foto_kamar`, `notifikasi`.
Data keempatnya diarsipkan ke file SQL sebelum dihapus.

## 6. Strategi reset data

Prinsip: cadangkan dulu, pertahankan master data, hapus seluruh data transaksi
dan user, lalu bangun ulang database dari migration dan seeder. Tidak ada impor
data lama.

### Langkah

1. **Backup penuh**
   - `mysqldump` seluruh database ke `database/backups/kos_patra_2026-12-04.sql`.
   - Salin folder upload (`storage/app/public`) dan `public/Assets/uploads` ke
     lokasi backup.
   - Pastikan file backup bisa dibuka dan berisi `CREATE TABLE` + `INSERT`.

2. **Ekspor master data ke seeder**
   - Ambil data `gedung` (4 baris), `fasilitas` (6 baris), dan `kamar`
     (100 baris) dari database lama.
   - Tulis ke seeder: kode kamar, gedung, lantai, nomor urut, harga sewa,
     catatan kondisi, dan foto khusus dipertahankan.
   - Semua kamar di seeder memakai status `tersedia`.
   - Foto kamar tetap memakai file di `public/Assets/img/kamar`; tabel
     `foto_kamar` tidak dibuat ulang.

3. **Bangun ulang database**
   - Jalankan `php artisan migrate:fresh`.
   - Semua tabel lama hilang; yang tersisa hanya 8 tabel final dan `migrations`.
   - Migration default `cache`, `jobs`, dan `sessions` tidak dibuat karena
     driver aktif `file`/`sync`.

4. **Seed data baru**
   - `AdminSeeder`: satu akun admin.
     - username `admin`, email `admin@kosanpatra.com`, password `admin123`
       (di-hash), `role = admin`, `profil_lengkap = 1`.
     - Password wajib diganti setelah login pertama.
   - `GedungSeeder`: 4 gedung.
   - `FasilitasSeeder`: 6 fasilitas, termasuk WiFi Rp 30.000.
   - `KamarSeeder`: 100 kamar, semuanya `tersedia`.
   - `DatabaseSeeder` memanggil keempat seeder itu.

5. **Bersihkan upload pribadi**
   - Setelah backup, hapus isi `storage/app/public/ktp`,
     `storage/app/public/bukti_bayar`, dan `public/Assets/uploads`.
   - Jangan hapus `public/Assets/img` karena berisi foto kamar.

6. **Verifikasi**
   - Hanya ada 8 tabel aplikasi + `migrations`.
   - `users` berisi 1 baris, role `admin`; tidak ada penyewa.
   - `gedung` 4, `fasilitas` 6, `kamar` 100; seluruh kamar `tersedia`
     (0 `dipesan`, 0 `ditempati`, 0 `maintenance`).
   - `pemesanan`, `penghuni`, `pembayaran`, dan `survei` berisi 0 baris.
   - Login `admin` / `admin123` berhasil dan dashboard admin terbuka tanpa error.
   - Halaman publik dan pilihan kamar menampilkan 100 kamar tersedia.
   - Token kuitansi acak mengembalikan 404.

7. **Simpan backup**
   - File backup database dan upload tidak dihapus; simpan di
     `database/backups/` dan folder arsip upload.
   - Backup adalah satu-satunya tempat data lama berada.

## 7. Perubahan kode

### Controller

- `AdminBookingController::accept`
  - Tolak proses bila status pemesanan bukan `menunggu`.
  - Status kamar menjadi `ditempati`.
  - `penghuni.pakai_wifi` diambil dari `pemesanan.pakai_wifi`.
  - Harga WiFi tetap dari `fasilitas`.
  - Simpan `no_kuitansi`, `qr_token`, `tanggal_terbit`, `diterbitkan_oleh`
    langsung di `pembayaran`; tidak ada insert ke tabel `kuitansi`.
- `AdminTenantController`
  - Hapus subquery `fasilitas_tambahan_penghuni`.
  - `index`/`edit` memakai kolom `p.pakai_wifi`.
  - `store`/`update` menulis `pakai_wifi` dari checkbox `wifi`.
  - `store` tidak mengisi `id_pemesanan`; kolom itu sekarang nullable.
  - `destroy` boleh menghapus penghuni tanpa menghapus pembayaran. FK
    `ON DELETE SET NULL` membuat riwayat pembayaran tetap ada dan masih
    terhubung ke pemesanan.
  - Hapus insert/delete tabel fasilitas tambahan.
- `AdminRoomController`
  - Cek hapus kamar memakai `ditempati`, bukan `terisi`.
  - Validasi status kamar dibatasi ke empat nilai enum.
- `AdminDashboardController`
  - Query survei `pending` tetap, sekarang cocok dengan enum baru.
- `ProfileController`
  - `tagihan`: hapus `leftJoin('kuitansi')`, ambil `b.qr_token`.
  - `verifyKuitansi`: cari `pembayaran` berdasarkan `qr_token`. Untuk pembayaran
    yang `id_penghuni`-nya NULL, ambil user dan kamar lewat `pemesanan`
    (`COALESCE(penghuni.id_user, pemesanan.id_user)`), lalu render PDF dari
    data pembayaran.
- `RoomController::storePesanan`
  - Simpan `pakai_wifi` dari input `tambah_wifi`.
  - Tambah validasi upload KTP dan bukti bayar (tipe gambar/PDF, ukuran maksimal).

### Model

- `Pembayaran`: tambah `id_penghuni`, kolom kuitansi, relasi `penghuni` dan
  `penerbit`.
- `Pemesanan`: tambah `pakai_wifi`, `catatan_admin`, `dikonfirmasi_oleh`.
- `Penghuni`: tambah `pakai_wifi`.
- Hapus `Notifikasi` karena tabelnya dihapus.

### View

- `admin/tambah_kamar`, `admin/edit_kamar`: value status `ditempati`,
  label tetap "Terisi / Ditempati".
- `user/pilihan_kamar`: sesuaikan pengecekan status dengan `ditempati`.
- `user/pdf_kuitansi`: baca `no_kuitansi`, `qr_token`, `tanggal_terbit` dari
  `$pembayaran`.
- `admin/penghuni`, `admin/tambah_penghuni`, `admin/edit_penghuni`: checkbox
  WiFi langsung terhubung ke `pakai_wifi`.
- `user/tagihan`: tidak berubah tampilan, hanya sumber `qr_token` yang pindah.

### Migration dan seed

- Ganti migration `users` bawaan dengan skema `users` yang sebenarnya.
- Tambah migration create untuk 7 tabel lainnya.
- Hapus migration default `cache` dan `jobs`.
- Tambah seeder `AdminSeeder`, `GedungSeeder`, `FasilitasSeeder`, dan
  `KamarSeeder` untuk instalasi baru.
- `KamarSeeder` membaca data 100 kamar dari file JSON hasil ekspor database
  lama; semua kamar ditulis dengan status `tersedia`.
- Skema final didokumentasikan lewat migration; tidak memakai `schema:dump`
  agar tetap mudah dibaca.

## 8. Verifikasi dan pengujian

1. Backup database bisa direstore ke database percobaan dan menghasilkan 12
   tabel lama tanpa error.
2. `php artisan migrate:fresh --seed` pada database kosong menghasilkan 8 tabel
   final, 1 admin, 4 gedung, 6 fasilitas, dan 100 kamar berstatus `tersedia`.
3. Feature test alur utama:
   - login `admin` / `admin123` berhasil;
   - user memesan kamar dengan WiFi -> pemesanan tersimpan `pakai_wifi = 1`;
   - admin menerima -> kamar `ditempati`, penghuni `pakai_wifi = 1`,
     pembayaran punya `tagihan_wifi = 30000` dan `qr_token`;
   - halaman tagihan menampilkan tombol kuitansi;
   - endpoint `/kuitansi/verify/{token}` mengembalikan PDF dan token palsu 404;
   - Tambah Penghuni manual tanpa pemesanan berhasil;
   - menghapus penghuni tidak menghapus pembayaran, dan pembayaran itu tetap
     punya `id_pemesanan`.
4. `php artisan test` lulus.
5. Pemeriksaan manual dashboard admin, daftar kamar, daftar penghuni, halaman
   pilihan kamar, dan login admin.

## 9. Rollback

- Sebelum `migrate:fresh`, database lama utuh.
- Setelah reset, rollback hanya lewat restore backup penuh
  (`database/backups/kos_patra_2026-12-04.sql`) dan salinan upload.
- Karena itu backup dan verifikasi file backup wajib selesai sebelum reset.

## 10. Keputusan yang saya ambil

- Kosakata status kamar: `ditempati` (bukan menambah nilai `terisi`).
- `penghuni` tetap terpisah dari `pemesanan`; penggabungan itu ditunda ke opsi C.
- `fasilitas` tetap ada sebagai master data meski saat ini hanya WiFi yang dibaca.
- `bukti_bayar` di `pembayaran` dipertahankan meski belum dipakai, agar unggahan
  bukti bisa dipindahkan ke kolom itu nanti.
- Tabel `cache`, `jobs`, dan `sessions` tidak dibuat karena driver aktif
  `file`/`sync`.
- Seluruh user penyewa dan data transaksi dihapus; hanya admin baru yang tersisa.
- Data master `gedung`, `fasilitas`, dan 100 kamar dipertahankan lewat seeder;
  semua kamar direset ke `tersedia`.
- Admin baru: username `admin`, email `admin@kosanpatra.com`, password
  `admin123`, wajib diganti setelah login pertama.
- Upload pribadi (KTP dan bukti bayar) dihapus setelah backup; foto kamar tetap.
- Menghapus penghuni tidak menghapus riwayat pembayaran; relasi di-null-kan dan
  pemesanan tetap menjadi jejak.
- Tambah Penghuni manual boleh tanpa pemesanan, jadi `id_pemesanan` nullable.

## 11. Yang diserahkan ke pelaksana

- Penulisan file migration dan seeder, termasuk mengekstrak 100 kamar dari
  database lama ke `KamarSeeder`.
- Penamaan file migration dan seeder.
- Penambahan index lain bila terbukti perlu setelah pengujian.
- Penyesuaian kecil pada view yang belum disebut di atas bila ada pengecekan
  status lama yang terlewat.
