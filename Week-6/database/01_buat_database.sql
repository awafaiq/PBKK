IF DB_ID('KrsMahasiswaDB') IS NOT NULL
BEGIN
    ALTER DATABASE KrsMahasiswaDB SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE KrsMahasiswaDB;
END
GO

CREATE DATABASE KrsMahasiswaDB;
GO

USE KrsMahasiswaDB;
GO

CREATE TABLE ProgramStudi (
    ProdiId    INT IDENTITY(1,1) NOT NULL,
    KodeProdi  VARCHAR(10)       NOT NULL,
    NamaProdi  NVARCHAR(100)     NOT NULL,
    Fakultas   NVARCHAR(150)     NOT NULL,
    CONSTRAINT PK_ProgramStudi PRIMARY KEY (ProdiId),
    CONSTRAINT UQ_ProgramStudi_Kode UNIQUE (KodeProdi)
);
GO

CREATE TABLE Mahasiswa (
    MahasiswaId   INT IDENTITY(1,1) NOT NULL,
    Nrp           VARCHAR(20)       NOT NULL,
    NamaLengkap   NVARCHAR(100)     NOT NULL,
    JenisKelamin  CHAR(1)           NOT NULL,
    Email         NVARCHAR(100)     NOT NULL,
    TanggalLahir  DATE              NOT NULL,
    Angkatan      SMALLINT          NOT NULL,
    ProdiId       INT               NOT NULL,
    CONSTRAINT PK_Mahasiswa PRIMARY KEY (MahasiswaId),
    CONSTRAINT UQ_Mahasiswa_Nrp UNIQUE (Nrp),
    CONSTRAINT UQ_Mahasiswa_Email UNIQUE (Email),
    CONSTRAINT CK_Mahasiswa_JenisKelamin CHECK (JenisKelamin IN ('L', 'P')),
    CONSTRAINT CK_Mahasiswa_Angkatan CHECK (Angkatan BETWEEN 2000 AND 2100),
    CONSTRAINT FK_Mahasiswa_ProgramStudi FOREIGN KEY (ProdiId) REFERENCES ProgramStudi (ProdiId)
);
GO

CREATE TABLE MataKuliah (
    MataKuliahId  INT IDENTITY(1,1) NOT NULL,
    KodeMk        VARCHAR(10)       NOT NULL,
    NamaMk        NVARCHAR(100)     NOT NULL,
    Sks           TINYINT           NOT NULL,
    Kuota         SMALLINT          NOT NULL CONSTRAINT DF_MataKuliah_Kuota DEFAULT 40,
    ProdiId       INT               NOT NULL,
    CONSTRAINT PK_MataKuliah PRIMARY KEY (MataKuliahId),
    CONSTRAINT UQ_MataKuliah_Kode UNIQUE (KodeMk),
    CONSTRAINT CK_MataKuliah_Sks CHECK (Sks BETWEEN 1 AND 6),
    CONSTRAINT CK_MataKuliah_Kuota CHECK (Kuota > 0),
    CONSTRAINT FK_MataKuliah_ProgramStudi FOREIGN KEY (ProdiId) REFERENCES ProgramStudi (ProdiId)
);
GO

CREATE TABLE Krs (
    KrsId         INT IDENTITY(1,1) NOT NULL,
    MahasiswaId   INT               NOT NULL,
    MataKuliahId  INT               NOT NULL,
    Semester      VARCHAR(20)       NOT NULL,
    WaktuDaftar   DATETIME2(0)      NOT NULL CONSTRAINT DF_Krs_WaktuDaftar DEFAULT SYSDATETIME(),
    Status        VARCHAR(10)       NOT NULL CONSTRAINT DF_Krs_Status DEFAULT 'Aktif',
    CONSTRAINT PK_Krs PRIMARY KEY (KrsId),
    CONSTRAINT CK_Krs_Status CHECK (Status IN ('Aktif', 'Batal')),
    CONSTRAINT CK_Krs_Semester CHECK (
        Semester LIKE '[0-9][0-9][0-9][0-9]/[0-9][0-9][0-9][0-9] Ganjil'
        OR Semester LIKE '[0-9][0-9][0-9][0-9]/[0-9][0-9][0-9][0-9] Genap'
    ),
    CONSTRAINT UQ_Krs_MahasiswaMatkulSemester UNIQUE (MahasiswaId, MataKuliahId, Semester),
    CONSTRAINT FK_Krs_Mahasiswa FOREIGN KEY (MahasiswaId) REFERENCES Mahasiswa (MahasiswaId) ON DELETE CASCADE,
    CONSTRAINT FK_Krs_MataKuliah FOREIGN KEY (MataKuliahId) REFERENCES MataKuliah (MataKuliahId)
);
GO

CREATE INDEX IX_Mahasiswa_ProdiId ON Mahasiswa (ProdiId);
CREATE INDEX IX_MataKuliah_ProdiId ON MataKuliah (ProdiId);
CREATE INDEX IX_Krs_MataKuliahId ON Krs (MataKuliahId);
GO

CREATE VIEW vw_DetailKrs AS
SELECT
    k.KrsId,
    m.MahasiswaId,
    m.Nrp,
    m.NamaLengkap,
    p.ProdiId,
    p.NamaProdi,
    mk.KodeMk,
    mk.NamaMk,
    mk.Sks,
    k.Semester,
    k.Status,
    k.WaktuDaftar
FROM Krs k
JOIN Mahasiswa    m  ON m.MahasiswaId   = k.MahasiswaId
JOIN ProgramStudi p  ON p.ProdiId       = m.ProdiId
JOIN MataKuliah   mk ON mk.MataKuliahId = k.MataKuliahId;
GO

PRINT 'Database KrsMahasiswaDB, 4 tabel, dan view vw_DetailKrs berhasil dibuat.';
GO
