<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form class="d-flex gap-2" method="get">
        <input class="form-control form-control-sm" type="search" name="q" value="<?= html_escape($kata) ?>" placeholder="Cari nama buah">
        <?= form_dropdown('kategori', array('' => 'Semua kategori', 'Lokal' => 'Lokal', 'Impor' => 'Impor'), $kategori, 'class="form-select form-select-sm" onchange="this.form.submit()"') ?>
    </form>
    <a class="btn btn-hijau" href="<?= site_url('admin/produk/tambah') ?>">+ Tambah produk</a>
</div>

<div class="kartu-panel">
    <div class="small text-secondary mb-2"><?= count($produk) ?> produk</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Diperbarui</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($produk as $p): ?>
                    <tr>
                        <td style="width:56px"><img class="jempol" src="<?= gambar_produk($p) ?>" alt=""></td>
                        <td><b><?= html_escape($p->nama) ?></b><div class="small text-secondary text-truncate" style="max-width:260px"><?= html_escape((string) $p->deskripsi) ?></div></td>
                        <td><span class="label-kategori label-<?= strtolower($p->kategori) ?>"><?= $p->kategori ?></span></td>
                        <td class="text-nowrap"><?= rupiah($p->harga) ?> <span class="small text-secondary">/ <?= $p->satuan ?></span></td>
                        <td class="<?= $p->stok < Produk_model::STOK_MENIPIS ? 'text-danger fw-bold' : '' ?>"><?= $p->stok ?></td>
                        <td class="small text-nowrap"><?= tanggal_id($p->diubah ?: $p->dibuat) ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/produk/ubah/'.$p->id) ?>">Ubah</a>
                            <?php if ($saya->peran === 'admin'): ?>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" data-id="<?= $p->id ?>" data-nama="<?= html_escape($p->nama) ?>">Hapus</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ( ! $produk): ?><tr><td colspan="7" class="text-secondary">Tidak ada produk.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($saya->peran === 'staf'): ?>
    <p class="small text-secondary mt-3">Kamu masuk sebagai staf: bisa menambah dan mengubah produk, tetapi tidak bisa menghapus.</p>
<?php endif; ?>

<?php if ($saya->peran === 'admin'): ?>
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <?= form_open('admin/produk/hapus', array('class' => 'modal-content')) ?>
            <div class="modal-header"><h2 class="modal-title h5">Hapus produk?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">Produk <b id="namaHapus"></b> beserta gambarnya akan dihapus permanen.<input type="hidden" name="id" id="idHapus"></div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Ya, hapus</button></div>
        <?= form_close() ?>
    </div>
</div>
<script>
    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (e) {
        document.getElementById('idHapus').value = e.relatedTarget.dataset.id;
        document.getElementById('namaHapus').textContent = e.relatedTarget.dataset.nama;
    });
</script>
<?php endif; ?>
