DROP TABLE IF EXISTS log_masuk;
DROP TABLE IF EXISTS pengguna;

CREATE TABLE pengguna (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    nama           VARCHAR(60)  NOT NULL,
    email          VARCHAR(100) NOT NULL UNIQUE,
    hp             VARCHAR(15)  NOT NULL,
    alamat         TEXT         NULL,
    sandi_hash     VARCHAR(255) NOT NULL,
    peran          VARCHAR(10)  NOT NULL DEFAULT 'pelanggan' CHECK (peran IN ('pelanggan', 'staf', 'admin')),
    aktif          INTEGER      NOT NULL DEFAULT 1 CHECK (aktif IN (0, 1)),
    gagal_masuk    INTEGER      NOT NULL DEFAULT 0,
    kunci_sampai   DATETIME     NULL,
    masuk_terakhir DATETIME     NULL,
    dibuat         DATETIME     NOT NULL,
    diubah         DATETIME     NULL
);

CREATE TABLE log_masuk (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    pengguna_id INTEGER      NULL REFERENCES pengguna (id) ON DELETE SET NULL,
    email       VARCHAR(100) NOT NULL,
    hasil       VARCHAR(10)  NOT NULL CHECK (hasil IN ('berhasil', 'salah', 'terkunci', 'nonaktif')),
    ip          VARCHAR(45)  NOT NULL,
    perangkat   VARCHAR(255) NULL,
    waktu       DATETIME     NOT NULL
);

CREATE INDEX idx_log_email_waktu ON log_masuk (email, waktu);
