# Landing Page Aplikasi E-Commerce ShopEase

Tugas Pertemuan 10 — Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
| ---------- | ---------------------- |
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Tugas

Membuat landing page toko online **ShopEase** (versi kami menjual merch anime & gacha:
figure, akrilik stand, plushie, poster, pin) menggunakan **CodeIgniter 3** dengan
memodifikasi tiga bagian utama framework: **routing**, **controller**, dan
**view**. Pada tahap ini data katalog masih disimpan di model dalam bentuk array,
sehingga aplikasi belum membutuhkan database.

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
- **Halaman 404** buatan sendiri lewat `404_override`.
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

<!-- Sisipkan screenshot: 01-landing -->

### 2. Kategori + filter & urutan

<!-- Sisipkan screenshot: 02-kategori -->

### 3. Halaman pre-order

<!-- Sisipkan screenshot: 03-preorder -->

### 4. Pencarian

<!-- Sisipkan screenshot: 04-cari -->

### 5. Pencarian tanpa hasil

<!-- Sisipkan screenshot: 05-cari-kosong -->

### 6. Detail produk

<!-- Sisipkan screenshot: 06-detail -->

### 7. Notifikasi tambah ke keranjang

<!-- Sisipkan screenshot: 07-notif-keranjang -->

### 8. Keranjang

<!-- Sisipkan screenshot: 08-keranjang -->

### 9. Halaman informasi (cara pesan / FAQ)

<!-- Sisipkan screenshot: 09-info -->

### 10. Halaman 404

<!-- Sisipkan screenshot: 10-404 -->

## Cara Menjalankan

Butuh PHP dan Composer.

```bash
composer create-project codeigniter/framework Week-10 --no-dev
cd Week-10
php -S localhost:8080 router.php
```

Buka `http://localhost:8080`.

Pada `index.php`, baris `error_reporting(-1);` diganti menjadi
`error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);` karena
CodeIgniter 3.1.13 dirilis sebelum PHP 8.2, sehingga pesan _Deprecated_ perlu
disembunyikan.

## Catatan

- `router.php` meneruskan semua URL ke `index.php` kecuali file yang benar-benar
  ada (CSS), sehingga URL bersih seperti `/produk/plushie-naga-mochi` berjalan
  tanpa `.htaccess`.
- Konfigurasi di `application/config/development/config.php` otomatis menimpa
  `config.php` bawaan karena `ENVIRONMENT` bernilai `development`.
- Data katalog masih berupa array di `Katalog_model`. Controller dan view hanya
  memanggil method model, sehingga saat dipindah ke database cukup isi model yang
  diganti.
