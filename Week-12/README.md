# Implementasi CRUD pada ShopEase

Tugas Pertemuan 12 - Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
| ---------- | ---------------------- |
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Tugas

Pertemuan ini melanjutkan toko **ShopEase** dari Pertemuan 10 (landing page) dan Pertemuan 11
(sistem akun). Katalog yang sebelumnya disimpan sebagai array di Model sekarang dipindahkan ke
database **SQLite**, lalu dikelola dengan operasi **CRUD** penuh dari panel admin. Pelanggan juga
bisa menyelesaikan belanja sampai akhir: mengelola alamat, checkout, mengunggah bukti transfer,
dan melacak status pesanan. Pesanan kemudian diproses bersama oleh admin dan staf gudang sesuai
hak akses masing-masing.

## Fitur

**Admin: CRUD katalog**

- **Kategori:** tambah, ubah, sembunyikan atau tampilkan, dan hapus. Slug URL dibuat otomatis
  dan dicek agar unik. Kategori yang masih berisi produk tidak bisa dihapus.
- **Produk:** daftar dengan pencarian, filter kategori/status (termasuk "stok menipis"), dan
  pagination 8 per halaman.
  - Form tambah/ubah dengan validasi per kolom. Tanggal tutup PO wajib diisi jika status
    pre-order.
  - Upload foto JPG/PNG maksimal 2 MB, dengan pratinjau sebelum disimpan. Tanpa foto, toko
    memakai ilustrasi kategori dengan warna pilihan.
  - **Hapus aman:** produk yang pernah dipesan hanya dinonaktifkan, supaya riwayat pesanan
    tetap utuh.
- **Pengaturan toko:** ongkir flat, batas gratis ongkir, rekening tujuan, dan batas waktu
  bayar.

**Pelanggan: dari keranjang sampai pesanan selesai**

- **Buku alamat** (CRUD): tambah, ubah, hapus, dan jadikan utama. Alamat pertama otomatis jadi
  alamat utama.
- **Checkout:** pilih alamat lalu buat pesanan.
  - Harga dan stok dicek ulang dari database di dalam satu transaksi.
  - Stok berkurang dan jumlah terjual bertambah.
  - Ongkir gratis jika belanja melewati batas.
- **Pesanan saya:** daftar dan detail pesanan, upload bukti transfer, batalkan pesanan yang
  belum dibayar, dan konfirmasi barang diterima.
- Setiap perubahan status tercatat di **riwayat status** (siapa, kapan, catatan).

**Admin & staf gudang: proses pesanan**

- **Admin** memverifikasi bukti bayar: terima, tolak dengan alasan wajib, atau batalkan.
  Pembatalan mengembalikan stok.
- **Staf gudang** hanya melihat pesanan yang sudah dibayar. Staf mengirim pesanan dengan
  memilih kurir dan mengisi nomor resi minimal 8 karakter.
- Setiap aksi dicek terhadap tabel transisi status dan peran, jadi URL tidak bisa dipakai
  untuk melompati status.
- Dasbor admin menampilkan pesanan yang perlu diverifikasi dan omzet. Dasbor staf
  menampilkan antrean kirim.

**Keamanan**

- Semua aksi yang mengubah data hanya menerima POST dan dilindungi CSRF.
- Bukti transfer disimpan di `storage/` yang tidak bisa diakses langsung. File hanya dikirim
  lewat controller kepada pemilik pesanan atau admin.
- Foreign key SQLite aktif (`PRAGMA foreign_keys = ON`).
- Pesan validasi berbahasa Indonesia.

## Teknologi yang Digunakan

- **Framework:** CodeIgniter 3.1.13 (Query Builder, Form Validation, Upload, Pagination, Session)
- **Database:** SQLite 3 (driver `sqlite3`), tanpa XAMPP
- **Bahasa:** PHP, HTML, CSS, sedikit JavaScript
- **Tampilan:** Bootstrap 5.3, font Poppins
- **Server:** PHP built-in server (`php -S`)

## Struktur Project

File yang ditambahkan atau diubah dari Pertemuan 11:

```text
Week-12/
├── database/
│   ├── skema.sql                        # + kategori, produk, alamat, pesanan, pesanan_item, pesanan_riwayat, pengaturan
│   ├── data_awal.php                    # 6 kategori & 14 produk (dulu array di Katalog_model)
│   └── contoh-bukti.png
├── storage/bukti/                       # bukti transfer (tidak bisa dibuka langsung)
├── uploads/produk/                      # foto produk
├── router.php                           # + blokir storage & database
├── assets/css/pojok.css
└── application/
    ├── config/                          # + bahasa indonesian, route akun/alamat & kelola
    ├── language/indonesian/             # pesan validasi & upload
    ├── core/MY_Controller.php           # + PRAGMA foreign_keys, kirim_berkas()
    ├── controllers/
    │   ├── Alamat.php                   # CRUD alamat (pelanggan)
    │   ├── Checkout.php
    │   ├── Pesanan.php                  # pesanan saya, bayar, batal, terima
    │   ├── Pasang.php                   # + pindahkan katalog & pesanan contoh
    │   └── kelola/
    │       ├── Kategori.php             # CRUD kategori (admin)
    │       ├── Produk.php               # CRUD produk + foto + pagination (admin)
    │       ├── Pesanan.php              # verifikasi & pengiriman (admin, staf)
    │       └── Pengaturan.php           # pengaturan toko (admin)
    ├── models/
    │   ├── Katalog_model.php            # sekarang membaca dari database
    │   ├── Kategori_model.php
    │   ├── Produk_model.php
    │   ├── Alamat_model.php
    │   ├── Pesanan_model.php            # status, transisi, buat(), pindah()
    │   └── Pengaturan_model.php
    └── views/
        ├── alamat/, checkout/, pesanan/
        ├── kelola/                      # kategori/, produk/, pesanan/, pengaturan.php
        └── bagian/                      # + status_pesanan, riwayat, item_pesanan
```

## Langkah 1. Database

`php index.php pasang` membuat ulang semua tabel dari `database/skema.sql`. Perintah ini juga
memindahkan katalog dari `data_awal.php` ke tabel, lalu membuat akun, alamat, dan 3 pesanan
contoh.

| Tabel             | Isi                                                                                                               |
| ----------------- | ----------------------------------------------------------------------------------------------------------------- |
| `kategori`        | nama, slug (UNIQUE), keterangan, aktif                                                                            |
| `produk`          | FK kategori, nama, slug (UNIQUE), harga, stok (CHECK ≥ 0), terjual, status ready/po, tutup PO, foto, warna, aktif |
| `alamat`          | FK pengguna, label, penerima, HP, alamat, kota, kode pos, utama                                                   |
| `pesanan`         | kode, FK pengguna, salinan alamat kirim, subtotal, ongkir, total, status (CHECK), bukti bayar, kurir, resi        |
| `pesanan_item`    | FK pesanan & produk, salinan nama dan harga saat dibeli, qty                                                      |
| `pesanan_riwayat` | FK pesanan, status, oleh siapa, catatan, waktu                                                                    |
| `pengaturan`      | pasangan kunci–nilai untuk ongkir, rekening, batas bayar                                                          |

Nama produk dan harga disalin ke `pesanan_item`. Karena itu mengubah atau menonaktifkan
produk tidak mengubah pesanan lama.

## Langkah 2. CRUD di Model & Controller

| Operasi | Kategori                  | Produk                                    | Alamat                         |
| ------- | ------------------------- | ----------------------------------------- | ------------------------------ |
| Create  | `kelola/kategori/tambah`  | `kelola/produk/tambah` (+ foto)           | `akun/alamat/tambah`           |
| Read    | `kelola/kategori`         | `kelola/produk?q=&kategori=&status=&hal=` | `akun/alamat`                  |
| Update  | `kelola/kategori/ubah/ID` | `kelola/produk/ubah/ID`, `status`         | `akun/alamat/ubah/ID`, `utama` |
| Delete  | `kelola/kategori/hapus`   | `kelola/produk/hapus`                     | `akun/alamat/hapus`            |

Aturan validasi disimpan di Model (`$model->aturan()`) dan dipakai oleh controller:

```php
$this->form_validation->set_rules($this->produk_model->aturan());

if ($this->form_validation->run())
{
    $foto = $this->_unggah_foto();
    if ($foto !== FALSE)
    {
        if ($p) $this->produk_model->ubah($p->id, $data);
        else $this->produk_model->tambah($data);
        redirect('kelola/produk');
    }
}
```

## Langkah 3. Alur status pesanan

```text
menunggu_bayar ──kirim bukti──▶ menunggu_verifikasi ──terima (admin)──▶ diproses ──kirim + resi (staf)──▶ dikirim ──diterima──▶ selesai
      │                                │ tolak (admin)
      │                                ▼
      └──batal──▶ dibatalkan ◀── batal (admin), stok dikembalikan
```

`Pesanan_model::TRANSISI` menyimpan status asal, status tujuan, dan peran yang boleh untuk
setiap aksi. `pindah()` memakai `WHERE status = <status asal>`, jadi dua klik bersamaan tidak
bisa memproses pesanan dua kali.

## Dokumentasi Penggunaan

### 1. Membuat tabel & memindahkan katalog

`php index.php pasang` membuat tabel, lalu memindahkan 6 kategori dan 14 produk dari array
Week 10 ke database.

<img width="607" height="248" alt="Screenshot 2026-12-18 232729" src="https://github.com/user-attachments/assets/ac132a66-8ab2-492d-9743-b49a3ccc1a13" />

### 2. Read - daftar produk

Daftar produk di panel admin dilengkapi pencarian, filter kategori/status, dan pagination
8 produk per halaman.

<img width="1141" height="1016" alt="Screenshot 2026-12-18 232937" src="https://github.com/user-attachments/assets/ddddd664-d85b-4319-a769-02933564f062" />

### 3. Create - tambah produk

Form ditolak dan pesan error muncul di bawah kolom jika:

- Nama, kategori, harga, bahan, atau ukuran kosong.
- Stok negatif.
- Tanggal tutup PO tidak diisi untuk produk pre-order.
- Foto bukan JPG/PNG atau lebih dari 2 MB.

<img width="1163" height="607" alt="Screenshot 2026-12-18 233124" src="https://github.com/user-attachments/assets/2144f585-7b39-4eb8-85dd-83669f320e40" />

Setelah disimpan, produk baru langsung tampil di toko.

<img width="1117" height="953" alt="Screenshot 2026-12-18 233217" src="https://github.com/user-attachments/assets/2880bc40-2dc2-4d0f-b6e6-c4a79bcbbb19" />

### 4. Update - ubah produk

Form ubah memakai view yang sama dengan form tambah, dan isinya sudah terisi data lama.

<img width="1131" height="995" alt="Screenshot 2026-12-18 233238" src="https://github.com/user-attachments/assets/d47a1c0d-7b30-4bee-b4f9-fe35e9f756dc" />

### 5. Delete - hapus produk

Produk yang belum pernah dipesan langsung dihapus. Produk yang sudah pernah dipesan hanya
dinonaktifkan supaya riwayat pesanan tetap utuh.

<img width="1152" height="1002" alt="Screenshot 2026-12-18 233249" src="https://github.com/user-attachments/assets/129bf7e6-0fc3-405d-b38c-8795a9a9b3cf" />

### 6. CRUD kategori

Kategori bisa ditambah, diubah, disembunyikan, dan dihapus. Slug yang sudah dipakai ditolak,
dan kategori yang masih berisi produk tidak bisa dihapus.

<img width="1137" height="671" alt="image" src="https://github.com/user-attachments/assets/6c128325-f800-48ba-bd55-f214bdf8a017" />

### 7. Checkout & pesanan pelanggan

Pelanggan memilih alamat dari buku alamat (CRUD alamat), membuat pesanan, lalu mengunggah
bukti transfer.

<img width="1157" height="652" alt="Screenshot 2026-12-18 233411" src="https://github.com/user-attachments/assets/89817f9d-1c62-4ed3-8a46-f902536b0fc4" />

### 8. Proses pesanan sampai selesai

Pesanan melewati beberapa tahap:

1. Admin memverifikasi pembayaran.
2. Staf gudang mengirim dengan nomor resi.
3. Pelanggan mengonfirmasi barang diterima.

Setiap perubahan tercatat di riwayat status.

<img width="1140" height="392" alt="Screenshot 2026-12-18 233455" src="https://github.com/user-attachments/assets/35c2a667-6613-401b-868b-de08af207e29" />

## Cara Menjalankan

Project ini memakai PHP CLI dan SQLite, tanpa XAMPP. Ekstensi `sqlite3` harus aktif di `php.ini`.
Ekstensi `fileinfo` disarankan aktif agar tipe file upload diperiksa dari isinya.

```bash
cd Week-12
php index.php pasang
php -S localhost:8080 router.php
```

Buka `http://localhost:8080`. Semua akun contoh memakai kata sandi `gacha2026`:

| Peran       | Email                  |
| ----------- | ---------------------- |
| Admin       | `admin@shopease.test`  |
| Staf gudang | `staf@shopease.test`   |
| Pelanggan   | `danish@shopease.test` |
| Pelanggan   | `sari@shopease.test`   |
