<nav class="small mb-3"><a href="<?= site_url('pesanan') ?>">Pesanan saya</a> / <?= $o->kode ?></nav>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="kartu-panel">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div><h1 class="h4 font-monospace mb-0"><?= $o->kode ?></h1><div class="small text-secondary"><?= html_escape($o->batch) ?> · dibuat <?= tanggal_id($o->dibuat, TRUE) ?></div></div>
                <?php $this->load->view('bagian/status', array('status' => $o->status)); ?>
            </div>
            <?php $this->load->view('bagian/item'); ?>
            <?php if ($o->catatan): ?><p class="small mt-3 mb-0">Catatan: <?= html_escape($o->catatan) ?></p><?php endif; ?>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="kartu-panel">
            <?php if ($o->status === 'ditolak'): ?>
                <div class="alert alert-danger small">Bukti ditolak: <?= html_escape($o->alasan_tolak) ?>. Silakan unggah ulang.</div>
            <?php endif; ?>
            <?php if (in_array($o->status, array('belum_bayar', 'ditolak'), TRUE)): ?>
                <h2 class="h6">Pembayaran</h2>
                <p class="small">Transfer <b><?= rupiah($o->total) ?></b> ke <b><?= html_escape($o->rekening) ?></b>, lalu unggah bukti transfer.</p>
                <?= form_open_multipart('pesanan/unggah/'.$o->kode) ?>
                    <input class="form-control form-control-sm mb-2" type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required>
                    <div class="form-text mb-2">JPG, PNG, atau PDF, maksimal 2 MB.</div>
                    <button class="btn btn-merch w-100">Unggah bukti</button>
                <?= form_close() ?>
                <?php if ($o->status === 'belum_bayar'): ?>
                    <?= form_open('pesanan/batal/'.$o->kode, array('class' => 'mt-2')) ?><button class="btn btn-sm btn-link text-danger p-0" onclick="return confirm('Batalkan pesanan ini?')">Batalkan pesanan</button><?= form_close() ?>
                <?php endif; ?>
            <?php else: ?>
                <h2 class="h6">Perjalanan pesanan</h2>
                <ol class="linimasa">
                    <li class="selesai">Pesanan dibuat <small><?= tanggal_id($o->dibuat, TRUE) ?></small></li>
                    <li class="<?= $o->dibayar ? 'selesai' : '' ?>">Bukti dikirim <small><?= tanggal_id($o->dibayar, TRUE) ?></small> <?php if ($o->bukti_bayar): ?><a class="small" href="<?= site_url('pesanan/bukti/'.$o->kode) ?>" target="_blank">lihat</a><?php endif; ?></li>
                    <li class="<?= $o->diverifikasi ? 'selesai' : '' ?>">Pembayaran diverifikasi <small><?= tanggal_id($o->diverifikasi, TRUE) ?></small></li>
                    <li class="<?= in_array($o->status, array('siap_ambil', 'selesai'), TRUE) ? 'selesai' : '' ?>">Siap diambil <small>mulai <?= tanggal_id($o->estimasi_ambil) ?></small></li>
                    <li class="<?= $o->status === 'selesai' ? 'selesai' : '' ?>">Sudah diambil</li>
                </ol>
            <?php endif; ?>
        </div>
    </div>
</div>
