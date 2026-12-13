<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="label-kecil">Toko merch anime & gacha</span>
                <h1>Merch favoritmu, tanpa harus nunggu event.</h1>
                <p class="lead mt-3">Figure, akrilik stand, plushie, sampai kartu holo dari ilustrator dan produsen lokal. Barang ready dikirim 1×24 jam, pre-order dikirim begitu rilis.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-pojok btn-lg" href="#terbaru">Lihat yang baru</a>
                    <a class="btn btn-pojok-garis btn-lg" href="<?= site_url('pre-order') ?>">Pre-order dibuka</a>
                </div>
                <dl class="angka-hero">
                    <div><dt><?= $total_produk ?></dt><dd>merch</dd></div>
                    <div><dt><?= count($menu_kategori) ?></dt><dd>kategori</dd></div>
                    <div><dt>1×24</dt><dd>jam dikemas</dd></div>
                </dl>
            </div>
            <div class="col-lg-6">
                <div class="etalase">
                    <?php foreach ($sorotan as $i => $s): ?>
                        <a class="etalase-item<?= $i === 0 ? ' etalase-utama' : '' ?>" href="<?= site_url('produk/'.$s->slug) ?>">
                            <?php $this->load->view('bagian/gambar', array('p' => $s)); ?>
                            <span class="etalase-nama"><?= html_escape($s->nama) ?></span>
                            <?php $this->load->view('bagian/harga', array('p' => $s)); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
