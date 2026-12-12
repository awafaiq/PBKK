# Pendaftaran Mahasiswa - Database Relasional

Tugas Pertemuan 5 - Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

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
    ├── App.xaml / App.xaml.cs
    ├── Models/
    │   ├── Mahasiswa.cs
    │   └── RingkasanStatistik.cs
    ├── Data/
    │   ├── KoneksiDatabase.cs
    │   └── MahasiswaRepository.cs
    ├── ViewModels/
    │   ├── ViewModelDasar.cs
    │   ├── PerintahRelay.cs
    │   └── JendelaUtamaViewModel.cs
    ├── Layanan/
    │   ├── ILayananDialog.cs
    │   └── LayananDialog.cs
    ├── Views/
    │   └── JendelaUtama.xaml / .cs
    └── Tema/
        └── Gaya.xaml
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

<img width="1472" height="975" alt="Screenshot 2026-12-12 094632" src="https://github.com/user-attachments/assets/576bcc7a-e372-4e92-b120-f683c3f1bba2" />

------------------------------------------------------------------------

## 2. Menambah Data

Isi NIM, nama, jurusan, jenis kelamin, dan email, lalu klik **Tambah**.

<img width="481" height="683" alt="Screenshot 2026-12-12 094730" src="https://github.com/user-attachments/assets/01cb2c00-d24b-47d0-9f70-2274043da78b" />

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

<img width="491" height="668" alt="Screenshot 2026-12-12 094806" src="https://github.com/user-attachments/assets/90415725-a9a8-410a-91ba-7f04da423620" />

------------------------------------------------------------------------

## 4. Data Berhasil Ditambahkan

Data baru langsung muncul di tabel, statistik ikut diperbarui, dan muncul
pesan hijau di bawah formulir.

<img width="1440" height="670" alt="Screenshot 2026-12-12 094746" src="https://github.com/user-attachments/assets/f8fae5a3-d030-400e-87a8-35b4982f8a95" />

------------------------------------------------------------------------

## 5. Mengubah Data

Klik salah satu baris pada tabel. Formulir berpindah ke **mode ubah** dan terisi
data mahasiswa tersebut. Ubah datanya, lalu klik **Ubah**. Klik **Batal** untuk
kembali ke mode tambah.

<img width="1442" height="682" alt="Screenshot 2026-12-12 094855" src="https://github.com/user-attachments/assets/16eda214-63fc-41ba-a130-5906b915168d" />

<img width="1443" height="700" alt="Screenshot 2026-12-12 094909" src="https://github.com/user-attachments/assets/756dd705-9f05-4959-b122-560bdb03014e" />

------------------------------------------------------------------------

## 6. Pencarian

Ketik kata kunci pada kotak pencarian. Tabel langsung tersaring berdasarkan NIM,
nama, jurusan, atau email, dan keterangan di bawah judul tabel menampilkan
jumlah data yang cocok.

<img width="967" height="698" alt="Screenshot 2026-12-12 094920" src="https://github.com/user-attachments/assets/7cd87f74-a565-4356-834f-52ca1f900d50" />

------------------------------------------------------------------------

## 7. Menghapus Data

Pilih baris, lalu klik **Hapus**. Aplikasi meminta konfirmasi sebelum data
dihapus dari database.

<img width="1455" height="690" alt="Screenshot 2026-12-12 094946" src="https://github.com/user-attachments/assets/fb08d596-ffbd-4b38-b92a-cc827392996f" />

<img width="1442" height="691" alt="Screenshot 2026-12-12 094958" src="https://github.com/user-attachments/assets/18fd9bb2-3dde-4141-9424-51ddfdb5d740" />

------------------------------------------------------------------------

## 8. Data di SQL Server

Data yang dikelola aplikasi tersimpan di tabel `dbo.Mahasiswa` pada database
`DataMahasiswaDB`. Isinya dapat dicek langsung dari terminal:

``` text
sqlcmd -S "(localdb)\MSSQLLocalDB" -E -Q "SELECT * FROM DataMahasiswaDB.dbo.Mahasiswa"
```

<img width="1017" height="236" alt="Screenshot 2026-12-12 095109" src="https://github.com/user-attachments/assets/87a7a626-a7dc-414d-806d-51b9087ad4b2" />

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

-
