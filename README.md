# SIPADES

**Sistem Informasi Transparansi dan Pembangunan Desa**

SIPADES adalah aplikasi website resmi desa yang menyediakan profil desa, informasi berita, potensi dan galeri, transparansi APBDes/Realisasi, pembangunan desa, serta dokumen publik dalam satu platform. Bagian administrasi menggunakan Filament agar pengelolaan konten dapat dilakukan oleh perangkat desa melalui panel `/admin`.

## Fitur Utama

### Situs Publik

- Profil dan identitas desa
- Pengumuman serta berita dengan kategori, pencarian, dan pagination
- Data potensi desa dan galeri kegiatan
- Transparansi APBDes dan realisasi anggaran
- Informasi proyek/pembangunan beserta dokumentasi
- Dokumen publik, pencarian, filter kategori/tahun, dan unduhan
- Halaman responsif untuk perangkat desktop maupun mobile

### Panel Administrasi

- Dashboard ringkasan data dan akses cepat
- Pengaturan desa, statistik, kontak, profil, dan logo
- Manajemen perangkat desa
- Manajemen berita dan kategori berita
- Manajemen potensi desa dan galeri
- Manajemen tahun anggaran, pendapatan, pembiayaan, dan kegiatan
- Manajemen pembangunan beserta tahapan dokumentasi
- Manajemen dokumen publik
- Manajemen akun perangkat desa dengan pembatasan hak akses

## Teknologi

- PHP 8.3+
- Laravel 13
- Filament 5
- Blade
- Tailwind CSS 4
- Vite 8
- PHPUnit 12
- SQLite untuk pengembangan/pengujian bawaan, atau database lain yang didukung Laravel

## Persyaratan

Pastikan lingkungan pengembangan memiliki:

- PHP 8.3 atau lebih baru beserta ekstensinya
- Composer
- Node.js dan npm
- Database yang didukung Laravel

## Instalasi

### 1. Masuk ke direktori proyek

```bash
cd sipades
```

### 2. Konfigurasi environment

Salin berkas contoh environment:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database dan akun admin pada `.env`. Untuk penggunaan database SQLite lokal yang sederhana:

```env
DB_CONNECTION=sqlite
```

Kemudian buat berkas database SQLite bila belum tersedia:

```bash
touch database/database.sqlite
```

Konfigurasi akun awal administrator tersedia pada variabel berikut:

```env
ADMIN_NAME="Administrator SIPADES"
ADMIN_EMAIL="admin@example.com"
ADMIN_PASSWORD="password-aman"
```

### 3. Instal dependency dan siapkan aplikasi

Cara cepat:

```bash
composer run setup
```

Atau jalankan langkah instalasi secara terpisah:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan storage:link
```

### 4. Jalankan aplikasi

```bash
composer run dev
```

Aplikasi juga dapat dijalankan dengan:

```bash
php artisan serve
npm run dev
```

Situs publik dapat dibuka melalui `http://localhost:8000`, sedangkan panel administrasi tersedia di `http://localhost:8000/admin`.

## Skrip Seeder

Database seeder tersedia untuk mengisi data awal, termasuk pengaturan desa, akun administrator, berita, APBDes, potensi, galeri, pembangunan, dan dokumen.

```bash
php artisan db:seed
```

Untuk menjalankan ulang migrasi beserta data awal pada lingkungan pengembangan:

```bash
php artisan migrate:fresh --seed
```

> Gunakan `migrate:fresh` hanya pada database pengembangan karena perintah ini akan menghapus seluruh data.

## Route Publik

| Route | Deskripsi |
|---|---|
| `/` | Beranda SIPADES |
| `/profil-desa` | Profil dan informasi desa |
| `/apbdes` | Ringkasan APBDes |
| `/realisasi-anggaran` | Transparansi realisasi anggaran |
| `/informasi-pembangunan` | Informasi pembangunan desa |
| `/dokumen-publik` | Daftar dan pencarian dokumen publik |
| `/berita` | Daftar dan pencarian berita |
| `/berita/{slug}` | Detail berita |
| `/admin` | Panel administrasi Filament |

## Struktur Direktori

```text
app/
├── Filament/       # Dashboard, resource, halaman, dan widget Filament
├── Http/           # Controller dan middleware HTTP
├── Models/         # Model Eloquent domain aplikasi
├── Policies/       # Policy otorisasi
├── Providers/      # Service provider aplikasi dan panel Filament
├── Services/       # Layanan data publik dan anggaran
└── Support/        # Kelas pendukung aplikasi

database/
├── factories/      # Factory data pengujian
├── migrations/     # Migrasi skema database
└── seeders/        # Data awal dan akun administrator

resources/
├── css/            # Berkas gaya
├── js/             # Berkas JavaScript/Vite
└── views/          # Template Blade situs dan komponen Filament

routes/
└── web.php         # Route halaman publik

public/
├── images/         # Gambar dan aset publik
├── css/            # Aset CSS publik
├── js/             # Aset JavaScript publik
└── storage/        # Storage publik yang terhubung ke storage/app/public

tests/
├── Feature/        # Pengujian alur dan halaman aplikasi
└── Unit/           # Pengujian unit

docs/               # Konteks pengembangan dan progres fase proyek
```

## Pengujian

Menjalankan seluruh pengujian:

```bash
php artisan test
```

Menjalankan PHPUnit secara langsung:

```bash
vendor/bin/phpunit
```

Menjalankan satu berkas pengujian:

```bash
php artisan test --compact tests/Feature/ProfilDesaTest.php
```

## Produksi

- Tetapkan `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` yang sesuai.
- Gunakan kunci aplikasi yang aman melalui `php artisan key:generate`.
- Gunakan database produksi dan siapkan kredensial yang aman.
- Jalankan `php artisan optimize` setelah deployment.
- Jalankan `npm run build` dan pastikan aset publik tersedia.
- Buat berkas penyimpanan publik dengan `php artisan storage:link` bila belum tersedia.
- Jadwalkan backup rutin untuk database serta direktori `storage/app/public`.

## Lisensi

Proyek ini menggunakan lisensi MIT sebagaimana tercantum pada `composer.json`.
