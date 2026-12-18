<section class="kepala-halaman">
    <div class="container d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / <a href="<?= site_url('akun') ?>">Akun</a> / Buku alamat</nav>
            <h1>Buku alamat</h1>
            <p class="mb-0">Alamat utama dipilih otomatis saat checkout.</p>
        </div>
        <a class="btn btn-pojok" href="<?= site_url('akun/alamat/tambah') ?>">+ Tambah alamat</a>
    </div>
</section>
<section class="blok pt-4">
    <div class="container">
        <div class="row g-3">
            <?php foreach ($daftar as $a): ?>
                <div class="col-md-6">
                    <div class="panel h-100 <?= $a->utama ? 'panel-utama' : '' ?>">
                        <div class="d-flex justify-content-between align-items-start">
                            <b><?= html_escape($a->label) ?></b>
                            <?php if ($a->utama): ?><span class="lencana lencana-peran-pelanggan">Utama</span><?php endif; ?>
                        </div>
                        <p class="mb-1 mt-2"><?= html_escape($a->penerima) ?> · <?= html_escape($a->hp) ?></p>
                        <p class="text-secondary small"><?= html_escape($a->alamat) ?>, <?= html_escape($a->kota) ?> <?= $a->kode_pos ?></p>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-sm btn-pojok-garis" href="<?= site_url('akun/alamat/ubah/'.$a->id) ?>">Ubah</a>
                            <?php if ( ! $a->utama): ?>
                                <?= form_open('akun/alamat/utama', array('class' => 'd-inline'), array('id' => $a->id)) ?><button class="btn btn-sm btn-pojok-garis">Jadikan utama</button><?= form_close() ?>
                            <?php endif; ?>
                            <?= form_open('akun/alamat/hapus', array('class' => 'd-inline'), array('id' => $a->id)) ?><button class="btn btn-sm btn-link text-danger" onclick="return confirm('Hapus alamat ini?')">Hapus</button><?= form_close() ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ( ! $daftar): ?><div class="kosong"><p class="fw-semibold mb-1">Belum ada alamat.</p><a class="btn btn-pojok" href="<?= site_url('akun/alamat/tambah') ?>">Tambah alamat</a></div><?php endif; ?>
    </div>
</section>
