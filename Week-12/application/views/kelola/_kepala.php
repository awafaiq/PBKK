<section class="kepala-halaman">
    <div class="container d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <nav class="remah"><a href="<?= site_url($pengguna->peran === 'admin' ? 'admin' : 'staf') ?>">Dasbor</a> / <?= html_escape($judul_halaman) ?></nav>
            <h1><?= html_escape($judul_halaman) ?></h1>
        </div>
        <?php if ($pengguna->peran === 'admin'): ?>
            <nav class="d-flex flex-wrap gap-2 menu-kelola">
                <?php foreach (array('kelola/pesanan' => 'Pesanan', 'kelola/produk' => 'Produk', 'kelola/kategori' => 'Kategori', 'admin/pengguna' => 'Pengguna', 'kelola/pengaturan' => 'Pengaturan') as $u => $l): ?>
                    <a class="btn btn-sm <?= strpos(uri_string(), $u) === 0 ? 'btn-pojok' : 'btn-pojok-garis' ?>" href="<?= site_url($u) ?>"><?= $l ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>
