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
            <a class="btn btn-pojok tombol-keranjang" href="<?= site_url('keranjang') ?>">
                Keranjang<?php if ($isi_keranjang): ?> <span class="badge"><?= $isi_keranjang ?></span><?php endif; ?>
            </a>
        </div>
    </div>
</nav>
