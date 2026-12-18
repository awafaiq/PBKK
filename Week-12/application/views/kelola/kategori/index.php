<?php $this->load->view('kelola/_kepala'); ?>
<section class="blok pt-4">
    <div class="container">
        <div class="d-flex justify-content-end mb-3"><a class="btn btn-pojok" href="<?= site_url('kelola/kategori/tambah') ?>">+ Tambah kategori</a></div>
        <div class="panel">
            <table class="table align-middle mb-0">
                <thead><tr><th>Kategori</th><th>Slug</th><th>Produk</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($daftar as $k): ?>
                        <tr class="<?= $k->aktif ? '' : 'baris-mati' ?>">
                            <td><b><?= html_escape($k->nama) ?></b><div class="small text-secondary"><?= html_escape((string) $k->ket) ?></div></td>
                            <td class="font-monospace small"><?= html_escape($k->slug) ?></td>
                            <td><?= $k->jumlah_produk ?></td>
                            <td><span class="lencana <?= $k->aktif ? 'lencana-hasil-berhasil' : 'lencana-hasil-nonaktif' ?>"><?= $k->aktif ? 'Tampil' : 'Disembunyikan' ?></span></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-pojok-garis" href="<?= site_url('kelola/kategori/ubah/'.$k->id) ?>">Ubah</a>
                                <?= form_open('kelola/kategori/status', array('class' => 'd-inline'), array('id' => $k->id)) ?><button class="btn btn-sm btn-pojok-garis"><?= $k->aktif ? 'Sembunyikan' : 'Tampilkan' ?></button><?= form_close() ?>
                                <?= form_open('kelola/kategori/hapus', array('class' => 'd-inline'), array('id' => $k->id)) ?><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</button><?= form_close() ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
