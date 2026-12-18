<section class="blok blok-langkah">
    <div class="container">
        <div class="kepala-blok">
            <div>
                <h2>Dari keranjang sampai rak koleksi</h2>
                <p>Lima langkah, tanpa ribet.</p>
            </div>
            <a href="<?= site_url('cara-pesan') ?>">Selengkapnya →</a>
        </div>
        <ol class="langkah">
            <?php foreach ($langkah as $l): ?>
                <li>
                    <strong><?= html_escape($l->judul) ?></strong>
                    <span><?= html_escape($l->isi) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
