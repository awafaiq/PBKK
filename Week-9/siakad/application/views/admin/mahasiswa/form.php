<?php $e = function ($f) { return form_error($f, '<div class="invalid-feedback d-block">', '</div>'); }; ?>
<div class="kartu" style="max-width: 640px">
    <?= form_open($m ? 'admin/mahasiswa/ubah/'.$m->id : 'admin/mahasiswa/tambah', array('novalidate' => '')) ?>
        <div class="row g-3">
            <div class="col-sm-5">
                <label class="form-label" for="nrp">NRP</label>
                <input class="form-control font-monospace" id="nrp" name="nrp" maxlength="10" value="<?= set_value('nrp', $m ? $m->nrp : '') ?>">
                <?= $e('nrp') ?>
            </div>
            <div class="col-sm-7">
                <label class="form-label" for="nama">Nama lengkap</label>
                <input class="form-control" id="nama" name="nama" value="<?= set_value('nama', $m ? $m->nama : '') ?>">
                <?= $e('nama') ?>
            </div>
            <div class="col-sm-5">
                <label class="form-label d-block">Jenis kelamin</label>
                <?php foreach (array('L' => 'Laki-laki', 'P' => 'Perempuan') as $v => $l): ?>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="gender" id="g<?= $v ?>" value="<?= $v ?>" <?= set_radio('gender', $v, $m && $m->gender === $v) ?>><label class="form-check-label" for="g<?= $v ?>"><?= $l ?></label></div>
                <?php endforeach; ?>
                <?= $e('gender') ?>
            </div>
            <div class="col-sm-3">
                <label class="form-label" for="angkatan">Angkatan</label>
                <input class="form-control" type="number" id="angkatan" name="angkatan" value="<?= set_value('angkatan', $m ? $m->angkatan : date('Y')) ?>">
                <?= $e('angkatan') ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= set_value('email', $m ? $m->email : '') ?>">
                <?= $e('email') ?>
            </div>
        </div>
        <?php if ( ! $m): ?><p class="small text-secondary mt-3 mb-0">Akun login dibuat otomatis: username = NRP, kata sandi awal = NRP.</p><?php endif; ?>
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-biru">Simpan</button>
            <a class="btn btn-light" href="<?= site_url('admin/mahasiswa') ?>">Batal</a>
        </div>
    <?= form_close() ?>
</div>
