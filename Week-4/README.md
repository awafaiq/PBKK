# Pendaftaran Mahasiswa

Tugas Pertemuan 4 — Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Aplikasi

Aplikasi desktop pendaftaran mahasiswa berbasis **WPF (Windows Presentation
Foundation)** di **.NET 8**. Project ini dibuat menggunakan **Visual Studio 2022**.

## Deskripsi

**Pendaftaran Mahasiswa** adalah aplikasi untuk mendaftarkan mahasiswa baru
melalui formulir, lalu menampilkan data yang sudah terdaftar dalam tabel.

Berbeda dengan Windows Forms, tampilan WPF ditulis dalam **XAML** (bahasa markup
mirip HTML), sedangkan logikanya ditulis dalam **C# code-behind**. Warna dan gaya
komponen dikumpulkan di satu file (`Gaya.xaml`), mirip CSS pada web.

## Fitur

-   Formulir pendaftaran:
    -   NIM, Nama Lengkap, Email, dan Alamat (`TextBox`)
    -   Jenis Kelamin (`RadioButton`)
    -   Tanggal Lahir (`DatePicker`)
    -   Program Studi (`ComboBox`)
    -   Pernyataan persetujuan (`CheckBox`)
-   Validasi di setiap kolom, dengan pesan langsung di bawah kolom yang salah:
    -   Semua kolom wajib diisi
    -   NIM harus 10 digit angka dan tidak boleh ganda
    -   Format email harus valid
    -   Tanggal lahir tidak boleh di masa depan, dan umur minimal 15 tahun
    -   Pernyataan persetujuan wajib dicentang
-   Tabel (`DataGrid`) mahasiswa terdaftar yang ter-update otomatis
-   Angkatan terisi otomatis dari NIM (mis. 5025**24**1038 → 2024)
-   Detail mahasiswa (email, alamat, umur) muncul saat baris tabel dipilih
-   Pencarian data berdasarkan NIM, nama, atau program studi
-   Hapus data terpilih dengan dialog konfirmasi
-   Tombol Reset untuk mengosongkan formulir

## Teknologi yang Digunakan

-   **Language:** C#, XAML
-   **Framework:** WPF (Windows Presentation Foundation)
-   **IDE:** Visual Studio 2022
-   **.NET:** .NET 8.0

## Struktur Project

``` text
PendaftaranMahasiswa/
├── PendaftaranMahasiswa.sln
├── README.md
├── .gitignore
└── PendaftaranMahasiswa/
    ├── PendaftaranMahasiswa.csproj     # konfigurasi project
    ├── App.xaml                        # titik awal aplikasi & resource global
    ├── App.xaml.cs                     # pengaturan bahasa/format tanggal
    ├── Gaya.xaml                       # warna dan style semua komponen
    ├── JendelaPendaftaran.xaml         # tampilan jendela utama
    ├── JendelaPendaftaran.xaml.cs      # logika jendela utama
    └── Mahasiswa.cs                    # model data mahasiswa
```

------------------------------------------------------------------------

# Dokumentasi Penggunaan

## 1. Tampilan Awal

Saat aplikasi dijalankan, jendela terbagi menjadi dua bagian:

-   **Kiri:** tabel daftar mahasiswa dan kotak pencarian
-   **Kanan:** formulir pendaftaran

Jumlah mahasiswa terdaftar ditampilkan di pojok kanan atas. Aplikasi sudah
berisi dua data contoh.

<img width="1401" height="911" alt="Screenshot 2026-12-02 114159" src="https://github.com/user-attachments/assets/63ab819b-75a7-42ed-b6e0-6740afc3f13e" />

------------------------------------------------------------------------

## 2. Mengisi Formulir

Formulir dibagi menjadi dua bagian:

-   **Data Diri:** NIM, Nama Lengkap, Jenis Kelamin, Tanggal Lahir
-   **Akademik & Kontak:** Program Studi, Email, Alamat

Setelah semua kolom diisi dan pernyataan dicentang, klik **Daftarkan**.

<img width="501" height="760" alt="Screenshot 2026-12-02 114312" src="https://github.com/user-attachments/assets/f6d35bfa-4a2d-442e-9428-2cd7579013a1" />

------------------------------------------------------------------------

## 3. Validasi Data

Jika ada kolom yang belum benar, kolom tersebut diberi bingkai merah dan pesan
kesalahan muncul di bawahnya. Semua kesalahan ditampilkan sekaligus, dan
pesannya langsung hilang begitu kolom diperbaiki.

| Kondisi                    | Pesan                                    |
|----------------------------|------------------------------------------|
| Kolom kosong               | `... wajib diisi.`                       |
| NIM bukan 10 digit         | NIM harus terdiri dari 10 digit angka.   |
| NIM sudah ada              | NIM ... sudah terdaftar.                 |
| Email tidak valid          | Format email tidak valid                 |
| Tanggal lahir terlalu muda | Umur minimal 15 tahun.                   |
| Checkbox belum dicentang   | Centang pernyataan ini terlebih dahulu.  |

Kolom NIM hanya menerima ketikan angka, dan kalender tanggal lahir tidak
mengizinkan tanggal setelah hari ini.

<img width="507" height="752" alt="Screenshot 2026-12-02 114535" src="https://github.com/user-attachments/assets/9ea19e1b-28bd-444d-89a0-3dc9bf4810e2" />

------------------------------------------------------------------------

## 4. Data Berhasil Didaftarkan

Jika semua data valid, muncul pesan hijau di bawah formulir. Data baru langsung
masuk ke tabel dan disorot, lalu formulir dikosongkan kembali.

<img width="1371" height="836" alt="Screenshot 2026-12-02 114331" src="https://github.com/user-attachments/assets/7c2b27ed-ae83-46af-be7f-ca31c7e31f49" />

------------------------------------------------------------------------

## 5. Detail Mahasiswa

Klik salah satu baris pada tabel untuk menampilkan detail tambahan di bawah
baris tersebut: **email**, **alamat**, dan **umur**.

Kolom **Angkatan** terisi otomatis dari digit ke-5 dan ke-6 NIM.

<img width="860" height="748" alt="Screenshot 2026-12-02 114348" src="https://github.com/user-attachments/assets/bb52b925-bbe5-47a0-8c3c-607f157069d3" />

------------------------------------------------------------------------

## 6. Pencarian Data

Ketik kata kunci di kotak pencarian. Tabel langsung menyaring data berdasarkan
**NIM**, **nama**, atau **program studi**, dan keterangan di bawah judul
tabel menampilkan jumlah data yang cocok.

<img width="867" height="760" alt="Screenshot 2026-12-02 114407" src="https://github.com/user-attachments/assets/2748db3b-f555-4941-8799-519b512f124a" />

------------------------------------------------------------------------

## 7. Menghapus Data

Pilih baris pada tabel, lalu klik **Hapus Terpilih**. Aplikasi meminta
konfirmasi terlebih dahulu sebelum data dihapus.

<img width="1367" height="757" alt="Screenshot 2026-12-02 114427" src="https://github.com/user-attachments/assets/68e8c273-99d3-4347-91b5-e70fb6de8b32" />

<img width="1372" height="762" alt="Screenshot 2026-12-02 114431" src="https://github.com/user-attachments/assets/d3de6bc4-ef78-465f-8696-fdf761ed5c4d" />

------------------------------------------------------------------------

# Cara Menjalankan Project

## Menggunakan Visual Studio 2022

1.  Clone atau download repository.
2.  Buka file:

``` text
PendaftaranMahasiswa.sln
```

3.  Project akan terbuka di **Visual Studio 2022**.
4.  Pastikan **.NET 8 SDK** sudah terpasang (ikut terpasang bersama workload
    *.NET desktop development*).
5.  Jalankan aplikasi menggunakan:

``` text
F5
```

atau tombol **Start** pada Visual Studio.

------------------------------------------------------------------------
