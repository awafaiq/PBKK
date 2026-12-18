<div class="d-flex justify-content-end mb-3"><a class="btn btn-merch" href="<?= site_url('admin/produk/tambah') ?>">+ Tambah produk</a></div>
<div class="kartu-panel">
    <table class="table align-middle mb-0">
        <thead><tr><th></th><th>Produk</th><th>Batch</th><th>Harga</th><th>Ukuran</th><th>Kuota</th><th>Terpesan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($daftar as $p): ?>
                <tr>
                    <td style="width:56px"><div class="mini"><?php $this->load->view('bagian/gambar', array('jenis' => $p->jenis, 'warna' => $p->warna)); ?></div></td>
                    <td><b><?= html_escape($p->nama) ?></b><div class="small text-secondary"><?= Produk_model::JENIS[$p->jenis] ?></div></td>
                    <td class="small"><?= html_escape($p->batch) ?></td>
                    <td><?= rupiah($p->harga) ?></td>
                    <td><?= $p->pakai_ukuran ? 'S–XXL' : '-' ?></td>
                    <td><?= $p->kuota === NULL ? '∞' : $p->kuota ?></td>
                    <td><?= (int) $p->terpesan ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= site_url('admin/produk/ubah/'.$p->id) ?>">Ubah</a>
                        <?= form_open('admin/produk/hapus', array('class' => 'd-inline'), array('id' => $p->id)) ?><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus produk ini?')">Hapus</button><?= form_close() ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
