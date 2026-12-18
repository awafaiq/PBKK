<div class="kartu-panel mx-auto" style="max-width: 420px">
    <h1 class="h4">Masuk</h1>
    <p class="small text-secondary">Masuk untuk membuat pesanan dan mengunggah bukti bayar.</p>
    <?= form_open('masuk') ?>
        <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="<?= set_value('email') ?>"><?= form_error('email', '<div class="text-danger small">', '</div>') ?></div>
        <div class="mb-3"><label class="form-label" for="sandi">Kata sandi</label><input class="form-control" type="password" id="sandi" name="sandi"><?= form_error('sandi', '<div class="text-danger small">', '</div>') ?></div>
        <button class="btn btn-merch w-100">Masuk</button>
    <?= form_close() ?>
    <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="<?= site_url('daftar') ?>">Daftar</a></p>
</div>
