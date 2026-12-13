<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / Cara pesan</nav>
        <h1><?= html_escape($judul) ?></h1>
        <p class="mb-0">Dari memilih merch sampai paket tiba di rumah.</p>
    </div>
</section>
<section class="blok pt-4">
    <div class="container teks-baca">
        <ol class="langkah langkah-vertikal">
            <?php foreach ($langkah as $l): ?>
                <li>
                    <strong><?= html_escape($l->judul) ?></strong>
                    <span><?= html_escape($l->isi) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
        <p class="mt-4">Masih bingung? Lihat <a href="<?= site_url('faq') ?>">pertanyaan umum</a> atau hubungi WhatsApp <?= html_escape($toko->wa) ?>.</p>
    </div>
</section>
