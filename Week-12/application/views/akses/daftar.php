<section class="blok">
    <div class="container">
        <div class="kartu-akses">
            <span class="logo-kapsul logo-besar" aria-hidden="true"></span>
            <h1 class="h3 mt-3">Buat akun</h1>
            <p class="text-secondary">Satu akun untuk checkout, pre-order, dan riwayat belanja.</p>

            <?= form_open('daftar', array('novalidate' => '')) ?>
                <input type="hidden" name="lanjut" value="<?= html_escape($lanjut) ?>">
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama lengkap</label>
                    <input class="form-control" type="text" id="nama" name="nama" value="<?= set_value('nama') ?>" autocomplete="name">
                    <?= form_error('nama') ?>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-7">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?= set_value('email') ?>" autocomplete="email">
                        <?= form_error('email') ?>
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label" for="hp">Nomor HP</label>
                        <input class="form-control" type="tel" id="hp" name="hp" value="<?= set_value('hp') ?>" placeholder="08xxxxxxxxxx" autocomplete="tel">
                        <?= form_error('hp') ?>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="sandi">Kata sandi</label>
                        <input class="form-control" type="password" id="sandi" name="sandi" autocomplete="new-password">
                        <?= form_error('sandi') ?: '<div class="form-text">Minimal 8 karakter, berisi huruf dan angka.</div>' ?>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="sandi_ulang">Ulangi kata sandi</label>
                        <input class="form-control" type="password" id="sandi_ulang" name="sandi_ulang" autocomplete="new-password">
                        <?= form_error('sandi_ulang') ?>
                    </div>
                </div>
                <button type="submit" class="btn btn-pojok w-100">Daftar</button>
            <?= form_close() ?>

            <p class="text-center small mt-3 mb-0">
                Sudah punya akun? <a href="<?= site_url('masuk'.($lanjut !== '' ? '?lanjut='.rawurlencode($lanjut) : '')) ?>">Masuk</a>
            </p>
        </div>
    </div>
</section>
