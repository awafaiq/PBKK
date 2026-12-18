<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / Dasbor staf</nav>
        <h1>Dasbor staf gudang</h1>
        <p class="mb-0">Pantau stok yang perlu diisi ulang dan kuota pre-order.</p>
    </div>
</section>

<section class="blok pt-4">
    <div class="container">
        <div class="row g-3 mb-4">
            <div class="col-sm-4"><a class="panel angka-panel text-reset text-decoration-none" href="<?= site_url('kelola/pesanan?status=diproses') ?>"><span>Perlu dikemas & dikirim</span><b class="<?= $per_status['diproses'] ? 'text-primary' : '' ?>"><?= $per_status['diproses'] ?></b></a></div>
            <div class="col-sm-4"><a class="panel angka-panel text-reset text-decoration-none" href="<?= site_url('kelola/pesanan?status=dikirim') ?>"><span>Dalam pengiriman</span><b><?= $per_status['dikirim'] ?></b></a></div>
            <div class="col-sm-4"><a class="panel angka-panel text-reset text-decoration-none" href="<?= site_url('kelola/pesanan?status=selesai') ?>"><span>Selesai</span><b><?= $per_status['selesai'] ?></b></a></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel">
                    <h2 class="h5">Stok menipis <span class="text-secondary fw-normal">(≤ <?= $batas_stok ?> pcs)</span></h2>
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Produk</th><th>Kategori</th><th class="text-end">Stok</th></tr></thead>
                        <tbody>
                            <?php foreach ($menipis as $m): ?>
                                <tr>
                                    <td><a href="<?= site_url('produk/'.$m->slug) ?>"><?= html_escape($m->nama) ?></a></td>
                                    <td><?= html_escape($m->kategori_nama) ?></td>
                                    <td class="text-end"><span class="lencana <?= $m->stok <= 20 ? 'lencana-diskon' : 'lencana-baru' ?>"><?= $m->stok ?> pcs</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="panel mt-4">
                    <h2 class="h5">Pre-order berjalan</h2>
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Produk</th><th>Tutup PO</th><th>Rilis</th><th class="text-end">Sisa kuota</th></tr></thead>
                        <tbody>
                            <?php foreach ($preorder as $po): ?>
                                <tr>
                                    <td><?= html_escape($po->nama) ?></td>
                                    <td><?= tanggal_id($po->tutup_po) ?></td>
                                    <td><?= html_escape($po->rilis) ?></td>
                                    <td class="text-end"><?= $po->stok ?> pcs</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel">
                    <h2 class="h5">Pelanggan baru</h2>
                    <ul class="daftar-log">
                        <?php foreach ($pelanggan_baru as $pb): ?>
                            <li>
                                <span class="avatar avatar-kecil"><?= html_escape(mb_strtoupper(mb_substr($pb->nama, 0, 1))) ?></span>
                                <div>
                                    <b><?= html_escape($pb->nama) ?></b>
                                    <div class="small text-secondary"><?= html_escape($pb->email) ?> · <?= html_escape($pb->hp) ?></div>
                                    <div class="small text-secondary">Bergabung <?= tanggal_id($pb->dibuat) ?></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                        <?php if ( ! $pelanggan_baru): ?><li class="text-secondary">Belum ada pelanggan.</li><?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
