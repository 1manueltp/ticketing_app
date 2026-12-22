# BengTix

BengTix adalah aplikasi pemesanan tiket event berbasis Laravel 12 dan Blade. Pengunjung dapat melihat event dan menyaringnya berdasarkan kategori. Setelah masuk, pembeli dapat memilih tiket, menentukan jumlah, memilih metode pembayaran, dan melihat riwayat pesanan.

Admin dapat mengelola kategori, event, poster, tipe tiket, harga, stok, dan metode pembayaran. Saat pesanan dibuat, aplikasi mengurangi stok dan mencatat metode pembayaran pilihan pembeli. **BengTix belum memproses atau memverifikasi pembayaran melalui payment gateway.**

[Instalasi](#instalasi-lokal) · [Akun demo](#akun-demo) · [Pengembangan](#pengembangan) · [Pemecahan masalah](#pemecahan-masalah)

## Persyaratan

| Kebutuhan | Versi atau keterangan |
| --- | --- |
| PHP | 8.4.1 atau lebih baru dalam seri 8.x, sesuai `composer.lock` |
| Composer | 2.x untuk memasang dependensi PHP |
| Node.js dan npm | Disarankan Node.js 22.12 atau lebih baru. Vite juga mendukung Node.js 20 mulai 20.19. Gunakan npm bawaan Node.js |
| Database | SQLite untuk mencoba aplikasi dengan cepat, atau MySQL jika sudah menggunakan Laragon |
| Git | Diperlukan untuk clone. Pengguna ZIP dapat langsung mengekstrak proyek |

Periksa perangkat yang tersedia di terminal.

```sh
php -v
php --ini
php -m
composer --version
node -v
npm -v
```

Pastikan PHP yang digunakan terminal memiliki ekstensi `fileinfo`, `mbstring`, `openssl`, `PDO`, serta driver `pdo_sqlite` atau `pdo_mysql` sesuai database pilihan. Untuk menjalankan pengujian, aktifkan juga `pdo_sqlite` meskipun aplikasi memakai MySQL.

Di Windows, kamu bisa menggunakan terminal Laragon atau PowerShell. Jika memilih Laragon, periksa kembali versi PHP aktif dengan `php -v`.

## Instalasi lokal

### 1. Ambil proyek

```sh
git clone https://github.com/1manueltp/ticketing_app.git
cd ticketing_app
```

Jika menggunakan **Download ZIP** dari GitHub, ekstrak arsip lalu buka terminal di folder yang berisi `artisan`, `composer.json`, dan `package.json`. Jalankan semua perintah berikut dari folder tersebut.

### 2. Pasang dependensi dan buat konfigurasi lokal

```sh
composer install
npm ci
```

Untuk instalasi pertama, salin `.env.example` ke `.env`. Pilih perintah sesuai terminal.

**Windows PowerShell**

```powershell
Copy-Item .env.example .env
```

**Linux, macOS, atau Git Bash**

```sh
cp .env.example .env
```

Buat kunci aplikasi sekali untuk instalasi baru.

```sh
php artisan key:generate
```

Di `.env`, sesuaikan nama dan alamat aplikasi. Pertahankan nilai `APP_KEY` yang baru dibuat.

```dotenv
APP_NAME=BengTix
APP_URL=http://127.0.0.1:8000
```

Jangan unggah `.env` ke GitHub. Saat memperbarui instalasi lama, pertahankan `.env` dan kunci yang sudah digunakan.

### 3. Pilih satu database

Clone atau ZIP berisi migration dan seeder. Data MySQL, transaksi pribadi, dan poster yang diunggah di komputer pengembang tidak ikut tersalin. Gunakan database lokal kosong untuk mencoba aplikasi.

#### Pilihan A — SQLite

Konfigurasi bawaan `.env.example` sudah menggunakan SQLite. Pastikan hanya baris berikut yang aktif untuk koneksi database dan biarkan `DB_DATABASE` dikomentari agar Laravel memakai lokasi bawaan.

```dotenv
DB_CONNECTION=sqlite
```

Buat file database jika belum ada. Perintah ini dapat dijalankan di PowerShell, Git Bash, Linux, dan macOS.

```sh
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Lanjutkan ke langkah 4. SQLite tidak memerlukan server MySQL.

#### Pilihan B — MySQL atau Laragon

Aktifkan MySQL. Di Laragon, buka HeidiSQL atau phpMyAdmin lalu jalankan SQL berikut di editor kueri.

```sql
CREATE DATABASE ticketing_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Jika database tersebut sudah berisi data, gunakan nama baru dan sesuaikan `DB_DATABASE`. Ganti blok koneksi SQLite di `.env` dengan konfigurasi MySQL berikut. Hapus tanda `#` di awal baris dan sesuaikan port, pengguna, serta kata sandi dengan instalasi lokal.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticketing_app
DB_USERNAME=root
DB_PASSWORD=
```

Nilai `DB_PASSWORD` kosong hanya berlaku jika akun MySQL lokal memang tidak memakai kata sandi.

### 4. Siapkan data contoh dan jalankan aplikasi

```sh
php artisan config:clear
php artisan migrate --seed
npm run build
php artisan serve
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000) atau alamat yang ditampilkan terminal. Biarkan terminal tetap berjalan. Gunakan `Ctrl+C` untuk menghentikan server.

Pada database baru, beranda akan menampilkan **Konser Musik Rock**, **Pameran Seni Kontemporer**, dan **Festival Makanan Internasional**. Tanggal event contoh berasal dari tahun 2024. Admin dapat mengubahnya lewat **Manajemen Event**.

## Akun demo

Buka [halaman login](http://127.0.0.1:8000/login) setelah menjalankan seeder pada database baru.

| Peran | Email | Kata sandi | Halaman setelah login |
| --- | --- | --- | --- |
| Admin | `admin@gmail.com` | `password` | [Dashboard admin](http://127.0.0.1:8000/admin) |
| Pembeli | `user@gmail.com` | `password` | [Beranda](http://127.0.0.1:8000/) |

**Gunakan akun demo hanya di lingkungan lokal.** Seeder mempertahankan akun dengan email yang sudah terdaftar. Menjalankan seeder ulang tidak mengatur ulang kata sandi akun tersebut.

### Coba alur pemesanan

1. Masuk sebagai pembeli dan buka **Konser Musik Rock**. Event ini memiliki tiket Reguler, Premium, VIP, dan Early Bird.
2. Tekan **+** pada tiket yang dipilih. Periksa jumlah dan total di **Ringkasan Pembelian**.
3. Klik **Checkout**, pilih Transfer Bank, E-Wallet, atau Cash, lalu klik **Konfirmasi**.
4. Buka **Riwayat Pembelian** untuk melihat detail pesanan.
5. Keluar lalu masuk sebagai admin. Periksa transaksi di **History Pembelian** dan stok di **Manajemen Event → Detail**.

Admin juga dapat membuka **Manajemen Tipe Tiket → Edit** untuk mengganti tipe atau menambah stok per event. Kolom **Tambahan stok** dijumlahkan dengan stok tersisa. Misalnya, tambahan 10 pada stok 25 menghasilkan 35.

## Pengembangan

Untuk membuka kembali aplikasi setelah instalasi, aktifkan MySQL jika digunakan, lalu jalankan `php artisan serve`. Aset yang sudah dibangun dapat langsung dipakai.

Saat mengubah CSS atau JavaScript, jalankan dua perintah berikut di terminal terpisah.

```sh
php artisan serve
```

```sh
npm run dev
```

Akses URL Laravel di port 8000, bukan URL Vite. Sebagai alternatif di Windows, `composer dev:windows` menjalankan server Laravel, antrean, dan Vite sekaligus. Pada sistem dengan ekstensi PHP `pcntl`, `composer dev` juga menjalankan Laravel Pail untuk menampilkan log.

### Memperbarui instalasi dari GitHub

Untuk proyek hasil clone, simpan perubahan lokal terlebih dahulu. Cadangkan database jika berisi data penting, lalu jalankan perintah berikut.

```sh
git pull --ff-only
composer install
npm ci
php artisan migrate
npm run build
```

Untuk menambahkan VIP dan Early Bird ke event lama yang belum memilikinya, jalankan seeder khusus ini sekali sesuai kebutuhan.

```sh
php artisan db:seed --class=VariasiTiketSeeder
```

Seeder tersebut menambahkan tiket yang belum tersedia dan mempertahankan harga serta stok untuk pasangan event dan tipe yang sudah ada.

### Pengujian

Jalankan setelah aset dibangun. Konfigurasi `phpunit.xml` menggunakan SQLite di memori. Pastikan tidak ada variabel database eksternal yang menimpa konfigurasi pengujian.

```sh
composer test
```

Jika modul PDO SQLite sudah terpasang tetapi belum aktif di PHP CLI, jalankan pengujian sekali dengan perintah berikut.

```sh
php -d extension=pdo_sqlite vendor/bin/phpunit
```

## Pemecahan masalah

| Gejala | Langkah yang disarankan |
| --- | --- |
| Composer menolak versi PHP | Cek `php -v` dan `php --ini`. Gunakan PHP 8.4.1+ yang sesuai dengan lock file. |
| `could not find driver` | Aktifkan `pdo_sqlite` atau `pdo_mysql` di `php.ini` yang ditunjukkan oleh `php --ini`. Di Windows, hapus tanda `;` di awal baris ekstensi yang diperlukan. Mulai ulang server dan cek `php -m`. |
| MySQL menolak koneksi | Pastikan MySQL aktif. Periksa nama database, port, pengguna, serta kata sandi di `.env`, lalu jalankan `php artisan config:clear`. |
| Tabel `sessions` atau tabel aplikasi belum ada | Periksa database yang aktif. Jalankan `php artisan migrate:status`, lalu `php artisan migrate`. Untuk data demo gunakan `php artisan db:seed`. |
| `No application encryption key` | Pada instalasi baru, pastikan `.env` ada lalu jalankan `php artisan key:generate`. |
| `Vite manifest not found` | Jalankan `npm ci` dan `npm run build` dari folder proyek. |
| Tampilan kurang lengkap meski build berhasil | Beberapa komponen memuat DaisyUI dan Tailwind melalui CDN. Periksa koneksi internet dan akses ke `cdn.jsdelivr.net`. |
| Port 8000 sudah dipakai | Jalankan `php artisan serve --port=8001`, sesuaikan `APP_URL`, lalu buka [localhost port 8001](http://127.0.0.1:8001). |
| Poster event gagal diunggah | Pastikan `public/events` dapat ditulis dan ukuran gambar maksimal 2 MB. |

Hindari `php artisan migrate:fresh` pada database yang berisi data penting. Perintah tersebut menghapus semua tabel sebelum membuatnya kembali.
