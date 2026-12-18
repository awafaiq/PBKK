<section class="kepala-halaman">
    <div class="container d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / Dasbor admin</nav>
            <h1>Dasbor admin</h1>
            <p class="mb-0">Ringkasan pesanan, akun, dan aktivitas masuk toko.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-pojok" href="<?= site_url('kelola/pesanan') ?>">Pesanan</a>
            <a class="btn btn-pojok-garis" href="<?= site_url('kelola/produk') ?>">Produk</a>
            <a class="btn btn-pojok-garis" href="<?= site_url('kelola/kategori') ?>">Kategori</a>
            <a class="btn btn-pojok-garis" href="<?= site_url('admin/pengguna') ?>">Pengguna</a>
            <a class="btn btn-pojok-garis" href="<?= site_url('kelola/pengaturan') ?>">Pengaturan</a>
        </div>
    </div>
</section>

<section class="blok pt-4">
    <div class="container">
        <div class="row g-3 mb-4">
            <?php foreach ($jumlah as $peran => $n): ?>
                <div class="col-6 col-lg-3">
                    <div class="panel angka-panel">
                        <span><?= $nama_peran[$peran] ?></span>
                        <b><?= $n ?></b>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="col-6 col-lg-3">
                <div class="panel angka-panel">
                    <span>Gagal masuk 24 jam</span>
                    <b class="<?= $gagal_24jam ? 'text-danger' : '' ?>"><?= $gagal_24jam ?></b>
                    <?php if ($nonaktif): ?><small class="text-secondary"><?= $nonaktif ?> akun nonaktif</small><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3"><a class="panel angka-panel text-reset text-decoration-none" href="<?= site_url('kelola/pesanan?status=menunggu_verifikasi') ?>"><span>Perlu verifikasi bayar</span><b class="<?= $per_status['menunggu_verifikasi'] ? 'text-primary' : '' ?>"><?= $per_status['menunggu_verifikasi'] ?></b></a></div>
            <div class="col-6 col-lg-3"><a class="panel angka-panel text-reset text-decoration-none" href="<?= site_url('kelola/pesanan?status=diproses') ?>"><span>Menunggu dikirim</span><b><?= $per_status['diproses'] ?></b></a></div>
            <div class="col-6 col-lg-3"><div class="panel angka-panel"><span>Pesanan selesai</span><b><?= $per_status['selesai'] ?></b></div></div>
            <div class="col-6 col-lg-3"><div class="panel angka-panel"><span>Omzet (dibayar)</span><b><?= rupiah($omzet) ?></b></div></div>
        </div>

        <div class="panel">
            <h2 class="h5">Log masuk terbaru</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Waktu</th><th>Email</th><th>Pengguna</th><th>Hasil</th><th>IP</th></tr></thead>
                    <tbody>
                        <?php foreach ($log as $l): ?>
                            <tr>
                                <td class="text-nowrap"><?= waktu_id($l->waktu) ?></td>
                                <td><?= html_escape($l->email) ?></td>
                                <td><?= $l->nama ? html_escape($l->nama) : '<span class="text-secondary">tidak terdaftar</span>' ?></td>
                                <td><span class="lencana lencana-hasil-<?= $l->hasil ?>"><?= ucfirst($l->hasil) ?></span></td>
                                <td><?= html_escape($l->ip) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ( ! $log): ?><tr><td colspan="5" class="text-secondary">Belum ada aktivitas.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
