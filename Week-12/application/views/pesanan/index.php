<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url('akun') ?>">Akun</a> / Pesanan saya</nav>
        <h1>Pesanan saya</h1>
    </div>
</section>
<section class="blok pt-4">
    <div class="container">
        <div class="panel">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Barang</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($daftar as $o): ?>
                            <tr>
                                <td class="font-monospace"><?= $o->kode ?></td>
                                <td class="small"><?= waktu_id($o->dibuat) ?></td>
                                <td><?= (int) $o->jumlah ?> pcs</td>
                                <td><?= rupiah($o->total) ?></td>
                                <td><?php $this->load->view('bagian/status_pesanan', array('status' => $o->status)); ?></td>
                                <td class="text-end"><a class="btn btn-sm btn-pojok-garis" href="<?= site_url('pesanan/detail/'.$o->kode) ?>">Detail</a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ( ! $daftar): ?><tr><td colspan="6" class="text-secondary">Belum ada pesanan. <a href="<?= site_url() ?>">Mulai belanja</a></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
