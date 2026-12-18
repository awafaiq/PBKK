<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url('keranjang') ?>">Keranjang</a> / Checkout</nav>
        <h1>Checkout</h1>
        <p class="mb-0">Periksa alamat dan pesanan, lalu bayar dalam <?= (int) $atur['batas_bayar_jam'] ?> jam.</p>
    </div>
</section>
<section class="blok pt-4">
    <div class="container">
        <?= form_open('checkout/buat') ?>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h5 mb-0">Alamat pengiriman</h2><a class="small" href="<?= site_url('akun/alamat/tambah?lanjut=checkout') ?>">+ alamat baru</a></div>
                    <?php foreach ($alamat as $a): ?>
                        <label class="pilih-alamat">
                            <input class="form-check-input" type="radio" name="alamat_id" value="<?= $a->id ?>" <?= $a->utama ? 'checked' : '' ?>>
                            <span><b><?= html_escape($a->label) ?></b><span><?= html_escape($a->penerima) ?> · <?= html_escape($a->hp) ?></span><small><?= html_escape($a->alamat) ?>, <?= html_escape($a->kota) ?> <?= $a->kode_pos ?></small></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="panel">
                    <h2 class="h5">Pesanan</h2>
                    <?php foreach ($baris as $b): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span><?= html_escape($b->p->nama) ?> <span class="text-secondary">× <?= $b->qty ?></span><?= $b->p->is_po ? ' <span class="lencana lencana-po">PO</span>' : '' ?></span>
                            <b><?= rupiah($b->subtotal) ?></b>
                        </div>
                    <?php endforeach; ?>
                    <label class="form-label mt-3" for="catatan">Catatan untuk penjual (opsional)</label>
                    <textarea class="form-control" id="catatan" name="catatan" rows="2" maxlength="255"></textarea>
                </div>
            </div>
            <div class="col-lg-5">
                <aside class="ringkasan">
                    <h2 class="h5">Ringkasan pembayaran</h2>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><b><?= rupiah($subtotal) ?></b></div>
                    <div class="d-flex justify-content-between"><span>Ongkir</span><b><?= $ongkir ? rupiah($ongkir) : 'Gratis' ?></b></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5"><span>Total</span><b><?= rupiah($subtotal + $ongkir) ?></b></div>
                    <p class="small text-secondary mt-2">Transfer ke <?= html_escape($atur['rekening']) ?>. Harga dan stok diperiksa ulang saat pesanan dibuat.</p>
                    <button class="btn btn-pojok w-100">Buat pesanan</button>
                </aside>
            </div>
        </div>
        <?= form_close() ?>
    </div>
</section>
