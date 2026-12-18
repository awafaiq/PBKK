<?php $e = function ($f) { return form_error($f, '<div class="text-danger small">', '</div>'); }; ?>
<div class="kartu-panel" style="max-width: 720px">
    <?= form_open($p ? 'admin/produk/ubah/'.$p->id : 'admin/produk/tambah', array('novalidate' => '')) ?>
        <div class="row g-3">
            <div class="col-12"><label class="form-label" for="batch_id">Batch PO</label><?= form_dropdown('batch_id', array('' => '— pilih —') + $opsi_batch, set_value('batch_id', $p ? $p->batch_id : ''), 'class="form-select" id="batch_id"') ?><?= $e('batch_id') ?></div>
            <div class="col-sm-8"><label class="form-label" for="nama">Nama produk</label><input class="form-control" id="nama" name="nama" value="<?= set_value('nama', $p ? $p->nama : '') ?>"><?= $e('nama') ?></div>
            <div class="col-sm-4"><label class="form-label" for="harga">Harga (Rp)</label><input class="form-control" type="number" id="harga" name="harga" value="<?= set_value('harga', $p ? $p->harga : '') ?>"><?= $e('harga') ?></div>
            <div class="col-sm-5"><label class="form-label" for="jenis">Jenis</label><?= form_dropdown('jenis', Produk_model::JENIS, set_value('jenis', $p ? $p->jenis : 'kaos'), 'class="form-select" id="jenis"') ?><?= $e('jenis') ?></div>
            <div class="col-sm-3"><label class="form-label" for="warna">Warna</label><input class="form-control form-control-color w-100" type="color" id="warna" name="warna" value="<?= set_value('warna', $p ? $p->warna : '#1e3a8a') ?>"><?= $e('warna') ?></div>
            <div class="col-sm-4"><label class="form-label" for="kuota">Kuota</label><input class="form-control" type="number" id="kuota" name="kuota" value="<?= set_value('kuota', $p && $p->kuota !== NULL ? $p->kuota : '') ?>" placeholder="kosong = tanpa batas"><?= $e('kuota') ?></div>
            <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="pakai_ukuran" name="pakai_ukuran" value="1" <?= set_checkbox('pakai_ukuran', '1', $p ? (bool) $p->pakai_ukuran : FALSE) ?>><label class="form-check-label" for="pakai_ukuran">Pembeli wajib memilih ukuran S–XXL</label></div></div>
            <div class="col-12"><label class="form-label" for="deskripsi">Deskripsi</label><textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= set_value('deskripsi', $p ? (string) $p->deskripsi : '') ?></textarea><?= $e('deskripsi') ?></div>
        </div>
        <div class="d-flex gap-2 mt-3"><button class="btn btn-merch">Simpan</button><a class="btn btn-light" href="<?= site_url('admin/produk') ?>">Batal</a></div>
    <?= form_close() ?>
</div>
