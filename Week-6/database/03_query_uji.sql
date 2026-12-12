USE KrsMahasiswaDB;
GO

PRINT '=== 1. Mahasiswa beserta program studi (JOIN 2 tabel) ===';
SELECT m.Nrp, m.NamaLengkap, m.JenisKelamin, p.NamaProdi, m.Angkatan
FROM Mahasiswa m
JOIN ProgramStudi p ON p.ProdiId = m.ProdiId
ORDER BY m.Nrp;
GO

PRINT '=== 2. Detail KRS (JOIN 4 tabel melalui view) ===';
SELECT Nrp, NamaLengkap, KodeMk, NamaMk, Sks, Semester, Status
FROM vw_DetailKrs
ORDER BY Nrp, KodeMk;
GO

PRINT '=== 3. Total SKS aktif per mahasiswa (GROUP BY + SUM) ===';
SELECT m.Nrp, m.NamaLengkap,
       COUNT(k.KrsId)          AS JumlahMk,
       ISNULL(SUM(mk.Sks), 0)  AS TotalSks
FROM Mahasiswa m
LEFT JOIN Krs k         ON k.MahasiswaId = m.MahasiswaId AND k.Status = 'Aktif'
LEFT JOIN MataKuliah mk ON mk.MataKuliahId = k.MataKuliahId
GROUP BY m.Nrp, m.NamaLengkap
ORDER BY TotalSks DESC, m.Nrp;
GO

PRINT '=== 4. Peserta dan sisa kuota per mata kuliah (LEFT JOIN) ===';
SELECT mk.KodeMk, mk.NamaMk, mk.Kuota,
       COUNT(k.KrsId)            AS Peserta,
       mk.Kuota - COUNT(k.KrsId) AS SisaKuota
FROM MataKuliah mk
LEFT JOIN Krs k ON k.MataKuliahId = mk.MataKuliahId AND k.Status = 'Aktif'
GROUP BY mk.KodeMk, mk.NamaMk, mk.Kuota
ORDER BY Peserta DESC, mk.KodeMk;
GO

PRINT '=== 5. Rekap per program studi (HAVING) ===';
SELECT p.NamaProdi,
       COUNT(DISTINCT m.MahasiswaId) AS JumlahMahasiswa,
       COUNT(k.KrsId)                AS KrsAktif
FROM ProgramStudi p
LEFT JOIN Mahasiswa m ON m.ProdiId = p.ProdiId
LEFT JOIN Krs k       ON k.MahasiswaId = m.MahasiswaId AND k.Status = 'Aktif'
GROUP BY p.NamaProdi
HAVING COUNT(DISTINCT m.MahasiswaId) > 0
ORDER BY JumlahMahasiswa DESC;
GO

PRINT '=== 6. Uji UNIQUE: mengambil mata kuliah yang sama dua kali harus DITOLAK ===';
BEGIN TRY
    INSERT INTO Krs (MahasiswaId, MataKuliahId, Semester) VALUES (1, 1, '2026/2027 Ganjil');
    PRINT 'GAGAL: data ganda berhasil masuk.';
END TRY
BEGIN CATCH
    PRINT 'Ditolak (sesuai harapan): ' + ERROR_MESSAGE();
END CATCH
GO

PRINT '=== 7. Uji FOREIGN KEY: ProdiId yang tidak ada harus DITOLAK ===';
BEGIN TRY
    INSERT INTO Mahasiswa (Nrp, NamaLengkap, JenisKelamin, Email, TanggalLahir, Angkatan, ProdiId)
    VALUES ('9999999999', N'Uji FK', 'L', 'uji.fk@student.its.ac.id', '2006-01-01', 2024, 99);
    PRINT 'GAGAL: data dengan prodi tidak valid berhasil masuk.';
END TRY
BEGIN CATCH
    PRINT 'Ditolak (sesuai harapan): ' + ERROR_MESSAGE();
END CATCH
GO

PRINT '=== 8. Uji CHECK: SKS 7 dan jenis kelamin X harus DITOLAK ===';
BEGIN TRY
    INSERT INTO MataKuliah (KodeMk, NamaMk, Sks, ProdiId) VALUES ('UJI001', N'Uji SKS', 7, 1);
    PRINT 'GAGAL: SKS 7 berhasil masuk.';
END TRY
BEGIN CATCH
    PRINT 'Ditolak (sesuai harapan): ' + ERROR_MESSAGE();
END CATCH
BEGIN TRY
    INSERT INTO Mahasiswa (Nrp, NamaLengkap, JenisKelamin, Email, TanggalLahir, Angkatan, ProdiId)
    VALUES ('9999999998', N'Uji Check', 'X', 'uji.check@student.its.ac.id', '2006-01-01', 2024, 1);
    PRINT 'GAGAL: jenis kelamin X berhasil masuk.';
END TRY
BEGIN CATCH
    PRINT 'Ditolak (sesuai harapan): ' + ERROR_MESSAGE();
END CATCH
GO

PRINT '=== 9. Uji ON DELETE CASCADE (dibatalkan dengan ROLLBACK, data tetap utuh) ===';
BEGIN TRANSACTION;
    SELECT COUNT(*) AS KrsSebelumHapus FROM Krs WHERE MahasiswaId = 1;
    DELETE FROM Mahasiswa WHERE MahasiswaId = 1;
    SELECT COUNT(*) AS KrsSetelahHapus FROM Krs WHERE MahasiswaId = 1;
ROLLBACK TRANSACTION;
SELECT COUNT(*) AS KrsSetelahRollback FROM Krs WHERE MahasiswaId = 1;
GO
