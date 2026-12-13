# Landing Page Aplikasi E-Commerce ShopEase

Tugas Pertemuan 10 - Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
| ---------- | ---------------------- |
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Tugas

Membuat landing page toko online **ShopEase** menggunakan **CodeIgniter 3** dengan memodifikasi tiga bagian utama framework: **routing**, **controller**, dan **view**. Pada tahap ini data katalog masih disimpan di model dalam bentuk array, sehingga aplikasi belum membutuhkan database.

## Fitur

- **Landing page** berisi hero etalase, pita event diskon, kategori, pre-order
  yang segera ditutup, produk terbaru, produk terlaris, dan alur pemesanan.
- **Katalog per kategori** dan **halaman pre-order** dengan filter status
  (ready stock / pre-order) dan urutan (terbaru, terlaris, termurah, termahal).
- **Pencarian** berdasarkan nama, kategori, bahan, dan deskripsi.
- **Detail produk** dengan URL berbasis slug, status PO (tanggal tutup, estimasi
  rilis, sisa kuota), dan produk serupa.
- **Event diskon** per kategori yang aktif sesuai rentang tanggal; harga coret
  otomatis tampil di semua halaman.
- **Keranjang belanja** berbasis session: tambah, ubah jumlah, hapus, kosongkan,
  maksimal 5 pcs per produk, dan notifikasi setelah menambah produk.
- **Halaman informasi** (tentang, cara pesan, FAQ) yang dilayani satu method.
- Semua aksi yang mengubah keranjang memakai **POST + CSRF**.

## Teknologi yang Digunakan

- **Framework:** CodeIgniter 3.1.13
- **Bahasa:** PHP, HTML, CSS
- **Tampilan:** Bootstrap 5.3, font Plus Jakarta Sans
- **Server:** PHP built-in server (`php -S`), tanpa XAMPP

## Struktur Project

Hanya file yang ditambahkan atau diubah dari template CodeIgniter 3:

```text
Week-10/
├── router.php
├── assets/css/pojok.css
└── application/
    ├── config/
    │   ├── routes.php
    │   ├── autoload.php
    │   └── development/config.php
    ├── core/MY_Controller.php
    ├── controllers/
    │   ├── Beranda.php
    │   ├── Produk.php
    │   ├── Keranjang.php
    │   └── Info.php
    ├── models/Katalog_model.php
    ├── helpers/toko_helper.php
    └── views/
        ├── layouts/utama.php
        ├── bagian/
        ├── beranda/
        ├── produk/detail.php
        ├── keranjang/index.php
        └── info/
```

## 1. Modifikasi Routing

```php
$route['default_controller'] = 'beranda';
$route['404_override'] = 'info/tidak_ditemukan';

$route['kategori/(:any)'] = 'beranda/kategori/$1';
$route['cari'] = 'beranda/cari';
$route['pre-order'] = 'beranda/preorder';
$route['produk/(:any)'] = 'produk/detail/$1';

$route['keranjang'] = 'keranjang/index';
$route['keranjang/(tambah|ubah|hapus|kosongkan)'] = 'keranjang/$1';

$route['(tentang|cara-pesan|faq)'] = 'info/tampil/$1';
```

| URL                               | Diteruskan ke                            |
| --------------------------------- | ---------------------------------------- |
| `/`                               | `Beranda::index()`                       |
| `/kategori/akrilik`               | `Beranda::kategori('akrilik')`           |
| `/cari?q=plushie`                 | `Beranda::cari()`                        |
| `/pre-order`                      | `Beranda::preorder()`                    |
| `/produk/plushie-naga-mochi`      | `Produk::detail('plushie-naga-mochi')`   |
| `/tentang`, `/cara-pesan`, `/faq` | `Info::tampil($slug)` (satu route regex) |
| URL lain yang tidak dikenal       | `Info::tidak_ditemukan()` (404)          |

## 2. Modifikasi Controller

- **`MY_Controller`** menjadi induk semua controller. Constructor-nya mengirim
  data yang dipakai di setiap halaman (menu kategori, jumlah isi keranjang, info
  toko) lewat `$this->load->vars()`. Method `render()` membungkus view ke layout,
  dan `tidak_ada()` menampilkan halaman 404 dengan status HTTP 404.
- **`Beranda`** menyiapkan data landing page, dan memakai satu method privat
  `_daftar()` untuk halaman kategori, pencarian, dan pre-order (filter status +
  urutan).
- **`Produk`** mencari produk dari slug; slug yang tidak ada menghasilkan 404.
- **`Keranjang`** menyimpan isi keranjang di session dalam bentuk
  `array(slug => jumlah)`. Semua aksinya hanya menerima POST.
- **`Info`** melayani tiga halaman statis lewat satu method `tampil($slug)`.

## 3. Modifikasi View

View dipecah menjadi **layout** (`layouts/utama.php`), **bagian** yang dipakai
ulang (`navbar`, `footer`, `kartu`, `harga`, `gambar`), dan **blok** landing page
(`hero`, `event`, `kategori`, `preorder`, `rak`, `langkah`). Kartu produk dan label
harga cukup ditulis sekali lalu dipakai di landing page, kategori, pencarian,
detail produk, keranjang, dan halaman 404. Ilustrasi produk dibuat dengan SVG
sederhana per kategori, sehingga tidak memakai gambar karakter berlisensi.

## Dokumentasi Penggunaan

### 1. Landing page

<img width="2540" height="701" alt="Screenshot 2026-12-13 163528" src="https://github.com/user-attachments/assets/e6eb3433-9f80-4b19-8d56-d38cd2ceadcf" />

### 2. Kategori + filter & urutan

<img width="2557" height="698" alt="Screenshot 2026-12-13 163539" src="https://github.com/user-attachments/assets/11094c6b-f8ff-4522-9560-96a77764ec44" />

### 3. Halaman pre-order

<img width="1185" height="697" alt="image" src="https://github.com/user-attachments/assets/9ab72c23-0b5c-44d8-b191-27947632ccea" />

### 4. Pencarian

<img width="2557" height="702" alt="Screenshot 2026-12-13 163616" src="https://github.com/user-attachments/assets/f26c450b-f62b-4b87-b789-0b3691c188e3" />

### 5. Pencarian tanpa hasil

<img width="2557" height="468" alt="Screenshot 2026-12-13 163628" src="https://github.com/user-attachments/assets/b10a4229-35e0-43d6-9e63-22cf1d24648c" />

### 6. Detail produk

<img width="1162" height="567" alt="Screenshot 2026-12-13 163647" src="https://github.com/user-attachments/assets/23a794e8-5073-4666-905a-eb4daf57db9c" />

### 7. Notifikasi tambah ke keranjang

<img width="557" height="72" alt="Screenshot 2026-12-13 163732" src="https://github.com/user-attachments/assets/a7509e8d-aea6-4a41-a8fc-d60edac665da" />

### 8. Keranjang

<img width="1138" height="531" alt="Screenshot 2026-12-13 163944" src="https://github.com/user-attachments/assets/a47c141f-71bd-4eb5-91ef-cbf5337553cc" />

### 9. Halaman informasi (cara pesan / FAQ)

<img width="1150" height="545" alt="Screenshot 2026-12-13 163837" src="https://github.com/user-attachments/assets/1bfb64d8-18cc-41dd-a6d3-8413de68848c" />

### 10. Halaman 404

<img width="1196" height="906" alt="Screenshot 2026-12-13 163858" src="https://github.com/user-attachments/assets/44b47195-c15b-4d60-ba76-eb86969517e1" />

## Cara Menjalankan

Butuh PHP dan Composer.

```bash
composer create-project codeigniter/framework Week-10 --no-dev
cd Week-10
php -S localhost:8080 router.php
```

Buka `http://localhost:8080`.

## Catatan
- Konfigurasi di `application/config/development/config.php` otomatis menimpa
  `config.php` bawaan karena `ENVIRONMENT` bernilai `development`.
