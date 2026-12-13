<section class="blok">
    <div class="container text-center halaman-404">
        <div class="kapsul-404" aria-hidden="true"><span>404</span></div>
        <h1 class="h3 mt-4">Kapsul ini kosong</h1>
        <p class="text-secondary">Halaman yang kamu cari tidak ada atau sudah dipindah.</p>
        <div class="d-flex justify-content-center gap-2">
            <a class="btn btn-pojok" href="<?= site_url() ?>">Ke beranda</a>
            <a class="btn btn-pojok-garis" href="<?= site_url('cari') ?>">Cari merch</a>
        </div>
    </div>
</section>
<section class="blok pt-0">
    <div class="container">
        <div class="kepala-blok"><h2 class="h5">Mungkin kamu suka</h2></div>
        <div class="row g-3">
            <?php foreach ($saran as $item): ?>
                <div class="col-6 col-lg-3"><?php $this->load->view('bagian/kartu', array('p' => $item)); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
