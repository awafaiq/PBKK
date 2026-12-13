# Hello World dengan Laravel

Tugas Pertemuan 13 - Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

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
Browser membuka / → route di web.php -> view halo.blade.php -> HTML dikirim ke browser
```

## Dokumentasi Penggunaan

### 1. Membuat proyek

<img width="1270" height="420" alt="Screenshot 2026-12-13 081134" src="https://github.com/user-attachments/assets/2fc89d3b-9f65-4f47-969f-b13f94a4e85d" />

### 2. Menjalankan server

<img width="871" height="182" alt="Screenshot 2026-12-13 081256" src="https://github.com/user-attachments/assets/33fad79c-8e25-4920-9a20-bb8e365433ce" />

### 3. Hasil

<img width="1736" height="691" alt="Screenshot 2026-12-13 081222" src="https://github.com/user-attachments/assets/6d758462-5dd9-4fa2-8a22-32999a19b9c0" />

## Cara Menjalankan

```bash
composer create-project laravel/laravel Week-13
cd Week-13
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Jika proyek di-clone dari GitHub:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan serve
```
