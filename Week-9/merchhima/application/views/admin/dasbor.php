<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><a class="kotak-angka kotak-tautan" href="<?= site_url('admin/pesanan?status=cek_bayar') ?>"><span>Perlu verifikasi</span><b class="<?= $per_status['cek_bayar'] ? 'text-info' : '' ?>"><?= $per_status['cek_bayar'] ?></b></a></div>
    <div class="col-6 col-xl-3"><div class="kotak-angka"><span>Belum bayar</span><b><?= $per_status['belum_bayar'] ?></b></div></div>
    <div class="col-6 col-xl-3"><div class="kotak-angka"><span>Pesanan sah</span><b><?= $per_status['lunas'] + $per_status['siap_ambil'] + $per_status['selesai'] ?></b></div></div>
    <div class="col-6 col-xl-3"><div class="kotak-angka"><span>Pendapatan sah</span><b><?= rupiah($pendapatan) ?></b></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="kartu-panel">
            <h2 class="h6">Menunggu verifikasi</h2>
            <table class="table align-middle mb-0">
                <?php foreach ($perlu_cek as $o): ?>
                    <tr><td class="font-monospace"><?= $o->kode ?></td><td><?= html_escape($o->pembeli) ?></td><td><?= rupiah($o->total) ?></td><td class="text-end"><a class="btn btn-sm btn-merch" href="<?= site_url('admin/pesanan/detail/'.$o->kode) ?>">Cek bukti</a></td></tr>
                <?php endforeach; ?>
                <?php if ( ! $perlu_cek): ?><tr><td class="text-secondary">Tidak ada.</td></tr><?php endif; ?>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="kartu-panel">
            <h2 class="h6"><?= $batch ? html_escape($batch->nama) : 'Tidak ada PO aktif' ?></h2>
            <?php if ($batch): ?>
                <p class="small text-secondary">Tutup <?= tanggal_id($batch->ditutup, TRUE) ?></p>
                <?php foreach ($produk as $p): ?>
                    <?php $sisa = Produk_model::sisa($p); ?>
                    <div class="d-flex justify-content-between py-1 border-bottom small"><span><?= html_escape($p->nama) ?></span><span><?= (int) $p->terpesan ?> terpesan<?= $sisa !== NULL ? ' · sisa '.$sisa : '' ?></span></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
