<section class="blok">
    <div class="container">
        <div class="kepala-blok">
            <h2>Belanja per kategori</h2>
        </div>
        <div class="row g-3">
            <?php foreach ($menu_kategori as $k): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a class="ubin-kategori" href="<?= site_url('kategori/'.$k->slug) ?>">
                        <?php $this->load->view('bagian/gambar', array('p' => NULL, 'jenis' => $k->slug)); ?>
                        <span class="fw-semibold"><?= html_escape($k->nama) ?></span>
                        <small><?= $k->jumlah ?> produk</small>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
