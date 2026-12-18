DROP TABLE IF EXISTS pengaturan;
DROP TABLE IF EXISTS pesanan_riwayat;
DROP TABLE IF EXISTS pesanan_item;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS alamat;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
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

CREATE TABLE kategori (
    id    INTEGER PRIMARY KEY AUTOINCREMENT,
    slug  VARCHAR(40)  NOT NULL UNIQUE,
    nama  VARCHAR(60)  NOT NULL,
    ket   VARCHAR(200) NULL,
    aktif INTEGER      NOT NULL DEFAULT 1 CHECK (aktif IN (0, 1))
);

CREATE TABLE produk (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    kategori_id INTEGER      NOT NULL REFERENCES kategori (id),
    slug        VARCHAR(80)  NOT NULL UNIQUE,
    nama        VARCHAR(100) NOT NULL,
    harga       INTEGER      NOT NULL CHECK (harga > 0),
    stok        INTEGER      NOT NULL DEFAULT 0 CHECK (stok >= 0),
    terjual     INTEGER      NOT NULL DEFAULT 0,
    masuk       DATE         NOT NULL,
    bahan       VARCHAR(60)  NOT NULL,
    ukuran      VARCHAR(40)  NOT NULL,
    status      VARCHAR(5)   NOT NULL DEFAULT 'ready' CHECK (status IN ('ready', 'po')),
    tutup_po    DATE         NULL,
    rilis       VARCHAR(30)  NULL,
    warna       CHAR(7)      NOT NULL DEFAULT '#7c3aed',
    foto        VARCHAR(255) NULL,
    deskripsi   TEXT         NULL,
    aktif       INTEGER      NOT NULL DEFAULT 1 CHECK (aktif IN (0, 1)),
    CHECK (status = 'ready' OR tutup_po IS NOT NULL)
);

CREATE TABLE alamat (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    pengguna_id INTEGER      NOT NULL REFERENCES pengguna (id) ON DELETE CASCADE,
    label       VARCHAR(30)  NOT NULL,
    penerima    VARCHAR(60)  NOT NULL,
    hp          VARCHAR(15)  NOT NULL,
    alamat      VARCHAR(255) NOT NULL,
    kota        VARCHAR(60)  NOT NULL,
    kode_pos    CHAR(5)      NOT NULL,
    utama       INTEGER      NOT NULL DEFAULT 0 CHECK (utama IN (0, 1))
);

CREATE TABLE pesanan (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    kode        VARCHAR(20)  NOT NULL UNIQUE,
    pengguna_id INTEGER      NOT NULL REFERENCES pengguna (id),
    penerima    VARCHAR(60)  NOT NULL,
    hp          VARCHAR(15)  NOT NULL,
    alamat_kirim TEXT        NOT NULL,
    subtotal    INTEGER      NOT NULL,
    ongkir      INTEGER      NOT NULL DEFAULT 0,
    total       INTEGER      NOT NULL,
    status      VARCHAR(20)  NOT NULL DEFAULT 'menunggu_bayar' CHECK (status IN ('menunggu_bayar', 'menunggu_verifikasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan')),
    bukti_bayar VARCHAR(255) NULL,
    kurir       VARCHAR(20)  NULL,
    resi        VARCHAR(40)  NULL,
    catatan     VARCHAR(255) NULL,
    dibuat      DATETIME     NOT NULL
);

CREATE TABLE pesanan_item (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    pesanan_id INTEGER      NOT NULL REFERENCES pesanan (id) ON DELETE CASCADE,
    produk_id  INTEGER      NOT NULL REFERENCES produk (id),
    nama       VARCHAR(100) NOT NULL,
    harga      INTEGER      NOT NULL,
    qty        INTEGER      NOT NULL CHECK (qty > 0),
    subtotal   INTEGER      NOT NULL
);

CREATE TABLE pesanan_riwayat (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    pesanan_id  INTEGER     NOT NULL REFERENCES pesanan (id) ON DELETE CASCADE,
    dari        VARCHAR(20) NULL,
    ke          VARCHAR(20) NOT NULL,
    pengguna_id INTEGER     NULL REFERENCES pengguna (id) ON DELETE SET NULL,
    catatan     VARCHAR(255) NULL,
    waktu       DATETIME    NOT NULL
);

CREATE TABLE pengaturan (
    kunci VARCHAR(40)  PRIMARY KEY,
    nilai VARCHAR(255) NOT NULL
);
