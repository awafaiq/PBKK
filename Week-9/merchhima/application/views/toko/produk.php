<nav class="small mb-3"><a href="<?= site_url() ?>">Katalog</a> / <?= html_escape($p->nama) ?></nav>
<div class="row g-4">
    <div class="col-md-5"><div class="kartu-foto"><?php $this->load->view('bagian/gambar', array('jenis' => $p->jenis, 'warna' => $p->warna)); ?></div></div>
    <div class="col-md-7">
        <div class="small text-secondary"><?= html_escape($p->batch) ?></div>
        <h1 class="h2"><?= html_escape($p->nama) ?></h1>
        <div class="harga fs-3"><?= rupiah($p->harga) ?></div>
        <p class="mt-3"><?= nl2br(html_escape((string) $p->deskripsi)) ?></p>
        <?php if ($sisa !== NULL): ?><p class="small <?= $sisa <= 10 ? 'text-danger' : 'text-secondary' ?>">Sisa kuota <?= $sisa ?> dari <?= $p->kuota ?> pcs.</p><?php endif; ?>

        <?php if ($status_batch !== 'dibuka'): ?>
            <div class="alert alert-secondary">PO untuk produk ini <?= $status_batch === 'segera' ? 'belum dibuka' : 'sudah ditutup' ?>.</div>
        <?php elseif ($sisa === 0): ?>
            <div class="alert alert-secondary">Kuota sudah habis.</div>
        <?php else: ?>
            <?= form_open('keranjang/tambah', array('class' => 'kartu-panel'), array('produk_id' => $p->id)) ?>
                <?php if ($p->pakai_ukuran): ?>
                    <label class="form-label d-block">Ukuran</label>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php foreach (Produk_model::UKURAN as $u): ?>
                            <input type="radio" class="btn-check" name="ukuran" id="u<?= $u ?>" value="<?= $u ?>">
                            <label class="btn btn-outline-dark btn-ukuran" for="u<?= $u ?>"><?= $u ?></label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="d-flex gap-2 align-items-end">
                    <div><label class="form-label" for="qty">Jumlah</label><input class="form-control" style="width:90px" type="number" id="qty" name="qty" value="1" min="1" max="<?= Keranjang_belanja::MAKS_QTY ?>"></div>
                    <button class="btn btn-merch flex-grow-1">Masukkan ke keranjang</button>
                </div>
            <?= form_close() ?>
        <?php endif; ?>
        <p class="small text-secondary mt-3">PO ditutup <?= tanggal_id($batch->ditutup, TRUE) ?>. Estimasi pengambilan <?= tanggal_id($batch->estimasi_ambil) ?>.</p>
    </div>
</div>
