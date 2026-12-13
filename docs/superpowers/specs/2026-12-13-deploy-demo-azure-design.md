# Desain: Deploy Demo 2 Minggu ke Azure for Students

Tanggal: 2026-12-13
Status: menunggu persetujuan

## 1. Tujuan & konteks

Website Kos Patra (Laravel 12, PHP 8.2+, MySQL, dompdf, Vite/Tailwind 4) perlu
dapat diakses 4–5 anggota kelompok selama **2 minggu** untuk demo. Data dan file
upload (bukti bayar, foto profil, foto KTP) harus tetap ada selama periode itu,
dan tidak boleh ada biaya sama sekali.

Pemilik proyek punya email kampus `@namakampus.ac.id` sehingga memenuhi syarat
Azure for Students: kredit $100, verifikasi tanpa kartu kredit/debit.

## 2. Batasan

- Tanpa kartu debit/kredit sama sekali.
- Anggaran efektif $0. Belanja hanya boleh memakai kredit Azure for Students.
- Konsekuensinya: bila kredit habis, resource berhenti — Azure tidak dapat
  menagih apa pun karena tidak ada metode pembayaran terpasang.
- Harus tetap hidup 2 minggu tanpa intervensi manual.
- Upload harus persisten; tidak boleh hilang saat container restart/redeploy.
- Skema MySQL yang sudah jalan di XAMPP tidak boleh diubah.
- Tidak ada custom domain; cukup `*.azurewebsites.net` (HTTPS otomatis).

## 3. Pendekatan yang dipertimbangkan

| Pendekatan | Trade-off | Keputusan |
|---|---|---|
| **A. App Service + Docker (PHP-Apache)** | Perlu Dockerfile & GitHub Actions, tapi document root, ekstensi PHP, dan aset Vite terkunci di image. `/home` persisten. | **Dipilih** |
| B. VM B1s + CloudPanel | Paling mirip XAMPP, kontrol penuh, tapi 2 jam setup dan seluruh nginx/PHP-FPM/SSL/firewall jadi tanggung jawab sendiri. Risiko lebih besar di tengah demo. | Ditolak |
| C. App Service mode PHP bawaan | Tanpa Docker, tapi document root dikelola nginx platform dan sering butuh penyesuaian manual. Rapuh untuk Laravel 12. | Ditolak |

Alasan memilih A: satu artefak (image) yang reproducible, `public/` benar-benar
jadi document root, dan image yang sama bisa dipakai ulang di Render bila Azure
bermasalah.

## 4. Desain

### 4.1 Arsitektur

```
Pengguna (browser/HP)
      | HTTPS
      v
Azure App Service Linux (container)  ---> Azure Database for MySQL Flexible Server
  - image ghcr.io/<user>/kos-patra   (B1ms, MySQL 8)
  - /home/uploads  (persisten)
  - Apache + PHP-FPM 8.2
          |
          +--> GHCR (image publik, dibangun GitHub Actions)
```

### 4.2 Image Docker (multi-stage)

- Stage 1 `node:22` → `npm ci && npm run build` (hasil `public/build`).
- Stage 2 `php:8.2-apache`:
  - ekstensi: `pdo_mysql`, `mbstring`, `zip`, `bcmath`, `gd`, `exif`, `opcache`
  - `composer install --no-dev --optimize-autoloader`
  - `DocumentRoot /var/www/html/public` + `AllowOverride All` + `mod_rewrite`
  - salin `public/build` dari stage 1
  - entrypoint: `php artisan storage:link` (bila belum ada), lalu `apache2-foreground`
- `.dockerignore`: `vendor`, `node_modules`, `.git`, `docs`, `tests`, `*.docx`,
  `*.pdf`, serta skrip konversi di root yang tidak dipakai runtime.

### 4.3 Storage upload

- `storage/app/public` di-symlink ke `/home/uploads` (persisten di App Service).
- `public/storage` di-symlink ke `storage/app/public` oleh entrypoint.
- Tidak ada perubahan kode: upload tetap memakai disk `public`.

### 4.4 Perubahan kode (minimal)

- `bootstrap/app.php`: tambah `$middleware->trustProxies(at: '*')` agar Laravel
  mengenali HTTPS dari App Service. Tanpa ini URL QR kuitansi dan redirect
  OAuth bisa jadi `http://`.
- Tidak ada perubahan skema, route, atau view.

### 4.5 Konfigurasi aplikasi (App Settings Azure)

```
APP_NAME="Kos Patra"
APP_ENV=production
APP_DEBUG=false
APP_KEY=<baru>
APP_URL=https://<nama-app>.azurewebsites.net
DB_CONNECTION=mysql
DB_HOST=<mysql>.mysql.database.azure.com
DB_PORT=3306
DB_DATABASE=kos_patra
DB_USERNAME=kospatra
DB_PASSWORD=<kuat>
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=public
LOG_CHANNEL=stderr
WEBSITES_PORT=80
```

Google OAuth: redirect URI di Google Console diganti ke
`https://<nama-app>.azurewebsites.net/auth/google/callback`. Bila verifikasi
Google memakan waktu, login form tetap berfungsi dan demo tidak terhambat.

### 4.6 Database & data awal

- MySQL 8 Flexible Server, Burstable B1ms, storage 20 GB.
- Firewall: izinkan "Allow Azure services" (App Service keluar lewat IP dinamis).
- Setelah deploy pertama: `php artisan migrate --force` dan seeder dijalankan
  sekali via `az webapp ssh`. Tidak dijalankan otomatis di entrypoint agar tidak
  menabrak data demo.
- Akun admin untuk demo: password direset manual sekali, lalu dibagikan ke
  anggota kelompok.

### 4.7 Alur deploy

1. Push ke GitHub → GitHub Actions membangun image → push ke GHCR (tag `latest`
   dan commit SHA).
2. App Service menarik image terbaru (webhook atau `az webapp restart`).
3. Deploy pertama: set App Settings, jalankan migrasi + seeder, seed ulang upload
   contoh bila perlu.

### 4.8 Akses anggota

- URL publik: `https://<nama-app>.azurewebsites.net`.
- App Service B1 mendukung **Always On** → tidak ada cold start, tidak tidur.
- Semua anggota memakai akun yang sudah di-seed (admin + penyewa contoh).

## 5. Biaya (dari kredit $100)

| Resource | Tarif | 2 minggu |
|---|---|---|
| App Service B1 Linux | ±$13/bulan | ±$6 |
| MySQL Flexible B1ms + 20 GB | ±$14/bulan | ±$6,5 |
| GHCR image publik | $0 | $0 |
| **Total** | | **±$12–13** |

Sisa kredit ±$87. Tidak ada kartu terpasang, jadi tidak mungkin ada tagihan.
Setelah demo selesai, hapus resource group untuk menghentikan pemakaian kredit.

## 6. Non-goals

- Custom domain dan branding SSL sendiri.
- Kirim email (mail tetap `log`).
- Queue worker/Redis (queue `sync`).
- Multi-instance, auto-scaling, backup otomatis.
- Migrasi ke cloud storage (S3/Blob) — tidak perlu karena `/home` persisten.

## 7. Verifikasi sebelum diserahkan ke kelompok

- [ ] Halaman publik (beranda, pilihan kamar, detail, survei) terbuka via HTTPS.
- [ ] Register + login form berhasil; login admin berhasil.
- [ ] Upload bukti bayar → file muncul di `storage` dan bisa dibuka admin.
- [ ] Upload foto profil + KTP → tampil di halaman profil.
- [ ] Kuitansi PDF ter-generate (dompdf).
- [ ] QR kuitansi publik bisa dibuka dari HP (URL https, bukan http).
- [ ] Restart App Service → file upload masih ada.
- [ ] `az webapp ssh` → `php artisan migrate:status` bersih.

## 8. Rollback & teardown

- Rollback cepat: deploy image dengan tag commit sebelumnya.
- Teardown: hapus resource group `rg-kos-patra-demo`.

## 9. Diserahkan ke implementer

- Nama app, region (Southeast Asia; fallback Japan East bila kuota siswa
  membatasi), dan ukuran resource final.
- Penamaan image/tag dan workflow GitHub Actions.
- Kredensial demo dan cara membagikannya.
