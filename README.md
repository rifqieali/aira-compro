# Website Company Profile PT Aira Sagara Abadi (ASA)

Website company profile PT Aira Sagara Abadi, Pandeglang, Banten, lengkap dengan panel admin. Panduan ini ditulis supaya seorang junior web developer bisa **memasang proyek di komputer sendiri** dan **men-deploy-nya ke hosting apa pun** (VPS, shared hosting/cPanel, atau platform terkelola) hanya dengan mengikuti langkahnya satu per satu.

## Daftar Isi

1. [Tentang proyek](#1-tentang-proyek)
2. [Kebutuhan sistem](#2-kebutuhan-sistem)
3. [Instalasi di komputer lokal](#3-instalasi-di-komputer-lokal)
4. [Mengelola konten dan data perusahaan](#4-mengelola-konten-dan-data-perusahaan)
5. [Pengaturan `.env`](#5-pengaturan-env)
6. [Sebelum deploy: hal yang wajib dipahami](#6-sebelum-deploy-hal-yang-wajib-dipahami)
7. [Deploy A: VPS (Ubuntu + Nginx)](#7-deploy-a-vps-ubuntu--nginx)
8. [Deploy B: Shared hosting / cPanel](#8-deploy-b-shared-hosting--cpanel)
9. [Deploy C: Platform terkelola (Laravel Cloud, Forge, Ploi, dll.)](#9-deploy-c-platform-terkelola-laravel-cloud-forge-ploi-dll)
10. [Checklist sebelum website tayang](#10-checklist-sebelum-website-tayang)
11. [Memperbarui website yang sudah live](#11-memperbarui-website-yang-sudah-live)
12. [Backup dan pemeliharaan](#12-backup-dan-pemeliharaan)
13. [Troubleshooting](#13-troubleshooting)
14. [Perintah yang sering dipakai](#14-perintah-yang-sering-dipakai)

---

## 1. Tentang proyek

**Teknologi:** Laravel 13, PHP 8.3+, Blade, Alpine.js, Tailwind CSS v4, Vite, Filament 5 (panel admin), Pest (pengujian). Database: SQLite untuk pengembangan, MySQL/MariaDB disarankan untuk produksi.

**Halaman publik**

| Alamat | Isi |
|---|---|
| `/` | Beranda: tiga lini usaha, ringkasan kemitraan ISP, tiga berita terbaru |
| `/tentang` | Profil, identitas badan hukum, kontak resmi |
| `/layanan` | Tiga lini layanan |
| `/kerja-sama-isp` | Skema kemitraan dan daftar paket (dari database) |
| `/pengajuan` | Formulir 2 mode: `?jenis=mitra` (kerja sama ISP) dan `?jenis=warga` (pendaftaran pemasangan) |
| `/berita`, `/berita/{slug}` | Daftar dan detail berita |
| `/robots.txt`, `/sitemap.xml` | Dibuat otomatis oleh aplikasi |

**Panel admin** di `/admin` (hanya akun admin): **Pengajuan Masuk** (kotak masuk formulir), **Berita**, **Paket ISP**, **Keterangan Paket** (tanggal berlaku, keterangan PPN, area layanan).

**Struktur folder yang perlu Anda kenal**

```text
app/Http/Controllers/     controller halaman publik
app/Filament/             resource dan halaman panel admin
app/Models/ app/Enums/    model data dan enum
config/asa.php            data perusahaan (alamat, telepon, email, jam kerja, dll.) dan pengaturan khusus ASA
database/migrations/      struktur tabel
database/seeders/         data awal (paket, berita contoh, admin)
resources/views/          tampilan Blade (pages/, home/, berita/, components/, layouts/, errors/)
resources/css/ resources/js/   sumber CSS (token desain) dan JS (Alpine)
public/images/ public/fonts/   foto, logo, dan font lokal
tests/                    pengujian otomatis
```

> Folder `aira-compro-dev-handoff/` (dokumen desain) hanya ada di komputer pemilik repo dan **tidak** ikut repository.

---

## 2. Kebutuhan sistem

| Kebutuhan | Versi | Keterangan |
|---|---|---|
| PHP | **8.3 atau lebih baru** | Cek dengan `php -v` |
| Composer | 2.x | Pengelola paket PHP, cek `composer -V` |
| Node.js + npm | **20.19+ atau 22.12+** | Hanya untuk membangun CSS/JS (`npm run build`). Server produksi tidak wajib punya Node jika aset dibangun di komputer lain (lihat bagian 8) |
| Git | terbaru | Untuk mengambil kode |
| Database | SQLite (lokal) atau MySQL 8 / MariaDB 10.6+ (produksi) | |
| Web server | Nginx atau Apache | Dokumen root **harus** menunjuk ke folder `public/` |

**Ekstensi PHP yang harus aktif:** `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `iconv`, `intl`, `json`, `libxml`, `mbstring`, `openssl`, `pcre`, `pdo` + `pdo_mysql` (atau `pdo_sqlite`), `phar`, `session`, `simplexml`, `tokenizer`, `xml`, `xmlreader`, `xmlwriter`, `zip`.

Cek ekstensi yang aktif: `php -m`. Cek apakah semua kebutuhan Composer terpenuhi: `composer check-platform-reqs`.

---

## 3. Instalasi di komputer lokal

Ikuti urutan ini. Jalankan semua perintah dari dalam folder proyek.

### 3.1 Ambil kode dan pasang dependensi

```bash
git clone https://github.com/rifqieali/aira-compro.git
cd aira-compro

composer install          # memasang paket PHP (termasuk Filament)
npm install               # memasang paket JS (Alpine, Vite, Tailwind)
```

### 3.2 Siapkan file `.env`

```bash
cp .env.example .env
php artisan key:generate  # mengisi APP_KEY otomatis
```

Buka `.env` dan isi akun admin awal (**sebelum** menjalankan seeder pada langkah 3.3):

```dotenv
ADMIN_EMAIL=admin@contoh.test
ADMIN_PASSWORD=isi-kata-sandi-yang-kuat
```

> Jika `ADMIN_EMAIL` atau `ADMIN_PASSWORD` kosong, akun admin tidak dibuat dan seeder hanya menampilkan peringatan.

### 3.3 Siapkan database

Cara termudah di lokal adalah SQLite (sudah menjadi bawaan `.env.example`):

```bash
touch database/database.sqlite          # Windows PowerShell: New-Item database/database.sqlite
php artisan migrate --seed              # membuat tabel + mengisi data contoh
```

Data contoh yang dibuat: 3 paket Wifi Dukodu, keterangan paket, 3 berita terbit + 1 draf, 6 pengajuan contoh, dan akun admin dari `.env`.

Ingin memakai MySQL di lokal? Buat database kosong, lalu ubah di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aira_compro
DB_USERNAME=root
DB_PASSWORD=
```

Kemudian jalankan `php artisan migrate --seed`.

### 3.4 Tautkan folder upload

Gambar sampul berita yang diunggah lewat admin disimpan di `storage/app/public`. Agar bisa diakses browser:

```bash
php artisan storage:link
```

### 3.5 Jalankan

```bash
composer run dev
```

Perintah ini menjalankan server Laravel, antrean (queue), penampil log (Pail), dan Vite sekaligus. Jika tampilannya bermasalah di terminal Anda, buka **dua terminal** dan jalankan:

```bash
php artisan serve        # terminal 1, alamat http://localhost:8000
npm run dev              # terminal 2, Vite untuk CSS/JS
```

Buka:

- Website: <http://localhost:8000>
- Admin: <http://localhost:8000/admin> (login dengan `ADMIN_EMAIL` dan `ADMIN_PASSWORD`)
- Galeri komponen UI (hanya saat `APP_ENV=local`): <http://localhost:8000/_styleguide>

> **Login admin berputar-putar di Safari?** `.env.example` memakai `SESSION_SECURE_COOKIE=true` (untuk produksi). Beberapa browser menolak cookie aman di `http://`. Di lokal ubah menjadi `SESSION_SECURE_COOKIE=false`.

### 3.6 Menjalankan tes dan pemeriksa gaya kode

```bash
composer test                      # semua tes (memakai database SQLite sementara di memori)
vendor/bin/pint                    # merapikan gaya kode PHP
npm run build                      # memastikan CSS/JS bisa dibangun
```

Tes tidak memerlukan pengaturan database tambahan.

---

## 4. Mengelola konten dan data perusahaan

| Yang ingin diubah | Cara |
|---|---|
| Berita (judul, isi Markdown, sampul, status Draf/Terbit) | Admin → **Berita** |
| Paket Wifi (nama, harga, kapasitas, kecepatan, urutan, aktif/nonaktif) | Admin → **Paket ISP** |
| Label contoh paket, keterangan PPN, tanggal berlaku, area layanan | Admin → **Keterangan Paket** |
| Melihat pengajuan dari formulir | Admin → **Pengajuan Masuk** |
| Alamat, telepon, email, Instagram, jam operasional, nama direktur, NIB | Edit `config/asa.php` (lalu deploy ulang, atau jalankan `php artisan config:clear` jika config di-cache) |
| Teks halaman Tentang, Layanan, Beranda, dan Kerja Sama ISP | Edit file di `resources/views/pages/` dan `resources/views/home/` |
| Foto dan logo | Ganti file di `public/images/` dengan nama file yang sama (foto 16:9 disarankan 1376×768) |
| Menyembunyikan bilah "Pratinjau Desain Website" dan keterangan "Ilustrasi contoh" | Set `ASA_SHOW_PREVIEW_NOTICE=false` di `.env` |

> Data di `config/asa.php` saat ini adalah **contoh** dan harus dikonfirmasi klien sebelum tayang.

Aturan isi yang tidak boleh dilanggar: nama *Wifi Dukodu* dan *PT Trans Hybrid Communication* hanya sebagai teks (tanpa logo), tidak boleh ada klaim izin Kominfo, dan area layanan Wifi Dukodu hanya Kecamatan Banjarsari, Kabupaten Lebak. Pengujian otomatis ikut memeriksa hal ini.

---

## 5. Pengaturan `.env`

File `.env` berisi rahasia dan pengaturan yang berbeda untuk tiap lingkungan. **Jangan pernah** meng-commit `.env` ke Git (sudah diabaikan oleh `.gitignore`).

| Variabel | Lokal | Produksi | Penjelasan |
|---|---|---|---|
| `APP_ENV` | `local` | `production` | Lingkungan aplikasi |
| `APP_DEBUG` | `true` | **`false`** | Jangan pernah `true` di produksi (membocorkan informasi) |
| `APP_KEY` | dari `key:generate` | dari `key:generate` | Kunci enkripsi. Jangan diubah setelah live karena sesi lama menjadi tidak valid |
| `APP_URL` | `http://localhost:8000` | `https://domainanda.co.id` | Dipakai untuk tautan, sitemap, canonical, dan URL gambar unggahan. **Harus sama persis dengan domain** |
| `APP_LOCALE` | `id` | `id` | Bahasa dan format tanggal |
| `DB_CONNECTION` | `sqlite` | `mysql` | |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | – | dari hosting | Data koneksi MySQL |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | `database` | `database` | Memakai tabel database (sudah dibuat oleh migrasi) |
| `SESSION_SECURE_COOKIE` | `false` jika perlu | `true` | **Hanya jika website memakai HTTPS** |
| `SESSION_ENCRYPT`, `SESSION_HTTP_ONLY`, `SESSION_SAME_SITE` | | `true`, `true`, `lax` | Pengamanan sesi, biarkan seperti di `.env.example` |
| `LOG_LEVEL` | `debug` | `warning` | Tingkat detail log |
| `MAIL_MAILER` | `log` | `smtp` | `log` hanya menulis email ke `storage/logs`. Produksi isi SMTP asli |
| `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_SCHEME` | – | dari penyedia email | Contoh: SMTP hosting, Brevo, Mailgun |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | | `noreply@domainanda.co.id` | Alamat pengirim, sebaiknya di domain Anda |
| `ASA_SHOW_PREVIEW_NOTICE` | `true` | `false` saat tayang | Menampilkan bilah pratinjau dan keterangan "Ilustrasi contoh" |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | diisi | diisi, **dihapus setelah seeding** | Akun admin awal untuk `AdminUserSeeder` |
| `ADMIN_NOTIFY_EMAIL` | kosong | email admin ASA | Penerima email setiap ada pengajuan baru. Kosong = tidak ada email |
| `WA_WEBHOOK_URL` | kosong | opsional | URL webhook WhatsApp gateway. Kosong = nonaktif |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | kosong | dari Cloudflare | Anti-spam. Kosong = verifikasi dilewati (aman hanya untuk lokal) |

**Membuat kunci Turnstile (gratis):** masuk ke dashboard Cloudflare → *Turnstile* → *Add widget* → isi nama dan domain website → salin *Site Key* dan *Secret Key* ke `.env`.

---

## 6. Sebelum deploy: hal yang wajib dipahami

Tujuh hal ini berlaku di **semua** jenis hosting. Sebagian besar masalah deploy berasal dari salah satu di antaranya.

1. **Dokumen root harus folder `public/`.** Bukan folder proyek. Jika salah, file `.env` dan kode Anda bisa diunduh orang lain. Di shared hosting yang tidak bisa mengubah dokumen root, ikuti [skema khusus di bagian 8](#8-deploy-b-shared-hosting--cpanel).
2. **CSS/JS harus dibangun dulu** dengan `npm run build` (menghasilkan `public/build/`). Folder ini **tidak ada di Git**. Bangun di server (jika ada Node.js) atau di komputer Anda lalu upload.
3. **Aset panel admin (Filament)** dibuat otomatis oleh `composer install` (lewat perintah `filament:upgrade`) ke `public/js/filament`, `public/css/filament`, dan `public/fonts/filament`. Folder ini juga tidak ada di Git. Jika Anda meng-upload manual lewat FTP, ketiganya wajib ikut di-upload.
4. **Hapus file `public/hot`** bila ada di server. File ini muncul saat `npm run dev` berjalan dan membuat website mencari CSS/JS ke server pengembangan, sehingga tampilan rusak.
5. **Migrasi database:** `php artisan migrate --force` membuat semua tabel, termasuk tabel sesi, cache, dan antrean.
6. **Data awal untuk produksi.** Jangan menjalankan `php artisan db:seed` penuh di produksi, karena ikut membuat 6 pengajuan palsu dan berita contoh. Jalankan seeder yang dibutuhkan saja:

   ```bash
   php artisan db:seed --class=IspPackageSeeder --force
   php artisan db:seed --class=IspPackageSettingSeeder --force
   php artisan db:seed --class=AdminUserSeeder --force      # membaca ADMIN_EMAIL dan ADMIN_PASSWORD dari .env
   ```

   `ArticleSeeder` (3 berita contoh) boleh dijalankan jika Anda ingin berita contoh untuk presentasi. Setelah akun admin terbuat, **hapus `ADMIN_PASSWORD` dari `.env`**.
7. **Antrean (queue).** Email/webhook notifikasi pengajuan masuk ke antrean database dan baru terkirim jika ada *worker* yang berjalan (`php artisan queue:work`). Tanpa worker, pengajuan tetap tersimpan, tetapi notifikasi tidak terkirim. Alternatif paling sederhana adalah `QUEUE_CONNECTION=sync` (notifikasi dikirim langsung saat formulir dikirim; kegagalan hanya dicatat di log dan tidak mengganggu pengunjung).

Selain itu pastikan folder `storage/` dan `bootstrap/cache/` **bisa ditulis** oleh web server, dan jalankan `php artisan storage:link` agar gambar unggahan tampil.

---

## 7. Deploy A: VPS (Ubuntu + Nginx)

Contoh ini memakai Ubuntu 24.04 (sudah membawa PHP 8.3), domain `contoh.co.id`, dan folder `/var/www/aira-compro`. Ganti sesuai kebutuhan. Domain harus sudah diarahkan (DNS record **A**) ke IP VPS.

### 7.1 Pasang perangkat lunak

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server git unzip curl supervisor \
  php8.3-fpm php8.3-cli php8.3-mysql php8.3-xml php8.3-mbstring php8.3-curl \
  php8.3-zip php8.3-intl php8.3-gd php8.3-bcmath

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node.js 22 (untuk membangun CSS/JS)
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs
```

Ubuntu 22.04 atau lebih lama tidak membawa PHP 8.3. Tambahkan dulu repositori `ppa:ondrej/php` (`sudo add-apt-repository ppa:ondrej/php`).

### 7.2 Buat database MySQL

```bash
sudo mysql
```

```sql
CREATE DATABASE aira_compro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'aira'@'localhost' IDENTIFIED BY 'GANTI_DENGAN_KATA_SANDI_KUAT';
GRANT ALL PRIVILEGES ON aira_compro.* TO 'aira'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 7.3 Ambil kode dan pasang

```bash
sudo mkdir -p /var/www/aira-compro
sudo chown $USER:$USER /var/www/aira-compro
git clone https://github.com/rifqieali/aira-compro.git /var/www/aira-compro
cd /var/www/aira-compro

composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
```

Jika repository privat, gunakan *deploy key* SSH atau *personal access token* GitHub saat `git clone`.

### 7.4 Atur `.env`

```bash
cp .env.example .env
php artisan key:generate
nano .env
```

Isi minimal untuk produksi:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://contoh.co.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aira_compro
DB_USERNAME=aira
DB_PASSWORD=GANTI_DENGAN_KATA_SANDI_KUAT

LOG_LEVEL=warning

MAIL_MAILER=smtp
MAIL_HOST=smtp.penyedia-email.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=noreply@contoh.co.id

ADMIN_EMAIL=admin@contoh.co.id
ADMIN_PASSWORD=kata-sandi-admin-yang-kuat
ADMIN_NOTIFY_EMAIL=admin@contoh.co.id
TURNSTILE_SITE_KEY=...
TURNSTILE_SECRET_KEY=...
```

### 7.5 Database, izin folder, dan optimasi

```bash
php artisan migrate --force
php artisan db:seed --class=IspPackageSeeder --force
php artisan db:seed --class=IspPackageSettingSeeder --force
php artisan db:seed --class=AdminUserSeeder --force
php artisan storage:link

# izinkan web server (www-data) menulis ke storage dan cache
sudo chgrp -R www-data storage bootstrap/cache
sudo chmod -R ug+rwx storage bootstrap/cache

nano .env                       # hapus ADMIN_PASSWORD setelah akun admin terbuat

php artisan optimize            # cache config, route, view
php artisan filament:optimize   # cache komponen Filament
```

### 7.6 Konfigurasi Nginx

```bash
sudo nano /etc/nginx/sites-available/aira-compro
```

```nginx
server {
    listen 80;
    server_name contoh.co.id www.contoh.co.id;
    root /var/www/aira-compro/public;
    index index.php;
    charset utf-8;
    client_max_body_size 10M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    # blokir file tersembunyi (.env, .git), kecuali .well-known untuk SSL
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan dan uji:

```bash
sudo ln -s /etc/nginx/sites-available/aira-compro /etc/nginx/sites-enabled/
sudo nginx -t                    # harus menampilkan "syntax is ok"
sudo systemctl reload nginx
```

> `/robots.txt` dan `/sitemap.xml` dilayani oleh aplikasi lewat `try_files`, jadi tidak perlu aturan khusus.

Jika mengunggah gambar lebih dari 2 MB ditolak server, naikkan di `/etc/php/8.3/fpm/php.ini`: `upload_max_filesize = 8M` dan `post_max_size = 10M`, lalu `sudo systemctl restart php8.3-fpm`. (Aplikasi sendiri membatasi sampul berita 2 MB.)

### 7.7 HTTPS gratis dengan Let's Encrypt

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d contoh.co.id -d www.contoh.co.id
```

Pastikan `APP_URL` berawalan `https://` dan `SESSION_SECURE_COOKIE=true`, lalu `php artisan optimize` ulang.

### 7.8 Menjalankan antrean dengan Supervisor

```bash
sudo nano /etc/supervisor/conf.d/aira-queue.conf
```

```ini
[program:aira-queue]
command=php /var/www/aira-compro/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
autostart=true
autorestart=true
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/aira-compro/storage/logs/queue.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl status          # aira-queue harus RUNNING
```

### 7.9 Cek hasilnya

Buka `https://contoh.co.id` (website), `https://contoh.co.id/admin` (login admin), kirim satu pengajuan contoh, lalu pastikan email notifikasi masuk dan data muncul di **Pengajuan Masuk**.

---

## 8. Deploy B: Shared hosting / cPanel

Shared hosting biasanya punya batasan: dokumen root tetap `public_html`, kadang tanpa SSH, kadang tanpa Node.js. Pilih skenario sesuai hosting Anda.

### 8.0 Persiapan umum di cPanel

1. Buka **MultiPHP Manager** (atau *Select PHP Version*) dan pilih PHP **8.3+** untuk domain Anda.
2. Di *Select PHP Version → Extensions*, aktifkan ekstensi dari [bagian 2](#2-kebutuhan-sistem) (terutama `intl`, `zip`, `mbstring`, `curl`, `pdo_mysql`, `fileinfo`).
3. Buat database: **MySQL Databases** → buat database, buat user, tambahkan user ke database dengan *All Privileges*. Catat nama database, user, dan sandi (biasanya berawalan nama akun cPanel).
4. Aktifkan SSL: **SSL/TLS Status** → jalankan *AutoSSL* untuk domain.

### 8.1 Skema folder (penting)

Letakkan aplikasi **di luar** `public_html` agar `.env` dan kode tidak bisa diunduh:

```text
/home/USERCPANEL/
├── aira-compro/        <- seluruh proyek (app, vendor, .env, storage, ...)
└── public_html/        <- hanya isi folder public/ dari proyek
```

**Pilihan 1 (paling mudah):** jika cPanel mengizinkan mengubah dokumen root domain/subdomain (menu *Domains → Manage → Document Root*), arahkan ke `/home/USERCPANEL/aira-compro/public`. Selesai, lanjut ke 8.2.

**Pilihan 2:** dokumen root tidak bisa diubah (umum untuk domain utama). Salin **isi** folder `public/` proyek ke `public_html/` (termasuk `.htaccess`, `build/`, `images/`, `fonts/`, `css/`, `js/`, `favicon.ico`, `index.php`), lalu edit `public_html/index.php` agar menunjuk ke folder proyek:

```php
// ganti baris-baris berikut (sesuaikan nama folder proyek)
if (file_exists($maintenance = __DIR__.'/../aira-compro/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../aira-compro/vendor/autoload.php';

$app = require_once __DIR__.'/../aira-compro/bootstrap/app.php';
```

Konsekuensi Pilihan 2: setiap kali `public/build`, `public/js/filament`, atau `public/css/filament` berubah (deploy ulang atau update Filament), salin ulang ke `public_html/`.

### 8.2 Skenario B1: hosting punya SSH atau Terminal cPanel

Masuk lewat SSH (atau menu *Terminal* di cPanel), lalu:

```bash
cd ~
git clone https://github.com/rifqieali/aira-compro.git
cd aira-compro

php -v                                             # pastikan 8.3+; jika tidak, pakai path PHP 8.3 (lihat tips di bawah)
composer install --no-dev --optimize-autoloader    # jika composer tidak ada: lihat tips
cp .env.example .env
php artisan key:generate
nano .env                                          # isi seperti bagian 5 dan 7.4 (DB dari cPanel!)

php artisan migrate --force
php artisan db:seed --class=IspPackageSeeder --force
php artisan db:seed --class=IspPackageSettingSeeder --force
php artisan db:seed --class=AdminUserSeeder --force
php artisan storage:link
php artisan optimize
php artisan filament:optimize
```

Jika hosting tidak punya Node.js, bangun CSS/JS di komputer Anda (`npm ci && npm run build`) lalu upload folder `public/build` ke server (lewat File Manager/FTP).

**Tips:**

- Banyak hosting memakai beberapa versi PHP. Pakai path lengkap, misalnya `/opt/cpanel/ea-php83/root/usr/bin/php artisan migrate --force` atau `/usr/local/bin/ea-php83`. Cari dengan `ls /opt/cpanel | grep php`.
- Composer tidak terpasang? Unduh: `curl -sS https://getcomposer.org/installer | php`, lalu pakai `php composer.phar install --no-dev --optimize-autoloader`.
- Hapus `ADMIN_PASSWORD` dari `.env` setelah akun admin dibuat.
- `php artisan storage:link` gagal karena symlink diblokir? Lihat 8.4.

### 8.3 Skenario B2: tanpa SSH dan tanpa Node.js (upload manual)

Semua pembangunan dilakukan di **komputer Anda**, hasilnya di-upload.

**Langkah 1. Siapkan paket di komputer Anda**

```bash
git clone https://github.com/rifqieali/aira-compro.git
cd aira-compro
composer install --no-dev --optimize-autoloader     # membuat vendor/ dan aset Filament
npm ci
npm run build                                       # membuat public/build/
php artisan key:generate --show                     # SALIN hasilnya (base64:...) untuk APP_KEY
```

Pastikan **tidak ada** file `public/hot`. Jika ada, hapus.

**Langkah 2. Siapkan database lewat phpMyAdmin**

Server tanpa SSH tidak bisa menjalankan `php artisan migrate`, jadi tabel dibuat di komputer Anda lalu diimpor:

1. Siapkan MySQL lokal (XAMPP, Laragon, atau Docker) dan buat database kosong, misalnya `aira_compro`.
2. Di `.env` lokal arahkan `DB_CONNECTION=mysql` ke database tersebut, isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD`.
3. Jalankan:

   ```bash
   php artisan migrate --force
   php artisan db:seed --class=IspPackageSeeder --force
   php artisan db:seed --class=IspPackageSettingSeeder --force
   php artisan db:seed --class=AdminUserSeeder --force
   ```
4. Ekspor database (phpMyAdmin lokal → *Export* → format SQL, atau `mysqldump -u root aira_compro > aira_compro.sql`).
5. Di cPanel buka **phpMyAdmin**, pilih database hosting, klik *Import*, dan pilih file `.sql` tadi.

**Langkah 3. Upload**

1. Buat arsip ZIP berisi seluruh proyek, **tanpa**: `.git`, `node_modules`, `tests`, `.env`, `public/hot`.
2. Di cPanel **File Manager**, unggah ZIP ke `/home/USERCPANEL/`, lalu *Extract* sehingga terbentuk `/home/USERCPANEL/aira-compro/`.
3. Terapkan skema folder 8.1 (Pilihan 1 atau 2).
4. Buat file `.env` di `/home/USERCPANEL/aira-compro/` (tombol *+ File* → `.env` → *Edit*). Salin isi `.env.example` lalu sesuaikan:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:HASIL_DARI_LANGKAH_1
   APP_URL=https://contoh.co.id
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=akuncpanel_aira
   DB_USERNAME=akuncpanel_user
   DB_PASSWORD=...
   QUEUE_CONNECTION=sync
   MAIL_MAILER=smtp
   ...
   ```

   (`QUEUE_CONNECTION=sync` karena tanpa SSH sulit menjalankan worker. Lihat 8.5 jika ingin antrean.)
5. Pastikan `storage/` dan `bootstrap/cache/` berizin **775** (File Manager → klik kanan → *Change Permissions*), termasuk subfolder di dalamnya.
6. Buat tautan folder upload (8.4).

> Tanpa SSH, perintah seperti `config:cache` tidak bisa dijalankan. Itu tidak masalah: website tetap berjalan, hanya sedikit lebih lambat. Jangan upload file `bootstrap/cache/config.php` dari komputer Anda karena berisi path komputer Anda.

### 8.4 Membuat tautan `storage` tanpa `artisan storage:link`

Gambar sampul berita membutuhkan tautan `public/storage` → `storage/app/public`.

- **Dengan SSH:** `php artisan storage:link` (jika memakai Pilihan 2 di 8.1, buat tautan di `public_html`, lihat di bawah).
- **Tanpa SSH:** buat *Cron Job* sekali jalan di cPanel (**Cron Jobs**), pilih *Once Per Minute*, isi perintah berikut (sesuaikan path), tunggu semenit, lalu **hapus cron job tersebut**:

  Pilihan 1 (dokumen root = `aira-compro/public`):

  ```bash
  ln -s /home/USERCPANEL/aira-compro/storage/app/public /home/USERCPANEL/aira-compro/public/storage
  ```

  Pilihan 2 (dokumen root = `public_html`):

  ```bash
  ln -s /home/USERCPANEL/aira-compro/storage/app/public /home/USERCPANEL/public_html/storage
  ```

- Hosting yang melarang symlink: unggah gambar sampul manual ke folder `public_html/storage/articles/` (buat sendiri) dan salin ulang tiap ada gambar baru. Ini cadangan terakhir.

### 8.5 Antrean di shared hosting

Jika SSH ada, atau hosting menyediakan **Cron Jobs**, antrean bisa dijalankan tiap menit (ganti `QUEUE_CONNECTION=database`):

```bash
* * * * * cd /home/USERCPANEL/aira-compro && /opt/cpanel/ea-php83/root/usr/bin/php artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1
```

Jika cron tidak tersedia, biarkan `QUEUE_CONNECTION=sync`.

### 8.6 Hosting dengan Apache

Folder `public/` sudah membawa `.htaccess` untuk Apache. Pastikan `mod_rewrite` aktif (default di hampir semua hosting) dan file `.htaccess` ikut ter-upload (file berawalan titik sering tersembunyi di File Manager: aktifkan *Show Hidden Files*).

---

## 9. Deploy C: Platform terkelola (Laravel Cloud, Forge, Ploi, dll.)

Platform seperti **Laravel Cloud**, **Laravel Forge**, **Ploi**, **Railway**, atau **Render** mengotomatiskan sebagian besar langkah di atas. Yang perlu Anda siapkan tetap sama:

| Yang diminta platform | Isi |
|---|---|
| Versi PHP | 8.3 atau lebih baru |
| Dokumen root / *web directory* | `public` |
| Build command | `composer install --no-dev --optimize-autoloader && npm ci && npm run build` |
| Deploy command | `php artisan migrate --force && php artisan optimize && php artisan filament:optimize` |
| Environment variables | Semua variabel di [bagian 5](#5-pengaturan-env) kolom produksi (`APP_KEY` dibuat dengan `php artisan key:generate --show`) |
| Database | Buat MySQL dari platform, isi `DB_*` |
| Penyimpanan unggahan | Folder `storage/app/public` harus **persisten** (disk/volume), atau gambar sampul hilang setiap deploy. Jalankan `php artisan storage:link` sekali |
| Worker antrean | Proses `php artisan queue:work --sleep=3 --tries=3 --max-time=3600` (Forge: *Queue*; Cloud: *Background process*) |
| Data awal | Jalankan sekali: tiga perintah `db:seed --class=...` dari bagian 6 |

**Di belakang proxy atau CDN (Cloudflare, load balancer):** aplikasi perlu mempercayai proxy supaya mengenali HTTPS dan IP pengunjung dengan benar (IP dipakai untuk pembatasan 5 pengajuan per menit). Jika Anda melihat tautan `http://` padahal situs HTTPS, atau semua pengunjung terlihat berasal dari satu IP, tambahkan di `bootstrap/app.php` pada bagian `withMiddleware`:

```php
$middleware->trustProxies(at: '*');   // atau daftar IP proxy Anda
```

Ini perubahan kode, jadi lakukan lewat Git dan deploy seperti biasa.

---

## 10. Checklist sebelum website tayang

Centang semuanya sebelum mengumumkan website.

**Server dan keamanan**

- [ ] `APP_ENV=production` dan `APP_DEBUG=false`
- [ ] `APP_URL` memakai `https://` dan sama dengan domain sebenarnya
- [ ] HTTPS aktif, `SESSION_SECURE_COOKIE=true`
- [ ] Dokumen root = `public/`; `https://domain/.env` mengembalikan **404/403**
- [ ] `ADMIN_PASSWORD` dihapus dari `.env`; sandi admin kuat dan hanya dipegang pengelola
- [ ] File `public/hot` tidak ada
- [ ] Backup database terjadwal (bagian 12)

**Fungsi**

- [ ] Halaman `/`, `/tentang`, `/layanan`, `/kerja-sama-isp`, `/berita`, `/pengajuan` terbuka tanpa error dan tampil lengkap (CSS, font, gambar)
- [ ] Login `/admin` berhasil; menambah berita dengan gambar sampul tampil di `/berita`
- [ ] Kirim satu pengajuan uji **mitra** dan satu **warga**: tersimpan di **Pengajuan Masuk**, email masuk ke `ADMIN_NOTIFY_EMAIL`
- [ ] Turnstile terpasang (widget muncul di formulir) dan kunci Cloudflare terisi
- [ ] `/robots.txt` memuat `Disallow: /admin`, `/sitemap.xml` memuat halaman publik
- [ ] Alamat `/up` mengembalikan 200 (bisa dipakai layanan *uptime monitor* seperti UptimeRobot)
- [ ] Alamat yang tidak ada (misalnya `/asal-asalan`) menampilkan halaman 404 bertema ASA
- [ ] Worker antrean berjalan (atau `QUEUE_CONNECTION=sync`)

**Konten (menunggu konfirmasi klien)**

- [ ] `ASA_SHOW_PREVIEW_NOTICE=false` (bilah pratinjau dan "Ilustrasi contoh" hilang)
- [ ] Data di `config/asa.php` diganti data resmi: nama badan hukum, alamat, direktur, NIB/NPWP, telepon/WhatsApp, email, Instagram, jam operasional
- [ ] Paket, kecepatan, tanggal berlaku, dan keterangan PPN sesuai data klien (Admin → Paket ISP dan Keterangan Paket)
- [ ] Teks Skema Kerja Sama ISP, Pengadaan Laptop & Komputer, dan IT Outsourcing sesuai klien
- [ ] Logo dan foto resmi menggantikan foto contoh di `public/images/`
- [ ] Berita awal beserta izin penerbit (jika mengutip media lain)

---

## 11. Memperbarui website yang sudah live

### Di VPS atau SSH (semi-otomatis)

Simpan sebagai `deploy.sh` di server, beri izin `chmod +x deploy.sh`, jalankan setiap ada versi baru di cabang `main`:

```bash
#!/bin/bash
set -e
cd /var/www/aira-compro

php artisan down --retry=60          # tampilkan halaman maintenance

git pull origin main
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build

php artisan migrate --force          # menjalankan migrasi baru (jika ada)
php artisan optimize:clear
php artisan optimize
php artisan filament:optimize
php artisan queue:restart            # worker memuat kode terbaru

php artisan up
```

> Jika `set -e` menghentikan skrip di tengah jalan, website tetap dalam mode maintenance. Perbaiki masalahnya lalu jalankan `php artisan up`.

### Tanpa SSH (upload manual)

1. Di komputer Anda: `git pull`, `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`.
2. Upload ulang file yang berubah. Setidaknya `app/`, `config/`, `database/`, `resources/`, `routes/`, `public/build/`, `vendor/` (jika dependensi berubah). **Jangan menimpa** `.env` dan `storage/`.
3. Jika ada migrasi baru, jalankan di database lokal lalu terapkan perubahan strukturnya ke phpMyAdmin hosting (atau minta bantuan hosting menjalankan `php artisan migrate --force`).

### Rollback

```bash
php artisan down
git log --oneline -5                 # cari commit yang stabil
git checkout <commit-stabil>
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan optimize:clear && php artisan optimize
php artisan up
```

Jika versi yang gagal sudah menjalankan migrasi, pulihkan database dari backup (bagian 12). **Jangan** menjalankan `migrate:rollback` atau `migrate:fresh` di produksi tanpa backup, karena data hilang.

---

## 12. Backup dan pemeliharaan

**Yang perlu dicadangkan:** (1) database, (2) folder `storage/app/public` (gambar unggahan), (3) file `.env`.

```bash
# database MySQL
mysqldump -u aira -p aira_compro > backup-$(date +%F).sql

# gambar unggahan
tar -czf storage-$(date +%F).tar.gz storage/app/public
```

Jadwalkan harian lewat cron (VPS: `crontab -e`; cPanel: *Cron Jobs*), simpan salinan di luar server, dan **uji pemulihan** sesekali. Di shared hosting, aktifkan juga fitur *Backup* dari penyedia hosting.

**Log:** `storage/logs/laravel.log`. Periksa saat ada keluhan. Atur `LOG_LEVEL=warning` agar file tidak membengkak, dan hapus atau putar (rotate) log lama secara berkala.

**Mode maintenance manual:** `php artisan down` (aktif) dan `php artisan up` (nonaktif).

**Update keamanan:** jalankan `composer update` di komputer pengembangan secara berkala, uji dengan `composer test`, lalu deploy lewat Git.

---

## 13. Troubleshooting

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| **Halaman 500 / layar putih** | `.env` salah, izin folder, versi PHP lama | Lihat `storage/logs/laravel.log`. Sementara boleh set `APP_DEBUG=true` untuk melihat pesan, **kembalikan ke `false`** setelahnya. Cek `php -v` ≥ 8.3 |
| **"No application encryption key has been specified"** | `APP_KEY` kosong | `php artisan key:generate` (atau isi `APP_KEY` manual), lalu `php artisan config:clear` |
| **Tampilan polos tanpa CSS / error "Unable to locate file in Vite manifest"** | `public/build` belum ada atau belum di-upload; atau ada `public/hot` | Jalankan `npm run build` dan upload `public/build`; hapus `public/hot` |
| **Panel admin tampil rusak (tanpa gaya)** | Aset Filament belum ada | `php artisan filament:upgrade` (atau `composer install`); jika upload manual, upload `public/js/filament`, `public/css/filament`, `public/fonts/filament` |
| **Gambar sampul berita tidak muncul** | Tautan `storage` belum dibuat, atau `APP_URL` salah | `php artisan storage:link` (lihat 8.4) dan periksa `APP_URL` |
| **"419 Page Expired" saat login atau kirim formulir** | Cookie sesi tidak tersimpan: `SESSION_SECURE_COOKIE=true` padahal situs `http://`, domain salah, `storage/` tidak bisa ditulis | Aktifkan HTTPS atau set `SESSION_SECURE_COOKIE=false` sementara; cek izin `storage/`; kosongkan cache browser |
| **Login admin berhasil tapi kembali ke halaman login** | Sama seperti di atas, atau `APP_URL` tidak cocok dengan domain | Samakan `APP_URL` dengan domain, cek HTTPS dan cookie |
| **403 Forbidden di `/admin`** | Akun belum berstatus admin | Jalankan `AdminUserSeeder` dengan `ADMIN_EMAIL` akun tersebut, atau set kolom `is_admin=1` pada tabel `users` |
| **Tidak bisa login karena tidak ada akun** | `ADMIN_EMAIL`/`ADMIN_PASSWORD` kosong saat seeder dijalankan | Isi keduanya di `.env`, jalankan `php artisan config:clear` lalu `php artisan db:seed --class=AdminUserSeeder --force` |
| **"SQLSTATE ... Access denied" / koneksi database gagal** | Kredensial salah, `DB_HOST` salah | Cek `DB_*`. Di cPanel nama database dan user berawalan nama akun. Biasanya `DB_HOST=localhost` atau `127.0.0.1` |
| **"SQLSTATE ... Base table or view not found"** | Migrasi belum dijalankan | `php artisan migrate --force` |
| **Perubahan `.env` atau `config/asa.php` tidak berpengaruh** | Config di-cache | `php artisan config:clear` (lalu `php artisan optimize` lagi) |
| **Perubahan tampilan tidak muncul** | View di-cache | `php artisan view:clear` atau `php artisan optimize:clear` |
| **"Class ... not found" setelah upload** | Autoload tidak ter-update | `composer dump-autoload -o`; jika upload manual pastikan folder `vendor/` terbaru ikut ter-upload |
| **Email notifikasi pengajuan tidak terkirim** | Worker antrean mati, SMTP salah, `ADMIN_NOTIFY_EMAIL` kosong | Cek `ADMIN_NOTIFY_EMAIL`, `MAIL_*`, status worker (`sudo supervisorctl status`), tabel `failed_jobs`, dan `storage/logs/laravel.log`. Alternatif: `QUEUE_CONNECTION=sync` |
| **Formulir selalu menolak dengan "Verifikasi keamanan gagal"** | Kunci Turnstile salah atau domain belum didaftarkan di widget | Periksa kedua kunci dan daftar domain di dashboard Cloudflare. Kosongkan kunci hanya untuk pengujian lokal |
| **"429 Terlalu banyak percobaan"** | Batas 5 pengajuan/menit dan 20/jam per IP terlampaui | Tunggu. Jika semua pengunjung terhitung satu IP (di belakang proxy), lihat bagian 9 tentang `trustProxies` |
| **Upload gambar ditolak** | Ukuran lebih dari 2 MB atau bukan JPG/PNG/WebP, atau batas PHP/Nginx terlalu kecil | Perkecil gambar; naikkan `upload_max_filesize`, `post_max_size`, dan `client_max_body_size` |
| **`/robots.txt` atau `/sitemap.xml` 404 di Nginx** | Aturan `try_files` belum sesuai | Pakai konfigurasi di 7.6 |
| **Tanggal tampil berbahasa Inggris** | `APP_LOCALE` bukan `id` | Set `APP_LOCALE=id` dan `php artisan config:clear` |
| **"Permission denied" pada `storage/logs`** | Pemilik file berbeda dari web server | `sudo chgrp -R www-data storage bootstrap/cache && sudo chmod -R ug+rwx storage bootstrap/cache` |

Jika masih buntu: baca pesan terakhir di `storage/logs/laravel.log`, salin pesan galatnya, lalu cari di dokumentasi [Laravel](https://laravel.com/docs) atau [Filament](https://filamentphp.com/docs).

---

## 14. Perintah yang sering dipakai

| Tujuan | Perintah |
|---|---|
| Menjalankan lokal (server + antrean + log + Vite) | `composer run dev` |
| Server saja / Vite saja | `php artisan serve` / `npm run dev` |
| Membangun CSS/JS produksi | `npm run build` |
| Menjalankan tes | `composer test` atau `php artisan test --compact` |
| Merapikan kode PHP | `vendor/bin/pint` |
| Migrasi database | `php artisan migrate` (produksi: `--force`) |
| Reset database lokal + data contoh (**menghapus semua data!**) | `php artisan migrate:fresh --seed` |
| Daftar rute | `php artisan route:list` |
| Kosongkan semua cache | `php artisan optimize:clear` |
| Cache untuk produksi | `php artisan optimize && php artisan filament:optimize` |
| Proses antrean | `php artisan queue:work` |
| Restart worker setelah deploy | `php artisan queue:restart` |
| Tautan folder upload | `php artisan storage:link` |
| Info lingkungan aplikasi | `php artisan about` |

---

Kerangka aplikasi: [Laravel](https://laravel.com) (lisensi MIT) dan [Filament](https://filamentphp.com).
