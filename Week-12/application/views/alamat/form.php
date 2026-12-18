<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url('akun') ?>">Akun</a> / <a href="<?= site_url('akun/alamat') ?>">Buku alamat</a> / <?= html_escape($judul_halaman) ?></nav>
        <h1><?= html_escape($judul_halaman) ?></h1>
    </div>
</section>
<section class="blok pt-4">
    <div class="container">
        <div class="panel" style="max-width: 680px">
            <?= form_open($a ? 'akun/alamat/ubah/'.$a->id : 'akun/alamat/tambah', array('novalidate' => ''), array('lanjut' => $lanjut)) ?>
                <div class="row g-3">
                    <div class="col-sm-4"><label class="form-label" for="label">Label</label><input class="form-control" id="label" name="label" placeholder="Rumah / Kos" value="<?= set_value('label', $a ? $a->label : '') ?>"><?= form_error('label') ?></div>
                    <div class="col-sm-8"><label class="form-label" for="penerima">Nama penerima</label><input class="form-control" id="penerima" name="penerima" value="<?= set_value('penerima', $a ? $a->penerima : $pengguna->nama) ?>"><?= form_error('penerima') ?></div>
                    <div class="col-sm-5"><label class="form-label" for="hp">Nomor HP</label><input class="form-control" id="hp" name="hp" value="<?= set_value('hp', $a ? $a->hp : $pengguna->hp) ?>"><?= form_error('hp') ?></div>
                    <div class="col-12"><label class="form-label" for="alamat">Alamat lengkap</label><textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Jalan, nomor, RT/RW, kelurahan, kecamatan"><?= set_value('alamat', $a ? $a->alamat : '') ?></textarea><?= form_error('alamat') ?></div>
                    <div class="col-sm-8"><label class="form-label" for="kota">Kota/kabupaten</label><input class="form-control" id="kota" name="kota" value="<?= set_value('kota', $a ? $a->kota : '') ?>"><?= form_error('kota') ?></div>
                    <div class="col-sm-4"><label class="form-label" for="kode_pos">Kode pos</label><input class="form-control" id="kode_pos" name="kode_pos" maxlength="5" value="<?= set_value('kode_pos', $a ? $a->kode_pos : '') ?>"><?= form_error('kode_pos') ?></div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-pojok">Simpan alamat</button>
                    <a class="btn btn-pojok-garis" href="<?= site_url($lanjut ?: 'akun/alamat') ?>">Batal</a>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</section>
