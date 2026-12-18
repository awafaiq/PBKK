<section class="pita-toko">
    <div class="container">
        <h1>Buah segar, dipetik minggu ini.</h1>
        <p class="mb-0">Pilih buah lokal kebun petani atau buah impor pilihan. Harga per satuan sudah termasuk sortir.</p>
    </div>
</section>

<section class="container py-4">
    <form class="alat-katalog" method="get">
        <input type="hidden" name="q" value="<?= html_escape($kata) ?>">
        <input type="hidden" name="kategori" value="<?= $kategori ?>">
        <div class="btn-group">
            <?php foreach (array('' => 'Semua', 'Lokal' => 'Lokal', 'Impor' => 'Impor') as $nilai => $label): ?>
                <button class="btn btn-sm <?= $kategori === $nilai ? 'btn-hijau' : 'btn-hijau-garis' ?>" name="kategori" value="<?= $nilai ?>"><?= $label ?></button>
            <?php endforeach; ?>
        </div>
        <div class="d-flex align-items-center gap-2 ms-auto">
            <span class="small text-secondary">Urutkan</span>
            <select class="form-select form-select-sm" name="urut" onchange="this.form.submit()">
                <?php foreach (array('nama' => 'Nama A–Z', 'murah' => 'Harga termurah', 'mahal' => 'Harga termahal', 'baru' => 'Terbaru') as $nilai => $label): ?>
                    <option value="<?= $nilai ?>" <?= $urut === $nilai ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <?php if ($kata !== ''): ?>
        <p class="text-secondary">Hasil pencarian "<b><?= html_escape($kata) ?></b>": <?= count($produk) ?> buah. <a href="<?= site_url() ?>">Reset</a></p>
    <?php endif; ?>

    <?php if ($produk): ?>
        <div class="row g-3">
            <?php foreach ($produk as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a class="kartu-buah" href="<?= site_url('produk/'.$p->id) ?>">
                        <img src="<?= gambar_produk($p) ?>" alt="<?= html_escape($p->nama) ?>">
                        <div class="p-3">
                            <span class="label-kategori label-<?= strtolower($p->kategori) ?>"><?= $p->kategori ?></span>
                            <h2 class="h6 mt-2 mb-1"><?= html_escape($p->nama) ?></h2>
                            <div class="harga"><?= rupiah($p->harga) ?> <small>/ <?= $p->satuan ?></small></div>
                            <div class="small <?= $p->stok < Produk_model::STOK_MENIPIS ? 'text-danger' : 'text-secondary' ?>">Stok <?= $p->stok ?></div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="kosong">Tidak ada buah yang cocok. <a href="<?= site_url() ?>">Lihat semua buah</a></div>
    <?php endif; ?>
</section>
