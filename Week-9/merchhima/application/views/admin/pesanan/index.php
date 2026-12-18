<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-sm <?= $f_status === '' ? 'btn-dark' : 'btn-light' ?>" href="<?= site_url('admin/pesanan') ?>">Semua</a>
    <?php foreach (Pesanan_model::STATUS as $k => $s): ?>
        <a class="btn btn-sm <?= $f_status === $k ? 'btn-dark' : 'btn-light' ?>" href="<?= site_url('admin/pesanan?status='.$k) ?>"><?= $s[0] ?> <span class="badge text-bg-secondary"><?= $per_status[$k] ?></span></a>
    <?php endforeach; ?>
</div>
<div class="kartu-panel">
    <table class="table align-middle mb-0">
        <thead><tr><th>Kode</th><th>Pembeli</th><th>Batch</th><th>Barang</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($daftar as $o): ?>
                <tr>
                    <td class="font-monospace"><?= $o->kode ?><div class="small text-secondary"><?= tanggal_id($o->dibuat, TRUE) ?></div></td>
                    <td><?= html_escape($o->pembeli) ?><div class="small text-secondary"><?= $o->no_wa ?></div></td>
                    <td class="small"><?= html_escape($o->batch) ?></td>
                    <td><?= (int) $o->jumlah ?> pcs</td>
                    <td><?= rupiah($o->total) ?></td>
                    <td><?php $this->load->view('bagian/status', array('status' => $o->status)); ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-light" href="<?= site_url('admin/pesanan/detail/'.$o->kode) ?>">Buka</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $daftar): ?><tr><td colspan="7" class="text-secondary">Tidak ada pesanan.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
