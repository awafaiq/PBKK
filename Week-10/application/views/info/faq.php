<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / FAQ</nav>
        <h1><?= html_escape($judul) ?></h1>
        <p class="mb-0">Jawaban singkat untuk pertanyaan yang paling sering masuk.</p>
    </div>
</section>
<section class="blok pt-4">
    <div class="container teks-baca">
        <div class="accordion" id="daftarFaq">
            <?php foreach ($faq as $i => $f): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button<?= $i ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>" aria-expanded="<?= $i ? 'false' : 'true' ?>"><?= html_escape($f->t) ?></button>
                    </h2>
                    <div id="faq<?= $i ?>" class="accordion-collapse collapse<?= $i ? '' : ' show' ?>" data-bs-parent="#daftarFaq">
                        <div class="accordion-body"><?= html_escape($f->j) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
