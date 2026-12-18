<div class="row g-3">
    <div class="col-lg-7">
        <?php foreach ($sesi_aktif as $s): ?>
            <div class="notif-sesi <?= $s->status_saya ? 'sudah' : '' ?>">
                <div>
                    <b><?= html_escape($s->matkul) ?> <?= $s->nama_kelas ?></b> sedang membuka presensi pertemuan ke-<?= $s->ke ?>
                    <div class="small"><?= html_escape($s->dosen) ?> · <?= $s->ruang ?> · sampai <?= date('H.i', strtotime($s->berakhir)) ?></div>
                </div>
                <span class="badge <?= $s->status_saya ? 'text-bg-success' : 'text-bg-warning' ?>"><?= $s->status_saya ? Presensi_model::STATUS[$s->status_saya] : 'Belum presensi' ?></span>
            </div>
        <?php endforeach; ?>

        <div class="kartu mb-3">
            <h2 class="h6">Isi presensi</h2>
            <p class="small text-secondary">Masukkan 6 karakter kode yang ditampilkan dosen di kelas.</p>
            <?= form_open('mahasiswa/kuliah/presensi', array('class' => 'd-flex gap-2')) ?>
                <input class="form-control input-kode" name="kode" maxlength="6" placeholder="KODE" autocomplete="off" required>
                <button class="btn btn-biru px-4">Kirim</button>
            <?= form_close() ?>
        </div>

        <div class="kartu">
            <h2 class="h6">Rekap kehadiran semester ini</h2>
            <table class="table align-middle mb-0">
                <thead><tr><th>Mata kuliah</th><th>H/I/S/A</th><th style="width:30%">Kehadiran</th><th>UAS</th></tr></thead>
                <tbody>
                    <?php foreach ($rekap as $r): ?>
                        <?php $layak = $r->total > 0 && $r->persen >= $batas; ?>
                        <tr>
                            <td><?= html_escape($r->matkul) ?> <?= $r->nama_kelas ?><div class="small text-secondary"><?= html_escape($r->dosen) ?></div></td>
                            <td class="small text-nowrap"><?= $r->hadir ?>/<?= $r->izin ?>/<?= $r->sakit ?>/<?= $r->alpa ?></td>
                            <td>
                                <div class="progress" style="height:8px"><div class="progress-bar <?= $layak ? 'bg-success' : 'bg-danger' ?>" style="width: <?= (float) $r->persen ?>%"></div></div>
                                <div class="small"><?= $r->total ? $r->persen.'% dari '.$r->total.' pertemuan' : 'belum ada pertemuan' ?></div>
                            </td>
                            <td><?= $r->total ? ($layak ? '<span class="badge text-bg-success">Layak</span>' : '<span class="badge text-bg-danger">Belum</span>') : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="kartu mb-3">
            <h2 class="h6">Jadwal hari ini (<?= $hari_ini ?>)</h2>
            <?php foreach ($jadwal_hari_ini as $j): ?>
                <div class="baris-sesi"><div><b><?= $j->jam_mulai ?>–<?= $j->jam_selesai ?></b> · <?= html_escape($j->matkul) ?> <?= $j->nama_kelas ?><div class="small text-secondary"><?= html_escape($j->ruang) ?> · <?= html_escape($j->dosen) ?></div></div></div>
            <?php endforeach; ?>
            <?php if ( ! $jadwal_hari_ini): ?><p class="text-secondary mb-0">Tidak ada kuliah hari ini.</p><?php endif; ?>
        </div>
        <div class="kartu mb-3">
            <h2 class="h6">Profil</h2>
            <dl class="daftar-profil mb-0">
                <dt>NRP</dt><dd><?= $mhs->nrp ?></dd>
                <dt>Angkatan</dt><dd><?= $mhs->angkatan ?></dd>
                <dt>Email</dt><dd><?= html_escape($mhs->email) ?></dd>
            </dl>
        </div>
        <div class="kartu">
            <h2 class="h6">Ganti kata sandi</h2>
            <?= form_open('mahasiswa/kuliah/sandi') ?>
                <input class="form-control form-control-sm mb-2" type="password" name="sandi_lama" placeholder="Kata sandi lama">
                <input class="form-control form-control-sm mb-2" type="password" name="sandi_baru" placeholder="Kata sandi baru (min. 8)">
                <input class="form-control form-control-sm mb-2" type="password" name="sandi_ulang" placeholder="Ulangi kata sandi baru">
                <button class="btn btn-sm btn-light">Simpan</button>
            <?= form_close() ?>
        </div>
    </div>
</div>
