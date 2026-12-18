<?php if ( ! $batch): ?>
    <div class="kosong"><h1 class="h4">Belum ada PO yang dibuka</h1><p class="mb-0 text-secondary">Pantau terus akun himpunan untuk jadwal PO berikutnya.</p></div>
<?php else: ?>
    <section class="pita-po">
        <div>
            <span class="label-po">PO dibuka</span>
            <h1 class="mt-2"><?= html_escape($batch->nama) ?></h1>
            <p class="mb-0"><?= html_escape((string) $batch->deskripsi) ?></p>
        </div>
        <div class="hitung-po" data-tutup="<?= strtotime($batch->ditutup) * 1000 ?>">
            <small>PO ditutup dalam</small>
            <b class="sisa-waktu">-</b>
            <small>Tutup <?= tanggal_id($batch->ditutup, TRUE) ?> · ambil mulai <?= tanggal_id($batch->estimasi_ambil) ?></small>
        </div>
    </section>

    <div class="row g-3 mt-1">
        <?php foreach ($produk as $p): ?>
            <?php $sisa = Produk_model::sisa($p); ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a class="kartu-merch" href="<?= site_url('produk/'.$p->id) ?>">
                    <?php $this->load->view('bagian/gambar', array('jenis' => $p->jenis, 'warna' => $p->warna)); ?>
                    <div class="p-3">
                        <div class="small text-secondary"><?= Produk_model::JENIS[$p->jenis] ?><?= $p->pakai_ukuran ? ' · S–XXL' : '' ?></div>
                        <div class="fw-semibold"><?= html_escape($p->nama) ?></div>
                        <div class="harga"><?= rupiah($p->harga) ?></div>
                        <?php if ($sisa !== NULL): ?><div class="small <?= $sisa <= 10 ? 'text-danger' : 'text-secondary' ?>">Sisa kuota <?= $sisa ?> dari <?= $p->kuota ?></div><?php endif; ?>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <script>
        (function () {
            var el = document.querySelector('.hitung-po'), out = el.querySelector('.sisa-waktu'), tutup = parseInt(el.dataset.tutup, 10);
            function jalan() {
                var s = Math.max(0, Math.floor((tutup - Date.now()) / 1000));
                out.textContent = Math.floor(s / 86400) + 'h ' + Math.floor(s % 86400 / 3600) + 'j ' + Math.floor(s % 3600 / 60) + 'm ' + (s % 60) + 'd';
            }
            jalan(); setInterval(jalan, 1000);
        })();
    </script>
<?php endif; ?>
