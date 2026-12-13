---
title: Rancang Bangun Sistem Informasi Pengelolaan Kosan Patra Berbasis Web
subtitle: SOFTWARE DESIGN DOCUMENTATION
version: 1.0
date: 9 Desember 2026
program: PROGRAM STUDI TEKNIK INFORMATIKA
faculty: FAKULTAS ILMU KOMPUTER
university: UNIVERSITAS KUNINGAN
year: 2026
footer: Teknik Informatika - Semester Genap 2025-2026
---

# 1. PENDAHULUAN

Dokumentasi Rancangan Perangkat Lunak (Software Design Documentation) untuk rancang bangun Sistem Informasi Pengelolaan Kosan Patra berbasis web ini disusun sebagai gambaran rancangan aplikasi yang akan dibangun. Dokumentasi ini mendefinisikan kebutuhan fungsional yang harus dipenuhi, menyajikan model data dalam bentuk diagram Unified Modeling Language (UML), menggambarkan rancangan arsitektur sistem, serta memaparkan rancangan antarmuka halaman. Dokumen ini merupakan kelanjutan dari dokumen Software Requirements Specification (SRS) yang telah disusun sebelumnya dan menjadi acuan teknis bagi pengembang pada tahap implementasi.

## 1.1 Tujuan

Dokumen SDD ini bertujuan untuk memberikan gambaran secara detail mengenai rancangan Sistem Informasi Pengelolaan Kosan Patra, sehingga proses pengembangan aplikasi berjalan dengan baik dan sesuai dengan tujuan aplikasi, yaitu mempermudah promosi kamar, penjadwalan survei, pemesanan kamar, pengelolaan penghuni, penagihan bulanan, pembayaran, dan penerbitan kuitansi digital dalam satu sistem terintegrasi.

Dokumen ini juga bertujuan menerjemahkan kebutuhan fungsional pada SRS menjadi keputusan perancangan yang terukur, meliputi aktor dan use case, alur kerja sistem, interaksi antarobjek, struktur kelas dan basis data, arsitektur perangkat lunak, serta rancangan antarmuka halaman. Dengan demikian, dokumen ini menjadi pedoman bagi pengembang, acuan penilaian kesesuaian hasil implementasi, dan dasar komunikasi antara pemilik kos, pengelola, dan tim pengembang.

## 1.2 Ruang Lingkup

Batas dari rancangan aplikasi diperlukan agar pengembangan aplikasi yang dilakukan tidak melebar. Berikut adalah batas dari dokumen rancangan perangkat lunak:

1. Dokumen ini memaparkan kebutuhan fungsional aplikasi Kos Patra yang menjadi dasar seluruh perancangan.
2. Dokumen ini memaparkan model data aplikasi yang direpresentasikan dalam use case diagram, skenario use case, activity diagram, sequence diagram, class diagram, dan object diagram.
3. Dokumen ini memaparkan rancangan arsitektur sistem, termasuk pembagian lapisan aplikasi, komponen utama, dan ketergantungan terhadap layanan luar.
4. Dokumen ini memaparkan rancangan antarmuka halaman utama, yaitu halaman beranda, halaman detail dan pemesanan kamar, halaman tagihan penyewa, dashboard admin, serta halaman tagihan dan tunggakan admin.

Di luar ruang lingkup dokumen ini adalah kode program lengkap, skrip migrasi basis data secara rinci, konfigurasi server produksi, prosedur pengujian perangkat lunak, dan manual pengguna. Pembahasan ketiga hal tersebut menggunakan dokumen terpisah.

## 1.3 Gambaran Umum Dokumen

Software Design Documentation (SDD) ini terdiri dari tiga bagian, yaitu pendahuluan, deskripsi umum, dan software design. Bagian pendahuluan menjelaskan mengenai tujuan, ruang lingkup, dan gambaran umum dari SDD. Bagian deskripsi umum menjelaskan mengenai gambaran umum aplikasi, manfaat produk, karakteristik pengguna, serta batasan-batasan yang melingkupi perancangan.

Bagian software design menjelaskan kebutuhan fungsional, kebutuhan antarmuka, lingkungan operasi, batas perancangan, model data, arsitektur sistem, dan rancangan antarmuka halaman. Bagian model data memuat use case diagram beserta skenario use case, activity diagram, sequence diagram, class diagram, dan object diagram. Seluruh diagram pada dokumen ini dibuat berdasarkan alur kerja aplikasi Kos Patra yang sebenarnya, bukan contoh umum, sehingga setiap aktor, kelas, dan pesan pada diagram dapat ditelusuri langsung ke kebutuhan fungsional pada SRS.

# 2. DESKRIPSI UMUM

## 2.1 Perspektif Produk

Kos Patra merupakan kos mahasiswa dan pekerja yang berlokasi di Cijoho, Kuningan. Sebelum sistem ini dibangun, proses operasional kos dilakukan secara manual dan tersebar: promosi kamar disampaikan melalui brosur dan pesan singkat, pemesanan dicatat pada buku, penagihan bulanan disampaikan secara lisan, serta kuitansi pembayaran ditulis tangan. Cara tersebut menyulitkan pemilik kos dalam memantau ketersediaan kamar, tunggakan, dan riwayat pembayaran, serta menyulitkan calon penyewa dalam memperoleh informasi dan melakukan pemesanan.

Aplikasi Kos Patra berbentuk Web dan berdiri sendiri, tidak bergantung pada sistem informasi kos lain. Sistem ini menggantikan proses manual tersebut dengan satu aplikasi terpusat yang memiliki tujuh kelompok fungsi utama, yaitu:

1. **Autentikasi dan pengelolaan akun**, yang menangani registrasi, login lokal, login Google, logout, pembatasan percobaan login, dan pengelolaan profil penyewa.
2. **Informasi dan pencarian kamar**, yang menampilkan profil kos, fasilitas, lokasi, daftar kamar, detail kamar, harga, dan status ketersediaan.
3. **Survei**, yang memungkinkan calon penyewa mengajukan jadwal kunjungan dan admin memantau statusnya.
4. **Pemesanan dan verifikasi**, yang menangani pengajuan sewa kamar, unggah bukti pembayaran, penerimaan atau penolakan oleh admin, serta pembentukan data penghuni.
5. **Tagihan dan pembayaran bulanan**, yang mengelola jadwal tagihan berurutan, jatuh tempo, keterlambatan, pilihan WiFi per bulan, dan unggah bukti pembayaran.
6. **Kuitansi digital**, yang menerbitkan bukti pembayaran HTML dan PDF dengan verifikasi QR.
7. **Panel admin**, yang mengelola kamar, penghuni, pemesanan, pembayaran, tagihan, tunggakan, survei, pemindaian QR, dan pengaturan akun.

Aktor yang berinteraksi dengan sistem terdiri atas pengunjung, penyewa, dan admin. Pengunjung mengakses informasi publik dan mengajukan survei. Penyewa mengelola profil, memesan kamar, membayar tagihan, dan mengunduh kuitansi. Admin mengelola seluruh data operasional dan memverifikasi transaksi.

Sistem berinteraksi dengan Google OAuth 2.0 untuk autentikasi, pustaka DomPDF untuk menghasilkan berkas PDF kuitansi, layanan pembuatan QR untuk menampilkan kode verifikasi, dan basis data MySQL sebagai penyimpanan data operasional. Sistem tidak terhubung dengan payment gateway, layanan pesan WhatsApp, layanan email transaksional, maupun aplikasi mobile native.

## 2.2 Manfaat Produk

Manfaat produk yang dapat diperoleh dengan menggunakan aplikasi Kos Patra adalah sebagai berikut:

1. **Bagi pemilik dan pengelola kos**, aplikasi menyediakan data kamar, penghuni, pemesanan, tagihan, dan pembayaran dalam satu tempat sehingga pemantauan operasional dan tunggakan dapat dilakukan kapan saja tanpa pencatatan manual.
2. **Bagi penyewa**, aplikasi memberikan kejelasan mengenai status pemesanan, rincian tagihan bulanan, tanggal jatuh tempo, pilihan WiFi, serta kuitansi digital yang dapat diunduh dan diverifikasi keasliannya.
3. **Bagi calon penyewa**, aplikasi menyediakan informasi kamar, harga, fasilitas, aturan jenis kelamin, dan jadwal survei yang dapat diakses tanpa harus datang langsung ke lokasi.
4. **Bagi proses administrasi**, aplikasi mengurangi kesalahan pencatatan tagihan berulang, mempercepat penerbitan kuitansi, dan menyediakan riwayat pembayaran yang dapat diekspor untuk laporan.
5. **Bagi keamanan dan keterlacakan data**, aplikasi menyimpan data identitas penyewa, bukti pembayaran, dan riwayat transaksi secara terpusat dengan kontrol akses berbasis peran.

## 2.3 Karakteristik User

Pengguna aplikasi Kos Patra terdiri atas tiga kelompok dengan karakteristik sebagai berikut:

| Pengguna | Karakteristik | Kebutuhan Utama |
|---|---|---|
| Pengunjung | Masyarakat umum, mahasiswa, atau pekerja yang mencari informasi kos dan belum memiliki akun. Memiliki kemampuan dasar menggunakan peramban web. | Melihat informasi kos, daftar dan detail kamar, mengajukan jadwal survei, serta melakukan registrasi akun. |
| Penyewa | Pengguna terdaftar dengan peran penyewa yang telah melengkapi identitas, memiliki kemampuan mengunggah berkas, dan menggunakan peramban modern. | Mengelola profil, memesan kamar, memantau tagihan dan jatuh tempo, mengatur WiFi, mengunggah bukti bayar, serta mengunduh kuitansi. |
| Admin | Pemilik atau pengelola kos yang memahami data operasional kos dan bertanggung jawab atas verifikasi transaksi. | Mengelola kamar, penghuni, pemesanan, pembayaran, tagihan, survei, memindai QR kuitansi, dan mengatur akun admin. |

Seluruh antarmuka aplikasi menggunakan Bahasa Indonesia dan dirancang responsif agar dapat digunakan pada komputer, tablet, maupun telepon pintar. Penyewa dan pengunjung tidak memerlukan pelatihan khusus, sedangkan admin memerlukan pemahaman singkat mengenai alur verifikasi pemesanan dan pembayaran.

## 2.4 Batasan-Batasan

Batasan proyek aplikasi Kos Patra antara lain:

1. Sistem dibangun menggunakan PHP 8.2, framework Laravel 12 dengan pola MVC, mesin templating Blade, Tailwind CSS 4, Vite 7, dan basis data MySQL 8 atau MariaDB 10.4 pada web server Apache atau Nginx.
2. Sistem berbasis web dan hanya dapat diakses melalui peramban modern; sistem tidak menyediakan aplikasi mobile native.
3. Sistem dirancang untuk satu properti kos, yaitu Kos Patra di Cijoho, Kuningan, dan tidak mendukung pengelolaan banyak properti dalam satu instalasi.
4. Sistem tidak terintegrasi dengan payment gateway. Konfirmasi pembayaran dilakukan melalui unggah bukti pembayaran oleh penyewa dan verifikasi oleh admin.
5. Sistem tidak mengirim pengingat otomatis melalui WhatsApp atau email dan tidak memiliki penjadwal tugas (cron) untuk pembuatan tagihan.
6. Sistem tidak menerapkan denda keterlambatan, tidak mengosongkan kamar secara otomatis, dan tidak memblokir akun penyewa yang terlambat membayar.
7. Sistem hanya membuka satu tagihan belum lunas pada satu waktu. Tagihan periode berikutnya berstatus terkunci sampai tagihan sebelumnya dinyatakan lunas.
8. Pemesanan kamar hanya dapat dilakukan oleh penyewa yang profil dan identitasnya sudah lengkap, tidak memiliki pemesanan aktif, serta memenuhi aturan jenis kelamin gedung.
9. Seluruh nominal menggunakan Rupiah tanpa perhitungan prorata, dan tanggal jatuh tempo mengikuti hari tanggal masuk penghuni dengan penyesuaian pada bulan pendek.
10. Berkas foto KTP, foto profil, dan bukti pembayaran disimpan pada disk publik lokal aplikasi, bukan pada layanan penyimpanan awan.
11. Antarmuka menggunakan Bahasa Indonesia, sedangkan perhitungan jatuh tempo dan status tagihan menggunakan zona waktu Asia/Jakarta.

# 3. SOFTWARE DESIGN

## 3.1 Kebutuhan Fungsional

Kebutuhan yang ada dalam sistem diperoleh dari hasil analisis kebutuhan operasional Kos Patra dan telah didokumentasikan secara lengkap pada dokumen Software Requirements Specification (SRS). Analisis tersebut menilai apakah perancangan dan pembangunan aplikasi pengelolaan kos berbasis web layak dilakukan, kemudian menurunkan kebutuhan tersebut menjadi 53 kebutuhan fungsional yang saling berhubungan dan mendukung satu sama lain.

Kebutuhan fungsional beserta aktor utama yang terlibat dirangkum pada Tabel 3.1. Kode FR mengikuti penomoran pada dokumen SRS agar keterlacakan antara kebutuhan dan rancangan tetap terjaga.

**Tabel 3.1 Daftar Kebutuhan Fungsional Sistem**

| Kode | Kebutuhan Fungsional | Aktor |
|---|---|---|
| FR-01 | Registrasi akun penyewa dengan username, email, password minimal 8 karakter, dan konfirmasi password; username dan email harus unik. | Pengunjung |
| FR-02 | Login lokal menggunakan username dan password; admin diarahkan ke dashboard admin dan penyewa ke dashboard penyewa. | Penyewa, Admin |
| FR-03 | Login menggunakan akun Google melalui OAuth 2.0 apabila kredensial Google dikonfigurasi. | Pengunjung |
| FR-04 | Logout yang menghapus sesi, meregenerasi token CSRF, dan mengarahkan pengguna ke halaman login. | Penyewa, Admin |
| FR-05 | Pembatasan percobaan login: akun terkunci 10 detik setelah 5 kegagalan, durasi berlipat ganda hingga maksimum 1 jam. | Sistem |
| FR-06 | Pengelolaan profil penyewa: nama lengkap, NIK 16 digit, nomor HP, jenis kelamin, status pengguna, universitas atau perusahaan, alamat asal, tanggal lahir, foto profil, dan foto KTP. | Penyewa |
| FR-07 | Penandaan profil belum lengkap dan pemblokiran pemesanan sampai seluruh data identitas wajib terisi. | Sistem |
| FR-08 | Perubahan username dan password dengan verifikasi password lama serta validasi keunikan username. | Penyewa, Admin |
| FR-09 | Beranda publik yang menampilkan fasilitas umum, lokasi strategis, dan pratinjau kamar yang tersedia. | Pengunjung |
| FR-10 | Daftar dan filter kamar berdasarkan gedung, status ketersediaan, harga, dan aturan jenis kelamin. | Pengunjung |
| FR-11 | Detail kamar yang memuat kode, gedung, lantai, harga sewa, status, fasilitas, galeri foto, aturan jenis kelamin, dan biaya WiFi. | Pengunjung |
| FR-12 | Halaman bantuan dan tentang sistem yang memuat panduan, alamat, kontak, versi, dan daftar fitur utama. | Pengunjung |
| FR-13 | Akses publik terhadap informasi kamar, halaman bantuan, halaman tentang, dan formulir survei tanpa login. | Pengunjung |
| FR-14 | Pengajuan jadwal survei dengan nama, nomor WhatsApp, tanggal minimal hari ini, jam, dan catatan opsional. | Pengunjung, Penyewa |
| FR-15 | Normalisasi nomor WhatsApp yang diawali angka 0 atau tanpa kode negara menjadi format 62. | Sistem |
| FR-16 | Riwayat dan status survei penyewa, yaitu pending, selesai, atau batal. | Penyewa |
| FR-17 | Pengelolaan survei oleh admin: daftar, pencarian nama atau nomor WhatsApp, filter status, dan penandaan selesai. | Admin |
| FR-18 | Validasi ketersediaan kamar dan kesesuaian aturan jenis kelamin gedung pada saat pemesanan. | Sistem |
| FR-19 | Penolakan pemesanan baru apabila penyewa masih memiliki pemesanan berstatus menunggu, dikonfirmasi, atau aktif. | Sistem |
| FR-20 | Formulir pemesanan: tanggal mulai, lama sewa 1 sampai 36 bulan, opsi WiFi, catatan, metode bayar transfer atau e-wallet, dan bukti bayar JPG, JPEG, PNG, atau PDF maksimal 5 MB. | Penyewa |
| FR-21 | Penyimpanan pemesanan berstatus menunggu dan perubahan status kamar menjadi dipesan di dalam transaksi dengan penguncian baris. | Sistem |
| FR-22 | Riwayat dan status seluruh pemesanan yang pernah dibuat penyewa. | Penyewa |
| FR-23 | Detail pemesanan bagi admin yang mencakup identitas penyewa, foto KTP, informasi pembayaran, dan bukti pembayaran. | Admin |
| FR-24 | Penerimaan pemesanan yang membuat data penghuni, tagihan pertama lunas, nomor kuitansi, token QR, dan tagihan periode berikutnya bila diperlukan. | Admin |
| FR-25 | Penolakan pemesanan yang menyimpan catatan admin, membatalkan pemesanan, dan mengembalikan kamar menjadi tersedia. | Admin |
| FR-26 | Pembuatan satu tagihan untuk setiap periode bulanan selama masa sewa dengan tanggal jatuh tempo mengikuti tanggal masuk. | Sistem |
| FR-27 | Penyesuaian jatuh tempo pada bulan pendek: tanggal 29, 30, atau 31 menggunakan hari terakhir bulan tersebut, lalu kembali ke tanggal semula. | Sistem |
| FR-28 | Pembukaan satu tagihan belum lunas pada satu waktu; tagihan periode berikutnya terkunci sampai tagihan sebelumnya lunas. | Sistem |
| FR-29 | Kartu pembayaran berikutnya yang memuat periode, rincian sewa dan WiFi, tanggal jatuh tempo, hitung mundur, dan status tagihan. | Penyewa |
| FR-30 | Status tagihan turunan: akan datang, mendekati jatuh tempo, jatuh tempo hari ini, terlambat, menunggu verifikasi, lunas, dan terkunci. | Sistem |
| FR-31 | Pengaturan WiFi per bulan pada tagihan yang sedang terbuka; nominal menyesuaikan dan pilihan dikunci setelah bukti pembayaran diunggah. | Penyewa |
| FR-32 | Penandaan keterlambatan bersifat informatif tanpa denda, pengosongan otomatis, atau pemblokiran akun. | Sistem |
| FR-33 | Pemantauan tunggakan admin: ringkasan tagihan terlambat, total tunggakan, jatuh tempo tujuh hari, dan filter tagihan. | Admin |
| FR-34 | Perhitungan jatuh tempo dan status tagihan menggunakan zona waktu Asia/Jakarta. | Sistem |
| FR-35 | Unggah bukti pembayaran hanya untuk tagihan milik penyewa yang belum lunas dan merupakan tagihan terbuka paling awal. | Penyewa |
| FR-36 | Verifikasi pembayaran oleh admin: status lunas, metode tunai atau transfer, nomor kuitansi, token QR, tanggal terbit, dan identitas penerbit. | Admin |
| FR-37 | Kuitansi digital dalam bentuk halaman HTML dan berkas PDF. | Penyewa, Admin |
| FR-38 | Verifikasi kuitansi publik melalui token QR tanpa harus login. | Publik |
| FR-39 | Riwayat pembayaran penyewa beserta tautan kuitansi dan berkas PDF. | Penyewa |
| FR-40 | Pemindaian QR kuitansi oleh admin melalui kamera atau memasukkan token atau nomor kuitansi secara manual. | Admin |
| FR-41 | Dashboard admin: jumlah kamar tersedia, penghuni aktif, pendapatan, grafik pendapatan bulanan, pemesanan menunggu, dan survei pending. | Admin |
| FR-42 | Pengelolaan kamar: tambah, lihat, ubah, hapus, filter, dan denah visual; kamar berstatus ditempati atau dipesan tidak dapat dihapus. | Admin |
| FR-43 | Pengelolaan penghuni: tambah tanpa pemesanan, ubah data, dan hapus data tanpa menghapus riwayat pembayaran. | Admin |
| FR-44 | Perhitungan ulang jatuh tempo seluruh tagihan belum lunas saat tanggal masuk penghuni diubah, dengan harga sewa tetap mengikuti nilai saat tagihan dibuat. | Admin |
| FR-45 | Pengelolaan pemesanan: daftar, pencarian, filter status, detail, penerimaan, dan penolakan pemesanan. | Admin |
| FR-46 | Laporan pembayaran dengan filter status, bulan, tahun, atau kata kunci, cetak laporan, dan ekspor ke Excel. | Admin |
| FR-47 | Pengaturan akun admin: perubahan username dan password dengan verifikasi password lama. | Admin |
| FR-48 | Kontrol akses berbasis peran untuk halaman penyewa dan halaman admin. | Sistem |
| FR-49 | Proteksi formulir dan keluaran: token CSRF, validasi di sisi server, escaping Blade, dan security headers. | Sistem |
| FR-50 | Penyimpanan password dalam bentuk hash bcrypt dan verifikasi state OAuth Google. | Sistem |
| FR-51 | Pembatasan tipe dan ukuran berkas unggahan untuk foto profil, foto KTP, dan bukti pembayaran. | Sistem |
| FR-52 | Konsistensi data melalui transaksi basis data, penguncian baris, dan indeks unik untuk mencegah duplikasi tagihan. | Sistem |
| FR-53 | Penanganan kesalahan dengan pesan yang ramah pengguna dan pencatatan kesalahan teknis ke log aplikasi. | Sistem |

## 3.2 Kebutuhan Interface

Dalam perancangan aplikasi ini diperlukan perangkat lain yang ditujukan untuk mendukung pengembangan aplikasi agar menghasilkan aplikasi yang sesuai dengan tujuan. Perangkat tersebut antara lain perangkat keras interface dan perangkat lunak interface.

**a. Perangkat keras interface**

| Perangkat | Kebutuhan Minimum |
|---|---|
| Server aplikasi | Prosesor dual-core 2 GHz, RAM 2 GB, ruang penyimpanan 10 GB, dan koneksi jaringan yang stabil. |
| Komputer klien | Prosesor 1,5 GHz, RAM 2 GB, ruang penyimpanan 1 GB, dan resolusi layar minimal 1024 x 768 piksel. |
| Telepon pintar atau tablet | Peramban modern, koneksi internet, dan kamera untuk memindai QR kuitansi. |
| Jaringan | Koneksi internet untuk mengakses aplikasi, layanan Google OAuth, dan pembuatan QR. |
| Keyboard dan mouse | Digunakan untuk memasukkan data serta memilih menu dan tombol pada formulir. |
| Monitor | Digunakan untuk menampilkan antarmuka aplikasi dan hasil keluaran sistem. |
| Kamera | Digunakan admin untuk memindai QR kuitansi melalui halaman scan QR. |
| Printer | Bersifat opsional untuk mencetak kuitansi atau laporan pembayaran. |

**b. Perangkat lunak interface**

| Komponen | Spesifikasi |
|---|---|
| Sistem operasi klien | Windows, macOS, Linux, Android, atau iOS dengan peramban modern. |
| Sistem operasi server | Windows 10 atau Windows 11 dengan XAMPP, atau distribusi Linux dengan Apache atau Nginx. |
| Peramban web | Google Chrome, Microsoft Edge, Mozilla Firefox, atau Safari versi terbaru. |
| Web server | Apache 2.4 melalui XAMPP atau Nginx pada lingkungan produksi. |
| Bahasa pemrograman | PHP 8.2 atau lebih baru. |
| Framework aplikasi | Laravel 12 dengan pola MVC dan Eloquent ORM. |
| Mesin templating | Blade. |
| Framework CSS | Tailwind CSS 4 dengan Vite 7 sebagai build tool. |
| Bahasa skrip klien | JavaScript untuk hitung mundur jatuh tempo, pemindaian QR, dan ekspor Excel. |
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

Antarmuka perangkat lunak dirancang berbasis peramban dan responsif sehingga dapat digunakan pada komputer, tablet, maupun telepon pintar. Halaman penyewa memiliki navigasi profil, tagihan, status sewa, dan jadwal survei. Halaman admin memiliki sidebar yang mencakup dashboard, data kamar, data penghuni, pemesanan, pembayaran, tagihan, jadwal survei, scan QR, dan pengaturan.

## 3.3 Lingkungan Operasi

Aplikasi Kos Patra merupakan aplikasi web sehingga dapat digunakan pada berbagai sistem operasi selama perangkat klien memiliki peramban modern dan koneksi internet. Lingkungan operasi aplikasi dibagi menjadi lingkungan pengembangan dan lingkungan produksi.

| Lingkungan | Konfigurasi |
|---|---|
| Pengembangan lokal | Windows dengan XAMPP yang menyediakan Apache 2.4, PHP 8.2, dan MySQL atau MariaDB; aplikasi dijalankan dengan php artisan serve dan Vite development server. |
| Produksi | Linux dengan Apache atau Nginx, PHP 8.2 atau lebih baru, MySQL 8, document root diarahkan ke direktori public, serta tautan penyimpanan storage untuk disk publik. |
| Klien | Peramban modern pada komputer, tablet, atau telepon pintar dengan resolusi minimal 1024 x 768 piksel untuk tampilan admin. |
| Jaringan | Koneksi internet diperlukan untuk mengakses aplikasi, layanan Google OAuth, dan pembuatan QR kuitansi. |
| Zona waktu | Perhitungan jatuh tempo dan status tagihan menggunakan Asia/Jakarta tanpa mengubah zona waktu global aplikasi. |
| Penyimpanan berkas | Foto profil, foto KTP, dan bukti pembayaran disimpan pada disk publik lokal Laravel. |
| Sesi dan cache | Driver file pada direktori penyimpanan aplikasi. |
| Penjadwal tugas | Tidak wajib karena tagihan dibuat secara lazy saat halaman tagihan, verifikasi pemesanan, atau verifikasi pembayaran diakses. |

Konfigurasi koneksi basis data, kredensial Google OAuth, dan kunci aplikasi disimpan pada berkas environment. Pada lingkungan produksi, aplikasi sebaiknya diakses melalui HTTPS dan direktori penyimpanan telah ditautkan menggunakan perintah storage link agar berkas unggahan dapat diakses peramban.

## 3.4 Batas Perancangan

Perancangan aplikasi Kos Patra dibatasi oleh kebutuhan fungsional pada SRS, teknologi yang dipilih, dan aturan operasional kos. Batas perancangan tersebut adalah sebagai berikut:

1. Perancangan mencakup aplikasi web dengan tiga aktor, yaitu pengunjung, penyewa, dan admin, serta seluruh halaman dan alur yang disebutkan pada Bab 3.1.
2. Aplikasi menggunakan pola arsitektur MVC Laravel. Aturan bisnis penagihan dipusatkan pada satu kelas layanan, yaitu TagihanService, agar perhitungan jatuh tempo dan siklus tagihan konsisten di seluruh halaman.
3. Model data dirancang relasional pada MySQL dengan kunci utama auto increment dan kunci asing yang menjaga integritas data. Tidak ada basis data NoSQL, antrean pesan, atau layanan mikro terpisah.
4. Seluruh nominal menggunakan Rupiah dengan tipe decimal dan tidak mendukung multi mata uang. Tidak ada perhitungan prorata; tagihan bulan pertama menggunakan harga sewa penuh.
5. Siklus tagihan hanya membuka satu tagihan belum lunas pada satu waktu, dan tagihan periode berikutnya dibuat secara lazy setelah tagihan sebelumnya lunas atau saat data penghuni diproses.
6. Perancangan tidak mencakup denda, pengosongan kamar otomatis, pemblokiran akun, pengingat otomatis, payment gateway, pembukuan akuntansi lengkap, aplikasi mobile, dan pengelolaan banyak properti.
7. Autentikasi menggunakan kredensial lokal dan Google OAuth 2.0. Otorisasi hanya membedakan peran admin dan penyewa tanpa matriks izin yang lebih rinci.
8. Berkas unggahan dibatasi pada format JPG, JPEG, PNG, atau PDF dengan ukuran maksimal 5 MB dan disimpan pada disk publik lokal, bukan layanan penyimpanan awan.
9. Rancangan antarmuka pada Bab 3.7 difokuskan pada lima halaman utama. Halaman lain seperti bantuan, tentang, profil, dan pengaturan mengikuti pola visual, navigasi, dan komponen yang sama.

## 3.5 Model Data

Model data digunakan untuk menjelaskan bagaimana aplikasi bekerja. Analisis ini dilakukan agar kebutuhan aplikasi Kos Patra dapat diketahui lebih baik sehingga proses perancangan dan pembangunan sistem dapat berjalan dengan baik. Analisis pada bagian ini digambarkan dalam Unified Modeling Language (UML) yang menghasilkan use case diagram, activity diagram, sequence diagram, class diagram, dan object diagram. Setiap diagram dilengkapi penjelasan dan keterkaitan dengan kebutuhan fungsional pada Bab 3.1.

### 3.5.1 Use Case Diagram

Diagram ini menerangkan siapa saja aktor yang menggunakan sistem dan apa saja yang dapat dilakukannya di dalam sistem. Aktor berperan penting karena berhubungan dengan proses dan tindakan yang ada pada sistem. Pada aplikasi Kos Patra terdapat tiga aktor, yaitu pengunjung, penyewa, dan admin. Pengunjung berhubungan dengan informasi publik dan pengajuan survei, penyewa berhubungan dengan profil, pemesanan, tagihan, pembayaran, dan kuitansi, sedangkan admin berhubungan dengan verifikasi serta pengelolaan seluruh data operasional.

![Use Case Diagram Sistem Informasi Pengelolaan Kos Patra](diagrams/usecase_diagram.png)

Aktor dan perannya di dalam sistem dijelaskan pada Tabel 3.2, sedangkan daftar use case dijelaskan pada Tabel 3.3.

**Tabel 3.2 Definisi Aktor**

| Aktor | Deskripsi |
|---|---|
| Pengunjung | Pengguna yang belum login dan mengakses halaman publik untuk melihat informasi kos, daftar dan detail kamar, mengajukan survei, serta melakukan registrasi atau login. |
| Penyewa | Pengguna terdaftar dengan peran penyewa yang mengelola profil dan identitas, memesan kamar, memantau status sewa dan tagihan, mengatur WiFi, membayar tagihan, serta mengunduh kuitansi. |
| Admin | Pengguna terdaftar dengan peran admin yang memverifikasi pemesanan dan pembayaran, mengelola kamar, penghuni, survei, memantau tunggakan, memindai QR kuitansi, dan mengatur akun. |

**Tabel 3.3 Daftar Use Case**

| Kode | Use Case | Aktor | Deskripsi |
|---|---|---|---|
| UC-01 | Melihat informasi dan daftar kamar | Pengunjung | Menampilkan beranda, daftar kamar, filter ketersediaan, dan detail kamar beserta harga serta fasilitas. |
| UC-02 | Mengajukan jadwal survei | Pengunjung | Mengirim permintaan kunjungan dengan nama, nomor WhatsApp, tanggal, jam, dan catatan. |
| UC-03 | Registrasi dan login | Pengunjung, Penyewa | Mendaftar akun baru, masuk dengan kredensial lokal atau Google, dan keluar dari sistem. |
| UC-04 | Mengelola profil dan identitas | Penyewa | Mengisi dan memperbarui data pribadi, foto profil, foto KTP, serta username dan password. |
| UC-05 | Memesan kamar | Penyewa | Mengajukan sewa kamar dengan tanggal mulai, lama sewa, opsi WiFi, metode bayar, dan bukti bayar. |
| UC-06 | Melihat status sewa | Penyewa | Melihat riwayat dan status pemesanan yang pernah dibuat. |
| UC-07 | Melihat tagihan dan jatuh tempo | Penyewa | Melihat kartu tagihan terbuka, rincian sewa dan WiFi, jatuh tempo, hitung mundur, dan status tagihan. |
| UC-08 | Mengatur WiFi bulanan | Penyewa | Mengaktifkan atau menonaktifkan WiFi pada tagihan terbuka sebelum bukti pembayaran diunggah. |
| UC-09 | Mengunggah bukti pembayaran | Penyewa | Mengunggah berkas bukti transfer atau e-wallet untuk tagihan terbuka paling awal. |
| UC-10 | Melihat dan mengunduh kuitansi | Penyewa | Membuka kuitansi HTML dan mengunduh berkas PDF untuk tagihan yang sudah lunas. |
| UC-11 | Verifikasi pemesanan | Admin | Memeriksa detail pemesanan, menerima atau menolak, serta membentuk data penghuni dan tagihan pertama. |
| UC-12 | Menandai pembayaran lunas | Admin | Memverifikasi bukti pembayaran dan menerbitkan nomor kuitansi serta token QR. |
| UC-13 | Mengelola kamar dan penghuni | Admin | Menambah, mengubah, menghapus, memfilter kamar, serta mengelola data penghuni dan tanggal sewa. |
| UC-14 | Memantau tunggakan | Admin | Melihat ringkasan tagihan terlambat, total tunggakan, jatuh tempo terdekat, dan detail tagihan. |
| UC-15 | Mengelola survei | Admin | Melihat, mencari, memfilter, dan menandai survei sebagai selesai. |
| UC-16 | Memindai QR kuitansi | Admin | Memindai QR atau memasukkan token atau nomor kuitansi untuk menampilkan data pembayaran. |

**Skenario Use Case UC-05 Memesan Kamar**

| Atribut | Keterangan |
|---|---|
| Kode dan nama | UC-05 Memesan kamar |
| Aktor | Penyewa |
| Tujuan | Mengajukan sewa kamar tertentu untuk periode yang dipilih. |
| Kondisi awal | Penyewa sudah login, profil dan identitas lengkap, serta tidak memiliki pemesanan aktif. |
| Kondisi akhir | Pemesanan tersimpan berstatus menunggu dan kamar berstatus dipesan. |

Alur utama:

1. Penyewa membuka halaman detail kamar yang berstatus tersedia.
2. Penyewa membuka formulir pemesanan dan mengisi tanggal mulai, lama sewa, opsi WiFi, catatan, metode pembayaran, serta bukti pembayaran bila ada.
3. Sistem memvalidasi kelengkapan identitas dan keberadaan pemesanan aktif.
4. Sistem membuka transaksi basis data dan mengunci data kamar.
5. Sistem memeriksa status kamar dan kesesuaian jenis kelamin gedung.
6. Sistem menyimpan pemesanan berstatus menunggu dan mengubah status kamar menjadi dipesan.
7. Sistem melakukan commit dan menampilkan status pemesanan kepada penyewa.

Alur alternatif:

1. Apabila profil belum lengkap, sistem mengarahkan penyewa ke halaman Informasi Pribadi dan pemesanan tidak diproses.
2. Apabila penyewa masih memiliki pemesanan aktif, sistem menampilkan pesan dan mengarahkan ke halaman Status Sewa.
3. Apabila kamar tidak tersedia atau jenis kelamin tidak sesuai, sistem membatalkan transaksi dan menampilkan pesan kesalahan.

**Skenario Use Case UC-09 Mengunggah Bukti Pembayaran**

| Atribut | Keterangan |
|---|---|
| Kode dan nama | UC-09 Mengunggah bukti pembayaran |
| Aktor | Penyewa |
| Tujuan | Mengirim bukti transfer atau e-wallet untuk tagihan terbuka paling awal. |
| Kondisi awal | Penyewa sudah login dan memiliki tagihan belum lunas yang merupakan tagihan terbuka paling awal. |
| Kondisi akhir | Berkas bukti tersimpan dan status tagihan menjadi menunggu verifikasi. |

Alur utama:

1. Penyewa membuka halaman Tagihan dan sistem menampilkan kartu tagihan terbuka.
2. Penyewa dapat mengaktifkan atau menonaktifkan WiFi sehingga nominal tagihan menyesuaikan.
3. Penyewa memilih berkas bukti pembayaran berformat JPG, JPEG, PNG, atau PDF dengan ukuran maksimal 5 MB.
4. Sistem memeriksa kepemilikan tagihan, status lunas, dan urutan tagihan terbuka.
5. Sistem menyimpan berkas pada disk publik dan mencatat lokasi berkas pada tagihan.
6. Status tagihan berubah menjadi menunggu verifikasi dan pilihan WiFi dikunci.

Alur alternatif:

1. Apabila berkas melebihi 5 MB atau formatnya tidak sesuai, sistem menolak unggahan dan menampilkan pesan kesalahan.
2. Apabila masih ada tagihan periode lebih awal yang belum lunas, sistem meminta penyewa menyelesaikan tagihan tersebut terlebih dahulu.
3. Apabila tagihan sudah lunas, sistem menampilkan pesan bahwa tagihan tidak dapat dibayar kembali.

**Skenario Use Case UC-11 Verifikasi Pemesanan**

| Atribut | Keterangan |
|---|---|
| Kode dan nama | UC-11 Verifikasi pemesanan |
| Aktor | Admin |
| Tujuan | Menentukan diterima atau ditolaknya pemesanan serta membentuk data penghuni dan tagihan pertama. |
| Kondisi awal | Terdapat pemesanan berstatus menunggu dan kamar berstatus dipesan. |
| Kondisi akhir | Pemesanan menjadi aktif beserta data penghuni dan tagihan pertama, atau pemesanan menjadi dibatalkan dan kamar kembali tersedia. |

Alur utama:

1. Admin membuka daftar pemesanan dan memilih salah satu pemesanan berstatus menunggu.
2. Admin memeriksa identitas penyewa, foto KTP, informasi pembayaran, dan bukti pembayaran.
3. Admin menekan tombol terima dan sistem membuka transaksi basis data.
4. Sistem mengunci serta memvalidasi ulang status pemesanan dan kamar.
5. Sistem mengubah status pemesanan menjadi aktif dan membuat data penghuni dengan tanggal keluar sesuai lama sewa.
6. Sistem menghitung tanggal jatuh tempo, membuat tagihan pertama berstatus lunas beserta nomor kuitansi dan token QR, serta membuat tagihan periode berikutnya bila durasi sewa masih berjalan.
7. Sistem mengubah status kamar menjadi ditempati, melakukan commit, dan menampilkan notifikasi berhasil.

Alur alternatif:

1. Apabila pemesanan atau kamar sudah tidak valid, sistem melakukan rollback dan menampilkan pesan kesalahan.
2. Apabila admin menolak pemesanan, sistem menyimpan catatan admin, mengubah status menjadi dibatalkan, dan mengembalikan kamar menjadi tersedia.

**Skenario Use Case UC-12 Menandai Pembayaran Lunas**

| Atribut | Keterangan |
|---|---|
| Kode dan nama | UC-12 Menandai pembayaran lunas |
| Aktor | Admin |
| Tujuan | Memverifikasi pembayaran dan menerbitkan kuitansi digital. |
| Kondisi awal | Terdapat tagihan belum lunas dengan bukti pembayaran yang sudah diunggah penyewa. |
| Kondisi akhir | Tagihan berstatus lunas, kuitansi terbit, dan tagihan periode berikutnya tersedia bila masih dalam masa sewa. |

Alur utama:

1. Admin membuka halaman Pembayaran dan memilih tagihan yang akan diverifikasi.
2. Admin memeriksa kesesuaian bukti pembayaran dengan nominal tagihan.
3. Admin menekan tombol tandai lunas.
4. Sistem menetapkan metode pembayaran menjadi transfer bila terdapat bukti atau tunai bila tidak ada bukti.
5. Sistem mengisi jumlah bayar, tanggal bayar, nomor kuitansi, token QR, tanggal terbit, dan identitas penerbit.
6. Sistem membuat tagihan periode berikutnya apabila masa sewa masih berjalan.
7. Sistem menampilkan notifikasi bahwa kuitansi telah diterbitkan.

Alur alternatif:

1. Apabila tagihan sudah lunas, sistem menampilkan pesan bahwa pembayaran sudah diproses.
2. Apabila data pembayaran tidak ditemukan, sistem menampilkan pesan kesalahan tanpa mengubah data.

### 3.5.2 Activity Diagram

Activity diagram menggambarkan alur kerja dan keputusan yang terjadi pada proses bisnis utama aplikasi Kos Patra. Tiga alur yang dianggap paling penting adalah pemesanan kamar oleh penyewa, verifikasi pemesanan oleh admin, serta pembayaran tagihan dan penerbitan kuitansi. Ketiga alur tersebut mencakup sebagian besar kebutuhan fungsional pada Bab 3.1 dan menjadi penghubung antara use case, sequence diagram, dan rancangan basis data.

Activity diagram pada Gambar 3.2 dimulai ketika penyewa membuka detail kamar dan mengisi data pemesanan. Sistem memeriksa kelengkapan profil dan identitas, keberadaan pemesanan aktif, ketersediaan kamar, serta kesesuaian jenis kelamin gedung. Apabila seluruh pemeriksaan terpenuhi, sistem menyimpan pemesanan berstatus menunggu, mengunci kamar menjadi dipesan, dan menampilkan status pemesanan. Setiap kegagalan pemeriksaan mengakhiri alur dengan pesan kesalahan tanpa mengubah data.

![Activity Diagram Pemesanan Kamar oleh Penyewa](plantuml/activity_pemesanan.png)

Activity diagram pada Gambar 3.3 menggambarkan proses admin memverifikasi pemesanan. Admin dapat menolak pemesanan sehingga statusnya menjadi dibatalkan dan kamar kembali tersedia, atau menerima pemesanan sehingga sistem membuka transaksi, membentuk data penghuni, menerbitkan tagihan pertama beserta kuitansi, membuat tagihan periode berikutnya, dan menandai kamar sebagai ditempati. Validasi ulang terhadap status pemesanan dan kamar dilakukan di dalam transaksi untuk mencegah pemrosesan ganda.

![Activity Diagram Verifikasi Pemesanan dan Pembuatan Tagihan Pertama](plantuml/activity_verifikasi.png)

Activity diagram pada Gambar 3.4 memperlihatkan alur pembayaran mulai dari pembukaan halaman Tagihan, pengaturan WiFi pada tagihan terbuka, unggah bukti pembayaran, hingga verifikasi oleh admin. Berkas divalidasi berdasarkan format dan ukuran sebelum disimpan. Setelah admin menyatakan pembayaran sesuai, sistem menandai tagihan lunas, menerbitkan nomor kuitansi dan token QR, membuat tagihan periode berikutnya, serta memungkinkan penyewa mengunduh kuitansi dan admin memverifikasinya melalui pemindaian QR.

![Activity Diagram Pembayaran Tagihan dan Penerbitan Kuitansi](plantuml/activity_pembayaran.png)

### 3.5.3 Sequence Diagram

Sequence diagram menggambarkan interaksi antarobjek berdasarkan urutan waktu, termasuk pesan yang dikirim antarpengguna, antarmuka, pengendali, layanan, dan basis data. Diagram ini memperjelas pembagian tanggung jawab setiap komponen serta batas transaksi basis data pada proses yang melibatkan perubahan data.

![Sequence Diagram Pemesanan Kamar oleh Penyewa](plantuml/sequence_pemesanan.png)

Sequence diagram pada Gambar 3.5 memperlihatkan interaksi antara penyewa, halaman detail kamar, RoomController, model User, dan basis data. Pengendali memeriksa kelengkapan profil melalui model User, kemudian membuka transaksi dan mengunci baris kamar. Apabila kamar valid, pengendali menyimpan pemesanan, memperbarui status kamar, melakukan commit, dan mengarahkan penyewa ke halaman status sewa. Alternatif kegagalan ditangani dengan rollback dan pesan kesalahan.

![Sequence Diagram Verifikasi Pemesanan oleh Admin](plantuml/sequence_verifikasi.png)

Sequence diagram pada Gambar 3.6 memperlihatkan interaksi antara admin, AdminBookingController, TagihanService, dan basis data. Seluruh perubahan data dilakukan dalam satu transaksi. TagihanService berperan menghitung tanggal jatuh tempo dan membuat tagihan periode berikutnya, sedangkan pengendali bertanggung jawab membentuk data penghuni, tagihan pertama, nomor kuitansi, token QR, dan status kamar. Commit hanya dilakukan setelah seluruh langkah berhasil.

![Sequence Diagram Pembayaran Tagihan dan Penerbitan Kuitansi](plantuml/sequence_pembayaran.png)

Sequence diagram pada Gambar 3.7 terbagi menjadi tiga bagian, yaitu unggah bukti pembayaran oleh penyewa, verifikasi oleh admin, serta unduh dan verifikasi kuitansi. ProfileController memeriksa kepemilikan tagihan dan urutan tagihan sebelum menyimpan bukti. AdminPaymentController menandai tagihan lunas dan meminta TagihanService membuat tagihan berikutnya. Kuitansi dihasilkan melalui DomPDF dan dapat diverifikasi kembali melalui token QR atau nomor kuitansi.

### 3.5.4 Class Diagram

Class diagram menggambarkan struktur kelas utama aplikasi beserta atribut, metode, dan hubungan antarkelas. Kelas pada diagram ini berasal dari model Eloquent dan satu kelas layanan yang menangani aturan penagihan. Diagram difokuskan pada atribut kunci yang digunakan pada proses bisnis agar tetap terbaca, sedangkan atribut lain mengikuti struktur tabel pada basis data.

![Class Diagram Sistem Informasi Pengelolaan Kos Patra](plantuml/class_diagram.png)

**Tabel 3.4 Kelas Utama dan Tanggung Jawabnya**

| Kelas | Tanggung jawab |
|---|---|
| User | Menyimpan data akun, peran, dan identitas penyewa serta memeriksa kelengkapan profil sebelum pemesanan. |
| Gedung | Menyimpan data bangunan, jumlah lantai, kapasitas, dan aturan jenis kelamin yang menjadi dasar validasi kamar. |
| Kamar | Menyimpan data unit sewa, harga, lantai, status ketersediaan, dan hubungan dengan gedung serta penghuni. |
| Fasilitas | Menyimpan data fasilitas dan biaya tambahan, termasuk biaya layanan WiFi yang digunakan pada tagihan. |
| Pemesanan | Menyimpan pengajuan sewa, tanggal mulai, lama sewa, status pemesanan, dan opsi WiFi. |
| Penghuni | Menyimpan data penghuni aktif, tanggal masuk, tanggal keluar, kamar, dan status sewa. |
| Pembayaran | Menyimpan tagihan per periode, nominal sewa dan WiFi, bukti bayar, status, nomor kuitansi, token QR, dan jatuh tempo. |
| TagihanService | Menghitung tanggal jatuh tempo, membuat tagihan berikutnya, menyusun jadwal tagihan, menentukan status tagihan, dan memperbarui jatuh tempo. |

Hubungan antarkelas pada Gambar 3.8 adalah sebagai berikut:

1. Satu Gedung memiliki banyak Kamar, sedangkan setiap Kamar dimiliki oleh satu Gedung.
2. Satu User dapat mengajukan banyak Pemesanan dan dapat menjadi Penghuni pada satu kamar.
3. Satu Kamar dapat memiliki banyak Pemesanan dan banyak Penghuni sepanjang riwayat sewa.
4. Satu Pemesanan menghasilkan paling banyak satu Penghuni dan dapat memiliki tagihan awal.
5. Satu Penghuni memiliki banyak Pembayaran, dan satu Pembayaran diterbitkan oleh satu User admin.
6. TagihanService bergantung pada data Penghuni, Pembayaran, dan Fasilitas untuk menghitung jadwal serta nominal tagihan.

### 3.5.5 Object Diagram

Object diagram menggambarkan contoh instance dari kelas pada class diagram beserta nilai atributnya pada satu kondisi tertentu. Diagram ini digunakan untuk memastikan hubungan antarkelas dan nilai data yang dihasilkan sistem dapat dipahami secara konkret. Contoh pada Gambar 3.9 menggunakan data penghuni dengan kamar P-67, masa sewa Desember 2026 sampai Januari 2027, dan tagihan Desember 2026 yang telah lunas.

![Object Diagram Contoh Data Penghuni dan Tagihan](plantuml/object_diagram.png)

Pada contoh tersebut, objek adhi merupakan User dengan peran penyewa dan profil yang telah lengkap. Objek adhi mengajukan objek pm1 yang merupakan Pemesanan untuk kamar p67 dengan lama sewa satu bulan dan opsi WiFi aktif. Pemesanan tersebut menghasilkan objek ph1 yang merupakan Penghuni dengan tanggal masuk 24 Desember 2026 dan tanggal keluar 24 Januari 2027. Penghuni ph1 menempati kamar p67 dan memiliki tagihan by1 untuk periode Desember 2026 sebesar Rp450.000 ditambah biaya WiFi Rp30.000 sehingga total tagihan menjadi Rp480.000. Tagihan tersebut berstatus lunas dan memiliki nomor kuitansi KP-20261224-1. Hubungan pada object diagram konsisten dengan multiplicity pada class diagram, yaitu satu pemesanan menghasilkan paling banyak satu penghuni dan satu penghuni memiliki banyak tagihan.

## 3.6 Rancangan Arsitektur Sistem

Aplikasi Kos Patra dirancang menggunakan arsitektur berlapis yang mengikuti pola Model-View-Controller (MVC) pada framework Laravel. Lapisan presentasi bertanggung jawab menampilkan halaman, lapisan aplikasi menangani permintaan pengguna dan aturan akses, lapisan domain menangani aturan bisnis penagihan, dan lapisan data mengelola penyimpanan pada basis data serta berkas. Pemisahan ini membuat kode lebih mudah dirawat dan diuji karena setiap lapisan memiliki tanggung jawab yang jelas.

![Rancangan Arsitektur Sistem Aplikasi Kos Patra](plantuml/arsitektur.png)

Rancangan arsitektur pada Gambar 3.10 terdiri atas komponen-komponen berikut:

**Tabel 3.5 Komponen Arsitektur dan Tanggung Jawabnya**

| Lapisan | Komponen | Tanggung jawab |
|---|---|---|
| Presentasi | Browser dan Blade View | Menampilkan halaman publik, halaman penyewa, dan panel admin; menjalankan hitung mundur, pemindaian QR, dan ekspor Excel. |
| Presentasi | Blade View dan DomPDF | Menghasilkan halaman HTML serta berkas PDF kuitansi. |
| Aplikasi | Routing dan Middleware | Mencocokkan permintaan dengan pengendali, memeriksa autentikasi dan peran, serta menerapkan proteksi CSRF dan security headers. |
| Aplikasi | Controller Penyewa | Menangani beranda, detail kamar, profil, survei, pemesanan, tagihan, pembayaran, dan kuitansi penyewa. |
| Aplikasi | Controller Admin | Menangani dashboard, kamar, penghuni, pemesanan, pembayaran, tagihan, survei, scan QR, dan pengaturan. |
| Domain | TagihanService | Menghitung jatuh tempo, menyusun jadwal tagihan, menentukan status, dan membuat tagihan periode berikutnya. |
| Data | Eloquent ORM dan Query Builder | Mengakses tabel users, gedung, kamar, fasilitas, survei, pemesanan, penghuni, dan pembayaran. |
| Data | MySQL | Menyimpan seluruh data operasional dan menjaga integritas melalui kunci asing serta indeks unik. |
| Penyimpanan | Disk publik lokal | Menyimpan foto profil, foto KTP, dan bukti pembayaran. |
| Eksternal | Google OAuth 2.0 | Menyediakan autentikasi alternatif menggunakan akun Google. |
| Eksternal | Layanan QR | Menghasilkan gambar QR yang memuat tautan verifikasi kuitansi. |

Alur permintaan aplikasi dimulai dari peramban yang mengirim permintaan HTTPS ke web server. Router Laravel memeriksa middleware autentikasi dan peran, kemudian meneruskan permintaan ke pengendali yang sesuai. Pengendali memanggil model atau TagihanService untuk membaca dan mengubah data, lalu mengembalikan tampilan Blade atau berkas PDF kepada peramban. Seluruh operasi yang mengubah beberapa tabel sekaligus dibungkus dalam transaksi basis data dengan penguncian baris untuk menjaga konsistensi.

Pada lingkungan pengembangan, seluruh komponen dijalankan pada satu komputer menggunakan XAMPP. Pada lingkungan produksi, web server, PHP, dan MySQL dapat dijalankan pada satu server aplikasi. Apabila jumlah pengguna meningkat, basis data dapat dipisahkan ke server tersendiri tanpa mengubah struktur aplikasi karena komunikasi data telah terpusat melalui konfigurasi Laravel.

## 3.7 Rancangan Interface halaman

Rancangan antarmuka aplikasi Kos Patra menggunakan pendekatan yang konsisten pada seluruh halaman. Warna utama yang digunakan adalah biru tua sebagai warna navigasi dan aksi utama, hijau untuk status berhasil atau lunas, kuning untuk status yang mendekati jatuh tempo, dan merah untuk keterlambatan. Setiap halaman menggunakan tata letak responsif, teks Bahasa Indonesia, serta komponen yang sama berupa kartu, tabel, lencana status, dan tombol aksi. Rancangan lima halaman utama dijelaskan pada bagian berikut.

**a. Halaman Beranda**

![Wireframe Halaman Beranda](diagrams/wireframe_beranda.png)

Halaman beranda pada Gambar 3.11 merupakan halaman publik yang pertama dilihat pengunjung. Halaman ini terdiri atas bilah navigasi dengan menu Beranda, Kamar, Bantuan, dan Tentang serta tombol Masuk; bagian hero yang memuat judul, deskripsi singkat, tombol Lihat Kamar, tombol Jadwal Survei, dan foto kos; bagian fasilitas utama; serta pratinjau tiga kamar tersedia yang menampilkan foto, kode kamar, harga sewa, dan lencana ketersediaan. Seluruh tautan pada beranda mengarah ke halaman publik yang dapat diakses tanpa login.

**b. Halaman Detail dan Pemesanan Kamar**

![Wireframe Halaman Detail dan Pemesanan Kamar](diagrams/wireframe_detail_pemesanan.png)

Halaman detail kamar pada Gambar 3.12 menampilkan galeri foto kamar, kode kamar, gedung, lantai, harga sewa, lencana status, fasilitas, dan aturan jenis kelamin. Panel pemesanan berada di sisi kanan dan memuat tanggal mulai, lama sewa, metode pembayaran, pilihan layanan WiFi, kolom unggah bukti pembayaran, serta tombol Ajukan Pemesanan. Halaman ini juga menampilkan catatan bahwa pemesanan hanya dapat dilakukan setelah profil dan identitas lengkap serta bahwa kamar akan dikunci sementara sampai admin memverifikasi pembayaran.

**c. Halaman Tagihan Penyewa**

![Wireframe Halaman Tagihan Penyewa](diagrams/wireframe_tagihan.png)

Halaman tagihan pada Gambar 3.13 menampilkan ringkasan tagihan aktif berikutnya beserta tanggal jatuh tempo, kartu tagihan utama dengan periode, sisa waktu pembayaran, rincian sewa dan WiFi, total tagihan, pilihan WiFi, dan tombol unggah bukti pembayaran. Di sisi kanan terdapat tabel riwayat tagihan dengan periode, total, status, serta tautan kuitansi untuk tagihan yang sudah lunas. Bagian bawah halaman memuat ketentuan pembayaran, termasuk satu tagihan terbuka pada satu waktu, jatuh tempo yang mengikuti tanggal masuk, dan penegasan bahwa keterlambatan tidak memblokir akun.

**d. Dashboard Admin**

![Wireframe Dashboard Admin](diagrams/wireframe_admin_dashboard.png)

Dashboard admin pada Gambar 3.14 menggunakan sidebar yang memuat menu Dashboard, Kamar, Penghuni, Pemesanan, Pembayaran, Tagihan, Survei, Scan QR, dan Pengaturan. Bagian utama menampilkan empat kartu ringkasan berupa jumlah kamar tersedia, penghuni aktif, pendapatan lunas, dan total tunggakan; grafik pendapatan bulanan; daftar pemesanan yang menunggu verifikasi; daftar survei pending; serta pintasan aksi untuk menambah kamar, menambah penghuni, memverifikasi pembayaran, dan memantau tunggakan.

**e. Halaman Tagihan dan Tunggakan Admin**

![Wireframe Halaman Tagihan dan Tunggakan Admin](diagrams/wireframe_admin_tagihan.png)

Halaman tagihan dan tunggakan admin pada Gambar 3.15 menampilkan empat kartu ringkasan berupa jumlah tagihan terlambat, total tunggakan, tagihan yang jatuh tempo dalam tujuh hari, dan jumlah tagihan terbuka. Halaman ini dilengkapi filter status, bulan, tahun, dan pencarian nama atau kamar, serta tabel tagihan yang memuat nama penghuni, kamar, periode, tanggal jatuh tempo, total tagihan, status, dan tautan detail. Status tagihan ditampilkan sebagai lencana berwarna sehingga admin dapat memprioritaskan tagihan yang terlambat.

Seluruh rancangan halaman menggunakan pola navigasi dan komponen yang sama, sehingga penambahan halaman lain seperti profil, status sewa, bantuan, tentang, dan pengaturan tidak memerlukan gaya visual baru. Pada layar kecil, sidebar admin dapat diciutkan dan tabel dapat digulir secara horizontal, sedangkan kartu ringkasan disusun menjadi satu kolom agar tetap terbaca.
