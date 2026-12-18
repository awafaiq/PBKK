<?php $galat = function ($f) { return form_error($f, '<div class="invalid-feedback d-block">', '</div>'); }; ?>
<div class="kartu-panel" style="max-width: 900px">
    <?= form_open_multipart($mode === 'tambah' ? 'admin/produk/tambah' : 'admin/produk/ubah/'.$p->id, array('novalidate' => '')) ?>
        <div class="row g-4">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama buah</label>
                    <input class="form-control" id="nama" name="nama" value="<?= set_value('nama', $p ? $p->nama : '') ?>">
                    <?= $galat('nama') ?>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label d-block">Kategori</label>
                        <?php foreach (Produk_model::KATEGORI as $k): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kategori" id="kat<?= $k ?>" value="<?= $k ?>" <?= set_radio('kategori', $k, ($p ? $p->kategori : 'Lokal') === $k) ?>>
                                <label class="form-check-label" for="kat<?= $k ?>"><?= $k ?></label>
                            </div>
                        <?php endforeach; ?>
                        <?= $galat('kategori') ?>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="satuan">Satuan</label>
                        <select class="form-select" id="satuan" name="satuan">
                            <?php foreach (Produk_model::SATUAN as $s): ?>
                                <option value="<?= $s ?>" <?= set_select('satuan', $s, ($p ? $p->satuan : 'kg') === $s) ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= $galat('satuan') ?>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="harga">Harga (Rp)</label>
                        <input class="form-control" type="number" min="1" id="harga" name="harga" value="<?= set_value('harga', $p ? $p->harga : '') ?>">
                        <?= $galat('harga') ?>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="stok">Stok</label>
                        <input class="form-control" type="number" min="0" id="stok" name="stok" value="<?= set_value('stok', $p ? $p->stok : '0') ?>">
                        <?= $galat('stok') ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= set_value('deskripsi', $p ? (string) $p->deskripsi : '') ?></textarea>
                    <?= $galat('deskripsi') ?>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="gambar">Gambar</label>
                <img id="pratinjau" class="foto-form mb-2" src="<?= $p ? gambar_produk($p) : base_url('assets/img/buah.svg') ?>" alt="Pratinjau">
                <input class="form-control form-control-sm" type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png">
                <div class="form-text">JPG atau PNG, maksimal 2 MB.<?= $mode === 'ubah' ? ' Kosongkan jika tidak diganti.' : '' ?></div>
                <?php if ($galat_unggah): ?><div class="invalid-feedback d-block"><?= html_escape($galat_unggah) ?></div><?php endif; ?>
                <?php if ($p && $p->gambar): ?>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="hapus_gambar" name="hapus_gambar" value="1">
                        <label class="form-check-label small" for="hapus_gambar">Hapus gambar, pakai gambar bawaan</label>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-hijau"><?= $mode === 'tambah' ? 'Simpan produk' : 'Simpan perubahan' ?></button>
            <a class="btn btn-light" href="<?= site_url('admin/produk') ?>">Batal</a>
        </div>
    <?= form_close() ?>
</div>
<script>
    document.getElementById('gambar').addEventListener('change', function () {
        if (this.files[0]) document.getElementById('pratinjau').src = URL.createObjectURL(this.files[0]);
    });
</script>
