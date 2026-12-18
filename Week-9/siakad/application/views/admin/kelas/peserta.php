<div class="kartu" style="max-width: 760px">
    <p class="mb-1"><b><?= html_escape($k->matkul) ?> <?= $k->nama_kelas ?></b> · <?= html_escape($k->dosen) ?></p>
    <p class="small text-secondary"><?= $k->hari ?>, <?= $k->jam_mulai ?>–<?= $k->jam_selesai ?> · <?= html_escape($k->ruang) ?></p>
    <?= form_open('admin/kelas/peserta/'.$k->id) ?>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small text-secondary"><span id="hitung"><?= count($terpilih) ?></span> dipilih</span>
            <div class="form-check"><input class="form-check-input" type="checkbox" id="semua"><label class="form-check-label small" for="semua">Pilih semua</label></div>
        </div>
        <div class="row g-2">
            <?php foreach ($mahasiswa as $m): ?>
                <div class="col-sm-6">
                    <label class="pilih-mhs">
                        <input class="form-check-input cek" type="checkbox" name="mahasiswa[]" value="<?= $m->id ?>" <?= in_array((int) $m->id, $terpilih, TRUE) ? 'checked' : '' ?>>
                        <span><b><?= html_escape($m->nama) ?></b><small><?= $m->nrp ?> · <?= $m->angkatan ?></small></span>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-biru">Simpan peserta</button>
            <a class="btn btn-light" href="<?= site_url('admin/kelas') ?>">Kembali</a>
        </div>
    <?= form_close() ?>
</div>
<script>
    var cek = document.querySelectorAll('.cek');
    function hitung() { document.getElementById('hitung').textContent = document.querySelectorAll('.cek:checked').length; }
    cek.forEach(function (c) { c.addEventListener('change', hitung); });
    document.getElementById('semua').addEventListener('change', function () { var v = this.checked; cek.forEach(function (c) { c.checked = v; }); hitung(); });
</script>
