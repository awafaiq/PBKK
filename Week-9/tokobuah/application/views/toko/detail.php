<section class="container py-4">
    <nav class="small mb-3"><a href="<?= site_url() ?>">Katalog</a> / <a href="<?= site_url('?kategori='.$p->kategori) ?>"><?= $p->kategori ?></a> / <?= html_escape($p->nama) ?></nav>
    <div class="row g-4 align-items-start">
        <div class="col-md-5"><img class="foto-detail" src="<?= gambar_produk($p) ?>" alt="<?= html_escape($p->nama) ?>"></div>
        <div class="col-md-7">
            <span class="label-kategori label-<?= strtolower($p->kategori) ?>">Buah <?= strtolower($p->kategori) ?></span>
            <h1 class="mt-2"><?= html_escape($p->nama) ?></h1>
            <div class="harga fs-3"><?= rupiah($p->harga) ?> <small>/ <?= $p->satuan ?></small></div>
            <p class="mt-3"><?= nl2br(html_escape((string) $p->deskripsi)) ?></p>
            <ul class="list-unstyled info-detail">
                <li><span>Stok</span><b class="<?= $p->stok < Produk_model::STOK_MENIPIS ? 'text-danger' : '' ?>"><?= $p->stok ?> <?= $p->satuan ?><?= $p->stok < Produk_model::STOK_MENIPIS ? ' (hampir habis)' : '' ?></b></li>
                <li><span>Diperbarui</span><b><?= tanggal_id($p->diubah ?: $p->dibuat) ?></b></li>
            </ul>
            <a class="btn btn-hijau" href="<?= site_url() ?>">← Kembali ke katalog</a>
        </div>
    </div>

    <?php if ($serupa): ?>
        <h2 class="h5 mt-5 mb-3">Buah <?= strtolower($p->kategori) ?> lainnya</h2>
        <div class="row g-3">
            <?php foreach ($serupa as $s): ?>
                <div class="col-6 col-lg-3">
                    <a class="kartu-buah" href="<?= site_url('produk/'.$s->id) ?>">
                        <img src="<?= gambar_produk($s) ?>" alt="<?= html_escape($s->nama) ?>">
                        <div class="p-3"><h3 class="h6 mb-1"><?= html_escape($s->nama) ?></h3><div class="harga"><?= rupiah($s->harga) ?> <small>/ <?= $s->satuan ?></small></div></div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
