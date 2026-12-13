---
title: Rancang Bangun Sistem Informasi Pengelolaan Kosan Patra Berbasis Web
subtitle: SOFTWARE REQUIREMENTS SPECIFICATION
version: 1.0
date: 9 Desember 2026
program: PROGRAM STUDI TEKNIK INFORMATIKA
faculty: FAKULTAS ILMU KOMPUTER
university: UNIVERSITAS KUNINGAN
year: 2026
footer: Teknik Informatika - Semester Genap 2025-2026
---

# 1. PENDAHULUAN

Spesifikasi Kebutuhan Perangkat Lunak (Software Requirements Specification) untuk rancang bangun aplikasi "Kos Patra" ini disusun sebagai dokumentasi yang memberikan gambaran kebutuhan dan persyaratan fungsional yang harus dipenuhi agar pengembangan sistem dapat berjalan dengan baik. Dokumen ini menjadi acuan bersama antara pemilik kos, pengelola, pengembang, dan pihak penguji dalam memahami batas, perilaku, serta hasil yang diharapkan dari sistem yang dibangun.

## 1.1 Tujuan

Dokumen SRS ini bertujuan untuk memberikan gambaran secara detail mengenai kebutuhan yang diperlukan dalam pengembangan Sistem Informasi Pengelolaan Kosan Patra berbasis web, sehingga proses pengembangan berjalan terarah dan sesuai dengan tujuan aplikasi, yaitu mempermudah proses promosi kamar, penjadwalan survei, pemesanan kamar, pengelolaan penghuni, penagihan bulanan, pembayaran, dan penerbitan kuitansi digital secara terintegrasi.

Dokumen ini juga berfungsi sebagai dasar kesepakatan antara pemilik sistem dan tim pengembang mengenai ruang lingkup pekerjaan, sebagai acuan pengujian kebutuhan fungsional, serta sebagai alat kendali perubahan apabila terjadi penambahan atau pengurangan fitur di kemudian hari.

## 1.2 Ruang Lingkup

Aplikasi Kos Patra merupakan perangkat lunak berbasis web yang digunakan untuk mengelola operasional kos secara terpusat. Ruang lingkup sistem mencakup:

- Penyajian informasi publik berupa profil kos, fasilitas, lokasi, galeri, harga sewa, dan ketersediaan kamar.
- Pencarian dan penyaringan kamar berdasarkan gedung, status ketersediaan, harga, dan aturan jenis kelamin.
- Pengajuan jadwal survei secara daring, baik oleh pengunjung umum maupun pengguna yang sudah memiliki akun.
- Registrasi akun, autentikasi lokal, autentikasi Google OAuth 2.0, pengelolaan profil, dan verifikasi identitas penyewa.
- Pemesanan kamar secara daring dengan pemilihan tanggal mulai, lama sewa, opsi WiFi, metode pembayaran, dan unggah bukti pembayaran.
- Verifikasi pemesanan oleh admin, pembuatan data penghuni, penerbitan tagihan pertama, dan penerbitan kuitansi digital.
- Pengelolaan tagihan bulanan berurutan dengan tanggal jatuh tempo yang mengikuti tanggal masuk penghuni, status keterlambatan, dan hitung mundur pembayaran.
- Pilihan layanan WiFi per bulan pada tagihan yang sedang terbuka.
- Pembayaran melalui unggah bukti transfer atau e-wallet, verifikasi pembayaran oleh admin, serta penerbitan kuitansi HTML dan PDF dengan verifikasi QR.
- Panel admin untuk mengelola kamar, penghuni, pemesanan, pembayaran, tagihan dan tunggakan, survei, pemindaian QR kuitansi, serta pengaturan akun admin.
- Keamanan aplikasi berupa kontrol akses berbasis peran, pembatasan percobaan login, validasi masukan, proteksi CSRF, dan security headers.

Di luar ruang lingkup sistem ini adalah integrasi payment gateway otomatis, pengiriman pengingat melalui WhatsApp atau email, perhitungan denda keterlambatan, pengosongan kamar otomatis, aplikasi mobile native, pembukuan akuntansi lengkap, serta pengelolaan banyak properti kos dalam satu instalasi.

## 1.3 Definisi, Istilah, dan Singkatan

| Istilah atau Singkatan | Definisi |
|---|---|
| SRS | Software Requirements Specification, yaitu dokumen spesifikasi kebutuhan perangkat lunak. |
| Kos Patra | Nama produk perangkat lunak dan nama kos yang dikelola dalam sistem ini. |
| Pengunjung | Pengguna yang mengakses halaman publik tanpa melakukan login. |
| Penyewa | Pengguna terdaftar dengan peran penyewa yang dapat memesan kamar dan melihat tagihan. |
| Admin | Pengguna terdaftar dengan peran admin yang mengelola seluruh data operasional kos. |
| Gedung | Bangunan kos yang memiliki kode, nama, jumlah lantai, kapasitas, dan aturan jenis kelamin. |
| Kamar | Unit sewa di dalam gedung dengan kode, lantai, harga sewa, dan status ketersediaan. |
| Survei | Kegiatan kunjungan calon penyewa untuk melihat kamar dan fasilitas kos. |
| Pemesanan | Permintaan sewa kamar oleh penyewa yang menunggu verifikasi admin. |
| Penghuni | Data penyewa yang telah disetujui dan menempati kamar. |
| Tagihan | Kewajiban pembayaran bulanan yang terhubung dengan satu periode dan satu penghuni. |
| Jatuh tempo | Batas akhir tanggal pembayaran sebuah tagihan pada pukul 23.59.59 WIB. |
| Tunggakan | Tagihan yang belum lunas dan sudah melewati tanggal jatuh tempo. |
| Kuitansi | Bukti pembayaran resmi yang diterbitkan setelah tagihan dinyatakan lunas. |
| QR Code | Kode dua dimensi yang memuat tautan verifikasi kuitansi digital. |
| WiFi | Layanan internet opsional dengan biaya tambahan per bulan. |
| CRUD | Create, Read, Update, Delete, yaitu operasi dasar pengelolaan data. |
| MVC | Model-View-Controller, yaitu pola arsitektur perangkat lunak yang digunakan Laravel. |
| ORM | Object-Relational Mapping, yaitu pemetaan tabel basis data ke objek program. |
| OAuth 2.0 | Protokol otorisasi yang digunakan untuk login menggunakan akun Google. |
| PDF | Portable Document Format, yaitu format dokumen kuitansi yang dapat diunduh. |
| CSRF | Cross-Site Request Forgery, yaitu serangan yang dicegah melalui token keamanan formulir. |
| XSS | Cross-Site Scripting, yaitu serangan injeksi skrip yang dicegah melalui escaping keluaran. |
| KTP | Kartu Tanda Penduduk yang diunggah sebagai bukti identitas penyewa. |
| NIK | Nomor Induk Kependudukan yang terdiri atas 16 digit angka. |
| Hak akses | Batas kewenangan pengguna berdasarkan peran admin atau penyewa. |

## 1.4 Referensi

1. IEEE 830-1998, Recommended Practice for Developing Software Requirements Specifications (SRS), 1998.
2. Roger S. Pressman, Software Engineering: A Practitioner's Approach, McGraw-Hill.
3. Laravel 12 Documentation, https://laravel.com/docs/12.x, diakses pada Desember 2026.
4. PHP 8.2 Documentation, https://www.php.net/docs.php, diakses pada Desember 2026.
5. MySQL 8.0 Reference Manual, https://dev.mysql.com/doc/refman/8.0/en/, diakses pada Desember 2026.
6. Tailwind CSS Documentation, https://tailwindcss.com/docs, diakses pada Desember 2026.
7. RFC 6749, The OAuth 2.0 Authorization Framework, Internet Engineering Task Force, 2012.
8. barryvdh/laravel-dompdf Documentation, https://github.com/barryvdh/laravel-dompdf, diakses pada Desember 2026.
9. Dokumentasi internal proyek Kos Patra, README.md dan dokumen desain tagihan jatuh tempo, 2026.
10. ISO/IEC 25010:2011, Systems and software Quality Requirements and Evaluation (SQuaRE), 2011.

## 1.5 Teknologi yang Digunakan

Teknologi yang digunakan dalam perancangan dan pembangunan Sistem Informasi Pengelolaan Kosan Patra adalah sebagai berikut:

1. **PHP 8.2** merupakan bahasa pemrograman server-side yang digunakan untuk membangun logika aplikasi, memproses formulir, dan berkomunikasi dengan basis data.
2. **Laravel 12** merupakan framework PHP dengan pola arsitektur MVC yang menyediakan routing, validasi, session, Eloquent ORM, migrasi basis data, dan dukungan pengujian otomatis.
3. **MySQL 8 atau MariaDB** merupakan sistem manajemen basis data relasional yang menyimpan data pengguna, gedung, kamar, fasilitas, survei, pemesanan, penghuni, pembayaran, dan tagihan.
4. **Blade** merupakan mesin templating bawaan Laravel yang digunakan untuk membangun antarmuka halaman publik, halaman penyewa, dan panel admin.
5. **Tailwind CSS 4** merupakan framework CSS utility-first yang digunakan untuk membangun antarmuka responsif dan konsisten.
6. **Vite 7 dan JavaScript** digunakan untuk proses build aset frontend serta interaksi dinamis seperti hitung mundur jatuh tempo dan pemindaian QR melalui kamera.
7. **barryvdh/laravel-dompdf 3.1** digunakan untuk menghasilkan dokumen kuitansi dalam format PDF.
8. **Google OAuth 2.0** digunakan sebagai mekanisme login alternatif menggunakan akun Google.
9. **PHPUnit 11** digunakan untuk menjalankan pengujian otomatis kebutuhan fungsional dan integrasi sistem.
10. **Composer 2 dan npm** digunakan untuk mengelola dependensi PHP dan JavaScript.
11. **XAMPP** yang terdiri atas Apache, MySQL, dan PHP digunakan sebagai lingkungan pengembangan dan pengujian lokal.
12. **SheetJS (xlsx)** digunakan untuk mengekspor laporan pembayaran ke berkas Excel di sisi klien.
13. **html5-qrcode 2.3.8** digunakan untuk memindai QR kuitansi melalui kamera perangkat admin.
14. **Git** digunakan sebagai sistem kendali versi selama proses pengembangan.

## 1.6 Gambaran Umum Dokumen

### 1.6.1 Deskripsi Gambaran Umum

Dokumen SRS ini menjadi tolok ukur dan panduan untuk detail spesifikasi kebutuhan yang diperlukan dari perangkat lunak yang akan dibuat. Dokumen ini menjelaskan kebutuhan fungsional sistem yang dikembangkan berdasarkan hasil analisis kebutuhan operasional Kos Patra dan praktik pengelolaan kos yang berjalan saat ini.

Bab 1 Pendahuluan menjelaskan tujuan, ruang lingkup, definisi istilah, referensi, teknologi yang digunakan, serta gambaran umum dokumen dan daftar kebutuhan fungsional. Bab 2 Deskripsi Umum menjelaskan perspektif produk, antarmuka perangkat lunak dan perangkat keras, manfaat produk, karakteristik pengguna, batasan, serta asumsi dan ketergantungan sistem.

### 1.6.2 Kebutuhan Fungsional

Dari pengkajian kebutuhan operasional Kos Patra, kebutuhan fungsional sistem dapat didefinisikan sebagai berikut:

**a. Autentikasi dan Pengelolaan Akun**

- **FR-01 Registrasi akun penyewa.** Pengunjung dapat mendaftar dengan mengisi username, email, password minimal 8 karakter, dan konfirmasi password. Username dan email harus unik.
- **FR-02 Login lokal.** Penyewa dan admin dapat masuk menggunakan username dan password. Sistem mengarahkan admin ke dashboard admin dan penyewa ke dashboard penyewa.
- **FR-03 Login Google.** Pengguna dapat masuk menggunakan akun Google melalui OAuth 2.0 apabila kredensial Google dikonfigurasi. Tombol login Google disembunyikan apabila kredensial belum tersedia.
- **FR-04 Logout.** Pengguna dapat keluar dari sistem. Sistem menghapus sesi, meregenerasi token CSRF, dan mengarahkan pengguna ke halaman login.
- **FR-05 Pembatasan percobaan login.** Sistem mengunci sementara akun setelah 5 kegagalan login selama 10 detik. Setiap 5 kegagalan berikutnya, durasi kunci berlipat ganda hingga batas maksimum 1 jam.
- **FR-06 Pengelolaan profil.** Penyewa dapat mengisi dan memperbarui nama lengkap, NIK 16 digit, nomor HP, jenis kelamin, status pengguna, universitas atau perusahaan, alamat asal, tanggal lahir, foto profil, dan foto KTP.
- **FR-07 Kelengkapan identitas.** Sistem menandai profil belum lengkap dan memblokir pemesanan kamar sampai seluruh data identitas wajib terisi. Sistem menampilkan daftar data yang masih kurang.
- **FR-08 Perubahan akun.** Pengguna dapat mengubah username dan password dengan verifikasi password lama serta validasi keunikan username.

**b. Informasi Publik dan Pencarian Kamar**

- **FR-09 Beranda publik.** Pengunjung dapat melihat informasi fasilitas umum, lokasi strategis, dan pratinjau kamar yang tersedia.
- **FR-10 Daftar dan filter kamar.** Pengunjung dapat melihat seluruh kamar beserta denah per gedung, status ketersediaan, harga sewa, lantai, dan aturan jenis kelamin.
- **FR-11 Detail kamar.** Pengunjung dapat melihat kode kamar, gedung, lantai, harga sewa, status, fasilitas, galeri foto, aturan jenis kelamin, dan biaya WiFi.
- **FR-12 Halaman bantuan dan tentang sistem.** Pengunjung dapat membaca panduan penggunaan, alamat kos, kontak, versi sistem, dan daftar fitur utama.
- **FR-13 Akses publik.** Informasi kamar, halaman bantuan, halaman tentang, dan formulir survei dapat diakses tanpa login.

**c. Survei**

- **FR-14 Pengajuan survei.** Pengunjung atau penyewa dapat mengajukan jadwal survei dengan mengisi nama, nomor WhatsApp, tanggal survei minimal hari ini, jam survei, dan catatan opsional.
- **FR-15 Normalisasi nomor WhatsApp.** Sistem menyeragamkan nomor WhatsApp yang diawali angka 0 atau tanpa kode negara menjadi format 62.
- **FR-16 Riwayat survei penyewa.** Penyewa dapat melihat daftar dan status survei yang pernah diajukan, yaitu pending, selesai, atau batal.
- **FR-17 Pengelolaan survei admin.** Admin dapat melihat daftar survei, mencari berdasarkan nama atau nomor WhatsApp, memfilter status, dan menandai survei sebagai selesai.

**d. Pemesanan Kamar**

- **FR-18 Validasi ketersediaan dan gender.** Sistem hanya mengizinkan pemesanan kamar berstatus tersedia dan sesuai dengan aturan jenis kelamin gedung.
- **FR-19 Satu pemesanan aktif.** Sistem menolak pemesanan baru apabila penyewa masih memiliki pemesanan berstatus menunggu, dikonfirmasi, atau aktif.
- **FR-20 Formulir pemesanan.** Penyewa dapat memilih tanggal mulai, lama sewa 1 sampai 36 bulan, opsi WiFi, menulis catatan, memilih metode pembayaran transfer atau e-wallet, dan mengunggah bukti pembayaran berformat JPG, JPEG, PNG, atau PDF dengan ukuran maksimal 5 MB.
- **FR-21 Penyimpanan pemesanan.** Sistem menyimpan pemesanan dengan status menunggu dan mengubah status kamar menjadi dipesan di dalam transaksi basis data dengan penguncian baris untuk mencegah benturan data.
- **FR-22 Status sewa penyewa.** Penyewa dapat melihat riwayat dan status seluruh pemesanan yang pernah dibuat.

**e. Verifikasi Pemesanan oleh Admin**

- **FR-23 Detail pemesanan.** Admin dapat melihat detail pemesanan yang mencakup identitas penyewa, foto KTP, informasi pembayaran, dan bukti pembayaran.
- **FR-24 Penerimaan pemesanan.** Saat admin menerima pemesanan, sistem membuat data penghuni, tagihan pertama berstatus lunas, nomor kuitansi, token QR, serta tagihan periode berikutnya apabila durasi sewa lebih dari satu bulan.
- **FR-25 Penolakan pemesanan.** Saat admin menolak pemesanan, sistem menyimpan catatan admin, mengubah status pemesanan menjadi dibatalkan, dan mengembalikan kamar ke status tersedia.

**f. Tagihan Bulanan dan Jatuh Tempo**

- **FR-26 Tagihan per periode.** Sistem membuat satu tagihan untuk setiap periode bulanan selama masa sewa, dengan tanggal jatuh tempo mengikuti hari tanggal masuk penghuni.
- **FR-27 Penyesuaian bulan pendek.** Apabila tanggal masuk adalah tanggal 29, 30, atau 31 dan bulan periode memiliki hari lebih sedikit, sistem menggunakan hari terakhir bulan tersebut, lalu kembali ke tanggal semula pada bulan berikutnya.
- **FR-28 Tagihan berurutan.** Sistem hanya membuka satu tagihan yang belum lunas pada satu waktu. Tagihan periode berikutnya berstatus terkunci sampai tagihan sebelumnya dinyatakan lunas.
- **FR-29 Kartu pembayaran berikutnya.** Penyewa dapat melihat kartu pembayaran berikutnya yang memuat periode, rincian sewa dan WiFi, tanggal jatuh tempo, hitung mundur, dan status tagihan.
- **FR-30 Status tagihan turunan.** Sistem menampilkan status akan datang, mendekati jatuh tempo apabila sisa waktu tujuh hari atau kurang, jatuh tempo hari ini, terlambat N hari, menunggu verifikasi, lunas, atau terkunci.
- **FR-31 Pilihan WiFi per bulan.** Penyewa dapat mengaktifkan atau menonaktifkan WiFi pada tagihan yang sedang terbuka. Nominal tagihan langsung menyesuaikan biaya WiFi. Pilihan dikunci setelah bukti pembayaran diunggah.
- **FR-32 Tanpa denda dan pemblokiran.** Keterlambatan hanya ditandai secara informatif. Sistem tidak menerapkan denda, tidak mengosongkan kamar secara otomatis, dan tidak memblokir akun penyewa.
- **FR-33 Pemantauan tunggakan admin.** Admin dapat melihat ringkasan jumlah tagihan terlambat, total nominal tunggakan, tagihan yang jatuh tempo dalam tujuh hari, serta memfilter tagihan berdasarkan status, bulan, tahun, nama, nomor HP, atau kamar.
- **FR-34 Zona waktu tagihan.** Perhitungan jatuh tempo dan status tagihan menggunakan zona waktu Asia/Jakarta tanpa mengubah zona waktu global aplikasi.

**g. Pembayaran dan Kuitansi Digital**

- **FR-35 Unggah bukti pembayaran.** Penyewa hanya dapat mengunggah bukti pembayaran untuk tagihan miliknya yang berstatus belum lunas dan merupakan tagihan terbuka paling awal. Sistem menolak unggahan untuk tagihan terkunci, tagihan lunas, atau tagihan milik penyewa lain.
- **FR-36 Verifikasi pembayaran admin.** Admin dapat menandai tagihan sebagai lunas. Sistem menetapkan metode pembayaran tunai apabila tidak ada bukti dan transfer apabila terdapat bukti, lalu menerbitkan nomor kuitansi, token QR, tanggal terbit, dan identitas penerbit.
- **FR-37 Kuitansi digital.** Penyewa dan admin dapat membuka kuitansi dalam bentuk halaman HTML dan mengunduhnya dalam format PDF.
- **FR-38 Verifikasi kuitansi publik.** Siapa pun yang memiliki token QR dapat membuka kuitansi untuk memverifikasi keaslian pembayaran tanpa harus login.
- **FR-39 Riwayat pembayaran.** Penyewa dapat melihat riwayat pembayaran, termasuk pembayaran dari masa sewa sebelumnya, beserta tautan kuitansi dan PDF.
- **FR-40 Pemindaian QR admin.** Admin dapat memindai QR kuitansi melalui kamera atau memasukkan token atau nomor kuitansi secara manual untuk menampilkan data pembayaran.

**h. Pengelolaan Admin**

- **FR-41 Dashboard admin.** Admin dapat melihat jumlah kamar tersedia, jumlah penghuni aktif, total pendapatan, grafik pendapatan bulanan, daftar pemesanan menunggu, dan daftar survei pending.
- **FR-42 Pengelolaan kamar.** Admin dapat menambah, melihat, mengubah, dan menghapus data kamar, memfilter berdasarkan gedung, status, atau kata kunci, serta melihat denah visual kamar. Kamar berstatus ditempati atau dipesan tidak boleh dihapus.
- **FR-43 Pengelolaan penghuni.** Admin dapat menambah penghuni tanpa pemesanan, mengubah data penghuni termasuk kamar, tanggal masuk, tanggal keluar, status, dan pilihan WiFi, serta menghapus data penghuni tanpa menghapus riwayat pembayaran.
- **FR-44 Penyesuaian jatuh tempo.** Saat admin mengubah tanggal masuk penghuni, sistem menghitung ulang tanggal jatuh tempo seluruh tagihan yang belum lunas. Harga sewa tetap mengikuti nilai saat tagihan dibuat.
- **FR-45 Pengelolaan pemesanan.** Admin dapat melihat daftar pemesanan, mencari, memfilter status, membuka detail, menerima, atau menolak pemesanan.
- **FR-46 Laporan pembayaran.** Admin dapat melihat laporan pembayaran, memfilter berdasarkan status, bulan, tahun, atau kata kunci, mencetak laporan, dan mengekspor data ke Excel.
- **FR-47 Pengaturan akun admin.** Admin dapat mengubah username dan password dengan verifikasi password lama dan pengecekan keunikan username.

**i. Keamanan, Validasi, dan Konsistensi Data**

- **FR-48 Kontrol akses berbasis peran.** Halaman penyewa memerlukan autentikasi, sedangkan halaman admin memerlukan autentikasi dan peran admin. Pengguna yang tidak berhak diarahkan ke halaman yang sesuai.
- **FR-49 Proteksi formulir dan keluaran.** Sistem menggunakan token CSRF pada formulir, validasi masukan di sisi server, escaping keluaran Blade, serta security headers seperti X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy, dan X-XSS-Protection.
- **FR-50 Pengamanan kredensial.** Password disimpan dalam bentuk hash menggunakan algoritma bcrypt. State OAuth Google diverifikasi untuk mencegah pemalsuan sesi.
- **FR-51 Pembatasan berkas unggahan.** Sistem membatasi tipe dan ukuran berkas unggahan untuk foto profil, foto KTP, dan bukti pembayaran.
- **FR-52 Konsistensi data transaksi.** Sistem menggunakan transaksi basis data, penguncian baris, dan indeks unik untuk mencegah duplikasi tagihan serta benturan pemesanan.
- **FR-53 Penanganan kesalahan.** Sistem menampilkan pesan kesalahan yang ramah pengguna dan mencatat kesalahan teknis ke log aplikasi.

# 2. DESKRIPSI UMUM

## 2.1 Perspektif Produk

Kos Patra merupakan perangkat lunak berbasis web yang berdiri sendiri dan tidak bergantung pada sistem informasi kos yang lain. Sistem ini menggantikan proses pengelolaan kos yang sebelumnya dilakukan secara manual dan tersebar, seperti penyampaian informasi kamar melalui brosur atau pesan singkat, pencatatan pemesanan pada buku, penagihan bulanan secara lisan, serta penerbitan kuitansi pembayaran secara manual.

Produk ini memiliki tujuh kelompok fungsi utama, yaitu:

1. **Autentikasi dan pengelolaan akun**, yang menangani registrasi, login lokal, login Google, logout, pembatasan percobaan login, dan pengelolaan profil penyewa.
2. **Informasi dan pencarian kamar**, yang menampilkan profil kos, fasilitas, lokasi, daftar kamar, detail kamar, harga, dan status ketersediaan.
3. **Survei**, yang memungkinkan calon penyewa mengajukan jadwal kunjungan dan admin memantau statusnya.
4. **Pemesanan dan verifikasi**, yang menangani pengajuan sewa kamar, unggah bukti pembayaran, penerimaan atau penolakan oleh admin, serta pembentukan data penghuni.
5. **Tagihan dan pembayaran bulanan**, yang mengelola jadwal tagihan berurutan, jatuh tempo, keterlambatan, pilihan WiFi per bulan, dan unggah bukti pembayaran.
6. **Kuitansi digital**, yang menerbitkan bukti pembayaran HTML dan PDF dengan verifikasi QR.
7. **Panel admin**, yang mengelola kamar, penghuni, pemesanan, pembayaran, tagihan, tunggakan, survei, pemindaian QR, dan pengaturan akun.

Sistem ini berinteraksi dengan layanan eksternal Google OAuth 2.0 untuk autentikasi, layanan pembuatan QR untuk menampilkan kode verifikasi kuitansi, dan pustaka DomPDF untuk menghasilkan berkas PDF. Sistem tidak terhubung dengan payment gateway, layanan pesan WhatsApp, atau layanan email transaksional. Seluruh data operasional disimpan pada basis data MySQL yang berada di server aplikasi.

Aktor yang berinteraksi dengan sistem terdiri atas pengunjung, penyewa, dan admin. Pengunjung mengakses informasi publik dan mengajukan survei. Penyewa mengelola profil, memesan kamar, membayar tagihan, dan mengunduh kuitansi. Admin mengelola seluruh data operasional dan memverifikasi transaksi.

## 2.2 Software Interface

Dalam pembangunan dan pengoperasian aplikasi Kos Patra, dibutuhkan perangkat lunak pendukung sebagai berikut:

| Komponen | Spesifikasi |
|---|---|
| Sistem operasi klien | Windows, macOS, Linux, Android, atau iOS yang memiliki peramban modern. |
| Sistem operasi server | Windows 10 atau Windows 11 dengan XAMPP, atau distribusi Linux dengan Apache atau Nginx. |
| Peramban web | Google Chrome, Microsoft Edge, Mozilla Firefox, atau Safari versi terbaru. |
| Web server | Apache 2.4 melalui XAMPP atau Nginx pada lingkungan produksi. |
| Bahasa pemrograman | PHP 8.2 atau lebih baru. |
| Framework aplikasi | Laravel 12 dengan pola arsitektur MVC dan Eloquent ORM. |
| Mesin templating | Blade. |
| Framework CSS | Tailwind CSS 4 dengan Vite 7 sebagai build tool. |
| Bahasa skrip klien | JavaScript untuk hitung mundur, pemindaian QR, dan ekspor Excel. |
| Basis data | MySQL 8 atau MariaDB 10.4. |
| Antarmuka PDF | barryvdh/laravel-dompdf 3.1. |
| Autentikasi eksternal | Google OAuth 2.0. |
| Pemindaian QR | html5-qrcode 2.3.8 dan API pembuatan QR daring. |
| Ekspor laporan | SheetJS xlsx 0.18.5. |
| Pengujian otomatis | PHPUnit 11.5. |
| Manajemen dependensi | Composer 2 untuk PHP dan npm untuk JavaScript. |
| Penyimpanan berkas | Disk publik lokal Laravel untuk bukti bayar, foto KTP, dan foto profil. |
| Sesi dan cache | Driver file. |
| Kontrol versi | Git. |

Antarmuka perangkat lunak dirancang berbasis peramban dan responsif sehingga dapat digunakan pada komputer, tablet, maupun telepon pintar. Seluruh teks antarmuka menggunakan Bahasa Indonesia. Halaman penyewa memiliki navigasi profil, tagihan, status sewa, dan jadwal survei. Halaman admin memiliki sidebar yang mencakup dashboard, data kamar, data penghuni, pemesanan, pembayaran, tagihan, jadwal survei, scan QR, dan pengaturan.

## 2.3 Hardware Interface

Perangkat keras yang dibutuhkan untuk mendukung pembangunan dan pengoperasian aplikasi Kos Patra adalah sebagai berikut:

| Perangkat | Kebutuhan Minimum |
|---|---|
| Server aplikasi | Prosesor dual-core 2 GHz, RAM 2 GB, ruang penyimpanan 10 GB, koneksi jaringan stabil. |
| Komputer klien | Prosesor 1,5 GHz, RAM 2 GB, ruang penyimpanan 1 GB, resolusi layar minimal 1024 x 768 piksel. |
| Telepon pintar atau tablet | Peramban modern, koneksi internet, dan kamera untuk memindai QR kuitansi. |
| Jaringan | Koneksi internet untuk mengakses aplikasi, layanan Google OAuth, dan pembuatan QR. |
| Keyboard | Digunakan untuk memasukkan data teks, angka, dan simbol pada formulir. |
| Mouse atau layar sentuh | Digunakan untuk memilih menu, tombol, dan elemen antarmuka. |
| Monitor | Digunakan untuk menampilkan antarmuka aplikasi dan hasil keluaran sistem. |
| Kamera | Digunakan admin untuk memindai QR kuitansi melalui halaman scan QR. |
| Printer | Bersifat opsional untuk mencetak kuitansi atau laporan pembayaran. |

Seluruh perangkat keras yang digunakan merupakan perangkat standar dalam sistem komputer dan menggunakan antarmuka standar seperti USB, HDMI, dan jaringan TCP/IP.

## 2.4 Manfaat Produk

Manfaat yang diperoleh dari penggunaan aplikasi Kos Patra adalah sebagai berikut:

- **Bagi calon penyewa**, sistem menyediakan informasi kamar yang transparan, lengkap, dan selalu diperbarui sehingga calon penyewa dapat membandingkan harga, fasilitas, dan ketersediaan sebelum datang ke lokasi.
- **Bagi penyewa**, sistem mempermudah pemesanan kamar secara daring, menampilkan tanggal jatuh tempo dan hitung mundur pembayaran, serta menyediakan kuitansi digital yang dapat diunduh dan diverifikasi kapan saja.
- **Bagi admin**, sistem memusatkan pengelolaan data kamar, penghuni, pemesanan, pembayaran, tagihan, dan survei dalam satu panel sehingga mengurangi pencatatan ganda dan meminimalkan kesalahan administratif.
- **Bagi pemilik kos**, sistem menyediakan laporan pembayaran, ringkasan tunggakan, dan grafik pendapatan yang membantu pengambilan keputusan operasional.
- **Bagi proses audit**, kuitansi digital dengan nomor unik dan token QR memudahkan verifikasi keaslian pembayaran tanpa harus membuka arsip kertas.

## 2.5 Karakteristik User

Pengguna perangkat lunak Kos Patra terdiri atas tiga aktor utama dengan karakteristik dan hak akses sebagai berikut:

| Aktor | Karakteristik | Hak Akses |
|---|---|---|
| Pengunjung | Masyarakat umum yang ingin melihat informasi kos dan menjadwalkan survei. Tidak memerlukan pelatihan khusus dan hanya membutuhkan peramban serta koneksi internet. | Melihat beranda, daftar kamar, detail kamar, bantuan, tentang sistem, dan mengajukan survei. |
| Penyewa | Calon penghuni atau penghuni aktif yang telah memiliki akun. Memahami penggunaan formulir daring dasar dan memiliki dokumen identitas berupa KTP. | Mengelola profil, mengajukan survei, memesan kamar, mengunggah bukti pembayaran, melihat tagihan dan status sewa, memilih WiFi per bulan, serta membuka dan mengunduh kuitansi. |
| Admin | Pengelola kos yang bertanggung jawab atas data operasional dan verifikasi transaksi. Memahami alur pengelolaan kos dan mampu mengoperasikan panel administrasi. | Mengelola kamar, penghuni, pemesanan, pembayaran, tagihan dan tunggakan, survei, scan QR, laporan, serta pengaturan akun admin. |

Sistem tidak memerlukan pelatihan khusus bagi penyewa karena alur penggunaan dibuat sederhana dan menggunakan istilah yang umum. Admin memerlukan pemahaman singkat mengenai alur verifikasi pemesanan, verifikasi pembayaran, dan pengelolaan tagihan agar data tetap konsisten.

## 2.6 Batasan-Batasan

Batasan proyek aplikasi Kos Patra antara lain:

1. Sistem dibangun sebagai aplikasi berbasis web menggunakan Laravel 12, PHP 8.2, MySQL, Blade, dan Tailwind CSS, sehingga tidak menyediakan aplikasi mobile native.
2. Sistem hanya mengelola satu properti kos, yaitu Kos Patra, dan belum mendukung pengelolaan banyak lokasi kos dalam satu instalasi.
3. Sistem tidak terintegrasi dengan payment gateway. Pembayaran dilakukan melalui transfer bank atau e-wallet, lalu penyewa mengunggah bukti pembayaran untuk diverifikasi admin.
4. Sistem tidak menerapkan denda keterlambatan, tidak mengosongkan kamar secara otomatis, dan tidak memblokir akun penyewa yang terlambat membayar.
5. Pembuatan tagihan berikutnya dilakukan secara lazy, yaitu saat halaman tagihan penyewa atau halaman tagihan admin dibuka, saat admin menandai pembayaran lunas, atau saat pemesanan diterima. Sistem tidak menggunakan cron atau scheduler harian.
6. Tagihan berikutnya hanya dibuat apabila tanggal keluar penghuni telah diisi. Apabila tanggal keluar kosong, sistem tidak membuat tagihan baru sampai data dilengkapi admin.
7. Login Google hanya tersedia apabila kredensial GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET dikonfigurasi. Apabila tidak tersedia, tombol login Google disembunyikan.
8. Sistem tidak mengirim pengingat melalui WhatsApp, SMS, atau email. Pengingat keterlambatan hanya ditampilkan di dalam aplikasi.
9. Berkas bukti pembayaran, foto KTP, dan foto profil disimpan pada disk publik lokal server, bukan pada penyimpanan cloud.
10. Laporan pembayaran dapat dicetak melalui peramban dan diekspor ke Excel melalui pustaka sisi klien. Dokumen kuitansi dihasilkan dalam format PDF melalui DomPDF.
11. Sistem menggunakan session driver file dan cache file sehingga ditujukan untuk skala operasional satu kos dengan satu server.
12. Seluruh antarmuka sistem menggunakan Bahasa Indonesia dan mengikuti gaya visual yang telah ditetapkan pada halaman publik, penyewa, dan admin.

## 2.7 Asumsi dan Ketergantungan

Asumsi dan ketergantungan yang digunakan dalam aplikasi Kos Patra adalah:

1. Server aplikasi, web server, dan basis data MySQL dalam keadaan berjalan dan dapat diakses oleh pengguna.
2. Pengguna memiliki perangkat dengan peramban modern dan koneksi internet yang stabil.
3. Admin mengisi data master gedung, kamar, fasilitas, dan harga sewa secara benar sebelum sistem digunakan.
4. Penyewa memiliki identitas yang valid dan mengunggah foto KTP yang jelas untuk keperluan verifikasi.
5. Admin melengkapi tanggal masuk dan tanggal keluar penghuni agar sistem dapat menghitung jadwal tagihan secara akurat.
6. Kredensial Google OAuth 2.0 dan URI pengalihan callback dikonfigurasi dengan benar apabila fitur login Google akan digunakan.
7. Waktu server dan zona waktu aplikasi tersedia dengan benar. Perhitungan tagihan menggunakan zona waktu Asia/Jakarta, sedangkan zona waktu global aplikasi tetap menggunakan UTC.
8. Direktori penyimpanan publik Laravel dapat ditulis oleh proses web server sehingga unggahan berkas berhasil disimpan.
9. Peramban pengguna mendukung JavaScript karena fitur hitung mundur, pemindaian QR, dan ekspor Excel bergantung pada skrip sisi klien.
10. Satu pengguna hanya memiliki satu masa sewa aktif pada satu waktu. Pemesanan baru diproses setelah pemesanan sebelumnya selesai atau dibatalkan.
11. Pemilik atau admin melakukan pencadangan basis data dan berkas unggahan secara berkala karena sistem belum menyediakan mekanisme backup otomatis.
12. Beban pengguna berada pada skala operasional satu kos sehingga konfigurasi session dan cache berbasis file dinilai memadai.
