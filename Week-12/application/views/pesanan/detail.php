<section class="kepala-halaman">
    <div class="container d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <nav class="remah"><a href="<?= site_url('pesanan') ?>">Pesanan saya</a> / <?= $o->kode ?></nav>
            <h1 class="font-monospace"><?= $o->kode ?></h1>
            <p class="mb-0">Dibuat <?= waktu_id($o->dibuat) ?></p>
        </div>
        <?php $this->load->view('bagian/status_pesanan', array('status' => $o->status)); ?>
    </div>
</section>
<section class="blok pt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel mb-3"><?php $this->load->view('bagian/item_pesanan'); ?></div>
                <div class="panel">
                    <h2 class="h6">Dikirim ke</h2>
                    <p class="mb-0"><?= html_escape($o->penerima) ?> · <?= html_escape($o->hp) ?><br><span class="text-secondary"><?= html_escape($o->alamat_kirim) ?></span></p>
                    <?php if ($o->resi): ?><p class="mt-2 mb-0">Resi <b><?= html_escape($o->kurir) ?> <?= html_escape($o->resi) ?></b></p><?php endif; ?>
                    <?php if ($o->catatan): ?><p class="small mt-2 mb-0">Catatan: <?= html_escape($o->catatan) ?></p><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <?php if ($o->status === 'menunggu_bayar'): ?>
                    <div class="panel mb-3">
                        <h2 class="h6">Pembayaran</h2>
                        <p class="small">Transfer <b><?= rupiah($o->total) ?></b> ke <b><?= html_escape($atur['rekening']) ?></b>, lalu unggah buktinya.</p>
                        <?= form_open_multipart('pesanan/bayar/'.$o->kode) ?>
                            <input class="form-control form-control-sm mb-2" type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required>
                            <button class="btn btn-pojok w-100">Kirim bukti bayar</button>
                        <?= form_close() ?>
                        <?= form_open('pesanan/batal/'.$o->kode, array('class' => 'mt-2')) ?><button class="btn btn-sm btn-link text-danger p-0" onclick="return confirm('Batalkan pesanan ini?')">Batalkan pesanan</button><?= form_close() ?>
                    </div>
                <?php elseif ($o->status === 'dikirim'): ?>
                    <div class="panel mb-3">
                        <h2 class="h6">Paket sudah sampai?</h2>
                        <?= form_open('pesanan/terima/'.$o->kode) ?><button class="btn btn-pojok w-100">Pesanan sudah diterima</button><?= form_close() ?>
                    </div>
                <?php endif; ?>
                <div class="panel">
                    <h2 class="h6">Riwayat status</h2>
                    <?php $this->load->view('bagian/riwayat'); ?>
                    <?php if ($o->bukti_bayar): ?><a class="small" href="<?= site_url('pesanan/bukti/'.$o->kode) ?>" target="_blank">Lihat bukti bayar</a><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
