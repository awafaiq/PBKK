<form class="d-flex gap-2 mb-3" onsubmit="location.href='<?= site_url('admin/rekap/index') ?>/' + this.batch.value; return false;">
    <?= form_dropdown('batch', $opsi_batch, $batch->id, 'class="form-select form-select-sm" style="max-width:320px" onchange="this.form.requestSubmit()"') ?>
    <a class="btn btn-sm btn-merch" href="<?= site_url('admin/rekap/csv/'.$batch->id) ?>">Unduh CSV</a>
</form>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="kartu-panel">
            <h2 class="h6">Jumlah produksi untuk vendor</h2>
            <p class="small text-secondary">Dari pesanan berstatus lunas, siap diambil, dan selesai. Pendapatan sah: <b><?= rupiah($pendapatan) ?></b></p>
            <table class="table table-sm align-middle text-center mb-0">
                <thead><tr><th class="text-start">Produk</th><?php foreach (Produk_model::UKURAN as $u): ?><th><?= $u ?></th><?php endforeach; ?><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach ($rekap as $r): ?>
                        <tr>
                            <td class="text-start"><?= html_escape($r->nama) ?></td>
                            <?php foreach ($r->per_ukuran as $n): ?><td class="<?= $r->pakai_ukuran ? '' : 'text-secondary' ?>"><?= $r->pakai_ukuran ? $n : '–' ?></td><?php endforeach; ?>
                            <th><?= $r->total ?></th>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ( ! $rekap): ?><tr><td colspan="7" class="text-secondary">Belum ada pesanan sah.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="kartu-panel">
            <h2 class="h6">Daftar pengambilan</h2>
            <?php foreach ($ambil as $a): ?>
                <div class="py-2 border-bottom small">
                    <div class="d-flex justify-content-between"><b><?= html_escape($a->nama) ?></b><?php $this->load->view('bagian/status', array('status' => $a->status)); ?></div>
                    <div class="text-secondary"><?= $a->kode ?> · <?= $a->no_wa ?></div>
                    <div><?= html_escape($a->isi) ?></div>
                </div>
            <?php endforeach; ?>
            <?php if ( ! $ambil): ?><p class="small text-secondary mb-0">Kosong.</p><?php endif; ?>
        </div>
    </div>
</div>
