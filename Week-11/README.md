# Authentication System ShopEase menggunakan CodeIgniter 3

Tugas Pertemuan 11 — Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Tugas

Melanjutkan toko online **ShopEase** dari Pertemuan 10 dengan menambahkan sistem akun:
registrasi, login, logout, dan pembatasan halaman berdasarkan peran **pelanggan**,
**staf gudang**, dan **admin**. Data pengguna disimpan di database **SQLite** melalui
Model, kata sandi di-hash, identitas pengguna dijaga dengan Session, dan setiap
controller yang dilindungi memeriksa peran lewat `MY_Controller` sebelum menampilkan
View.

## Fitur

- **Registrasi** dengan validasi per kolom (nama, email unik, nomor HP, kata sandi
  berisi huruf + angka, konfirmasi sandi). Akun baru langsung masuk sebagai pelanggan.
- **Login & logout.** Kata sandi diverifikasi dengan `password_verify()`, ID sesi
  diganti setelah login, dan logout hanya menerima POST + CSRF.
- **Kunci akun otomatis:** 3 kali salah sandi berturut-turut mengunci akun selama
  5 menit. Sisa percobaan ditampilkan setiap kali gagal.
- **Log masuk:** setiap percobaan (berhasil, salah, terkunci, nonaktif) dicatat di
  tabel `log_masuk`, lengkap dengan IP dan perangkat.
- **Kembali ke halaman tujuan:** tamu yang membuka halaman terlindungi diarahkan ke
  login, lalu dikembalikan ke halaman itu setelah berhasil masuk. Isi keranjang tetap
  tersimpan.
- **Halaman per peran:**
  - **Pelanggan** → `/akun`: ubah profil & alamat kirim, ganti kata sandi, aktivitas
    masuk terakhir.
  - **Staf gudang** → `/staf`: stok menipis, pre-order berjalan, pelanggan baru.
  - **Admin** → `/admin`: jumlah akun per peran, gagal masuk 24 jam, log masuk;
    `/admin/pengguna`: cari & filter pengguna, ubah peran, nonaktifkan/aktifkan akun.
- **Halaman 403** untuk peran yang tidak berhak. Perubahan peran atau status akun
  langsung berlaku tanpa perlu login ulang.
- Navbar menampilkan menu akun sesuai peran, dan tombol keranjang berubah menjadi
  **Masuk untuk checkout** bagi tamu.

## Teknologi yang Digunakan

- **Framework:** CodeIgniter 3.1.13
- **Database:** SQLite 3 (driver `sqlite3` bawaan CodeIgniter), tanpa XAMPP
- **Bahasa:** PHP, HTML, CSS
- **Tampilan:** Bootstrap 5.3, font Poppins
- **Server:** PHP built-in server (`php -S`)

## Struktur Project

File yang ditambahkan atau diubah dari Pertemuan 10:

```text
Week-11/
├── database/skema.sql                   # tabel pengguna & log_masuk
└── application/
    ├── config/
    │   ├── akun.php                     # daftar peran, beranda tiap peran, aturan kunci
    │   ├── autoload.php                 # + database, form_validation, config akun
    │   ├── routes.php                   # + masuk, daftar, keluar, aksi admin
    │   └── development/
    │       ├── config.php               # + zona waktu WIB, cookie httponly
    │       └── database.php             # koneksi SQLite
    ├── core/MY_Controller.php           # + pengguna aktif, wajib_masuk(), wajib_post()
    ├── controllers/
    │   ├── Akses.php                    # daftar, masuk, keluar
    │   ├── Akun.php                     # profil & ganti sandi (semua peran)
    │   ├── Staf.php                     # dasbor staf (staf, admin)
    │   ├── Admin.php                    # dasbor & kelola pengguna (admin)
    │   └── Pasang.php                   # perintah CLI: buat tabel + akun contoh
    ├── models/
    │   ├── Pengguna_model.php
    │   └── Log_masuk_model.php
    └── views/
        ├── akses/                       # masuk, daftar
        ├── akun/index.php
        ├── staf/index.php
        ├── admin/                       # index, pengguna
        └── info/403.php
```

## Langkah 1. Database

Tabel dibuat dari `database/skema.sql` oleh perintah `php index.php pasang`:

| Tabel       | Isi                                                                     |
|-------------|-------------------------------------------------------------------------|
| `pengguna`  | nama, email (UNIQUE), nomor HP, alamat, `sandi_hash`, peran (CHECK pelanggan/staf/admin), status aktif, jumlah gagal masuk, waktu kunci, waktu masuk terakhir |
| `log_masuk` | email, hasil (CHECK berhasil/salah/terkunci/nonaktif), IP, perangkat, waktu, FK ke `pengguna` |

Akun contoh (kata sandi semuanya `gacha2026`):

| Peran       | Email                  |
|-------------|------------------------|
| Admin       | `admin@shopease.test`  |
| Staf gudang | `staf@shopease.test`   |
| Pelanggan   | `danish@shopease.test` |
| Pelanggan   | `sari@shopease.test`   |

## Langkah 2. Model

- **`Pengguna_model`**: `daftar()` menyimpan akun dengan `password_hash()`.
  `coba_masuk()` mengembalikan hasil `berhasil`, `salah` (beserta sisa percobaan),
  `terkunci` (beserta sisa menit), atau `nonaktif`. Penghitung gagal dan waktu kunci
  disimpan langsung di baris pengguna. Model ini juga menyediakan ubah profil, ganti
  sandi, ubah peran, ubah status, dan data untuk dasbor.
- **`Log_masuk_model`**: mencatat setiap percobaan masuk, lalu menyediakan riwayat
  milik satu pengguna dan log terbaru (JOIN ke `pengguna`) untuk admin.

## Langkah 3. Penjaga akses di `MY_Controller`

CodeIgniter 3 tidak punya *Filter* seperti CodeIgniter 4, jadi pemeriksaan akses
diletakkan di controller induk:

```php
protected function wajib_masuk(array $peran = array())
{
    if ( ! $this->pengguna)
    {
        redirect('masuk?lanjut='.rawurlencode(uri_string()));
    }

    if ($peran && ! in_array($this->pengguna->peran, $peran, TRUE))
    {
        // tampilkan halaman 403
    }
}
```

Setiap controller cukup memanggilnya di constructor:

| Controller | Pemanggilan                               | Boleh dibuka oleh     |
|------------|-------------------------------------------|-----------------------|
| `Akun`     | `$this->wajib_masuk();`                   | semua yang sudah masuk |
| `Staf`     | `$this->wajib_masuk(array('staf', 'admin'));` | staf, admin      |
| `Admin`    | `$this->wajib_masuk(array('admin'));`     | admin                 |

Data pengguna dibaca ulang dari database di setiap request berdasarkan
`id_pengguna` di session. Karena itu perubahan peran langsung berlaku, dan akun yang
dinonaktifkan otomatis dikeluarkan.

## Langkah 4. Controller Akses

| URL       | Method             | Keterangan                                             |
|-----------|--------------------|--------------------------------------------------------|
| `/daftar` | `Akses::daftar()`  | GET menampilkan form, POST memvalidasi & membuat akun  |
| `/masuk`  | `Akses::masuk()`   | GET menampilkan form, POST memeriksa email & sandi     |
| `/keluar` | `Akses::keluar()`  | hanya POST + CSRF                                      |

Pengguna yang sudah masuk diarahkan ke halaman perannya jika membuka `/masuk` atau
`/daftar`. Parameter `lanjut` hanya diterima jika berupa path lokal, sehingga tidak
bisa dipakai untuk mengalihkan ke situs lain.

## Dokumentasi Penggunaan

### 1. Membuat tabel & akun contoh

<!-- Sisipkan screenshot: 01-pasang -->

### 2. Halaman masuk

<!-- Sisipkan screenshot: 02-masuk -->

### 3. Sandi salah — sisa percobaan

<!-- Sisipkan screenshot: 03-masuk-salah -->

### 4. Akun terkunci

<!-- Sisipkan screenshot: 04-terkunci -->

### 5. Registrasi gagal validasi

<!-- Sisipkan screenshot: 05-daftar-gagal -->

### 6. Halaman akun pelanggan

<!-- Sisipkan screenshot: 06-akun -->

### 7. Ganti kata sandi gagal

<!-- Sisipkan screenshot: 07-sandi-gagal -->

### 8. Menu akun di navbar

<!-- Sisipkan screenshot: 08-menu-akun -->

### 9. Pelanggan membuka halaman admin (403)

<!-- Sisipkan screenshot: 09-403 -->

### 10. Tamu diarahkan ke login lalu kembali

<!-- Sisipkan screenshot: 10-masuk-lanjut -->

### 11. Kelola pengguna (admin)

<!-- Sisipkan screenshot: 11-kelola-pengguna -->

### 12. Dasbor admin & log masuk

<!-- Sisipkan screenshot: 12-dasbor-admin -->

### 13. Dasbor staf gudang

<!-- Sisipkan screenshot: 13-dasbor-staf -->

### 14. Keranjang: masuk untuk checkout

<!-- Sisipkan screenshot: 14-keranjang -->

## Cara Menjalankan

Butuh PHP 8 dengan ekstensi `sqlite3` aktif, serta Composer.

```bash
composer install
php index.php pasang
php -S localhost:8080 router.php
```

Buka `http://localhost:8080`. Perintah `pasang` bisa dijalankan ulang kapan saja
untuk mengembalikan database ke kondisi awal.

## Catatan

- File database `application/database/shopease.sqlite` dibuat otomatis dan tidak
  ikut diunggah (diabaikan `.gitignore`).
- Controller `Pasang` hanya bisa dijalankan dari terminal (`is_cli()`). Jika dibuka
  dari browser, hasilnya 404.
- Pesan validasi ditulis dalam bahasa Indonesia langsung di `set_rules()`, sehingga
  tidak perlu paket bahasa tambahan.
