DROP VIEW IF EXISTS v_rekap_kehadiran;
DROP TABLE IF EXISTS presensi;
DROP TABLE IF EXISTS pertemuan;
DROP TABLE IF EXISTS peserta_kelas;
DROP TABLE IF EXISTS kelas;
DROP TABLE IF EXISTS matkul;
DROP TABLE IF EXISTS pengguna;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS dosen;

CREATE TABLE dosen (
    id    INTEGER PRIMARY KEY AUTOINCREMENT,
    nidn  CHAR(10)     NOT NULL UNIQUE,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE mahasiswa (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    nrp      CHAR(10)     NOT NULL UNIQUE,
    nama     VARCHAR(100) NOT NULL,
    gender   CHAR(1)      NOT NULL CHECK (gender IN ('L', 'P')),
    angkatan INTEGER      NOT NULL CHECK (angkatan BETWEEN 2000 AND 2100),
    email    VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE pengguna (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    username       VARCHAR(30)  NOT NULL UNIQUE,
    sandi_hash     VARCHAR(255) NOT NULL,
    peran          VARCHAR(10)  NOT NULL CHECK (peran IN ('admin', 'dosen', 'mahasiswa')),
    nama           VARCHAR(100) NOT NULL,
    dosen_id       INTEGER      NULL REFERENCES dosen (id) ON DELETE CASCADE,
    mahasiswa_id   INTEGER      NULL REFERENCES mahasiswa (id) ON DELETE CASCADE,
    masuk_terakhir DATETIME     NULL
);

CREATE TABLE matkul (
    id   INTEGER PRIMARY KEY AUTOINCREMENT,
    kode CHAR(8)      NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    sks  INTEGER      NOT NULL CHECK (sks BETWEEN 1 AND 6)
);

CREATE TABLE kelas (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    matkul_id   INTEGER     NOT NULL REFERENCES matkul (id),
    dosen_id    INTEGER     NOT NULL REFERENCES dosen (id),
    nama_kelas  CHAR(2)     NOT NULL DEFAULT 'A',
    hari        VARCHAR(6)  NOT NULL CHECK (hari IN ('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')),
    jam_mulai   CHAR(5)     NOT NULL,
    jam_selesai CHAR(5)     NOT NULL,
    ruang       VARCHAR(20) NOT NULL,
    UNIQUE (matkul_id, nama_kelas),
    CHECK (jam_selesai > jam_mulai)
);

CREATE TABLE peserta_kelas (
    kelas_id     INTEGER NOT NULL REFERENCES kelas (id) ON DELETE CASCADE,
    mahasiswa_id INTEGER NOT NULL REFERENCES mahasiswa (id) ON DELETE CASCADE,
    PRIMARY KEY (kelas_id, mahasiswa_id)
);

CREATE TABLE pertemuan (
    id        INTEGER PRIMARY KEY AUTOINCREMENT,
    kelas_id  INTEGER      NOT NULL REFERENCES kelas (id) ON DELETE CASCADE,
    ke        INTEGER      NOT NULL,
    tanggal   DATE         NOT NULL,
    topik     VARCHAR(150) NOT NULL,
    kode      CHAR(6)      NOT NULL,
    status    VARCHAR(7)   NOT NULL DEFAULT 'dibuka' CHECK (status IN ('dibuka', 'ditutup')),
    dibuka    DATETIME     NOT NULL,
    berakhir  DATETIME     NOT NULL,
    UNIQUE (kelas_id, ke)
);

CREATE TABLE presensi (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    pertemuan_id INTEGER      NOT NULL REFERENCES pertemuan (id) ON DELETE CASCADE,
    mahasiswa_id INTEGER      NOT NULL REFERENCES mahasiswa (id) ON DELETE CASCADE,
    status       CHAR(1)      NOT NULL CHECK (status IN ('H', 'I', 'S', 'A')),
    waktu        DATETIME     NULL,
    keterangan   VARCHAR(150) NULL,
    UNIQUE (pertemuan_id, mahasiswa_id)
);

CREATE VIEW v_rekap_kehadiran AS
SELECT pk.kelas_id,
       pk.mahasiswa_id,
       COUNT(pr.id)                        AS total,
       COALESCE(SUM(pr.status = 'H'), 0)   AS hadir,
       COALESCE(SUM(pr.status = 'I'), 0)   AS izin,
       COALESCE(SUM(pr.status = 'S'), 0)   AS sakit,
       COALESCE(SUM(pr.status = 'A'), 0)   AS alpa,
       ROUND(100.0 * COALESCE(SUM(pr.status = 'H'), 0) / NULLIF(COUNT(pr.id), 0), 1) AS persen
FROM peserta_kelas pk
LEFT JOIN pertemuan p ON p.kelas_id = pk.kelas_id AND p.status = 'ditutup'
LEFT JOIN presensi pr ON pr.pertemuan_id = p.id AND pr.mahasiswa_id = pk.mahasiswa_id
GROUP BY pk.kelas_id, pk.mahasiswa_id;
