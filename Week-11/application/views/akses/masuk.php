<section class="blok">
    <div class="container">
        <div class="kartu-akses">
            <span class="logo-kapsul logo-besar" aria-hidden="true"></span>
            <h1 class="h3 mt-3">Masuk ke <?= html_escape($toko->nama) ?></h1>
            <p class="text-secondary">Lanjutkan belanja dan pantau pre-ordermu.</p>

            <?php if ($pesan): ?>
                <div class="alert alert-danger py-2"><?= html_escape($pesan) ?></div>
            <?php endif; ?>

            <?= form_open('masuk', array('novalidate' => '')) ?>
                <input type="hidden" name="lanjut" value="<?= html_escape($lanjut) ?>">
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= set_value('email') ?>" autocomplete="email" autofocus>
                    <?= form_error('email') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="sandi">Kata sandi</label>
                    <input class="form-control" type="password" id="sandi" name="sandi" autocomplete="current-password">
                    <?= form_error('sandi') ?>
                </div>
                <button type="submit" class="btn btn-pojok w-100">Masuk</button>
            <?= form_close() ?>

            <p class="text-center small mt-3 mb-0">
                Belum punya akun? <a href="<?= site_url('daftar'.($lanjut !== '' ? '?lanjut='.rawurlencode($lanjut) : '')) ?>">Daftar sekarang</a>
            </p>
        </div>
    </div>
</section>
