# Manajemen Data Mahasiswa

Tugas Pertemuan 5 — Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Aplikasi

Aplikasi desktop pengelolaan data mahasiswa berbasis **WPF (.NET 8)** dengan pola
arsitektur **MVVM** dan database **SQL Server** melalui **ADO.NET**.
Project ini dibuat menggunakan **Visual Studio 2022**.

## Deskripsi

**Manajemen Data Mahasiswa** digunakan untuk menambah, menampilkan, mengubah,
menghapus, dan mencari data mahasiswa (NIM, nama, jurusan, jenis kelamin, email).
Seluruh data disimpan di SQL Server, sehingga tetap ada ketika aplikasi ditutup.
Statistik jumlah mahasiswa dihitung langsung dari database.

## Fitur

-   **Create:** menambah mahasiswa baru (`INSERT`)
-   **Read:** tabel dimuat dari database saat aplikasi dibuka (`SELECT`)
-   **Update:** pilih baris, ubah data, lalu simpan (`UPDATE`)
-   **Delete:** pilih baris, hapus dengan dialog konfirmasi (`DELETE`)
-   **Pencarian langsung** saat mengetik berdasarkan NIM, nama, jurusan, atau email (`LIKE`)
-   **Statistik:** total mahasiswa, jumlah laki-laki dan perempuan
    (`COUNT`, `SUM(CASE ...)`), serta sebaran per jurusan (`GROUP BY`) dalam bentuk diagram batang
-   **Validasi** dengan pesan di bawah setiap kolom:
    -   Semua kolom wajib diisi
    -   NIM berupa angka, minimal 5 digit, dan tidak boleh ganda
    -   Format email harus valid
-   **Angkatan** terisi otomatis dari NIM (mis. 5025**24**1038 → 2024)
-   Database dan tabel **dibuat otomatis** saat aplikasi pertama kali dijalankan,
    lengkap dengan data contoh

## Teknologi yang Digunakan

-   **Language:** C#, XAML
-   **Framework:** WPF (.NET 8)
-   **Arsitektur:** MVVM (Model–View–ViewModel)
-   **Database:** SQL Server LocalDB
-   **Akses data:** ADO.NET (`Microsoft.Data.SqlClient`)
-   **IDE:** Visual Studio 2022

## Arsitektur MVVM

``` text
View (XAML) ──Binding / Command──► ViewModel ──panggil──► Repository (ADO.NET) ──► SQL Server
     ▲                                  │
     └────────── PropertyChanged ───────┘
```

| Lapisan        | File                        | Tugas                                                        |
|----------------|-----------------------------|--------------------------------------------------------------|
| **Model**      | `Mahasiswa`, `RingkasanStatistik` | Hanya berisi data, tidak mengenal UI maupun database   |
| **View**       | `JendelaUtama.xaml`         | Hanya tampilan; tidak ada event `Click`, semua lewat `{Binding}` dan `Command` |
| **ViewModel**  | `JendelaUtamaViewModel`     | Menyimpan isi form, daftar, statistik, validasi, dan logika CRUD |
| **Repository** | `MahasiswaRepository`       | Satu-satunya bagian yang mengakses SQL Server                |

## Struktur Project

``` text
ManajemenMahasiswa/
├── ManajemenMahasiswa.sln
├── README.md
├── .gitignore
└── ManajemenMahasiswa/
    ├── ManajemenMahasiswa.csproj
    ├── App.xaml / App.xaml.cs          # titik awal, inisialisasi database
    ├── Models/
    │   ├── Mahasiswa.cs
    │   └── RingkasanStatistik.cs
    ├── Data/
    │   ├── KoneksiDatabase.cs          # connection string, pembuatan DB & tabel
    │   └── MahasiswaRepository.cs      # query ADO.NET (CRUD, cari, statistik)
    ├── ViewModels/
    │   ├── ViewModelDasar.cs           # INotifyPropertyChanged
    │   ├── PerintahRelay.cs            # ICommand
    │   └── JendelaUtamaViewModel.cs
    ├── Layanan/
    │   ├── ILayananDialog.cs
    │   └── LayananDialog.cs            # dialog konfirmasi hapus
    ├── Views/
    │   └── JendelaUtama.xaml / .cs
    └── Tema/
        └── Gaya.xaml                   # warna dan style komponen
```

## Rancangan Database

Database `DataMahasiswaDB`, tabel `dbo.Mahasiswa`:

| Kolom        | Tipe            | Keterangan                    |
|--------------|-----------------|-------------------------------|
| `Id`         | `INT IDENTITY`  | Primary key                   |
| `Nim`        | `VARCHAR(20)`   | Unik                          |
| `Nama`       | `NVARCHAR(100)` |                               |
| `Jurusan`    | `NVARCHAR(100)` |                               |
| `Gender`     | `NVARCHAR(20)`  | Laki-laki / Perempuan         |
| `Email`      | `NVARCHAR(100)` |                               |
| `DibuatPada` | `DATETIME2`     | Otomatis diisi waktu tersimpan |

------------------------------------------------------------------------

# Dokumentasi Penggunaan

## 1. Tampilan Awal

Saat aplikasi dibuka, data mahasiswa dimuat dari SQL Server. Bagian atas
menampilkan statistik total, jumlah laki-laki dan perempuan, serta sebaran per
jurusan. Di bawahnya terdapat tabel data (kiri) dan formulir (kanan).

<!-- Sisipkan screenshot: 01-tampilan-awal -->

------------------------------------------------------------------------

## 2. Menambah Data

Isi NIM, nama, jurusan, jenis kelamin, dan email, lalu klik **Tambah**.

<!-- Sisipkan screenshot: 02-isi-form -->

------------------------------------------------------------------------

## 3. Validasi Data

Jika ada kolom yang belum benar, pesan kesalahan muncul di bawah kolom tersebut
dan data tidak disimpan. Pesan hilang begitu kolomnya diperbaiki.

| Kondisi                 | Pesan                                      |
|-------------------------|--------------------------------------------|
| Kolom kosong            | `... wajib diisi.` / `Pilih ...`           |
| NIM bukan angka / < 5   | NIM harus berupa angka, minimal 5 digit.   |
| NIM sudah ada           | NIM sudah terdaftar.                       |
| Email tidak valid       | Format email tidak valid                   |

<!-- Sisipkan screenshot: 03-validasi -->

------------------------------------------------------------------------

## 4. Data Berhasil Ditambahkan

Data baru langsung muncul di tabel, statistik ikut diperbarui, dan muncul
pesan hijau di bawah formulir.

<!-- Sisipkan screenshot: 04-berhasil-tambah -->

------------------------------------------------------------------------

## 5. Mengubah Data

Klik salah satu baris pada tabel. Formulir berpindah ke **mode ubah** dan terisi
data mahasiswa tersebut. Ubah datanya, lalu klik **Ubah**. Klik **Batal** untuk
kembali ke mode tambah.

<!-- Sisipkan screenshot: 05-mode-ubah -->

<!-- Sisipkan screenshot: 06-berhasil-ubah -->

------------------------------------------------------------------------

## 6. Pencarian

Ketik kata kunci pada kotak pencarian. Tabel langsung tersaring berdasarkan NIM,
nama, jurusan, atau email, dan keterangan di bawah judul tabel menampilkan
jumlah data yang cocok.

<!-- Sisipkan screenshot: 07-pencarian -->

------------------------------------------------------------------------

## 7. Menghapus Data

Pilih baris, lalu klik **Hapus**. Aplikasi meminta konfirmasi sebelum data
dihapus dari database.

<!-- Sisipkan screenshot: 08-konfirmasi-hapus -->

------------------------------------------------------------------------

## 8. Data di SQL Server

Data yang dikelola aplikasi tersimpan di tabel `dbo.Mahasiswa` pada database
`DataMahasiswaDB`. Isinya dapat dicek langsung dari terminal:

``` text
sqlcmd -S "(localdb)\MSSQLLocalDB" -E -Q "SELECT * FROM DataMahasiswaDB.dbo.Mahasiswa"
```

<!-- Sisipkan screenshot: 09-data-sql-server -->

------------------------------------------------------------------------

# Cara Menjalankan Project

## Menggunakan Visual Studio 2022

1.  Clone atau download repository.
2.  Buka file:

``` text
ManajemenMahasiswa.sln
```

3.  Pastikan **SQL Server LocalDB** terpasang (ikut terpasang bersama workload
    *.NET desktop development* / *Data storage and processing*). Cek dengan:

``` text
sqllocaldb info MSSQLLocalDB
```

4.  Jalankan aplikasi dengan **F5**. Paket NuGet `Microsoft.Data.SqlClient`
    diunduh otomatis saat build pertama.

Database `DataMahasiswaDB` dan tabel `Mahasiswa` dibuat otomatis saat aplikasi
pertama kali dijalankan. Untuk memakai SQL Server lain (misalnya SQL Express),
ubah nilai `Server` di `Data/KoneksiDatabase.cs`, contoh `localhost\SQLEXPRESS`.

------------------------------------------------------------------------

# Catatan

**MVVM.** `JendelaUtama.xaml` tidak memiliki event handler. Setiap kolom form
terhubung ke properti ViewModel dengan `{Binding}`, dan setiap tombol terhubung
ke `Command`. Code-behind hanya berisi pengaturan `DataContext`.

**INotifyPropertyChanged.** `ViewModelDasar` memberi tahu View setiap kali nilai
properti berubah, sehingga tampilan ter-update otomatis tanpa mengakses kontrol
UI dari kode.

**ICommand.** `PerintahRelay` menghubungkan tombol ke method ViewModel. Tombol
**Ubah** dan **Hapus** hanya aktif dan terlihat saat ada data yang dipilih.

**Dialog tanpa melanggar MVVM.** ViewModel tidak memanggil `MessageBox` secara
langsung, melainkan melalui interface `ILayananDialog`. Dengan begitu ViewModel
tetap terpisah dari UI dan mudah diuji.

**ADO.NET dengan parameter.** Semua query memakai parameter (`@Nim`, `@Nama`, …)
untuk mencegah SQL Injection. NIM juga dijaga dengan constraint `UNIQUE` di
database sebagai lapisan kedua jika validasi aplikasi terlewati.