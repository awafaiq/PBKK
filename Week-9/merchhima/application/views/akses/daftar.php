<?php $e = function ($f) { return form_error($f, '<div class="text-danger small">', '</div>'); }; ?>
<div class="kartu-panel mx-auto" style="max-width: 520px">
    <h1 class="h4">Daftar akun pembeli</h1>
    <?= form_open('daftar', array('novalidate' => '')) ?>
        <div class="mb-3"><label class="form-label" for="nama">Nama</label><input class="form-control" id="nama" name="nama" value="<?= set_value('nama') ?>"><?= $e('nama') ?></div>
        <div class="row g-3 mb-3">
            <div class="col-sm-7"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="<?= set_value('email') ?>"><?= $e('email') ?></div>
            <div class="col-sm-5"><label class="form-label" for="no_wa">WhatsApp</label><input class="form-control" id="no_wa" name="no_wa" value="<?= set_value('no_wa') ?>" placeholder="08..."><?= $e('no_wa') ?></div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6"><label class="form-label" for="sandi">Kata sandi</label><input class="form-control" type="password" id="sandi" name="sandi"><?= $e('sandi') ?></div>
            <div class="col-sm-6"><label class="form-label" for="sandi_ulang">Ulangi</label><input class="form-control" type="password" id="sandi_ulang" name="sandi_ulang"><?= $e('sandi_ulang') ?></div>
        </div>
        <button class="btn btn-merch w-100">Daftar</button>
    <?= form_close() ?>
</div>
