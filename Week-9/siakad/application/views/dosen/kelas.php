<p class="text-secondary"><?= $k->kode ?> · <?= $k->hari ?>, <?= $k->jam_mulai ?>–<?= $k->jam_selesai ?> · <?= html_escape($k->ruang) ?> · <?= $k->jumlah_peserta ?> mahasiswa · <a href="<?= site_url('dosen/mengajar/rekap/'.$k->id) ?>">Rekap kehadiran</a></p>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="kartu">
            <?php if ($sesi_aktif): ?>
                <h2 class="h6">Sesi sedang dibuka</h2>
                <p>Pertemuan ke-<?= $sesi_aktif->ke ?> · kode <b class="font-monospace fs-5"><?= $sesi_aktif->kode ?></b></p>
                <a class="btn btn-success" href="<?= site_url('dosen/mengajar/sesi/'.$sesi_aktif->id) ?>">Kelola sesi</a>
            <?php else: ?>
                <h2 class="h6">Buka sesi pertemuan ke-<?= $berikutnya ?></h2>
                <?= form_open('dosen/mengajar/buka/'.$k->id) ?>
                    <div class="mb-3">
                        <label class="form-label" for="topik">Topik</label>
                        <input class="form-control" id="topik" name="topik" placeholder="mis. Upload file dan library">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="durasi">Kode berlaku selama</label>
                        <?= form_dropdown('durasi', $this->config->item('durasi_sesi'), 15, 'class="form-select" id="durasi"') ?>
                    </div>
                    <button class="btn btn-biru">Buka sesi & buat kode</button>
                <?= form_close() ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="kartu">
            <h2 class="h6">Riwayat pertemuan</h2>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Ke</th><th>Tanggal</th><th>Topik</th><th>Hadir</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($pertemuan as $p): ?>
                        <tr>
                            <td><?= $p->ke ?></td>
                            <td class="text-nowrap"><?= tanggal_id($p->tanggal) ?></td>
                            <td><?= html_escape($p->topik) ?></td>
                            <td><?= $p->hadir ?>/<?= $k->jumlah_peserta ?></td>
                            <td class="text-end"><a class="small" href="<?= site_url('dosen/mengajar/sesi/'.$p->id) ?>"><?= $p->status === 'dibuka' ? 'Dibuka' : 'Detail' ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ( ! $pertemuan): ?><tr><td colspan="5" class="text-secondary">Belum ada pertemuan.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
