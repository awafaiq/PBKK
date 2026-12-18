<nav class="navbar navbar-expand-lg navbar-pojok sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url() ?>">
            <span class="logo-kapsul" aria-hidden="true"></span><?= html_escape($toko->nama) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Kategori</a>
                    <ul class="dropdown-menu">
                        <?php foreach ($menu_kategori as $k): ?>
                            <li><a class="dropdown-item d-flex justify-content-between gap-4" href="<?= site_url('kategori/'.$k->slug) ?>"><?= html_escape($k->nama) ?> <span class="text-secondary"><?= $k->jumlah ?></span></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('pre-order') ?>">Pre-order</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('cara-pesan') ?>">Cara pesan</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('faq') ?>">FAQ</a></li>
            </ul>
            <form class="d-flex my-2 my-lg-0 me-lg-3" action="<?= site_url('cari') ?>" method="get" role="search">
                <input class="form-control" type="search" name="q" placeholder="Cari figure, plushie..." value="<?= isset($q) ? html_escape($q) : '' ?>" aria-label="Cari merch">
            </form>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-pojok tombol-keranjang" href="<?= site_url('keranjang') ?>">
                    Keranjang<?php if ($isi_keranjang): ?> <span class="badge"><?= $isi_keranjang ?></span><?php endif; ?>
                </a>
                <?php if ($pengguna): ?>
                    <div class="dropdown">
                        <button class="btn btn-pojok-garis dropdown-toggle tombol-akun" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="inisial"><?= html_escape(mb_strtoupper(mb_substr($pengguna->nama, 0, 1))) ?></span>
                            <?= html_escape(strtok($pengguna->nama, ' ')) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header"><?= html_escape($pengguna->email) ?><br><span class="lencana lencana-peran-<?= $pengguna->peran ?>"><?= $nama_peran[$pengguna->peran] ?></span></li>
                            <li><a class="dropdown-item" href="<?= site_url('akun') ?>">Akun saya</a></li>
                            <?php if ($pengguna->peran === 'pelanggan'): ?>
                                <li><a class="dropdown-item" href="<?= site_url('pesanan') ?>">Pesanan saya</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('akun/alamat') ?>">Buku alamat</a></li>
                            <?php endif; ?>
                            <?php if ($pengguna->peran === 'staf'): ?>
                                <li><a class="dropdown-item" href="<?= site_url('staf') ?>">Dasbor staf</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('kelola/pesanan') ?>">Antrean gudang</a></li>
                            <?php endif; ?>
                            <?php if ($pengguna->peran === 'admin'): ?>
                                <li><a class="dropdown-item" href="<?= site_url('admin') ?>">Dasbor admin</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('kelola/pesanan') ?>">Pesanan</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('kelola/produk') ?>">Produk</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('kelola/kategori') ?>">Kategori</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/pengguna') ?>">Pengguna</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('kelola/pengaturan') ?>">Pengaturan toko</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <?= form_open('keluar') ?>
                                    <button type="submit" class="dropdown-item text-danger">Keluar</button>
                                <?= form_close() ?>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-pojok-garis" href="<?= site_url('masuk') ?>">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
