<div class="d-flex justify-content-end mb-3"><a class="btn btn-merch" href="<?= site_url('admin/batch/tambah') ?>">+ Tambah batch</a></div>
<div class="kartu-panel">
    <table class="table align-middle mb-0">
        <thead><tr><th>Batch</th><th>Periode</th><th>Ambil</th><th>Status</th><th>Produk</th><th>Pesanan sah</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($daftar as $b): ?>
                <?php $st = Batch_model::status($b); ?>
                <tr>
                    <td><b><?= html_escape($b->nama) ?></b><div class="small text-secondary"><?= html_escape($b->rekening) ?></div></td>
                    <td class="small"><?= tanggal_id($b->dibuka, TRUE) ?> – <?= tanggal_id($b->ditutup, TRUE) ?></td>
                    <td class="small"><?= tanggal_id($b->estimasi_ambil) ?></td>
                    <td><span class="badge text-bg-<?= $st === 'dibuka' ? 'success' : ($st === 'segera' ? 'info' : 'secondary') ?>"><?= ucfirst($st) ?></span></td>
                    <td><?= $b->jumlah_produk ?></td>
                    <td><?= $b->pesanan_sah ?></td>
                    <td class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="<?= site_url('admin/batch/ubah/'.$b->id) ?>">Ubah</a> <a class="btn btn-sm btn-light" href="<?= site_url('admin/rekap/index/'.$b->id) ?>">Rekap</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
