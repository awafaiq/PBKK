USE KrsMahasiswaDB;
GO

INSERT INTO ProgramStudi (KodeProdi, NamaProdi, Fakultas) VALUES
('IF', N'Teknik Informatika',  N'Fakultas Teknologi Elektro dan Informatika Cerdas'),
('SI', N'Sistem Informasi',    N'Fakultas Teknologi Elektro dan Informatika Cerdas'),
('TI', N'Teknologi Informasi', N'Fakultas Teknologi Elektro dan Informatika Cerdas'),
('SD', N'Sains Data',          N'Fakultas Sains dan Analitika Data');
GO

INSERT INTO Mahasiswa (Nrp, NamaLengkap, JenisKelamin, Email, TanggalLahir, Angkatan, ProdiId) VALUES
('5025241038', N'Danish Faiq Ibad Yuadi', 'L', 'danish.faiq@student.its.ac.id',  '2006-04-10', 2024, 1),
('5025241048', N'Candra Wijaya',          'L', 'candra.wijaya@student.its.ac.id', '2006-03-14', 2024, 1),
('5025241052', N'Aulia Rahmawati',        'P', 'aulia.rahma@student.its.ac.id',   '2006-06-02', 2024, 1),
('5026241021', N'Salsabila Putri',        'P', 'salsa.putri@student.its.ac.id',   '2005-11-02', 2024, 2),
('5026241033', N'Galih Prasetyo',         'L', 'galih.prasetyo@student.its.ac.id','2006-01-27', 2024, 2),
('5027231015', N'Nadia Rahma',            'P', 'nadia.rahma@student.its.ac.id',   '2005-08-19', 2023, 3),
('5027241009', N'Yoga Firmansyah',        'L', 'yoga.firman@student.its.ac.id',   '2006-02-11', 2024, 3),
('5052241004', N'Rizky Pratama',          'L', 'rizky.pratama@student.its.ac.id', '2006-09-05', 2024, 4),
('5052241017', N'Intan Maharani',         'P', 'intan.maharani@student.its.ac.id','2006-07-23', 2024, 4),
('5052231011', N'Bagas Saputra',          'L', 'bagas.saputra@student.its.ac.id', '2005-05-30', 2023, 4);
GO

INSERT INTO MataKuliah (KodeMk, NamaMk, Sks, Kuota, ProdiId) VALUES
('EF234501', N'Pemrograman Berbasis Kerangka Kerja', 3, 40, 1),
('EF234502', N'Basis Data',                          3, 45, 1),
('EF234503', N'Pemodelan dan Simulasi',              3, 35, 1),
('EF234504', N'Struktur Data',                       4, 45, 1),
('ER234501', N'Sistem Enterprise',                   3, 40, 2),
('ER234502', N'Analisis Proses Bisnis',              3, 40, 2),
('ET234501', N'Jaringan Komputer',                   3, 40, 3),
('ED234501', N'Pembelajaran Mesin',                  4, 30, 4),
('ED234502', N'Visualisasi Data',                    2, 30, 4);
GO

INSERT INTO Krs (MahasiswaId, MataKuliahId, Semester, WaktuDaftar, Status) VALUES
(1, 1, '2026/2027 Ganjil', '2026-08-17 08:05', 'Aktif'),
(1, 2, '2026/2027 Ganjil', '2026-08-17 08:06', 'Aktif'),
(1, 3, '2026/2027 Ganjil', '2026-08-17 08:07', 'Aktif'),
(1, 5, '2026/2027 Ganjil', '2026-08-17 08:09', 'Aktif'),
(2, 1, '2026/2027 Ganjil', '2026-08-17 09:12', 'Aktif'),
(2, 4, '2026/2027 Ganjil', '2026-08-17 09:14', 'Aktif'),
(2, 7, '2026/2027 Ganjil', '2026-08-17 09:15', 'Batal'),
(3, 1, '2026/2027 Ganjil', '2026-08-17 10:20', 'Aktif'),
(3, 2, '2026/2027 Ganjil', '2026-08-17 10:21', 'Aktif'),
(4, 5, '2026/2027 Ganjil', '2026-08-18 07:45', 'Aktif'),
(4, 6, '2026/2027 Ganjil', '2026-08-18 07:46', 'Aktif'),
(4, 2, '2026/2027 Ganjil', '2026-08-18 07:48', 'Aktif'),
(5, 5, '2026/2027 Ganjil', '2026-08-18 13:02', 'Aktif'),
(6, 7, '2026/2027 Ganjil', '2026-08-18 14:30', 'Aktif'),
(6, 1, '2026/2027 Ganjil', '2026-08-18 14:31', 'Aktif'),
(7, 7, '2026/2027 Ganjil', '2026-08-19 08:10', 'Aktif'),
(8, 8, '2026/2027 Ganjil', '2026-08-19 10:00', 'Aktif'),
(8, 9, '2026/2027 Ganjil', '2026-08-19 10:01', 'Aktif'),
(9, 8, '2026/2027 Ganjil', '2026-08-19 11:15', 'Aktif'),
(9, 2, '2026/2027 Ganjil', '2026-08-19 11:17', 'Batal');
GO

PRINT 'Data contoh berhasil dimasukkan: 4 program studi, 10 mahasiswa, 9 mata kuliah, 20 KRS.';
GO
