<?php $this->load->view('kelola/_kepala'); ?>
<section class="blok pt-4">
    <div class="container">
        <div class="panel">
            <?= form_open_multipart($p ? 'kelola/produk/ubah/'.$p->id : 'kelola/produk/tambah', array('novalidate' => '')) ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-sm-8"><label class="form-label" for="nama">Nama produk</label><input class="form-control" id="nama" name="nama" value="<?= set_value('nama', $p ? $p->nama : '') ?>"><?= form_error('nama') ?></div>
                        <div class="col-sm-4"><label class="form-label" for="kategori_id">Kategori</label><?= form_dropdown('kategori_id', array('' => '— pilih —') + $opsi_kategori, set_value('kategori_id', $p ? $p->kategori_id : ''), 'class="form-select" id="kategori_id"') ?><?= form_error('kategori_id') ?></div>
                        <div class="col-sm-4"><label class="form-label" for="harga">Harga (Rp)</label><input class="form-control" type="number" id="harga" name="harga" value="<?= set_value('harga', $p ? $p->harga : '') ?>"><?= form_error('harga') ?></div>
                        <div class="col-sm-4"><label class="form-label" for="stok">Stok / kuota PO</label><input class="form-control" type="number" id="stok" name="stok" value="<?= set_value('stok', $p ? $p->stok : '0') ?>"><?= form_error('stok') ?></div>
                        <div class="col-sm-4"><label class="form-label" for="warna">Warna ilustrasi</label><input class="form-control form-control-color w-100" type="color" id="warna" name="warna" value="<?= set_value('warna', $p ? $p->warna : '#7c3aed') ?>"><?= form_error('warna') ?></div>
                        <div class="col-sm-6"><label class="form-label" for="bahan">Bahan</label><input class="form-control" id="bahan" name="bahan" value="<?= set_value('bahan', $p ? $p->bahan : '') ?>"><?= form_error('bahan') ?></div>
                        <div class="col-sm-6"><label class="form-label" for="ukuran">Ukuran</label><input class="form-control" id="ukuran" name="ukuran" placeholder="mis. 15 cm" value="<?= set_value('ukuran', $p ? $p->ukuran : '') ?>"><?= form_error('ukuran') ?></div>
                        <div class="col-sm-4">
                            <label class="form-label d-block">Status</label>
                            <?php foreach (array('ready' => 'Ready stock', 'po' => 'Pre-order') as $v => $l): ?>
                                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="status" id="st<?= $v ?>" value="<?= $v ?>" <?= set_radio('status', $v, ($p ? $p->status : 'ready') === $v) ?>><label class="form-check-label" for="st<?= $v ?>"><?= $l ?></label></div>
                            <?php endforeach; ?>
                            <?= form_error('status') ?>
                        </div>
                        <div class="col-sm-4 khusus-po"><label class="form-label" for="tutup_po">Tutup PO</label><input class="form-control" type="date" id="tutup_po" name="tutup_po" value="<?= set_value('tutup_po', $p ? (string) $p->tutup_po : '') ?>"><?= form_error('tutup_po') ?></div>
                        <div class="col-sm-4 khusus-po"><label class="form-label" for="rilis">Estimasi rilis</label><input class="form-control" id="rilis" name="rilis" placeholder="mis. Maret 2027" value="<?= set_value('rilis', $p ? (string) $p->rilis : '') ?>"><?= form_error('rilis') ?></div>
                        <div class="col-12"><label class="form-label" for="deskripsi">Deskripsi</label><textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= set_value('deskripsi', $p ? (string) $p->deskripsi : '') ?></textarea><?= form_error('deskripsi') ?></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <label class="form-label" for="foto">Foto produk (opsional)</label>
                    <div class="foto-form mb-2"><?php if ($p && $p->foto): ?><img id="pratinjau" src="<?= base_url('uploads/produk/'.$p->foto) ?>" alt=""><?php else: ?><img id="pratinjau" alt="" hidden><span id="tanpa-foto" class="small text-secondary">Tanpa foto: toko memakai ilustrasi kategori dengan warna di samping.</span><?php endif; ?></div>
                    <input class="form-control form-control-sm" type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
                    <div class="form-text">JPG/PNG, maksimal 2 MB.</div>
                    <?php if ($galat_foto): ?><div class="invalid-feedback d-block"><?= html_escape($galat_foto) ?></div><?php endif; ?>
                    <?php if ($p && $p->foto): ?><div class="form-check mt-2"><input class="form-check-input" type="checkbox" id="hapus_foto" name="hapus_foto" value="1"><label class="form-check-label small" for="hapus_foto">Hapus foto, pakai ilustrasi</label></div><?php endif; ?>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3"><button class="btn btn-pojok">Simpan produk</button><a class="btn btn-pojok-garis" href="<?= site_url('kelola/produk') ?>">Batal</a></div>
            <?= form_close() ?>
        </div>
    </div>
</section>
<script>
    function aturPo() {
        var po = document.getElementById('stpo').checked;
        document.querySelectorAll('.khusus-po').forEach(function (el) { el.style.display = po ? '' : 'none'; });
    }
    document.querySelectorAll('[name=status]').forEach(function (r) { r.addEventListener('change', aturPo); });
    aturPo();
    document.getElementById('foto').addEventListener('change', function () {
        if (!this.files[0]) return;
        var img = document.getElementById('pratinjau'), t = document.getElementById('tanpa-foto');
        img.src = URL.createObjectURL(this.files[0]); img.hidden = false; if (t) t.remove();
    });
</script>
