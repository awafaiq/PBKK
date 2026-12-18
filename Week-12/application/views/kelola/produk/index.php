<?php $this->load->view('kelola/_kepala'); ?>
<section class="blok pt-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <form class="d-flex flex-wrap gap-2" method="get">
                <input class="form-control form-control-sm" style="max-width:220px" type="search" name="q" value="<?= html_escape($kata) ?>" placeholder="Cari nama produk">
                <?= form_dropdown('kategori', array('' => 'Semua kategori') + $opsi_kategori, $f_kategori ?: '', 'class="form-select form-select-sm" style="max-width:200px"') ?>
                <?= form_dropdown('status', array('' => 'Semua status', 'aktif' => 'Tampil di toko', 'nonaktif' => 'Disembunyikan', 'menipis' => 'Stok ≤ 20'), $f_status, 'class="form-select form-select-sm" style="max-width:180px"') ?>
                <button class="btn btn-sm btn-pojok-garis">Terapkan</button>
            </form>
            <a class="btn btn-pojok" href="<?= site_url('kelola/produk/tambah') ?>">+ Tambah produk</a>
        </div>
        <div class="panel">
            <div class="small text-secondary mb-2"><?= $total ?> produk</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th colspan="2">Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($daftar as $p): ?>
                            <tr class="<?= $p->aktif ? '' : 'baris-mati' ?>">
                                <td style="width:56px"><div class="foto-kecil"><?php $this->load->view('bagian/gambar', array('p' => (object) array('kategori' => $p->kategori_slug, 'warna' => $p->warna, 'foto' => $p->foto, 'nama' => $p->nama))); ?></div></td>
                                <td><b><?= html_escape($p->nama) ?></b><div class="small text-secondary"><?= $p->status === 'po' ? 'Pre-order · tutup '.tanggal_id($p->tutup_po) : 'Ready stock' ?></div></td>
                                <td class="small"><?= html_escape($p->kategori_nama) ?></td>
                                <td><?= rupiah($p->harga) ?></td>
                                <td class="<?= $p->stok <= 20 ? 'text-danger fw-bold' : '' ?>"><?= $p->stok ?></td>
                                <td><span class="lencana <?= $p->aktif ? 'lencana-hasil-berhasil' : 'lencana-hasil-nonaktif' ?>"><?= $p->aktif ? 'Tampil' : 'Disembunyikan' ?></span></td>
                                <td class="text-end text-nowrap">
                                    <a class="btn btn-sm btn-pojok-garis" href="<?= site_url('kelola/produk/ubah/'.$p->id) ?>">Ubah</a>
                                    <?= form_open('kelola/produk/status', array('class' => 'd-inline'), array('id' => $p->id)) ?><button class="btn btn-sm btn-pojok-garis"><?= $p->aktif ? 'Sembunyikan' : 'Tampilkan' ?></button><?= form_close() ?>
                                    <?= form_open('kelola/produk/hapus', array('class' => 'd-inline'), array('id' => $p->id)) ?><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus produk ini?')">Hapus</button><?= form_close() ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ( ! $daftar): ?><tr><td colspan="7" class="text-secondary">Tidak ada produk yang cocok.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3"><?= $paginasi ?></div>
        </div>
    </div>
</section>
