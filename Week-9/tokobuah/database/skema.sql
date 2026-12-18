DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS pengguna;

CREATE TABLE produk (
    id        INTEGER PRIMARY KEY AUTOINCREMENT,
    nama      VARCHAR(100) NOT NULL,
    kategori  VARCHAR(10)  NOT NULL DEFAULT 'Lokal' CHECK (kategori IN ('Lokal', 'Impor')),
    harga     INTEGER      NOT NULL CHECK (harga > 0),
    satuan    VARCHAR(10)  NOT NULL DEFAULT 'kg' CHECK (satuan IN ('kg', 'buah', 'sisir', 'pack')),
    stok      INTEGER      NOT NULL DEFAULT 0 CHECK (stok >= 0),
    gambar    VARCHAR(255) NULL,
    deskripsi TEXT         NULL,
    dibuat    DATETIME     NOT NULL,
    diubah    DATETIME     NULL
);

CREATE TABLE pengguna (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    username       VARCHAR(30)  NOT NULL UNIQUE,
    nama           VARCHAR(100) NOT NULL,
    sandi_hash     VARCHAR(255) NOT NULL,
    peran          VARCHAR(10)  NOT NULL DEFAULT 'staf' CHECK (peran IN ('admin', 'staf')),
    masuk_terakhir DATETIME     NULL,
    dibuat         DATETIME     NOT NULL
);
