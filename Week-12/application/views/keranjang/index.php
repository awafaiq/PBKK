<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / Keranjang</nav>
        <h1>Keranjang</h1>
        <p class="mb-0"><?= $baris ? array_sum(array_column($baris, 'qty')).' barang di keranjangmu.' : 'Keranjangmu masih kosong.' ?></p>
    </div>
</section>

<section class="blok pt-4">
    <div class="container">
        <?php if ( ! $baris): ?>
            <div class="kosong">
                <p class="fw-semibold mb-1">Belum ada merch di sini.</p>
                <p class="text-secondary">Mulai dari yang paling sering diburu kolektor lain.</p>
                <a class="btn btn-pojok" href="<?= base_url('#terlaris') ?>">Lihat terlaris</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <?php foreach ($baris as $b): ?>
                        <div class="baris-keranjang">
                            <a href="<?= site_url('produk/'.$b->p->slug) ?>" class="foto-kecil"><?php $this->load->view('bagian/gambar', array('p' => $b->p)); ?></a>
                            <div class="flex-grow-1">
                                <a class="fw-semibold text-reset" href="<?= site_url('produk/'.$b->p->slug) ?>"><?= html_escape($b->p->nama) ?></a>
                                <div class="small text-secondary">
                                    <?= $b->p->is_po ? 'Pre-order, rilis '.html_escape($b->p->rilis) : 'Ready stock' ?> ·
                                    <?php $this->load->view('bagian/harga', array('p' => $b->p)); ?>
                                </div>
                            </div>
                            <?= form_open('keranjang/ubah', array('class' => 'd-flex align-items-center gap-2')) ?>
                                <input type="hidden" name="slug" value="<?= $b->p->slug ?>">
                                <input class="form-control form-control-sm input-qty" type="number" name="qty" value="<?= $b->qty ?>" min="0" max="<?= $maks ?>" aria-label="Jumlah <?= html_escape($b->p->nama) ?>" onchange="this.form.submit()">
                            <?= form_close() ?>
                            <div class="subtotal"><?= rupiah($b->subtotal) ?></div>
                            <?= form_open('keranjang/hapus') ?>
                                <input type="hidden" name="slug" value="<?= $b->p->slug ?>">
                                <button type="submit" class="btn btn-sm btn-link text-danger" aria-label="Hapus <?= html_escape($b->p->nama) ?>">Hapus</button>
                            <?= form_close() ?>
                        </div>
                    <?php endforeach; ?>
                    <?= form_open('keranjang/kosongkan', array('class' => 'mt-3')) ?>
                        <button type="submit" class="btn btn-sm btn-pojok-garis">Kosongkan keranjang</button>
                    <?= form_close() ?>
                </div>
                <div class="col-lg-4">
                    <aside class="ringkasan">
                        <h2 class="h5">Ringkasan</h2>
                        <div class="d-flex justify-content-between"><span>Total harga</span><b><?= rupiah($total) ?></b></div>
                        <?php if ($hemat): ?>
                            <div class="d-flex justify-content-between text-success"><span>Hemat dari event</span><b><?= rupiah($hemat) ?></b></div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between text-secondary small mt-1"><span>Ongkir</span><span><?= $total >= $toko->gratis_ongkir ? 'gratis' : rupiah($toko->ongkir) ?></span></div>
                        <?php if ($ada_po): ?>
                            <p class="catatan-po">Ada barang pre-order. Barang ready dan pre-order akan dikirim terpisah.</p>
                        <?php endif; ?>
                        <?php if ($pengguna && $pengguna->peran === 'pelanggan'): ?>
                            <a class="btn btn-pojok w-100 mt-3" href="<?= site_url('checkout') ?>">Lanjut ke checkout</a>
                            <p class="small text-secondary mt-2 mb-0">Ongkir <?= rupiah($toko->ongkir) ?>, gratis untuk belanja mulai <?= rupiah($toko->gratis_ongkir) ?>.</p>
                        <?php elseif ($pengguna): ?>
                            <button class="btn btn-pojok w-100 mt-3" disabled>Checkout</button>
                            <p class="small text-secondary mt-2 mb-0">Checkout hanya untuk akun pelanggan.</p>
                        <?php else: ?>
                            <a class="btn btn-pojok w-100 mt-3" href="<?= site_url('masuk?lanjut=keranjang') ?>">Masuk untuk checkout</a>
                            <p class="small text-secondary mt-2 mb-0">Isi keranjang tetap tersimpan setelah masuk.</p>
                        <?php endif; ?>
                    </aside>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
