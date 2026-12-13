<footer class="footer-pojok">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand"><span class="logo-kapsul" aria-hidden="true"></span><?= html_escape($toko->nama) ?></div>
                <p class="mt-2 mb-0"><?= html_escape($toko->slogan) ?></p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Belanja</h6>
                <?php foreach ($menu_kategori as $k): ?>
                    <a href="<?= site_url('kategori/'.$k->slug) ?>"><?= html_escape($k->nama) ?></a>
                <?php endforeach; ?>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Bantuan</h6>
                <a href="<?= site_url('cara-pesan') ?>">Cara pesan</a>
                <a href="<?= site_url('faq') ?>">FAQ</a>
                <a href="<?= site_url('tentang') ?>">Tentang kami</a>
            </div>
            <div class="col-lg-4">
                <h6>Hubungi kami</h6>
                <p class="mb-1">WhatsApp <?= html_escape($toko->wa) ?></p>
                <p class="mb-1"><?= html_escape($toko->email) ?></p>
                <p class="mb-0"><?= html_escape($toko->jam) ?></p>
            </div>
        </div>
        <div class="footer-bawah">© <?= date('Y') ?> <?= html_escape($toko->nama) ?> · <?= html_escape($toko->kota) ?></div>
    </div>
</footer>
