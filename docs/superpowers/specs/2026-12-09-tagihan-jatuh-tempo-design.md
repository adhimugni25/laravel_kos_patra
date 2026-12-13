# Desain: Tagihan Bulanan, Jatuh Tempo, dan Hitung Mundur

Tanggal: 2026-12-09
Status: Selesai diimplementasikan (2026-12-09)

## 1. Tujuan

Penyewa bisa melihat **pembayaran berikutnya** di menu Profil → Tagihan &
Transaksi, lengkap dengan tanggal jatuh tempo dan hitungan mundur. Tagihan
dibuka satu per satu: tagihan bulan berikutnya baru bisa dibayar setelah
tagihan sebelumnya lunas. Sistem hanya **menandai keterlambatan**; tidak ada
denda, tidak ada pemutusan sewa otomatis, dan tidak ada pemblokiran akun.

Admin mendapat halaman baru untuk memantau tagihan belum lunas dan tunggakan.

## 2. Keputusan yang sudah disepakati

- Jatuh tempo mengikuti **tanggal mulai sewa**, diulang tiap bulan sampai masa
  sewa habis. Contoh: masuk 3 Juni, durasi 3 bulan → tagihan Juni, Juli,
  Agustus dengan jatuh tempo 3 Juni, 3 Juli, 3 Agustus.
- Tampilan penyewa menggabungkan dua ide: **semua periode terlihat**, tetapi
  hanya **satu tagihan berikutnya yang terbuka**; sisanya berlabel “Terkunci”.
- Setelah tagihan sebelumnya lunas, tagihan berikutnya langsung muncul dengan
  status “Akan datang” dan hitungan mundur ke jatuh tempo.
- Penyewa bisa memilih **pakai WiFi atau tidak untuk bulan itu** saat tagihan
  sedang terbuka. Nominal langsung menyesuaikan.
- Keterlambatan hanya ditandai “Terlambat N hari” dan diberi banner pengingat.
- Pembuatan tagihan berjalan **otomatis saat halaman dibuka** (tanpa cron),
  memakai satu service yang juga dipanggil saat admin menandai lunas.

## 2a. Keputusan akhir dan panggilan pelaksana (2026-12-09)

- **Tunggakan: opsi A.** Tetap satu tagihan terbuka per penghuni. Kalau
  penyewa menunggak beberapa bulan, hanya tagihan tertua yang terbuka dan
  berstatus terlambat; bulan berikutnya tetap terkunci sampai tagihan itu
  lunas. Total tunggakan di admin = jumlah tagihan terbuka yang sudah lewat
  jatuh tempo.
- **Cakupan layanan per penghuni.** Service bekerja per baris `penghuni`,
  bukan per user. Kartu “Pembayaran Berikutnya” memakai penghuni berstatus
  `aktif`; tagihan dari masa sewa lama tetap muncul di riwayat.
- **Pemicu pembuatan tagihan:** halaman Tagihan penyewa, halaman Tagihan
  admin, `markLunas`, dan `accept`. Tidak di homepage/dashboard bersama agar
  tidak ada operasi tulis di halaman publik.
- **Penghuni `keluar`:** tidak dibuatkan tagihan baru. Tagihan yang belum
  lunas tetap tampil sebagai terlambat di riwayat penyewa dan daftar admin.
- **Admin mengubah `tanggal_masuk`:** tanggal jatuh tempo tagihan yang belum
  lunas dihitung ulang mengikuti tanggal masuk baru. Harga sewa tetap
  snapshot saat tagihan dibuat, termasuk setelah pindah kamar.
- **Tandai lunas tanpa bukti:** isi `metode_bayar = 'tunai'`. Kalau ada bukti,
  isi `metode_bayar = 'transfer'`.

## 3. Non-goals

- Tidak ada denda keterlambatan.
- Tidak ada pengosongan kamar atau pembatalan sewa otomatis.
- Tidak ada pengingat WhatsApp/email; pengingat hanya di dalam aplikasi.
- Tidak ada payment gateway; pembayaran tetap transfer + unggah bukti.
- Tidak mengubah desain kuitansi atau alur verifikasi QR yang sudah ada.

## 4. Anti-goals

Dianggap gagal kalau:

- tagihan bulan berikutnya bisa dibayar sebelum tagihan sebelumnya lunas;
- tagihan dobel untuk periode yang sama;
- nominal berubah setelah bukti bayar diunggah;
- perubahan ini membuat halaman Tagihan lambat atau error saat data lama
  belum punya tanggal jatuh tempo.

## 5. Kondisi sistem saat ini

- Tabel `pembayaran` **belum punya** kolom tanggal jatuh tempo.
- Tagihan pertama dibuat saat admin menyetujui pemesanan
  (`AdminBookingController::accept`, status langsung `lunas` karena bukti
  transfer sudah diunggah) atau saat admin menambah penghuni
  (`AdminTenantController::store`, status `belum_lunas`).
- Belum ada tagihan bulanan berikutnya. Belum ada konsep tunggakan.
- `pembayaran.status` hanya `belum_lunas` / `lunas`. Bukti bayar yang sudah
  diunggah tetapi belum diverifikasi tidak punya status sendiri.
- Sudah ada unique index `(id_penghuni, periode_bulan, periode_tahun)` yang
  mencegah tagihan dobel.
- `.env` memakai `SESSION_DRIVER=file`, `APP_TIMEZONE` tidak diisi, dan
  `config('app.timezone')` = `UTC`.

## 6. Pendekatan yang dipertimbangkan

| Pendekatan | Kelebihan | Kekurangan |
|---|---|---|
| A. Otomatis saat halaman dibuka (lazy) | Tidak butuh cron, cocok XAMPP, tagihan terlewat tetap muncul | Tagihan baru ada saat ada yang membuka halaman |
| B. Scheduler harian | Tagihan siap walau tidak dibuka | Proses harus selalu berjalan; merepotkan di XAMPP |
| C. Admin membuat tagihan manual | Kontrol penuh, sederhana | Mudah terlewat kalau admin lupa |

**Dipilih: A**, dengan service yang sama bisa dipanggil dari scheduler nanti.
Alasannya: paling andal untuk lingkungan XAMPP, dan paling pas dengan tampilan
“pembayaran berikutnya” yang diminta.

## 7. Model data

### 7.1 Kolom baru

Tambah `pembayaran.tanggal_jatuh_tempo` (`date`, nullable) dan index
`(status, tanggal_jatuh_tempo)`.

Migration juga mengisi data lama:

- kalau ada `id_penghuni` → ambil `penghuni.tanggal_masuk`;
- kalau hanya ada `id_pemesanan` → ambil `pemesanan.tanggal_mulai`;
- baris yang masih kosong dibiarkan `null` dan dihitung saat ditampilkan.

Tidak ada perubahan enum status. Status turunan dihitung di aplikasi supaya
migration tetap ringan.

### 7.2 Arti satu baris `pembayaran`

Satu baris = satu periode bulanan. `periode_bulan`/`periode_tahun` menandai
periode. `tanggal_jatuh_tempo` adalah tanggal jatuh tempo periode itu.

## 8. Aturan jadwal dan jatuh tempo

- Hari jatuh tempo = hari dari `penghuni.tanggal_masuk`.
- Untuk setiap periode, tanggal jatuh tempo = hari tersebut di bulan periode.
- Kalau bulan tidak punya hari itu (mis. masuk 31 Januari), pakai hari
  terakhir bulan itu (28/29 Februari), lalu kembali ke 31 di bulan berikutnya.
- Jatuh tempo dianggap berakhir pada **23:59:59 waktu Asia/Jakarta**. Sebelum
  itu masih “Jatuh tempo hari ini”; setelahnya “Terlambat N hari”.
- Perhitungan tanggal memakai `now()->timezone('Asia/Jakarta')` khusus untuk
  billing. Timezone global aplikasi tidak diubah agar timestamp lama tidak
  bergeser.
- Jumlah tagihan = jumlah bulan dalam `[tanggal_masuk, tanggal_keluar)`.
  Contoh: 3 Juni → 3 September = tagihan Juni, Juli, Agustus.
- Kalau `tanggal_keluar` kosong, sistem tidak membuat tagihan berikutnya;
  admin harus melengkapi data penghuni lebih dulu.

## 9. Pembuatan tagihan

Service baru `app/Services/TagihanService.php`:

- `pastikanTagihanBerikutnya($penghuni)`: kalau tidak ada tagihan belum lunas
  dan masih ada periode berikutnya, buat satu tagihan baru.
- `jadwalTagihan($penghuni)`: menghasilkan daftar seluruh periode untuk
  ditampilkan (lunas / terbuka / terkunci), tanpa membuat baris DB untuk
  periode terkunci.
- `statusTagihan($pembayaran, $sekarang)`: mengembalikan status turunan.

Nominal tagihan baru:

- `tagihan_sewa` = `kamar.harga_sewa` saat tagihan dibuat (snapshot).
- `tagihan_wifi` = biaya WiFi dari tabel `fasilitas` kalau pilihan default
  penghuni memakai WiFi, selain itu 0.
- `total_tagihan` = jumlah keduanya.
- Pilihan default WiFi diambil dari `penghuni.pakai_wifi`.

Pemanggilan:

- `ProfileController::tagihan` → panggil `pastikanTagihanBerikutnya` sebelum
  merender.
- `AdminTagihanController::index` → sinkronkan penghuni aktif yang tampil.
- `AdminPaymentController::markLunas` → setelah status jadi lunas, panggil
  service agar tagihan berikutnya langsung tampil di sisi admin/penyewa.
- `AdminBookingController::accept` → setelah tagihan pertama (lunas) dibuat,
  buat tagihan periode berikutnya.
- `AdminTenantController::store` → tagihan pertama `belum_lunas`, jadi belum
  ada tagihan berikutnya sampai dibayar.

Pengaman dobel: unique index yang sudah ada + `firstOrCreate`/cek sebelum
insert.

## 10. Status yang ditampilkan

Disimpan: `belum_lunas`, `lunas`.

Turunan untuk baris yang sudah ada di DB:

| Kondisi | Label |
|---|---|
| `status = lunas` | Lunas |
| `bukti_bayar` terisi, belum lunas | Menunggu verifikasi |
| hari ini > jatuh tempo | Terlambat N hari |
| hari ini = jatuh tempo | Jatuh tempo hari ini |
| sisa ≤ 7 hari | Mendekati jatuh tempo |
| sisa > 7 hari | Akan datang |
| periode belum dibuat | Terkunci |

Warna mengikuti pola yang sudah dipakai: hijau untuk lunas/aman, kuning untuk
mendekati, merah untuk jatuh tempo/terlambat, abu-abu untuk terkunci.

## 11. Pilihan WiFi per bulan

- Hanya bisa diubah saat tagihan berstatus terbuka dan **belum ada bukti
  bayar**.
- Endpoint: `POST /tagihan/{id}/wifi` (auth + cek kepemilikan).
- Mengubah `tagihan_wifi` dan `total_tagihan` baris tersebut, lalu menyimpan
  pilihan ke `penghuni.pakai_wifi` sebagai default bulan berikutnya.
- Setelah bukti bayar diunggah, pilihan dikunci sampai admin mengembalikan
  status (di luar lingkup fitur ini; admin bisa menghapus bukti lewat DB jika
  benar-benar perlu).
- Tagihan pertama dari pemesanan sudah memakai pilihan WiFi saat memesan;
  penyewa tetap bisa mengubahnya selama belum ada bukti (untuk kasus tagihan
  pertama yang masih `belum_lunas`).

## 12. Tampilan penyewa — Profil → Tagihan & Transaksi

Urutan dari atas:

1. **Kartu “Pembayaran Berikutnya”** untuk tagihan terbuka:
   periode, nominal sewa + WiFi, tanggal jatuh tempo, hitung mundur
   (“Sisa 12 hari 4 jam”), status berwarna, pilihan WiFi, dan tombol
   “Bayar / Unggah Bukti”.
2. **Riwayat tagihan** (semua periode):
   - Lunas → tombol Lihat Kuitansi dan PDF (yang sudah ada).
   - Terbuka → sama seperti kartu di atas (bisa digabung agar tidak dobel).
   - Terkunci → periode, perkiraan jatuh tempo, nominal perkiraan, label
     “Terkunci”, tanpa tombol bayar.
3. Kalau tidak ada periode tersisa: “Tidak ada tagihan berikutnya”.

Hitung mundur memakai target akhir hari jatuh tempo. Nilai awal dirender
server, lalu di-update tiap menit dengan JavaScript kecil (tanpa library).

Kalau tagihan terlambat, banner merah di atas daftar:
“Tagihan Juli 2026 terlambat 4 hari. Silakan unggah bukti pembayaran.”

Alur bayar yang sudah ada dipertahankan: unggah bukti → admin verifikasi →
status lunas → tagihan berikutnya terbuka.

## 13. Tampilan admin — Tagihan & Tunggakan

Menu baru di sidebar: **Tagihan** (`GET /admin/tagihan`, name
`admin.tagihan`).

Isi:

- Ringkasan: jumlah penyewa terlambat, total nominal tunggakan, jumlah tagihan
  jatuh tempo dalam 7 hari ke depan.
- Filter: pencarian nama/kamar, status turunan (Akan datang, Mendekati,
  Jatuh tempo, Terlambat, Menunggu verifikasi), bulan, dan tahun.
- Tabel: Nama, Kamar, Periode, Jatuh Tempo, Status (sisa/terlambat), Nominal,
  dan aksi:
  - ada bukti → tombol “Lihat Bukti” dan “Tandai Lunas”;
  - belum ada bukti → tombol “Tandai Lunas” (untuk pembayaran tunai).
- Pagination 15 baris, mengikuti pola halaman admin lain.
- Laporan Pembayaran yang lama tetap ada untuk riwayat lunas dan ekspor.

## 14. Berkas yang akan disentuh

- Migration baru: `add_tanggal_jatuh_tempo_to_pembayaran_table`.
- `app/Services/TagihanService.php` (baru).
- `app/Http/Controllers/ProfileController.php` (`tagihan`, WiFi, upload).
- `app/Http/Controllers/Admin/AdminPaymentController.php` (`markLunas`).
- `app/Http/Controllers/Admin/AdminBookingController.php` (`accept`).
- `app/Http/Controllers/Admin/AdminTenantController.php` (tanggal jatuh tempo
  tagihan pertama).
- `app/Http/Controllers/Admin/AdminTagihanController.php` (baru).
- `routes/web.php`.
- `resources/views/user/tagihan.blade.php`.
- `resources/views/admin/tagihan.blade.php` (baru).
- `resources/views/layouts/admin.blade.php` (menu).
- Test baru/updated.

## 15. Pengujian

- Jatuh tempo 3 Juni → 3 Juli → 3 Agustus.
- Masuk 31 Januari → Februari memakai 28/29, Maret kembali 31.
- Tagihan pertama lunas → tagihan berikutnya otomatis dibuat.
- Bulan berikutnya tetap terkunci selama tagihan sebelumnya belum lunas.
- Setelah admin menandai lunas → tagihan berikutnya terbuka.
- Status berubah: akan datang → mendekati (≤7 hari) → jatuh tempo hari ini →
  terlambat N hari.
- WiFi mati/nyala mengubah nominal; tidak bisa diubah setelah bukti diunggah.
- Tagihan tidak dobel walau halaman dibuka berkali-kali.
- Penyewa tidak bisa membayar tagihan terkunci atau milik orang lain.
- Admin: filter/pagination halaman Tagihan & Tunggakan.
- Data lama tanpa tanggal jatuh tempo tetap tampil tanpa error.

## 16. Yang diserahkan ke pelaksana

- Penamaan dan struktur partial Blade.
- Detail styling mengikuti komponen Tailwind yang sudah ada.
- Apakah nominal tagihan terkunci ditampilkan sebagai perkiraan atau hanya
  keterangan “dihitung saat dibuka”.
- Penempatan banner pengingat (dashboard vs Tagihan) selama tetap muncul di
  salah satunya.
