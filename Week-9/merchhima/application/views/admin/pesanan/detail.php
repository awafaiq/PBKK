<nav class="small mb-3"><a href="<?= site_url('admin/pesanan') ?>">Pesanan</a> / <?= $o->kode ?></nav>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="kartu-panel">
            <div class="d-flex justify-content-between mb-3">
                <div><b><?= html_escape($o->pembeli) ?></b><div class="small text-secondary"><?= html_escape($o->email) ?> · WA <?= $o->no_wa ?></div></div>
                <?php $this->load->view('bagian/status', array('status' => $o->status)); ?>
            </div>
            <?php $this->load->view('bagian/item'); ?>
            <?php if ($o->catatan): ?><p class="small mt-3 mb-0">Catatan pembeli: <?= html_escape($o->catatan) ?></p><?php endif; ?>
            <?php if ($o->alasan_tolak): ?><p class="small text-danger mt-2 mb-0">Alasan ditolak: <?= html_escape($o->alasan_tolak) ?></p><?php endif; ?>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="kartu-panel">
            <h2 class="h6">Bukti pembayaran</h2>
            <?php if ($o->bukti_bayar): ?>
                <?php if (strtolower(pathinfo($o->bukti_bayar, PATHINFO_EXTENSION)) === 'pdf'): ?>
                    <a class="btn btn-sm btn-light" href="<?= site_url('admin/pesanan/bukti/'.$o->kode) ?>" target="_blank">Buka PDF bukti</a>
                <?php else: ?>
                    <a href="<?= site_url('admin/pesanan/bukti/'.$o->kode) ?>" target="_blank"><img class="bukti" src="<?= site_url('admin/pesanan/bukti/'.$o->kode) ?>" alt="Bukti transfer"></a>
                <?php endif; ?>
                <div class="small text-secondary mt-1">Dikirim <?= tanggal_id($o->dibayar, TRUE) ?></div>
            <?php else: ?>
                <p class="small text-secondary">Belum ada bukti.</p>
            <?php endif; ?>
            <hr>
            <?php $aksi = array_filter(Pesanan_model::TRANSISI, function ($t) use ($o) { return $t[0] === $o->status; }); ?>
            <?php foreach ($aksi as $kunci => $t): ?>
                <?= form_open('admin/pesanan/ubah_status/'.$o->kode, array('class' => 'mb-2'), array('aksi' => $kunci)) ?>
                    <?php if ($kunci === 'tolak'): ?>
                        <input class="form-control form-control-sm mb-1" name="alasan_tolak" placeholder="Alasan penolakan (wajib)">
                        <button class="btn btn-sm btn-outline-danger w-100"><?= $t[2] ?></button>
                    <?php else: ?>
                        <button class="btn btn-sm btn-merch w-100"><?= $t[2] ?></button>
                    <?php endif; ?>
                <?= form_close() ?>
            <?php endforeach; ?>
            <?php if ( ! $aksi): ?><p class="small text-secondary mb-0">Tidak ada aksi untuk status ini.</p><?php endif; ?>
        </div>
    </div>
</div>
