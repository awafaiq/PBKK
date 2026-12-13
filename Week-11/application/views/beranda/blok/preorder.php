<section class="blok blok-po">
    <div class="container">
        <div class="kepala-blok">
            <div>
                <h2>Pre-order segera ditutup</h2>
                <p>Pesan sekarang, dikirim begitu barang rilis.</p>
            </div>
            <a href="<?= site_url('pre-order') ?>">Semua pre-order →</a>
        </div>
        <div class="row g-3">
            <?php foreach ($preorder as $po): ?>
                <div class="col-md-4">
                    <a class="kartu-po" href="<?= site_url('produk/'.$po->slug) ?>">
                        <?php $this->load->view('bagian/gambar', array('p' => $po)); ?>
                        <div>
                            <div class="fw-semibold"><?= html_escape($po->nama) ?></div>
                            <div class="text-secondary small">Rilis <?= html_escape($po->rilis) ?></div>
                            <div class="sisa-po"><?= sisa_hari($po->tutup_po.' 23:59:59') ?> hari lagi</div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
