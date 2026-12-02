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

<!-- Sisipkan screenshot: 01-tampilan-awal -->

------------------------------------------------------------------------

## 2. Mengisi Formulir

Formulir dibagi menjadi dua bagian:

-   **Data Diri:** NIM, Nama Lengkap, Jenis Kelamin, Tanggal Lahir
-   **Akademik & Kontak:** Program Studi, Email, Alamat

Setelah semua kolom diisi dan pernyataan dicentang, klik **Daftarkan**.

<!-- Sisipkan screenshot: 02-isi-formulir -->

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

<!-- Sisipkan screenshot: 03-validasi -->

------------------------------------------------------------------------

## 4. Data Berhasil Didaftarkan

Jika semua data valid, muncul pesan hijau di bawah formulir. Data baru langsung
masuk ke tabel dan disorot, lalu formulir dikosongkan kembali.

<!-- Sisipkan screenshot: 04-berhasil -->

------------------------------------------------------------------------

## 5. Detail Mahasiswa

Klik salah satu baris pada tabel untuk menampilkan detail tambahan di bawah
baris tersebut: **email**, **alamat**, dan **umur**.

Kolom **Angkatan** terisi otomatis dari digit ke-5 dan ke-6 NIM.

<!-- Sisipkan screenshot: 05-detail -->

------------------------------------------------------------------------

## 6. Pencarian Data

Ketik kata kunci di kotak pencarian. Tabel langsung menyaring data berdasarkan
**NIM**, **nama**, atau **program studi**, dan keterangan di bawah judul
tabel menampilkan jumlah data yang cocok.

<!-- Sisipkan screenshot: 06-pencarian -->

------------------------------------------------------------------------

## 7. Menghapus Data

Pilih baris pada tabel, lalu klik **Hapus Terpilih**. Aplikasi meminta
konfirmasi terlebih dahulu sebelum data dihapus.

<!-- Sisipkan screenshot: 07-konfirmasi-hapus -->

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

# Catatan

**XAML dan code-behind.** `JendelaPendaftaran.xaml` hanya berisi tampilan,
sedangkan `JendelaPendaftaran.xaml.cs` berisi perilakunya. Keduanya terhubung
melalui `x:Class`. Komponen yang diberi `x:Name` (mis. `txtNim`) dapat dipakai
langsung sebagai variabel di C#.

**Resource dan Style.** Warna dan gaya didefinisikan sekali di `Gaya.xaml`,
lalu dipakai ulang dengan `{StaticResource ...}`. Bingkai merah pada kolom
yang salah dipicu dari kode dengan `Tag = "error"` dan sebuah `Trigger` di style
`TextBox`.

**ObservableCollection.** Data disimpan dalam `ObservableCollection<Mahasiswa>`
yang otomatis memberi tahu `DataGrid` setiap ada perubahan, sehingga tabel
ter-update tanpa refresh manual.

**Data binding.** Kolom tabel memakai `{Binding Nama}` sehingga isi sel diambil
langsung dari properti objek `Mahasiswa`.

**ICollectionView.** Pencarian memakai `Filter` pada `ICollectionView`. Data
asli tidak berubah, hanya tampilannya yang disaring.

Data disimpan di memori selama aplikasi berjalan, sehingga data akan hilang
ketika aplikasi ditutup.
