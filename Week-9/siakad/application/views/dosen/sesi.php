<p class="text-secondary"><a href="<?= site_url('dosen/mengajar/kelas/'.$k->id) ?>"><?= html_escape($k->matkul) ?> <?= $k->nama_kelas ?></a> · <?= tanggal_id($sesi->tanggal) ?> · <?= html_escape($sesi->topik) ?></p>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="kartu text-center">
            <?php if ($sesi->status === 'dibuka'): ?>
                <div class="small text-secondary">Kode presensi</div>
                <div class="kode-besar"><?= $sesi->kode ?></div>
                <div class="hitung-mundur" data-akhir="<?= strtotime($sesi->berakhir) * 1000 ?>">--:--</div>
                <div class="small text-secondary mb-3">berlaku sampai <?= date('H.i', strtotime($sesi->berakhir)) ?></div>
                <?= form_open('dosen/mengajar/tutup/'.$sesi->id) ?>
                    <button class="btn btn-outline-danger w-100" onclick="return confirm('Tutup sesi? Yang belum presensi akan tercatat Alpa.')">Tutup sesi sekarang</button>
                <?= form_close() ?>
            <?php else: ?>
                <div class="small text-secondary">Sesi ditutup</div>
                <div class="kode-besar text-secondary"><?= $sesi->kode ?></div>
                <div class="small text-secondary"><?= tanggal_id($sesi->berakhir, TRUE) ?></div>
            <?php endif; ?>
            <hr>
            <div class="fs-3 fw-bold"><?= $hadir ?> / <?= count($daftar) ?></div>
            <div class="small text-secondary">mahasiswa hadir</div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="kartu">
            <?= form_open('dosen/mengajar/status/'.$sesi->id) ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 mb-0">Daftar hadir</h2>
                    <button class="btn btn-sm btn-biru">Simpan perubahan</button>
                </div>
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Mahasiswa</th><th>Waktu</th><th style="width:130px">Status</th><th>Keterangan</th></tr></thead>
                    <tbody>
                        <?php foreach ($daftar as $d): ?>
                            <tr>
                                <td><?= html_escape($d->nama) ?><div class="small text-secondary"><?= $d->nrp ?></div></td>
                                <td class="small"><?= $d->waktu ? date('H.i', strtotime($d->waktu)) : '-' ?></td>
                                <td><?= form_dropdown('status['.$d->id.']', array('' => $sesi->status === 'dibuka' ? 'Belum' : '-') + Presensi_model::STATUS, (string) $d->status, 'class="form-select form-select-sm status-'.($d->status ?: 'kosong').'"') ?></td>
                                <td><input class="form-control form-control-sm" name="keterangan[<?= $d->id ?>]" value="<?= html_escape((string) $d->keterangan) ?>" placeholder="opsional"></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?= form_close() ?>
        </div>
    </div>
</div>
<script>
    var el = document.querySelector('.hitung-mundur');
    if (el) {
        var akhir = parseInt(el.dataset.akhir, 10);
        var detik = function () {
            var s = Math.max(0, Math.floor((akhir - Date.now()) / 1000));
            el.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
            if (s === 0) { clearInterval(t); setTimeout(function () { location.reload(); }, 1500); }
        };
        var t = setInterval(detik, 1000);
        detik();
    }
</script>
