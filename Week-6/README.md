# KRS Mahasiswa - Database Relasional & WPF ADO.NET

Tugas Pertemuan 6 - Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Tugas

Tugas ini terdiri dari dua praktikum berurutan dengan studi kasus
**Kartu Rencana Studi (KRS)**, yaitu pengambilan mata kuliah oleh mahasiswa:

1.  **Praktikum 1:** membangun database relasional `KrsMahasiswaDB` di
    **SQL Server** lengkap dengan relasi, constraint, view, data contoh, dan
    query pengujian.
2.  **Praktikum 2:** membuat aplikasi desktop **WPF (.NET 8)** yang membaca data
    dari database tersebut menggunakan **ADO.NET** dan menampilkannya pada
    `DataGrid`, dengan pola **MVVM**.

## Teknologi yang Digunakan

-   **Database:** SQL Server LocalDB, T-SQL
-   **Aplikasi:** C#, XAML, WPF (.NET 8), MVVM
-   **Akses data:** ADO.NET (`Microsoft.Data.SqlClient`)
-   **IDE:** Visual Studio 2022

## Struktur Project

``` text
Week-6/
├── KrsMahasiswaApp.sln
├── README.md
├── database/
│   ├── 01_buat_database.sql
│   ├── 02_data_contoh.sql
│   └── 03_query_uji.sql
└── KrsMahasiswaApp/
    ├── KrsMahasiswaApp.csproj
    ├── App.xaml / App.xaml.cs
    ├── Models/
    │   ├── JenisTampilan.cs
    │   ├── PilihanProdi.cs
    │   └── Ringkasan.cs
    ├── Data/
    │   ├── KoneksiDatabase.cs
    │   └── RepositoriKrs.cs
    ├── ViewModels/
    │   ├── ViewModelDasar.cs
    │   ├── PerintahRelay.cs
    │   └── JendelaUtamaViewModel.cs
    ├── Views/
    │   └── JendelaUtama.xaml / .cs
    └── Tema/
        └── Gaya.xaml
```

------------------------------------------------------------------------

# Database `KrsMahasiswaDB`

## Rancangan Tabel

| Tabel          | Isi                          | Kunci                                                        |
|----------------|------------------------------|--------------------------------------------------------------|
| `ProgramStudi` | Program studi                | PK `ProdiId`                                                 |
| `Mahasiswa`    | Data mahasiswa               | PK `MahasiswaId`, FK `ProdiId` → `ProgramStudi`              |
| `MataKuliah`   | Mata kuliah beserta kuota    | PK `MataKuliahId`, FK `ProdiId` → `ProgramStudi`             |
| `Krs`          | Pengambilan mata kuliah      | PK `KrsId`, FK `MahasiswaId` → `Mahasiswa`, FK `MataKuliahId` → `MataKuliah` |

Relasi: **ProgramStudi 1–N Mahasiswa**, **ProgramStudi 1–N MataKuliah**, dan
**Mahasiswa N–N MataKuliah** melalui tabel penghubung **Krs**.

## Constraint yang Dipakai

| Constraint               | Penerapan                                                                  |
|--------------------------|----------------------------------------------------------------------------|
| `PRIMARY KEY` + `IDENTITY` | ID unik yang bertambah otomatis di setiap tabel                          |
| `FOREIGN KEY`            | Mahasiswa dan mata kuliah hanya bisa memakai prodi yang ada; KRS hanya untuk mahasiswa dan mata kuliah yang ada |
| `UNIQUE`                 | NRP, email, kode prodi, kode mata kuliah; kombinasi (mahasiswa, mata kuliah, semester) mencegah mengambil mata kuliah yang sama dua kali |
| `CHECK`                  | Jenis kelamin `L`/`P`, angkatan 2000–2100, SKS 1–6, kuota > 0, status `Aktif`/`Batal`, format semester `YYYY/YYYY Ganjil` atau `Genap` |
| `DEFAULT`                | `WaktuDaftar` otomatis waktu sekarang, `Status` otomatis `Aktif`, `Kuota` otomatis 40 |
| `ON DELETE CASCADE`      | Jika mahasiswa dihapus, data KRS-nya ikut terhapus                         |

Dibuat juga view **`vw_DetailKrs`** yang menggabungkan keempat tabel, sehingga
aplikasi cukup membaca satu sumber untuk detail KRS.

## Data Contoh

4 program studi, 10 mahasiswa, 9 mata kuliah, dan 20 data KRS (2 di antaranya
berstatus **Batal**). Mahasiswa boleh mengambil mata kuliah lintas prodi,
misalnya mahasiswa Teknik Informatika mengambil Sistem Enterprise.

------------------------------------------------------------------------

# Aplikasi WPF + ADO.NET

## Fitur

-   **4 tampilan data** yang dipilih lewat `ComboBox`, semuanya hasil query JOIN:
    -   Data Mahasiswa
    -   Kartu Rencana Studi (KRS)
    -   Rekap SKS per Mahasiswa
    -   Peserta per Mata Kuliah (beserta sisa kuota)
-   **Filter program studi** yang isinya dibaca dari tabel `ProgramStudi`
-   **Pencarian langsung** NRP, nama, atau mata kuliah saat mengetik
-   **Kartu ringkasan**: jumlah mahasiswa, program studi, mata kuliah, KRS aktif,
    dan total SKS yang diambil
-   Keterangan query yang dipakai pada setiap tampilan
-   Baris KRS berstatus **Batal** ditampilkan abu-abu miring
-   Tombol **Muat Ulang** dan status jumlah baris beserta waktu pemuatan
-   Pesan yang jelas jika database belum dibuat

## Dokumentasi Penggunaan

### 1. Tampilan Awal — Data Mahasiswa

<img width="1497" height="952" alt="Screenshot 2026-12-12 132753" src="https://github.com/user-attachments/assets/de8053f1-0676-4843-a7e7-ab59fa54ccc4" />

### 2. Kartu Rencana Studi

Detail KRS dari view `vw_DetailKrs`. KRS yang dibatalkan tampil abu-abu.

<img width="1496" height="955" alt="Screenshot 2026-12-12 132821" src="https://github.com/user-attachments/assets/2c6145b2-8016-4327-a21e-3e198733fe22" />

### 3. Rekap SKS per Mahasiswa

<img width="1507" height="941" alt="Screenshot 2026-12-12 132845" src="https://github.com/user-attachments/assets/670bc32c-d45f-45ce-8797-ff399335b7be" />

### 4. Peserta per Mata Kuliah

<img width="1495" height="952" alt="Screenshot 2026-12-12 132854" src="https://github.com/user-attachments/assets/a8ed4dbb-0421-4580-a83c-74a78c4d8da6" />

### 5. Filter Program Studi

<img width="1498" height="953" alt="Screenshot 2026-12-12 132946" src="https://github.com/user-attachments/assets/d26d8314-f6d9-42f5-8d06-ccedd1a85b04" />

### 6. Pencarian

<img width="1515" height="962" alt="Screenshot 2026-12-12 132922" src="https://github.com/user-attachments/assets/796a9fb7-aac0-48f5-8e61-874831f557c7" />

## Cara Menjalankan Aplikasi

1.  Jalankan skrip `01_buat_database.sql` dan `02_data_contoh.sql` (lihat
    **Menjalankan Skrip** di atas).
2.  Buka `KrsMahasiswaApp.sln` di **Visual Studio 2022**.
3.  Tekan **F5**. Paket NuGet `Microsoft.Data.SqlClient` diunduh otomatis saat
    build pertama.

Untuk memakai SQL Server lain, ubah connection string di
`Data/KoneksiDatabase.cs`, misalnya `Server=localhost\SQLEXPRESS`.

------------------------------------------------------------------------

# Catatan

**Komponen ADO.NET yang dipakai.**

| Komponen          | Dipakai untuk                                                         |
|-------------------|-----------------------------------------------------------------------|
| `SqlConnection`   | Membuka koneksi ke `KrsMahasiswaDB`                                   |
| `SqlCommand`      | Menjalankan query dengan parameter `@ProdiId` dan `@Cari`             |
| `SqlDataAdapter`  | Mengisi `DataTable` untuk `DataGrid`; koneksi dibuka dan ditutup otomatis |
| `SqlDataReader`   | Membaca daftar program studi baris per baris untuk `ComboBox`         |
| `ExecuteScalar()` | Mengambil satu angka (`COUNT`, `SUM`) untuk kartu ringkasan           |
