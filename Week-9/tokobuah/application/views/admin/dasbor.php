<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="kotak-angka"><span>Jenis buah</span><b><?= $ringkas->jumlah ?></b></div></div>
    <div class="col-6 col-xl-3"><div class="kotak-angka"><span>Total stok</span><b><?= number_format($ringkas->total_stok, 0, ',', '.') ?></b></div></div>
    <div class="col-6 col-xl-3"><div class="kotak-angka"><span>Nilai stok</span><b><?= rupiah($ringkas->nilai_stok) ?></b></div></div>
    <div class="col-6 col-xl-3"><div class="kotak-angka <?= $ringkas->menipis ? 'kotak-awas' : '' ?>"><span>Stok menipis (&lt; <?= Produk_model::STOK_MENIPIS ?>)</span><b><?= $ringkas->menipis ?></b></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="kartu-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 mb-0">Produk terbaru</h2>
                <a class="small" href="<?= site_url('admin/produk') ?>">Semua produk →</a>
            </div>
            <table class="table align-middle mb-0">
                <tbody>
                    <?php foreach ($terbaru as $p): ?>
                        <tr>
                            <td style="width:56px"><img class="jempol" src="<?= gambar_produk($p) ?>" alt=""></td>
                            <td><b><?= html_escape($p->nama) ?></b><div class="small text-secondary"><?= $p->kategori ?> · ditambahkan <?= tanggal_id($p->dibuat) ?></div></td>
                            <td class="text-end"><?= rupiah($p->harga) ?><div class="small text-secondary">/ <?= $p->satuan ?></div></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="kartu-panel">
            <h2 class="h6">Perlu diisi ulang</h2>
            <?php foreach ($menipis as $p): ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span><?= html_escape($p->nama) ?></span>
                    <a class="badge text-bg-danger text-decoration-none" href="<?= site_url('admin/produk/ubah/'.$p->id) ?>"><?= $p->stok ?> <?= $p->satuan ?></a>
                </div>
            <?php endforeach; ?>
            <?php if ( ! $menipis): ?><p class="text-secondary mb-0">Semua stok aman.</p><?php endif; ?>
        </div>
    </div>
</div>
