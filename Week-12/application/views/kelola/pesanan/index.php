<?php $this->load->view('kelola/_kepala'); ?>
<section class="blok pt-4">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a class="btn btn-sm <?= $f_status === '' ? 'btn-pojok' : 'btn-pojok-garis' ?>" href="<?= site_url('kelola/pesanan') ?>">Semua</a>
            <?php foreach ($hitung as $st => $n): ?>
                <a class="btn btn-sm <?= $f_status === $st ? 'btn-pojok' : 'btn-pojok-garis' ?>" href="<?= site_url('kelola/pesanan?status='.$st) ?>"><?= Pesanan_model::STATUS[$st][0] ?> <span class="badge text-bg-light"><?= $n ?></span></a>
            <?php endforeach; ?>
        </div>
        <?php if ($pengguna->peran === 'staf'): ?><p class="small text-secondary">Staf gudang hanya melihat pesanan yang pembayarannya sudah diterima.</p><?php endif; ?>
        <div class="panel">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Pembeli</th><th>Tanggal</th><th>Barang</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($daftar as $o): ?>
                            <tr>
                                <td class="font-monospace"><?= $o->kode ?></td>
                                <td><?= html_escape($o->pembeli) ?></td>
                                <td class="small"><?= waktu_id($o->dibuat) ?></td>
                                <td><?= (int) $o->jumlah ?> pcs</td>
                                <td><?= rupiah($o->total) ?></td>
                                <td><?php $this->load->view('bagian/status_pesanan', array('status' => $o->status)); ?></td>
                                <td class="text-end"><a class="btn btn-sm btn-pojok-garis" href="<?= site_url('kelola/pesanan/detail/'.$o->kode) ?>">Buka</a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ( ! $daftar): ?><tr><td colspan="7" class="text-secondary">Tidak ada pesanan.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
