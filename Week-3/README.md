# Kalkulator Ilmiah

Tugas Pertemuan 3 — Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Aplikasi

Aplikasi kalkulator desktop berbasis **C# Windows Forms** dengan fungsi
ilmiah dan riwayat perhitungan. Project ini dibuat menggunakan
**Visual Studio 2022**.

## Deskripsi

**Kalkulator Ilmiah** adalah aplikasi kalkulator yang menghitung ekspresi
matematika secara utuh, bukan per langkah. Pengguna dapat mengetik ekspresi
seperti `2 + 3 × (4 − 1)²` lalu menekan **=**. 

Selama mengetik, hasil sementara ditampilkan sebagai pratinjau berwarna abu-abu
sehingga pengguna bisa melihat hasilnya sebelum menekan **=**.

## Fitur

-   Operasi dasar: penjumlahan, pengurangan, perkalian, pembagian
-   Pangkat (`xʸ`), kuadrat (`x²`), akar kuadrat (`√x`), dan persen (`%`)
-   Fungsi trigonometri `sin`, `cos`, `tan` dengan mode **DEG** / **RAD**
-   Logaritma natural (`ln`) dan logaritma basis 10 (`log`)
-   Konstanta `π` dan tanda kurung, termasuk kurung yang ditutup otomatis
-   Pratinjau hasil secara langsung saat mengetik
-   Validasi kesalahan:
    -   Pembagian dengan nol
    -   Akar dari bilangan negatif
    -   `ln` / `log` dari bilangan ≤ 0
    -   `tan` pada sudut tidak terdefinisi (mis. 90°)
    -   Ekspresi tidak valid
-   Panel riwayat perhitungan; klik dua kali untuk memakai hasil sebelumnya
-   Dukungan keyboard (angka, operator, Enter, Backspace, Esc)

## Teknologi yang Digunakan

-   **Language:** C#
-   **Framework:** Windows Forms
-   **IDE:** Visual Studio 2022
-   **.NET:** .NET 8.0

## Struktur Project

``` text
KalkulatorIlmiah/
├── KalkulatorIlmiah.sln
├── README.md
├── .gitignore
└── KalkulatorIlmiah/
    ├── KalkulatorIlmiah.csproj     # konfigurasi project
    ├── Program.cs                  # entry point aplikasi
    ├── FormKalkulator.cs           # tampilan dan logika input
    ├── FormKalkulator.Designer.cs  # pengaturan dasar form
    └── MesinHitung.cs              # mesin penghitung ekspresi
```

------------------------------------------------------------------------

# Dokumentasi Penggunaan

## 1. Tampilan Awal

Saat aplikasi dijalankan, tampilan terbagi menjadi dua bagian:

-   **Kiri:** layar hasil, tombol fungsi ilmiah, dan keypad angka
-   **Kanan:** panel riwayat perhitungan

<img width="802" height="753" alt="Screenshot 2026-12-02 102338" src="https://github.com/user-attachments/assets/29a4a9ad-3f09-474f-946d-2eb77ad4a359" />

------------------------------------------------------------------------

## 2. Operasi Dasar

Ketik angka dan operator, lalu tekan **=** atau **Enter**. Ekspresi
ditampilkan di bagian atas layar, dan hasilnya ditampilkan dengan huruf besar.

Contoh: `12 + 8 × 2` → **28** (perkalian dikerjakan lebih dulu).

<img width="795" height="760" alt="Screenshot 2026-12-02 102405" src="https://github.com/user-attachments/assets/c14865c2-c818-4f3a-a868-a65f4ad5c95e" />

------------------------------------------------------------------------

## 3. Pratinjau Hasil

Selama ekspresi diketik, hasil sementara muncul dengan warna abu-abu.
Setelah **=** ditekan, hasil ditampilkan dengan warna gelap dan masuk ke
riwayat.

<img width="796" height="752" alt="Screenshot 2026-12-02 102424" src="https://github.com/user-attachments/assets/e0effd99-10ce-478d-80ca-8ae9f329693b" />

------------------------------------------------------------------------

## 4. Fungsi Ilmiah

Tombol pada baris atas keypad:

| Tombol            | Fungsi                                  |
|-------------------|-----------------------------------------|
| `sin` `cos` `tan` | Trigonometri                            |
| `DEG` / `RAD`     | Mengganti satuan sudut derajat / radian |
| `ln` `log`        | Logaritma natural / basis 10            |
| `√x`              | Akar kuadrat                            |
| `x²` `xʸ`         | Kuadrat / pangkat                       |
| `π`               | Konstanta pi                            |
| `(` `)`           | Tanda kurung                            |

Contoh: `sin(30)` pada mode **DEG** → **0.5**

Kurung yang belum ditutup akan ditutup otomatis saat menekan **=**.

<img width="525" height="750" alt="Screenshot 2026-12-02 102459" src="https://github.com/user-attachments/assets/0eab059a-2449-45c8-83d0-8ff3e883a5f9" />

------------------------------------------------------------------------

## 5. Validasi Kesalahan

Jika perhitungan tidak dapat dilakukan, layar menampilkan pesan berwarna
merah, tanpa membuka jendela pop-up.

| Input      | Pesan                    |
|------------|--------------------------|
| `10 ÷ 0`   | Tidak bisa dibagi nol    |
| `√(−9)`    | Akar bilangan negatif    |
| `log(0)`   | log butuh bilangan > 0   |
| `tan(90)`  | tan tidak terdefinisi    |

<img width="526" height="760" alt="Screenshot 2026-12-02 102509" src="https://github.com/user-attachments/assets/db85f45d-4259-4d0a-bce2-0c709e76f9c9" />

------------------------------------------------------------------------

## 6. Riwayat Perhitungan

Setiap perhitungan yang berhasil disimpan di panel **Riwayat**, dengan hasil
terbaru di urutan teratas.

-   **Klik dua kali** pada salah satu riwayat untuk memakai hasilnya di
    perhitungan berikutnya
-   Tombol **Hapus** mengosongkan seluruh riwayat

<img width="257" height="702" alt="Screenshot 2026-12-02 102521" src="https://github.com/user-attachments/assets/a8ca00ec-a2e4-4ab8-84fb-92d7184264da" />

------------------------------------------------------------------------

## 7. Pintasan Keyboard

| Tombol keyboard      | Fungsi                  |
|----------------------|-------------------------|
| `0`–`9`, `.`         | Angka                   |
| `+` `-` `*` `/` `^`  | Operator                |
| `(` `)` `%`          | Kurung dan persen       |
| `p`                  | π                       |
| `Enter` / `=`        | Hitung                  |
| `Backspace`          | Hapus satu karakter     |
| `Esc` / `Delete`     | Bersihkan layar         |

------------------------------------------------------------------------

# Cara Menjalankan Project

## Menggunakan Visual Studio 2022

1.  Clone atau download repository.
2.  Buka file:

``` text
KalkulatorIlmiah.sln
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

Tampilan aplikasi dibangun melalui kode di `FormKalkulator.cs`
menggunakan `TableLayoutPanel`, sehingga ukuran tombol menyesuaikan saat
jendela diubah ukurannya.

Perhitungan dilakukan oleh class `MesinHitung` yang menerapkan
*recursive descent parser* dengan urutan prioritas:

1.  Kurung dan fungsi (`sin`, `√`, `log`, …)
2.  Persen
3.  Pangkat
4.  Tanda negatif
5.  Perkalian dan pembagian
6.  Penjumlahan dan pengurangan

Riwayat disimpan di memori selama aplikasi berjalan, sehingga riwayat akan
hilang ketika aplikasi ditutup.
