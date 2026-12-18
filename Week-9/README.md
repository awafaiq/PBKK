# CodeIgniter 3: Tokobuah, SIAKAD Presensi & MerchHima

Tugas Pertemuan 9 - Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
| ---------- | ---------------------- |
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Tugas

Tugas ini berisi tiga aplikasi web dengan **CodeIgniter 3.1.13**:

| Latihan | Aplikasi            | Isi                                                                                                                                   |
| ------- | ------------------- | ------------------------------------------------------------------------------------------------------------------------------------- |
| 1       | **Tokobuah**        | Materi dasar CodeIgniter: konfigurasi, routing, controller, view + template, model & CRUD, form validation, upload, login & hak akses |
| 2a      | **SIAKAD Presensi** | Presensi kuliah berbasis kode sesi dengan tiga peran (admin, dosen, mahasiswa) dan kelayakan UAS                                      |
| 2b      | **MerchHima**       | Toko online preorder merchandise himpunan: batch PO, ukuran S–XXL, kuota, bukti bayar, verifikasi, rekap produksi                     |

Ketiganya memakai **satu folder `system/` bersama** (di setiap `index.php`,
`$system_path = '../system'`) dan database **SQLite**, sehingga tidak butuh XAMPP
maupun MySQL.

## Teknologi yang Digunakan

- **Framework:** CodeIgniter 3.1.13
- **Bahasa:** PHP 8, HTML, CSS, sedikit JavaScript
- **Database:** SQLite 3 (driver `sqlite3` bawaan CodeIgniter)
- **Tampilan:** Bootstrap 5.3
- **Server:** PHP built-in server (`php -S`), satu port per aplikasi

## Struktur Project

```text
Week-9/
├── system/                  # inti CodeIgniter 3 (dipakai bersama)
├── siapkan.sh               # menyiapkan ketiga aplikasi + membuat database
├── tokobuah/                # Latihan 1  → http://localhost:8081
├── siakad/                  # Latihan 2a → http://localhost:8082
└── merchhima/               # Latihan 2b → http://localhost:8083
```

Setiap aplikasi berisi:

```text
<aplikasi>/
├── index.php                # front controller ($system_path = '../system')
├── router.php               # pengganti .htaccess untuk php -S
├── database/skema.sql       # tabel SQLite
├── assets/css/app.css
└── application/
    ├── config/
    │   ├── routes.php, autoload.php
    │   └── development/     # base_url, bahasa, sesi, CSRF, koneksi SQLite
    ├── language/indonesian/ # pesan validasi & upload berbahasa Indonesia
    ├── core/                # MY_Controller (+ MY_Model)
    ├── controllers/         # termasuk Pasang.php (CLI) & subfolder admin/
    ├── models/
    ├── helpers/app_helper.php
    └── views/
```

## Konfigurasi Bersama

| Bagian                            | Isi                                                                                                                                                                               |
| --------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `config/development/config.php`   | `base_url` per port, `index_page` dikosongkan, `language = indonesian`, nama cookie sesi berbeda per aplikasi, `csrf_protection = TRUE`, `cookie_httponly = TRUE`, zona waktu WIB |
| `config/development/database.php` | `dbdriver = sqlite3`, file database di `application/database/`                                                                                                                    |
| `config/autoload.php`             | `database`, `session`, `form_validation`, helper `url`, `form`, `app`                                                                                                             |
| `language/indonesian/`            | `form_validation_lang.php`, `upload_lang.php`, `db_lang.php` diterjemahkan sendiri                                                                                                |
| `router.php`                      | meneruskan semua URL ke `index.php` kecuali file yang ada, dan memblokir akses langsung ke `application/` dan `storage/`                                                          |
| `index.php`                       | `error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED)` karena CI 3.1.13 lebih tua dari PHP 8.2                                                                             |
| `controllers/Pasang.php`          | perintah `php index.php pasang` (hanya CLI) untuk membuat tabel dari `skema.sql` dan mengisi data contoh                                                                          |

---

## Latihan 1 — Tokobuah

Toko buah dengan katalog untuk pengunjung dan panel admin.

| Materi                  | Implementasi                                                                                                                                                 |
| ----------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Instalasi & konfigurasi | `base_url`, autoload, bahasa Indonesia, SQLite, `router.php`                                                                                                 |
| Controller & routing    | `Katalog` sebagai default controller; route `produk/(:num)`, `masuk`, `keluar`, `admin` → `admin/dasbor`; controller admin di subfolder `controllers/admin/` |
| View & Bootstrap        | Katalog kartu produk, filter Lokal/Impor, urutan harga, pencarian, detail produk + buah serupa                                                               |
| Template admin          | Layout `layouts/admin.php` dipecah menjadi partial `admin/_bagian/`: `kepala`, `sidebar`, `topbar`, `remah`, `notif`, `kaki`                                 |
| Model & CRUD            | `Produk_model` + aturan validasi di model; satu view form untuk tambah & ubah (`set_value`, `set_radio`, `set_select`)                                       |
| Upload                  | Library Upload (JPG/PNG ≤ 2 MB), pratinjau sebelum unggah, gambar lama dihapus saat diganti, opsi kembali ke gambar bawaan                                   |
| Login & hak akses       | `password_hash`, `sess_regenerate`, `Admin_Controller` mewajibkan login, `khusus_admin()` membuat staf tidak bisa menghapus                                  |

Tabel: `produk` (CHECK kategori Lokal/Impor, satuan kg/buah/sisir/pack, harga > 0, stok ≥ 0) dan `pengguna` (peran admin/staf).

Akun: `admin` / `staf`, kata sandi `buah2026`.

### Dokumentasi Tokobuah

#### 1. Katalog

Halaman depan menampilkan buah dari database. Pengunjung bisa memfilter berdasarkan
kategori, mencari nama buah, dan mengurutkan harga atau nama.

<img width="2557" height="1282" alt="Screenshot 2026-12-18 225625" src="https://github.com/user-attachments/assets/395fad59-a163-4999-9672-47b85e31ba3f" />

#### 2. Login admin

Halaman `/admin` tanpa login diarahkan ke form ini. Username atau sandi yang salah
memunculkan pesan "Username atau kata sandi salah".

<img width="437" height="488" alt="Screenshot 2026-12-18 210753" src="https://github.com/user-attachments/assets/168afb25-e0b1-40d8-814f-b6cde174b4e0" />

<img width="390" height="497" alt="Screenshot 2026-12-18 210814" src="https://github.com/user-attachments/assets/619066e2-20e7-4d1a-be09-2436a0406e59" />

#### 3. Dasbor

Dasbor menampilkan jumlah jenis buah, total stok, nilai stok, produk terbaru, dan buah
yang perlu diisi ulang.

<img width="2363" height="772" alt="Screenshot 2026-12-18 210832" src="https://github.com/user-attachments/assets/70ce3916-4fc1-4865-930b-01bc8c57df1d" />

#### 4. Tambah produk dengan gambar

Form tambah dan ubah memakai view yang sama. Form ditolak dan pesan error muncul di
bawah kolomnya jika aturan berikut dilanggar:

- Nama buah kurang dari 3 karakter.
- Harga kosong atau 0.
- Stok negatif.
- Kategori atau satuan tidak dipilih.
- Gambar bukan JPG/PNG atau lebih dari 2 MB.

Setelah berhasil, produk baru muncul di daftar beserta gambarnya.

<img width="807" height="563" alt="Screenshot 2026-12-18 225723" src="https://github.com/user-attachments/assets/00262859-aeca-408c-8f50-4edbdf86d004" />

<img width="2363" height="930" alt="Screenshot 2026-12-18 225729" src="https://github.com/user-attachments/assets/7ee6105d-2a33-435c-bb9f-ef773a1317fc" />

#### 5. Hapus produk

Hanya admin yang punya tombol hapus. Akun staf hanya bisa menambah dan mengubah.
Penghapusan dikonfirmasi lewat modal.

<img width="2367" height="942" alt="Screenshot 2026-12-18 225736" src="https://github.com/user-attachments/assets/02e0e1d5-9851-4d2c-98fe-3e4b10a6fe9c" />

---

## Latihan 2a — SIAKAD Presensi

Dosen membuka sesi pertemuan dan sistem membuat **kode presensi 6 karakter** yang
berlaku selama durasi tertentu (10–90 menit). Mahasiswa memasukkan kode itu untuk
tercatat hadir. Saat sesi ditutup (manual atau karena waktunya habis), peserta yang
belum presensi otomatis tercatat **Alpa**. Rekap menentukan kelayakan UAS
(kehadiran ≥ 75%).

### Rancangan tabel

| Tabel                          | Isi                                                                                        |
| ------------------------------ | ------------------------------------------------------------------------------------------ |
| `dosen`, `mahasiswa`, `matkul` | master data (NIDN, NRP, kode mata kuliah UNIQUE)                                           |
| `pengguna`                     | akun login, peran admin/dosen/mahasiswa, FK ke `dosen` atau `mahasiswa` (CASCADE)          |
| `kelas`                        | mata kuliah + dosen + jadwal; UNIQUE (matkul, nama kelas); CHECK `jam_selesai > jam_mulai` |
| `peserta_kelas`                | relasi N–N kelas dan mahasiswa                                                             |
| `pertemuan`                    | sesi dengan kode, status dibuka/ditutup, batas waktu; UNIQUE (kelas, pertemuan ke-)        |
| `presensi`                     | H/I/S/A per mahasiswa per pertemuan; UNIQUE (pertemuan, mahasiswa)                         |
| `v_rekap_kehadiran`            | VIEW jumlah H/I/S/A dan persentase per mahasiswa per kelas                                 |

### Fitur per peran

- **Admin:** dasbor (sesi yang sedang dibuka, mahasiswa di bawah 75%), CRUD
  mahasiswa (akun dibuat otomatis, reset sandi), CRUD kelas & jadwal, atur peserta.
- **Dosen:** daftar kelas (kelas hari ini disorot), buka sesi → kode + hitung mundur,
  daftar hadir real time, ubah status Izin/Sakit/Alpa + keterangan, tutup sesi,
  rekap matriks kehadiran + status UAS.
- **Mahasiswa:** notifikasi sesi yang sedang dibuka, isi presensi dengan kode, rekap
  kehadiran + status UAS, jadwal mingguan, riwayat presensi, ganti kata sandi.

### Poin implementasi

- `MY_Controller` → `Auth_Controller` (wajib login, cek properti `$peran`) →
  `Admin_Controller`, `Dosen_Controller`, `Mahasiswa_Controller`.
- `MY_Model` menyediakan CRUD generik (`semua`, `cari`, `tambah`, `ubah`, `hapus`,
  `pilihan`, `sudah_dipakai`), sehingga model turunan cukup mengisi `$tabel`.
- Kode presensi dibuat dengan `random_int()` dari alfabet tanpa karakter mirip
  (O/0, I/1) dan dicek agar tidak bentrok dengan sesi lain yang masih dibuka.
- Tutup sesi berjalan dalam transaksi:
  `INSERT OR IGNORE INTO presensi ... SELECT ... 'A' FROM peserta_kelas`.
- Otorisasi data: dosen hanya bisa membuka kelasnya sendiri (selain itu 404),
  setiap peran hanya bisa membuka halamannya sendiri (selain itu 403).
- Callback validasi buatan sendiri: `_unik_kecuali`, `_kelas_unik`,
  `_setelah_jam_mulai`, `_cek_sandi_lama`.

Akun (kata sandi `siakad2026`): `admin`, dosen `0012078501` / `0023118802`,
mahasiswa memakai NRP, misalnya `5025241038`. Kelas PBKK C dijadwalkan pada hari
saat `pasang` dijalankan, supaya "jadwal hari ini" langsung terisi.

### Dokumentasi SIAKAD Presensi

#### 1. Dasbor admin

Dasbor menampilkan sesi yang sedang dibuka dan mahasiswa dengan kehadiran di bawah
75%.

Admin juga mengelola data mahasiswa, kelas, jadwal, dan peserta. Form-nya divalidasi:

- NRP yang sudah dipakai ditolak.
- Jam selesai harus lebih besar dari jam mulai.
- Kelas dengan nama yang sama untuk satu mata kuliah ditolak.

<img width="2557" height="1285" alt="Screenshot 2026-12-18 225839" src="https://github.com/user-attachments/assets/eeb6a5f3-b9ba-41dc-90a2-df945ad9aa64" />

#### 2. Dosen membuka sesi dan merilis kode presensi

Dosen memilih kelasnya lalu membuka sesi. Sistem membuat kode 6 karakter dengan
hitung mundur sesuai durasi yang dipilih.

<img width="2358" height="665" alt="Screenshot 2026-12-18 230016" src="https://github.com/user-attachments/assets/c8c75352-39b2-4e79-a073-542777742b05" />

#### 3. Mahasiswa mengisi presensi

Beranda mahasiswa memberi tahu sesi yang sedang dibuka. Kode yang salah ditolak.
Mahasiswa yang sudah presensi tidak bisa mengisi dua kali.

<img width="2557" height="732" alt="Screenshot 2026-12-18 230145" src="https://github.com/user-attachments/assets/43f0e0e9-5caa-468c-856a-ccca05b05497" />

#### 4. Daftar hadir & tutup sesi

Dosen melihat siapa yang sudah hadir dan bisa mengubah status menjadi Izin atau Sakit.
Saat sesi ditutup, peserta yang belum presensi otomatis tercatat Alpa.

<img width="2355" height="881" alt="Screenshot 2026-12-18 230234" src="https://github.com/user-attachments/assets/978159cd-24f3-494f-9fe1-d069015b1496" />

#### 5. Rekap kehadiran & status UAS

Rekap menampilkan matriks H/I/S/A per pertemuan dan persentase kehadiran. Mahasiswa
dengan kehadiran di bawah 75% ditandai tidak layak UAS.

<img width="2355" height="627" alt="Screenshot 2026-12-18 230254" src="https://github.com/user-attachments/assets/c4fc340b-9d74-4392-8e62-f4a44bb4f705" />

#### 6. Akses ditolak (403)

Mahasiswa yang membuka halaman admin atau dosen mendapat halaman 403.

<img width="380" height="157" alt="Screenshot 2026-12-18 230342" src="https://github.com/user-attachments/assets/9df15723-b875-44e3-acce-19fca5caed03" />

---

## Latihan 2b — MerchHima: Preorder Merchandise Himpunan

Merchandise baru diproduksi setelah PO ditutup, jadi aplikasi ini berfokus pada
**batch PO bertenggat**, pilihan **ukuran S–XXL**, **kuota** terbatas,
**verifikasi bukti transfer**, dan **rekap jumlah produksi per ukuran** untuk
vendor.

### Rancangan tabel

| Tabel          | Isi                                                                                                                                    |
| -------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `pengguna`     | admin & pembeli (daftar mandiri, nomor WhatsApp)                                                                                       |
| `batch_po`     | gelombang PO: waktu buka/tutup (CHECK tutup > buka), estimasi ambil, rekening; statusnya (segera/dibuka/ditutup) dihitung dari tanggal |
| `produk`       | jenis, warna, harga, `pakai_ukuran`, `kuota` (NULL = tanpa batas)                                                                      |
| `pesanan`      | kode `MHyymmdd-0001`, total, status, bukti bayar, alasan penolakan                                                                     |
| `pesanan_item` | produk, ukuran (CHECK S–XXL), qty (CHECK > 0), harga saat checkout                                                                     |

### Alur status pesanan

```text
belum_bayar ──(unggah bukti)──▶ cek_bayar ──(verifikasi)──▶ lunas ──▶ siap_ambil ──▶ selesai
     │                              │
     └──(batal)──▶ batal            └──(tolak + alasan)──▶ ditolak ──(unggah ulang)──▶ cek_bayar
```

Transisi admin disimpan di konstanta `Pesanan_model::TRANSISI`, sehingga admin tidak
bisa melompati tahap (misalnya menandai siap diambil sebelum lunas).

### Poin implementasi

- **Library buatan sendiri `Keranjang_belanja`** (session
  `"produk_id|ukuran" => qty`), di-autoload dengan alias
  `'keranjang_belanja' => 'keranjang'`.
- **Checkout berlapis:** wajib login (kembali ke keranjang setelah masuk/daftar) →
  batch masih dibuka → kuota cukup → pesanan dan item disimpan dalam **satu
  transaksi**.
- **Bukti transfer privat:** disimpan di `storage/bukti/` dengan nama acak
  (`encrypt_name`), folder diblokir oleh `router.php`, dan file hanya dikirim lewat
  controller setelah memastikan peminta adalah pemilik pesanan atau admin.
- **Rekap produksi:** `GROUP BY` produk & ukuran dari pesanan sah, diubah menjadi
  tabel pivot S–XXL, dan bisa diunduh sebagai **CSV** (`fputcsv` + helper
  `download`).
- Admin mengelola **batch PO** (callback `_setelah_dibuka`) dan **produk**
  (produk yang sudah pernah dipesan tidak bisa dihapus).

Akun (kata sandi `merch2026`): `admin@merchhima.test`, pembeli
`danish@merchhima.test`, `sari@merchhima.test`, `bima@merchhima.test`. Database
contoh berisi satu batch aktif, satu batch lama, dan empat pesanan dengan status
berbeda.

### Dokumentasi MerchHima

#### 1. Katalog batch aktif

Katalog menampilkan produk dari batch PO yang sedang dibuka, lengkap dengan hitung
mundur sampai PO ditutup. Produk dari batch yang sudah ditutup tidak bisa dipesan.

<img width="1251" height="1027" alt="Screenshot 2026-12-18 230556" src="https://github.com/user-attachments/assets/dfdb3cb4-1f14-4d70-a5ad-69c501b81e51" />

#### 2. Keranjang

Pembeli memilih ukuran S–XXL untuk produk yang memakai ukuran. Keranjang disimpan di
session lewat library `Keranjang_belanja`.

<img width="1142" height="510" alt="Screenshot 2026-12-18 230611" src="https://github.com/user-attachments/assets/77ff6400-c157-459c-896e-32cd6e521654" />

#### 3. Pesanan dibuat & upload bukti

Checkout mewajibkan login. Form daftar divalidasi: email unik, nomor WhatsApp, dan
konfirmasi sandi. Setelah pesanan dibuat, pembeli mengunggah bukti transfer (JPG, PNG,
atau PDF). Jenis file lain ditolak.

<img width="1167" height="506" alt="Screenshot 2026-12-18 230716" src="https://github.com/user-attachments/assets/6faa61fe-2533-4118-9b05-44969570d62e" />

#### 4. Verifikasi pembayaran (admin)

Admin melihat bukti transfer, lalu memverifikasi atau menolaknya. Penolakan wajib
disertai alasan, dan pembeli bisa mengunggah ulang.

<img width="1388" height="416" alt="Screenshot 2026-12-18 230808" src="https://github.com/user-attachments/assets/2a43f486-81cc-49da-bc34-f7897708a96c" />

#### 5. Rekap produksi + CSV

Rekap produksi berupa tabel jumlah per produk dan ukuran dari pesanan yang sah. Rekap
ini bisa diunduh sebagai CSV untuk vendor.

<img width="2372" height="397" alt="Screenshot 2026-12-18 230818" src="https://github.com/user-attachments/assets/444fdd2c-12a5-4be1-a81a-c9b46bbc8e14" />

#### 6. Kelola batch PO & produk

Waktu tutup batch harus setelah waktu buka. Produk yang sudah pernah dipesan tidak
bisa dihapus.

<img width="2380" height="305" alt="Screenshot 2026-12-18 230829" src="https://github.com/user-attachments/assets/d447cc91-8010-4a5b-af79-d5f5b24b2ba5" />

---

## Cara Menjalankan

Butuh PHP 8 (ekstensi `sqlite3` aktif) dan Composer.

```bash
composer create-project codeigniter/framework Week-9 --no-dev
# salin folder tokobuah/, siakad/, merchhima/, siapkan.sh ke dalam Week-9
cd Week-9
bash siapkan.sh
```

`siapkan.sh` menggabungkan file `application/` CodeIgniter ke tiap aplikasi,
menyalin `index.php` dan mengarahkannya ke `../system`, lalu menjalankan
`php index.php pasang` untuk membuat database ketiga aplikasi.

Jalankan tiap aplikasi dari foldernya (boleh bersamaan di terminal berbeda):

```bash
cd tokobuah  && php -S localhost:8081 router.php
cd siakad    && php -S localhost:8082 router.php
cd merchhima && php -S localhost:8083 router.php
```

Untuk mengembalikan database ke kondisi awal, jalankan `php index.php pasang` di
folder aplikasi tersebut.
