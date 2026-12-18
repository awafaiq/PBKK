DROP TABLE IF EXISTS pesanan_item;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS batch_po;
DROP TABLE IF EXISTS pengguna;

CREATE TABLE pengguna (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    nama       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    no_wa      VARCHAR(15)  NOT NULL,
    sandi_hash VARCHAR(255) NOT NULL,
    peran      VARCHAR(10)  NOT NULL DEFAULT 'pembeli' CHECK (peran IN ('admin', 'pembeli')),
    dibuat     DATETIME     NOT NULL
);

CREATE TABLE batch_po (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    nama           VARCHAR(100) NOT NULL,
    deskripsi      TEXT         NULL,
    dibuka         DATETIME     NOT NULL,
    ditutup        DATETIME     NOT NULL,
    estimasi_ambil DATE         NOT NULL,
    rekening       VARCHAR(150) NOT NULL,
    CHECK (ditutup > dibuka)
);

CREATE TABLE produk (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    batch_id     INTEGER      NOT NULL REFERENCES batch_po (id),
    nama         VARCHAR(100) NOT NULL,
    jenis        VARCHAR(10)  NOT NULL CHECK (jenis IN ('kaos', 'hoodie', 'totebag', 'stiker', 'lanyard', 'topi')),
    warna        CHAR(7)      NOT NULL DEFAULT '#1e3a8a',
    deskripsi    TEXT         NULL,
    harga        INTEGER      NOT NULL CHECK (harga > 0),
    pakai_ukuran INTEGER      NOT NULL DEFAULT 0 CHECK (pakai_ukuran IN (0, 1)),
    kuota        INTEGER      NULL CHECK (kuota IS NULL OR kuota > 0)
);

CREATE TABLE pesanan (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    kode         VARCHAR(20)  NOT NULL UNIQUE,
    pengguna_id  INTEGER      NOT NULL REFERENCES pengguna (id),
    batch_id     INTEGER      NOT NULL REFERENCES batch_po (id),
    total        INTEGER      NOT NULL,
    status       VARCHAR(12)  NOT NULL DEFAULT 'belum_bayar' CHECK (status IN ('belum_bayar', 'cek_bayar', 'lunas', 'ditolak', 'siap_ambil', 'selesai', 'batal')),
    catatan      VARCHAR(255) NULL,
    bukti_bayar  VARCHAR(255) NULL,
    alasan_tolak VARCHAR(255) NULL,
    dibuat       DATETIME     NOT NULL,
    dibayar      DATETIME     NULL,
    diverifikasi DATETIME     NULL
);

CREATE TABLE pesanan_item (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    pesanan_id INTEGER    NOT NULL REFERENCES pesanan (id) ON DELETE CASCADE,
    produk_id  INTEGER    NOT NULL REFERENCES produk (id),
    ukuran     VARCHAR(3) NULL CHECK (ukuran IS NULL OR ukuran IN ('S', 'M', 'L', 'XL', 'XXL')),
    qty        INTEGER    NOT NULL CHECK (qty > 0),
    harga      INTEGER    NOT NULL,
    subtotal   INTEGER    NOT NULL
);
