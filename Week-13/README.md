# Hello World dengan Laravel

Tugas Pertemuan 13 — Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Tugas

Aplikasi Laravel sederhana yang menampilkan **Hello World!** di halaman utama,
beserta versi Laravel dan PHP yang digunakan.

## Teknologi yang Digunakan

- **Framework:** Laravel
- **Bahasa:** PHP, Blade
- **Tools:** Composer, XAMPP (PHP)

## Struktur Project

Hanya file yang ditambahkan atau diubah dari template Laravel:

```text
Week-13/
├── resources/views/
│   └── halo.blade.php    # tampilan halaman
└── routes/
    └── web.php           # route / menampilkan view halo
```

## Penjelasan Kode

**routes/web.php**: alamat `/` mengembalikan view bernama `halo`.

```php
Route::get('/', function () {
    return view('halo');
});
```

**resources/views/halo.blade.php**: menampilkan teks Hello World. Sintaks
Blade `{{ ... }}` dipakai untuk mencetak versi Laravel (`app()->version()`)
dan versi PHP (`PHP_VERSION`).

```html
<h1>Hello World!</h1>
<p>Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</p>
```

## Alur

```text
Browser membuka / → route di web.php → view halo.blade.php → HTML dikirim ke browser
```

## Dokumentasi Penggunaan

### 1. Membuat proyek

<!-- Sisipkan screenshot: buat-proyek -->

### 2. Menjalankan server

<!-- Sisipkan screenshot: artisan-serve -->

### 3. Hasil

<!-- Sisipkan screenshot: hasil -->

## Cara Menjalankan

```bash
composer create-project laravel/laravel Week-13
cd Week-13
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Jika proyek di-clone dari GitHub, folder `vendor/` dan file `.env` tidak ikut,
jadi siapkan dulu:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan serve
```
