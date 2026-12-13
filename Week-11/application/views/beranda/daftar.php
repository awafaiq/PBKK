<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / <?= html_escape($judul) ?></nav>
        <h1><?= html_escape($judul) ?></h1>
        <p class="mb-0"><?= html_escape($subjudul) ?></p>
    </div>
</section>

<section class="blok pt-4">
    <div class="container">
        <form class="alat-daftar" method="get">
            <?php if (isset($q)): ?><input type="hidden" name="q" value="<?= html_escape($q) ?>"><?php endif; ?>
            <input type="hidden" name="status" value="<?= $status ?>">
            <div class="btn-group" role="group" aria-label="Filter status">
                <?php foreach (array('' => 'Semua', 'ready' => 'Ready stock', 'po' => 'Pre-order') as $nilai => $label): ?>
                    <button type="submit" name="status" value="<?= $nilai ?>" class="btn btn-sm <?= $status === $nilai ? 'btn-pojok' : 'btn-pojok-garis' ?>"><?= $label ?></button>
                <?php endforeach; ?>
            </div>
            <label class="d-flex align-items-center gap-2 ms-auto">
                <span class="small text-secondary">Urutkan</span>
                <?= form_dropdown('urut', array('' => 'Terbaru', 'terlaris' => 'Terlaris', 'termurah' => 'Harga termurah', 'termahal' => 'Harga termahal'), $urut, 'class="form-select form-select-sm" onchange="this.form.submit()"') ?>
            </label>
        </form>

        <?php if ($produk): ?>
            <div class="row g-3">
                <?php foreach ($produk as $item): ?>
                    <div class="col-6 col-md-4 col-lg-3"><?php $this->load->view('bagian/kartu', array('p' => $item)); ?></div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="kosong">
                <p class="fw-semibold mb-1">Belum ada merch yang cocok.</p>
                <p class="text-secondary">Coba kata kunci lain atau lihat kategori di bawah.</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <?php foreach ($menu_kategori as $k): ?>
                        <a class="btn btn-sm btn-pojok-garis" href="<?= site_url('kategori/'.$k->slug) ?>"><?= html_escape($k->nama) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
