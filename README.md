# Catatan Pak Wi

Aplikasi catatan pribadi berbasis Laravel — pengganti aplikasi catatan Google Apps Script + Spreadsheet. Mendukung Markdown, kategori, tag, pengingat, lampiran, mode gelap, PWA (bisa dipasang di HP), dan API berbasis token untuk input dari asisten.

> Versi Laravel yang dipakai: **13.x** (PHP 8.3). Data contoh: 62 catatan yang dimigrasikan dari Google Sheet lama, tersedia di `database/seeders/data/catatan-pak-wi.csv`.

## Fitur

- **Autentikasi** — daftar, masuk, keluar, dan profil (Laravel Breeze).
- **Catatan CRUD** — judul, isi Markdown (dirender dengan `league/commonmark`, termasuk *task list* menjadi checkbox), warna label, semat (pin), arsip, favorit (bintang).
- **Kategori & tag** — kategori dikelola pengguna dengan warna; tag dipisah koma dan bisa dipakai sebagai filter.
- **Pencarian & filter** — cari judul + isi; filter kategori, tag, dan status (aktif / disematkan / diarsipkan / sampah); urutan terbaru / terlama / judul.
- **Sampah (soft delete)** — catatan yang dihapus bisa dipulihkan atau dihapus permanen.
- **Pengingat** — `remind_at` per catatan; dasbor menampilkan pengingat mendatang; perintah `php artisan reminders:due` menampilkan pengingat yang sudah jatuh tempo atau jatuh tempo dalam 24 jam ke depan (`--hours=48` untuk mengubah jendela).
- **Lampiran** — unggah gambar/berkas per catatan (`storage/app/public`, jalankan `php artisan storage:link`) atau lampirkan lewat URL (disimpan URL-nya, ditampilkan pratinjau).
- **Checklist** — daftar tugas Markdown (`- [ ] ...`) dirender sebagai checkbox.
- **Dasbor** — jumlah total catatan, jumlah per kategori, pengingat mendatang, dan catatan terbaru.
- **Bagikan** — tautan publik bertanda tangan per catatan (berlaku 30 hari, bisa dicabut).
- **Ekspor** — unduh satu catatan sebagai Markdown; ekspor semua catatan sebagai JSON.
- **Mode gelap** — tombol di navigasi; pilihan tersimpan di profil pengguna.
- **Responsif & mobile-first** — navigasi bawah di layar kecil.
- **PWA** — manifest, ikon (192/512 + maskable), service worker yang menyimpan *app shell* dan menampilkan halaman offline; bisa dipasang lewat "Add to Home Screen".
- **API (Sanctum)** — lihat bagian API di bawah.
- **Impor CSV** — perintah `php artisan notes:import-csv` (lihat bagian Impor).

## Persyaratan

- PHP **>= 8.2** (disarankan 8.3) dengan ekstensi: `mbstring`, `sqlite3` (atau `pdo_mysql`), `gd`/`imagick` (opsional, untuk lampiran gambar), `zip`, `xml`, `curl`.
- Composer 2.x
- Node.js 20+ dan npm (untuk membangun aset Tailwind/Vite)
- SQLite (bawaan) atau MySQL/MariaDB

## Instalasi Lokal

```bash
git clone https://github.com/<username>/catatan-pak-wi.git
cd catatan-pak-wi

cp .env.example .env
php artisan key:generate

# Basis data bawaan: SQLite
touch database/database.sqlite
php artisan migrate

# Tautan penyimpanan publik (untuk lampiran)
php artisan storage:link

# Bangun aset frontend
npm install
npm run build

# Jalankan
php artisan serve
# Buka http://127.0.0.1:8000 — daftar akun dulu, lalu masuk.
```

Untuk MySQL, isi `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=catatan_pak_wi
DB_USERNAME=catatan
DB_PASSWORD=rahasia
```

Lalu jalankan `php artisan migrate` seperti biasa.

### Menjalankan pengingat berkala (opsional)

Tambahkan ke crontab agar perintah pengingat berjalan tiap jam:

```cron
0 * * * * cd /path/ke/catatan-pak-wi && php artisan reminders:due >> storage/logs/reminders.log 2>&1
```

## Impor dari Aplikasi Catatan Lama (Google Sheet)

Berkas `database/seeders/data/catatan-pak-wi.csv` berisi **62 catatan** dari Google Sheet lama (66 baris sheet; 4 catatan harian terbagi menjadi 2 bagian dan sudah digabungkan). Kolom: `id,kategori,judul,tanggal,isi`. ID sheet lama disimpan sebagai `external_id` sehingga impor bersifat idempotent.

```bash
php artisan notes:import-csv database/seeders/data/catatan-pak-wi.csv --user=dwiwahyudi0620@gmail.com
```

- `--user=` adalah email pemilik catatan. Bila akun belum ada, dibuatkan akun baru dengan kata sandi acak — segera atur ulang kata sandi lewat halaman profil setelah masuk.
- Kategori sheet (`referensi`, `harian`, `orang`, `grup`, `ringkasan`) dipetakan menjadi kategori aplikasi; nama kategori juga disimpan sebagai tag.
- Menjalankan perintah yang sama dua kali tidak menggandakan catatan (baris dengan `external_id` yang sama dilewati). Gunakan `--force` untuk memperbarui catatan yang sudah ada.

## API (Sanctum)

API dipakai asisten untuk menambah catatan dari luar aplikasi. Semua endpoint butuh token Bearer.

### Membuat token

1. Masuk ke aplikasi web.
2. Buka menu **Token API** (di navigasi, ikon kunci).
3. Isi nama token (misalnya `asisten`) dan buat.
4. **Salin token yang tampil — token hanya ditampilkan sekali.** Simpan di tempat aman (jangan dibagikan di chat atau dimasukkan ke repositori).

Token bisa dicabut kapan saja dari halaman yang sama.

### Endpoint

Basis: `https://catatan.domain-anda/api/v1`

| Metode | Endpoint | Keterangan |
| ------ | -------- | ---------- |
| `GET`  | `/api/v1/notes?search=kata` | Daftar catatan milik pemilik token (paginasi 15). Parameter `search` mencari judul + isi. |
| `POST` | `/api/v1/notes` | Buat catatan baru. |
| `GET`  | `/api/v1/notes/{id}` | Detail satu catatan. |

### Contoh curl

```bash
# Daftar + cari
curl -H "Authorization: Bearer TOKEN_ANDA" \
     -H "Accept: application/json" \
     "https://catatan.domain-anda/api/v1/notes?search=ASAS"

# Buat catatan baru
curl -X POST "https://catatan.domain-anda/api/v1/notes" \
     -H "Authorization: Bearer TOKEN_ANDA" \
     -H "Accept: application/json" \
     -H "Content-Type: application/json" \
     -d '{
       "title": "Jadwal ASAS 2026/2027",
       "content": "Informatika XII: Rabu 9 Des 2026, 09.45-11.15.",
       "category": "referensi",
       "tags": "asas, jadwal",
       "remind_at": "2026-11-30 07:00:00"
     }'

# Detail
curl -H "Authorization: Bearer TOKEN_ANDA" \
     -H "Accept: application/json" \
     "https://catatan.domain-anda/api/v1/notes/1"
```

Bidang `POST /api/v1/notes`:

| Bidang | Wajib | Keterangan |
| ------ | ----- | ---------- |
| `title` | Ya | Judul catatan (maks 255 karakter). |
| `content` | Tidak | Isi Markdown. |
| `category` | Tidak | Nama kategori; dibuat otomatis bila belum ada. |
| `tags` | Tidak | Daftar tag dipisah koma, atau array. |
| `remind_at` | Tidak | Tanggal-waktu pengingat, format `Y-m-d H:i:s`. |

Respons sukses `POST` adalah `201` dengan objek catatan (termasuk `category`, `tags`, dan `rendered_content`). Token hanya bisa melihat/mengubah catatan miliknya sendiri (`403` untuk catatan pengguna lain).

## PWA — Pasang di HP

Aplikasi bisa dipasang seperti aplikasi biasa (ikon "PW" di layar utama) dan tetap membuka halaman offline saat tidak ada internet.

### Android (Chrome)

1. Buka alamat aplikasi di Chrome.
2. Ketuk menu ⋮ → **"Tambahkan ke Layar utama"** (atau **"Instal aplikasi"** bila muncul).
3. Konfirmasi **Pasang**. Ikon "Catatan Pak Wi" muncul di layar utama.

### iPhone (Safari)

1. Buka alamat aplikasi di **Safari** (wajib Safari, bukan Chrome).
2. Ketuk tombol **Bagikan** (kotak dengan panah ke atas).
3. Gulir ke bawah, ketuk **"Tambah ke Layar Utama"**.
4. Ketuk **Tambah**. Ikon muncul di layar utama.

Catatan: pemasangan PWA membutuhkan HTTPS (atau `localhost` saat pengembangan). Service worker menyimpan *app shell* sehingga halaman utama tetap bisa dibuka saat offline.

## Deployment di Server Debian (Nginx + PHP-FPM)

Ringkasan untuk server sendiri (Debian 12/13). Sesuaikan `catatan.domain-anda` dan path.

```bash
# 1. Paket
sudo apt update
sudo apt install -y nginx php8.3-fpm php8.3-cli php8.3-mbstring php8.3-sqlite3 \
  php8.3-xml php8.3-curl php8.3-zip php8.3-gd composer nodejs npm

# 2. Kode
sudo mkdir -p /var/www/catatan
sudo chown -R www-data:www-data /var/www/catatan
cd /var/www/catatan
git clone https://github.com/<username>/catatan-pak-wi.git .
cp .env.example .env
php artisan key:generate
# Edit .env: APP_URL=https://catatan.domain-anda, DB_* sesuai pilihan
touch database/database.sqlite   # bila memakai SQLite
php artisan migrate --force
php artisan storage:link
npm install && npm run build
sudo chown -R www-data:www-data storage bootstrap/cache database
```

```nginx
# 3. Nginx — /etc/nginx/sites-available/catatan
server {
    listen 80;
    server_name catatan.domain-anda;
    root /var/www/catatan/public;

    index index.php;
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/catatan /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx

# 4. HTTPS gratis (Let's Encrypt)
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d catatan.domain-anda

# 5. Impor catatan lama (sekali saja)
php artisan notes:import-csv database/seeders/data/catatan-pak-wi.csv --user=dwiwahyudi0620@gmail.com
```

Untuk MySQL, ganti `DB_CONNECTION` di `.env` dan buat basis data + pengguna terlebih dahulu; langkah lainnya sama. Cadangkan berkas `database/database.sqlite` (atau basis data MySQL) dan folder `storage/app/public` secara berkala.

## Pengujian

```bash
php artisan test
```

Tes fitur mencakup: autentikasi, CRUD catatan (buat, cari, ubah, hapus lunak, pulihkan, hapus permanen, semat/arsip/bintang, ekspor), API Sanctum (buat, daftar, detail, validasi, larangan akses catatan pengguna lain), perintah pengingat, dan impor CSV.

## Keamanan

- Jangan pernah memasukkan `.env`, kata sandi, atau token API ke repositori. `.env` sudah ada di `.gitignore`.
- Token API hanya ditampilkan sekali saat dibuat; bila hilang, buat token baru dan cabut yang lama.
- Tautan berbagi publik hanya berlaku 30 hari dan bisa dicabut dari halaman detail catatan.
