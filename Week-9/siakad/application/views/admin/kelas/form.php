<?php $e = function ($f) { return form_error($f, '<div class="invalid-feedback d-block">', '</div>'); }; ?>
<div class="kartu" style="max-width: 700px">
    <?= form_open($k ? 'admin/kelas/ubah/'.$k->id : 'admin/kelas/tambah', array('novalidate' => '')) ?>
        <div class="row g-3">
            <div class="col-sm-9">
                <label class="form-label" for="matkul_id">Mata kuliah</label>
                <?= form_dropdown('matkul_id', array('' => '— pilih —') + $opsi_matkul, set_value('matkul_id', $k ? $k->matkul_id : ''), 'class="form-select" id="matkul_id"') ?>
                <?= $e('matkul_id') ?>
            </div>
            <div class="col-sm-3">
                <label class="form-label" for="nama_kelas">Kelas</label>
                <input class="form-control" id="nama_kelas" name="nama_kelas" maxlength="2" value="<?= set_value('nama_kelas', $k ? $k->nama_kelas : '') ?>">
                <?= $e('nama_kelas') ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="dosen_id">Dosen pengampu</label>
                <?= form_dropdown('dosen_id', array('' => '— pilih —') + $opsi_dosen, set_value('dosen_id', $k ? $k->dosen_id : ''), 'class="form-select" id="dosen_id"') ?>
                <?= $e('dosen_id') ?>
            </div>
            <div class="col-sm-4">
                <label class="form-label" for="hari">Hari</label>
                <?= form_dropdown('hari', array_combine($this->config->item('hari'), $this->config->item('hari')), set_value('hari', $k ? $k->hari : 'Senin'), 'class="form-select" id="hari"') ?>
                <?= $e('hari') ?>
            </div>
            <div class="col-sm-3">
                <label class="form-label" for="jam_mulai">Jam mulai</label>
                <input class="form-control" type="time" id="jam_mulai" name="jam_mulai" value="<?= set_value('jam_mulai', $k ? $k->jam_mulai : '07:00') ?>">
                <?= $e('jam_mulai') ?>
            </div>
            <div class="col-sm-3">
                <label class="form-label" for="jam_selesai">Jam selesai</label>
                <input class="form-control" type="time" id="jam_selesai" name="jam_selesai" value="<?= set_value('jam_selesai', $k ? $k->jam_selesai : '09:30') ?>">
                <?= $e('jam_selesai') ?>
            </div>
            <div class="col-sm-2">
                <label class="form-label" for="ruang">Ruang</label>
                <input class="form-control" id="ruang" name="ruang" value="<?= set_value('ruang', $k ? $k->ruang : '') ?>">
                <?= $e('ruang') ?>
            </div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-biru">Simpan</button>
            <a class="btn btn-light" href="<?= site_url('admin/kelas') ?>">Batal</a>
        </div>
    <?= form_close() ?>
</div>
