<?php $e = function ($f) { return form_error($f, '<div class="text-danger small">', '</div>'); }; $w = function ($v) { return $v ? date('Y-m-d\TH:i', strtotime($v)) : ''; }; ?>
<div class="kartu-panel" style="max-width: 680px">
    <?= form_open($b ? 'admin/batch/ubah/'.$b->id : 'admin/batch/tambah', array('novalidate' => '')) ?>
        <div class="row g-3">
            <div class="col-12"><label class="form-label" for="nama">Nama batch</label><input class="form-control" id="nama" name="nama" value="<?= set_value('nama', $b ? $b->nama : '') ?>"><?= $e('nama') ?></div>
            <div class="col-sm-6"><label class="form-label" for="dibuka">Dibuka</label><input class="form-control" type="datetime-local" id="dibuka" name="dibuka" value="<?= set_value('dibuka', $b ? $w($b->dibuka) : '') ?>"><?= $e('dibuka') ?></div>
            <div class="col-sm-6"><label class="form-label" for="ditutup">Ditutup</label><input class="form-control" type="datetime-local" id="ditutup" name="ditutup" value="<?= set_value('ditutup', $b ? $w($b->ditutup) : '') ?>"><?= $e('ditutup') ?></div>
            <div class="col-sm-6"><label class="form-label" for="estimasi_ambil">Estimasi pengambilan</label><input class="form-control" type="date" id="estimasi_ambil" name="estimasi_ambil" value="<?= set_value('estimasi_ambil', $b ? $b->estimasi_ambil : '') ?>"><?= $e('estimasi_ambil') ?></div>
            <div class="col-sm-6"><label class="form-label" for="rekening">Rekening tujuan</label><input class="form-control" id="rekening" name="rekening" value="<?= set_value('rekening', $b ? $b->rekening : '') ?>"><?= $e('rekening') ?></div>
            <div class="col-12"><label class="form-label" for="deskripsi">Deskripsi</label><textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= set_value('deskripsi', $b ? (string) $b->deskripsi : '') ?></textarea><?= $e('deskripsi') ?></div>
        </div>
        <div class="d-flex gap-2 mt-3"><button class="btn btn-merch">Simpan</button><a class="btn btn-light" href="<?= site_url('admin/batch') ?>">Batal</a></div>
    <?= form_close() ?>
</div>
