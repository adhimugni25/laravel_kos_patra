# Deploy Demo Azure Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menjalankan Kos Patra di Azure App Service (container) dengan MySQL terkelola selama 2 minggu, tanpa biaya di luar kredit Azure for Students.

**Architecture:** Multi-stage Docker image (Node membangun aset Vite, PHP 8.2-Apache melayani `public/`) di-push ke GHCR oleh GitHub Actions, lalu ditarik App Service Linux B1. Upload disimpan di `/home/uploads` yang persisten, database di Azure Database for MySQL Flexible Server B1ms.

**Tech Stack:** Docker, Apache + PHP 8.2, Composer 2, Node 22, GitHub Actions, GHCR, Azure CLI, Azure App Service, Azure Database for MySQL.

**Spec:** `docs/superpowers/specs/2026-12-13-deploy-demo-azure-design.md`

## Global Constraints

- PHP 8.2, MySQL 8, Laravel 12 — versi tidak dinaikkan/diturunkan.
- Tidak ada perubahan skema database, route, atau view.
- Satu-satunya perubahan kode aplikasi: `trustProxies(at: '*')` di `bootstrap/app.php`.
- Nama resource: resource group `rg-kos-patra-demo`, app `kospatra-demo`, MySQL `kospatra-mysql`, database `kos_patra`.
- Region `southeastasia`; fallback `japaneast` bila kuota siswa membatasi.
- Image: `ghcr.io/<owner>/kos-patra` (publik, tag `latest` dan `<sha>`).
- Tanpa kartu; semua biaya dari kredit $100. Total target ≤ $15 untuk 2 minggu.
- Upload harus selamat dari restart/redeploy (`/home/uploads`).
- `APP_ENV=production`, `APP_DEBUG=false`, `LOG_CHANNEL=stderr`.

## Review Focus

- **URL di balik proxy HTTPS** — QR kuitansi dan redirect OAuth harus `https://`, bukan `http://`. Diuji di Task 3.
- **Upload setelah container diganti** — bukti bayar/KTP harus tetap ada. Diuji di Task 2 dan Task 7.
- **Ukuran file upload** — foto KTP dari HP bisa 3–5 MB; batas PHP/Apache dinaikkan ke 10 MB. Diuji di Task 7.
- **Memori dompdf** — kuitansi PDF di B1 (1,75 GB) harus selesai tanpa 500. Diuji di Task 7.
- **Koneksi MySQL dari App Service** — firewall dan TLS Azure harus cocok dengan `mysqlnd`. Diuji di Task 5 dan Task 6.

---

### Task 1: Image aplikasi yang bisa jalan lokal

**Files:**
- Create: `Dockerfile`
- Create: `docker/vhost.conf`
- Create: `docker/php.ini`
- Create: `.dockerignore`
- Create: `package-lock.json` (hasil `npm install`, wajib di-commit)

**Interfaces:**
- Produces: image lokal `kos-patra:local`, melayani HTTP di port 80 dengan document root `/var/www/html/public`.
- Produces: `docker/php.ini` berisi `upload_max_filesize=10M`, `post_max_size=12M`, `memory_limit=256M`.

- [ ] **Step 1: Buat lockfile npm**

Run: `npm install --package-lock-only`
Expected: `package-lock.json` terbentuk, tidak ada perubahan `package.json`.

- [ ] **Step 2: Tulis `docker/vhost.conf`**

```apache
<VirtualHost *:80>
    DocumentRoot /var/www/html/public
    <Directory /var/www/html/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

- [ ] **Step 3: Tulis `docker/php.ini`**

```ini
upload_max_filesize = 10M
post_max_size = 12M
memory_limit = 256M
max_execution_time = 60
opcache.enable = 1
opcache.validate_timestamps = 0
```

- [ ] **Step 4: Tulis `.dockerignore`**

```
.git
.github
vendor
node_modules
public/build
public/storage
storage/app/public/ktp
storage/app/public/bukti_bayar
storage/framework/cache
storage/framework/sessions
storage/framework/views
storage/logs
docs
tests
*.docx
*.pdf
.env
.phpunit.result.cache
convert_*.php
convert_blades.*
```

- [ ] **Step 5: Tulis `Dockerfile`**

```dockerfile
# syntax=docker/dockerfile:1

FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

FROM php:8.2-apache AS app
RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev libpng-dev libonig-dev libxml2-dev unzip \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath gd exif dom \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && mkdir -p storage/app/public storage/framework/cache storage/framework/sessions \
                storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
COPY docker/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/app.ini
RUN a2enmod rewrite headers
EXPOSE 80
```

- [ ] **Step 6: Build image**

Run: `docker build -t kos-patra:local .`
Expected: build sukses; baris terakhir `naming to docker.io/library/kos-patra:local`.

- [ ] **Step 7: Jalankan container terhadap MySQL lokal**

Ambil kunci sekali di terminal terpisah, lalu tempel apa adanya (string sudah berawalan `base64:`):

Run: `php artisan key:generate --show`

```powershell
docker run --rm -p 8090:80 `
  -e APP_ENV=local -e APP_DEBUG=true `
  -e APP_KEY="<tempel hasil perintah di atas>" `
  -e APP_URL=http://localhost:8090 `
  -e SESSION_DRIVER=file -e CACHE_STORE=file `
  -e DB_CONNECTION=mysql -e DB_HOST=host.docker.internal -e DB_PORT=3306 `
  -e DB_DATABASE=kos_patra -e DB_USERNAME=root -e DB_PASSWORD= `
  kos-patra:local
```

Expected: log Apache mulai, tidak ada fatal error.

- [ ] **Step 8: Uji endpoint**

Run: `curl.exe -s -o NUL -w "%{http_code}" http://localhost:8090/up`
Expected: `200`

Run: `curl.exe -s http://localhost:8090/ | Select-String -Pattern "Kos"`
Expected: ada teks halaman beranda, bukan stack trace.

- [ ] **Step 9: Commit**

```bash
git add Dockerfile .dockerignore docker/vhost.conf docker/php.ini package-lock.json
git commit -m "build: add production docker image for azure deploy"
```

---

### Task 2: Upload persisten di `/home/uploads`

**Files:**
- Create: `docker/entrypoint.sh`
- Modify: `Dockerfile` (tambah `COPY docker/entrypoint.sh` + `ENTRYPOINT`)

**Interfaces:**
- Consumes: image dari Task 1.
- Produces: entrypoint yang membuat `storage/app/public` menjadi symlink ke `${UPLOAD_DIR:-/home/uploads}`, menjalankan `php artisan storage:link`, lalu `exec "$@"`.

- [ ] **Step 1: Tulis `docker/entrypoint.sh`**

```bash
#!/usr/bin/env bash
set -e

UPLOAD_DIR="${UPLOAD_DIR:-/home/uploads}"
mkdir -p "$UPLOAD_DIR"

if [ ! -L /var/www/html/storage/app/public ]; then
  rm -rf /var/www/html/storage/app/public
  ln -s "$UPLOAD_DIR" /var/www/html/storage/app/public
fi

php artisan storage:link || true
php artisan config:clear || true

exec "$@"
```

- [ ] **Step 2: Daftarkan entrypoint di `Dockerfile`**

Tambahkan sebelum `EXPOSE 80`:

```dockerfile
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint
```

Dan ganti akhir file menjadi:

```dockerfile
EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint"]
CMD ["apache2-foreground"]
```

- [ ] **Step 3: Build ulang dan jalankan dengan volume bernama**

```powershell
docker build -t kos-patra:local .
docker volume create kospatra-uploads
docker run -d --name kospatra-test -p 8090:80 `
  -v kospatra-uploads:/home/uploads `
  -e APP_ENV=local -e APP_DEBUG=true -e APP_URL=http://localhost:8090 `
  -e APP_KEY="<tempel hasil php artisan key:generate --show>" `
  -e SESSION_DRIVER=file -e CACHE_STORE=file `
  -e DB_CONNECTION=mysql -e DB_HOST=host.docker.internal -e DB_PORT=3306 `
  -e DB_DATABASE=kos_patra -e DB_USERNAME=root -e DB_PASSWORD= `
  kos-patra:local
```

Expected: container `Up`.

- [ ] **Step 4: Tulis file uji ke upload dir**

Run: `docker exec kospatra-test bash -c "echo uji-persist > /home/uploads/probe.txt && ls -l /var/www/html/storage/app/public/probe.txt"`
Expected: `probe.txt` terlihat lewat symlink.

- [ ] **Step 5: Pastikan file selamat setelah container dibuat ulang**

```powershell
docker rm -f kospatra-test
docker run -d --name kospatra-test -p 8090:80 -v kospatra-uploads:/home/uploads `
  -e APP_ENV=local -e APP_DEBUG=true -e APP_URL=http://localhost:8090 `
  -e APP_KEY="<kunci yang sama>" `
  -e SESSION_DRIVER=file -e CACHE_STORE=file `
  -e DB_CONNECTION=mysql -e DB_HOST=host.docker.internal -e DB_PORT=3306 `
  -e DB_DATABASE=kos_patra -e DB_USERNAME=root -e DB_PASSWORD= `
  kos-patra:local
docker exec kospatra-test cat /home/uploads/probe.txt
```

Expected: `uji-persist`

- [ ] **Step 6: Bersihkan container uji**

Run: `docker rm -f kospatra-test`
Expected: nama container hilang dari `docker ps -a`.

- [ ] **Step 7: Commit**

```bash
git add docker/entrypoint.sh Dockerfile
git commit -m "build: persist uploads outside the container"
```

---

### Task 3: URL HTTPS di balik proxy Azure

**Files:**
- Modify: `bootstrap/app.php`
- Create: `tests/Feature/TrustedProxyTest.php`

**Interfaces:**
- Produces: `trustProxies(at: '*')` aktif untuk semua environment.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/TrustedProxyTest.php`:

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    public function test_generated_urls_use_https_behind_forwarded_proto(): void
    {
        $this->withHeaders(['X-Forwarded-Proto' => 'https'])->get('/login')->assertOk();

        $this->assertStringStartsWith('https://', url('/'));
    }
}
```

- [ ] **Step 2: Jalankan test, pastikan gagal**

Run: `php artisan test --filter=TrustedProxyTest`
Expected: FAIL — `Failed asserting that 'http://localhost' starts with "https://"`.

- [ ] **Step 3: Tambahkan trustProxies**

Di `bootstrap/app.php`, di dalam `withMiddleware`, tepat setelah `$middleware->alias([...]);`:

```php
$middleware->trustProxies(at: '*');
```

- [ ] **Step 4: Jalankan test, pastikan lulus**

Run: `php artisan test --filter=TrustedProxyTest`
Expected: PASS (1 passed).

- [ ] **Step 5: Jalankan seluruh suite**

Run: `php artisan test`
Expected: tidak ada regresi; semua test lulus.

- [ ] **Step 6: Commit**

```bash
git add bootstrap/app.php tests/Feature/TrustedProxyTest.php
git commit -m "fix: trust azure proxy headers for https urls"
```

---

### Task 4: GitHub Actions membangun image ke GHCR

**Files:**
- Create: `.github/workflows/deploy.yml`

**Interfaces:**
- Consumes: `Dockerfile` dari Task 1–2.
- Produces: image `ghcr.io/<owner>/<repo>:latest` dan `:<sha>` yang publik.

- [ ] **Step 1: Tulis workflow**

```yaml
name: build-and-push

on:
  push:
    branches: [main]
  workflow_dispatch:

permissions:
  contents: read
  packages: write

jobs:
  image:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: docker/setup-buildx-action@v3
      - uses: docker/login-action@v3
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}
      - id: meta
        uses: docker/metadata-action@v5
        with:
          images: ghcr.io/${{ github.repository }}
          tags: |
            type=raw,value=latest
            type=sha,format=long
      - uses: docker/build-push-action@v6
        with:
          context: .
          push: true
          tags: ${{ steps.meta.outputs.tags }}
          labels: ${{ steps.meta.outputs.labels }}
          cache-from: type=gha
          cache-to: type=gha,mode=max
```

- [ ] **Step 2: Commit dan push**

```bash
git add .github/workflows/deploy.yml
git commit -m "ci: build and publish container image to ghcr"
git push
```

Expected: workflow `build-and-push` berjalan hijau di tab Actions.

- [ ] **Step 3: Jadikan package publik**

Di GitHub → Packages → image → Package settings → Change visibility → Public.
Expected: halaman package bisa dibuka tanpa login.

- [ ] **Step 4: Uji tarik anonim**

Run: `docker pull ghcr.io/<owner>/<repo>:latest`
Expected: pull sukses tanpa `docker login`.

---

### Task 5: Provisioning Azure

**Files:**
- Create: `azure/appsettings.json`

**Interfaces:**
- Consumes: image publik dari Task 4.
- Produces: `https://kospatra-demo.azurewebsites.net` merespons 200 pada `/up`.

- [ ] **Step 1: Pastikan langganan siswa aktif**

Buka `https://portal.azure.com` → Cost Management → Credits, atau di Azure Cloud Shell:

Run: `az account show --query "{name:name,id:id,state:state}" -o table`
Expected: langganan bertipe `Azure for Students`, state `Enabled`.

- [ ] **Step 2: Buat resource group dan MySQL**

Jalankan di Azure Cloud Shell (tidak perlu install CLI di laptop):

```bash
az group create -n rg-kos-patra-demo -l southeastasia

az mysql flexible-server create \
  -g rg-kos-patra-demo -n kospatra-mysql -l southeastasia \
  --tier Burstable --sku-name Standard_B1ms --storage-size 20 \
  --version 8.0.21 --admin-user kospatra --admin-password '<PASSWORD_KUAT>' \
  --public-access 0.0.0.0

az mysql flexible-server db create \
  -g rg-kos-patra-demo -s kospatra-mysql -d kos_patra
```

Expected: `kospatra-mysql.mysql.database.azure.com` tercantum di output.

- [ ] **Step 3: Tulis `azure/appsettings.json`**

Ganti `<owner>` dan `<APP_KEY>` sebelum dipakai.

```json
[
  { "name": "APP_NAME", "value": "Kos Patra", "slotSetting": false },
  { "name": "APP_ENV", "value": "production", "slotSetting": false },
  { "name": "APP_DEBUG", "value": "false", "slotSetting": false },
  { "name": "APP_KEY", "value": "<APP_KEY>", "slotSetting": false },
  { "name": "APP_URL", "value": "https://kospatra-demo.azurewebsites.net", "slotSetting": false },
  { "name": "DB_CONNECTION", "value": "mysql", "slotSetting": false },
  { "name": "DB_HOST", "value": "kospatra-mysql.mysql.database.azure.com", "slotSetting": false },
  { "name": "DB_PORT", "value": "3306", "slotSetting": false },
  { "name": "DB_DATABASE", "value": "kos_patra", "slotSetting": false },
  { "name": "DB_USERNAME", "value": "kospatra", "slotSetting": false },
  { "name": "DB_PASSWORD", "value": "<PASSWORD_KUAT>", "slotSetting": false },
  { "name": "SESSION_DRIVER", "value": "file", "slotSetting": false },
  { "name": "CACHE_STORE", "value": "file", "slotSetting": false },
  { "name": "QUEUE_CONNECTION", "value": "sync", "slotSetting": false },
  { "name": "FILESYSTEM_DISK", "value": "public", "slotSetting": false },
  { "name": "LOG_CHANNEL", "value": "stderr", "slotSetting": false },
  { "name": "WEBSITES_PORT", "value": "80", "slotSetting": false }
]
```

- [ ] **Step 4: Buat App Service dan pasang image**

```bash
az appservice plan create -g rg-kos-patra-demo -n plan-kospatra \
  --is-linux --sku B1 -l southeastasia

az webapp create -g rg-kos-patra-demo -p plan-kospatra -n kospatra-demo \
  --deployment-container-image-name ghcr.io/<owner>/<repo>:latest

az webapp config container set -g rg-kos-patra-demo -n kospatra-demo \
  --docker-custom-image-name ghcr.io/<owner>/<repo>:latest \
  --docker-registry-server-url https://ghcr.io

az webapp config appsettings set -g rg-kos-patra-demo -n kospatra-demo \
  --settings @azure/appsettings.json

az webapp config set -g rg-kos-patra-demo -n kospatra-demo \
  --always-on true --min-tls-version 1.2 --http20-enabled true
```

Expected: perintah terakhir menampilkan JSON konfigurasi web app.

- [ ] **Step 5: Tunggu container hidup dan uji**

```bash
az webapp log tail -g rg-kos-patra-demo -n kospatra-demo
```

Expected: log Apache/PHP muncul, ada baris `storage:link` sukses.

Run: `curl.exe -s -o NUL -w "%{http_code}" https://kospatra-demo.azurewebsites.net/up`
Expected: `200`

- [ ] **Step 6: Bila container gagal start**

Cek `az webapp log tail`, lalu perbaiki penyebab umum: `WEBSITES_PORT` bukan 80, atau image masih privat (Task 4 Step 3 belum dilakukan).
Expected: setelah perbaikan, `/up` kembali 200.

- [ ] **Step 7: Commit**

```bash
git add azure/appsettings.json
git commit -m "chore: add azure app settings for demo deployment"
```

---

### Task 6: Migrasi, seeder, dan akun demo

**Files:**
- Tidak ada file baru. Catat kredensial sementara di tempat aman, jangan di-commit.

**Interfaces:**
- Consumes: web app dari Task 5 dan database `kos_patra`.
- Produces: data awal + akun admin yang bisa dipakai anggota kelompok.

- [ ] **Step 1: Masuk ke container**

Run: `az webapp ssh -g rg-kos-patra-demo -n kospatra-demo`
Expected: shell `root@...` di dalam container.

- [ ] **Step 2: Jalankan migrasi**

Run: `php artisan migrate --force`
Expected: tabel `users`, `gedung`, `kamar`, `survei`, `pemesanan`, `penghuni`, `pembayaran`, `tagihan`, `settings` terbentuk tanpa error.

- [ ] **Step 3: Jalankan seeder bila tersedia**

Run: `ls database/seeders`
Expected: ada `DatabaseSeeder.php`. Jalankan `php artisan db:seed --force`.

- [ ] **Step 4: Reset password admin demo**

Run: `php artisan tinker --execute="\App\Models\User::where('role','admin')->first()->update(['password'=>bcrypt('DemoKos2026!')]);"`
Expected: tidak ada error.

- [ ] **Step 5: Cek status migrasi**

Run: `php artisan migrate:status`
Expected: semua migrasi `Ran`.

- [ ] **Step 6: Uji login admin dari browser**

Buka `https://kospatra-demo.azurewebsites.net/login`, masuk dengan email admin dan `DemoKos2026!`.
Expected: diarahkan ke `/admin/dashboard`.

---

### Task 7: Verifikasi menyeluruh dan runbook

**Files:**
- Create: `docs/deploy/azure-demo.md`

**Interfaces:**
- Consumes: semua task sebelumnya.
- Produces: runbook berisi URL, kredensial demo, checklist, dan perintah teardown.

- [ ] **Step 1: Uji upload dari HP**

Login sebagai penyewa, unggah foto KTP ±3 MB dan bukti bayar, lalu buka halaman admin `/admin/pembayaran`.
Expected: kedua file terbuka, ukuran benar, tidak ada 413/500.

- [ ] **Step 2: Uji persistensi di Azure**

Run: `az webapp restart -g rg-kos-patra-demo -n kospatra-demo`
Tunggu 60 detik, lalu buka kembali file bukti bayar dari browser.
Expected: file masih bisa dibuka.

- [ ] **Step 3: Uji kuitansi PDF dan QR**

Buka `/tagihan/<id>/kuitansi/pdf` sebagai penyewa.
Expected: PDF terunduh, tidak ada 500.

Scan QR kuitansi dari HP.
Expected: halaman verifikasi terbuka dengan URL `https://kospatra-demo.azurewebsites.net/...`, bukan `http://`.

- [ ] **Step 4: Uji halaman publik dan alur survei**

Kunjungi `/`, `/pilihan-kamar`, `/detail-kamar/1`, lalu kirim `/survei`.
Expected: semua 200, survei baru muncul di `/admin/survei`.

- [ ] **Step 5: Tulis `docs/deploy/azure-demo.md`**

Isi minimal: URL aplikasi, akun demo (admin + penyewa), daftar App Settings, perintah `az webapp restart`, cara melihat log (`az webapp log tail`), cara masuk SSH (`az webapp ssh`), dan perintah teardown:

```bash
az group delete -n rg-kos-patra-demo --yes --no-wait
```

- [ ] **Step 6: Commit**

```bash
git add docs/deploy/azure-demo.md
git commit -m "docs: add azure demo runbook and teardown steps"
```

---

## Catatan eksekusi

- Azure CLI tidak terpasang di laptop; seluruh perintah `az` dijalankan di Azure Cloud Shell lewat portal.
- Bila `composer install` di image gagal karena memori saat build, tambahkan `COMPOSER_MEMORY_LIMIT=-1` sebagai `ENV` sebelum baris `composer install`.
- Bila App Service tidak bisa konek MySQL karena TLS, jalankan
  `az mysql flexible-server parameter set -g rg-kos-patra-demo -s kospatra-mysql -n require_secure_transport -v OFF`
  lalu restart web app. Ini hanya untuk demo; jangan dipakai di produksi.
- Setelah demo selesai, hapus resource group agar kredit berhenti terpakai.
