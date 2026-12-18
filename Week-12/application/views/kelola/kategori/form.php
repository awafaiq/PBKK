<?php $this->load->view('kelola/_kepala'); ?>
<section class="blok pt-4">
    <div class="container">
        <div class="panel" style="max-width: 600px">
            <?= form_open($k ? 'kelola/kategori/ubah/'.$k->id : 'kelola/kategori/tambah', array('novalidate' => '')) ?>
                <div class="mb-3"><label class="form-label" for="nama">Nama kategori</label><input class="form-control" id="nama" name="nama" value="<?= set_value('nama', $k ? $k->nama : '') ?>"><?= form_error('nama') ?></div>
                <div class="mb-3"><label class="form-label" for="slug">Slug URL</label><div class="input-group"><span class="input-group-text">/kategori/</span><input class="form-control font-monospace" id="slug" name="slug" value="<?= set_value('slug', $k ? $k->slug : '') ?>" placeholder="otomatis dari nama"></div><?= form_error('slug') ?></div>
                <div class="mb-3"><label class="form-label" for="ket">Keterangan</label><input class="form-control" id="ket" name="ket" value="<?= set_value('ket', $k ? (string) $k->ket : '') ?>"><?= form_error('ket') ?></div>
                <div class="d-flex gap-2"><button class="btn btn-pojok">Simpan</button><a class="btn btn-pojok-garis" href="<?= site_url('kelola/kategori') ?>">Batal</a></div>
            <?= form_close() ?>
        </div>
    </div>
</section>
