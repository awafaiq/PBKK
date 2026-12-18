<h1 class="h3 mb-3">Pesanan saya</h1>
<div class="kartu-panel">
    <table class="table align-middle mb-0">
        <thead><tr><th>Kode</th><th>Batch</th><th>Barang</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($daftar as $o): ?>
                <tr>
                    <td class="font-monospace"><?= $o->kode ?><div class="small text-secondary"><?= tanggal_id($o->dibuat, TRUE) ?></div></td>
                    <td class="small"><?= html_escape($o->batch) ?></td>
                    <td><?= (int) $o->jumlah ?> pcs</td>
                    <td><?= rupiah($o->total) ?></td>
                    <td><?php $this->load->view('bagian/status', array('status' => $o->status)); ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-light" href="<?= site_url('pesanan/detail/'.$o->kode) ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $daftar): ?><tr><td colspan="6" class="text-secondary">Belum ada pesanan. <a href="<?= site_url() ?>">Lihat katalog</a></td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
