<section class="blok pt-4">
    <div class="container">
        <nav class="remah">
            <a href="<?= site_url() ?>">Beranda</a> /
            <a href="<?= site_url('kategori/'.$p->kategori) ?>"><?= html_escape($p->kategori_nama) ?></a> /
            <?= html_escape($p->nama) ?>
        </nav>

        <div class="row g-5 mt-1">
            <div class="col-lg-6">
                <div class="foto-detail">
                    <?php $this->load->view('bagian/gambar', array('p' => $p)); ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="lencana <?= $p->is_po ? 'lencana-po' : 'lencana-ready' ?>"><?= $p->is_po ? 'Pre-order' : 'Ready stock' ?></span>
                    <?php if ($p->diskon): ?><span class="lencana lencana-diskon">Diskon <?= $p->diskon ?>%</span><?php endif; ?>
                    <?php if ($p->baru): ?><span class="lencana lencana-baru">Baru</span><?php endif; ?>
                </div>
                <h1 class="judul-produk"><?= html_escape($p->nama) ?></h1>
                <div class="harga-detail"><?php $this->load->view('bagian/harga', array('p' => $p)); ?></div>

                <div class="kotak-status">
                    <?php if ($p->is_po): ?>
                        <div><span>Periode PO</span><b><?= $p->po_buka ? 'Tutup '.tanggal_id($p->tutup_po).' ('.sisa_hari($p->tutup_po.' 23:59:59').' hari lagi)' : 'Sudah ditutup' ?></b></div>
                        <div><span>Estimasi rilis</span><b><?= html_escape($p->rilis) ?></b></div>
                        <div><span>Sisa kuota</span><b><?= $p->stok ?> pcs</b></div>
                    <?php else: ?>
                        <div><span>Stok</span><b><?= $p->stok > 0 ? $p->stok.' pcs' : 'Habis' ?></b></div>
                        <div><span>Pengiriman</span><b>Dikemas 1×24 jam</b></div>
                    <?php endif; ?>
                    <div><span>Terjual</span><b><?= $p->terjual ?> pcs</b></div>
                </div>

                <?= form_open('keranjang/tambah', array('class' => 'd-flex gap-2 mt-4')) ?>
                    <input type="hidden" name="slug" value="<?= $p->slug ?>">
                    <input class="form-control input-qty" type="number" name="qty" value="1" min="1" max="5" aria-label="Jumlah">
                    <button type="submit" class="btn btn-pojok flex-grow-1" <?= $p->bisa_dibeli ? '' : 'disabled' ?>>
                        <?= ! $p->bisa_dibeli ? ($p->is_po ? 'PO ditutup' : 'Stok habis') : ($p->is_po ? 'Ikut pre-order' : 'Masukkan ke keranjang') ?>
                    </button>
                <?= form_close() ?>
                <?php if ($di_keranjang): ?>
                    <p class="small text-secondary mt-2 mb-0">Sudah ada <?= $di_keranjang ?> pcs di <a href="<?= site_url('keranjang') ?>">keranjang</a>. Maksimal 5 pcs per produk.</p>
                <?php endif; ?>

                <h2 class="h6 mt-4">Deskripsi</h2>
                <p><?= html_escape($p->deskripsi) ?></p>

                <table class="table table-sm spesifikasi">
                    <tr><th>Kategori</th><td><a href="<?= site_url('kategori/'.$p->kategori) ?>"><?= html_escape($p->kategori_nama) ?></a></td></tr>
                    <tr><th>Bahan</th><td><?= html_escape($p->bahan) ?></td></tr>
                    <tr><th>Ukuran</th><td><?= html_escape($p->ukuran) ?></td></tr>
                    <tr><th>Masuk katalog</th><td><?= tanggal_id($p->masuk) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</section>

<?php if ($serupa): ?>
<section class="blok">
    <div class="container">
        <div class="kepala-blok"><h2>Dari kategori yang sama</h2></div>
        <div class="row g-3">
            <?php foreach ($serupa as $item): ?>
                <div class="col-6 col-lg-3"><?php $this->load->view('bagian/kartu', array('p' => $item)); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
