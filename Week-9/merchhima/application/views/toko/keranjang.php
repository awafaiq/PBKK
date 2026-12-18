<h1 class="h3 mb-3">Keranjang</h1>
<?php if ( ! $isi['item']): ?>
    <div class="kosong">Keranjang masih kosong. <a href="<?= site_url() ?>">Lihat katalog</a></div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <?= form_open('keranjang/ubah', array('id' => 'formUbah')) ?><?= form_close() ?>
            <div class="kartu-panel">
                <p class="small text-secondary">Batch: <b><?= html_escape($batch->nama) ?></b><?= $status_batch !== 'dibuka' ? ' <span class="badge text-bg-danger">sudah ditutup</span>' : '' ?></p>
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Ukuran</th><th style="width:110px">Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($isi['item'] as $it): ?>
                            <tr>
                                <td><b><?= html_escape($it->produk->nama) ?></b><div class="small text-secondary"><?= rupiah($it->produk->harga) ?></div></td>
                                <td><?= $it->ukuran ?: '-' ?></td>
                                <td><input form="formUbah" class="form-control form-control-sm" type="number" min="0" max="<?= Keranjang_belanja::MAKS_QTY ?>" name="qty[<?= $it->kunci ?>]" value="<?= $it->qty ?>"></td>
                                <td class="text-end"><?= rupiah($it->subtotal) ?></td>
                                <td class="text-end"><?= form_open('keranjang/hapus', array('class' => 'd-inline'), array('kunci' => $it->kunci)) ?><button class="btn btn-sm btn-link text-danger">Hapus</button><?= form_close() ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button form="formUbah" class="btn btn-sm btn-light mt-2">Perbarui jumlah</button>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="kartu-panel">
                <div class="d-flex justify-content-between fs-5"><span>Total</span><b><?= rupiah($isi['total']) ?></b></div>
                <p class="small text-secondary">Transfer ke <?= html_escape($batch->rekening) ?> setelah pesanan dibuat.</p>
                <?= form_open('keranjang/checkout') ?>
                    <label class="form-label small" for="catatan">Catatan (opsional)</label>
                    <textarea class="form-control form-control-sm mb-3" id="catatan" name="catatan" rows="2" maxlength="255" placeholder="mis. nama bordir, ambil oleh teman"></textarea>
                    <button class="btn btn-merch w-100" <?= $status_batch !== 'dibuka' ? 'disabled' : '' ?>><?= $saya ? 'Buat pesanan' : 'Masuk & buat pesanan' ?></button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php endif; ?>
