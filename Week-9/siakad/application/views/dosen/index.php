<div class="row g-3">
    <?php foreach ($kelas as $k): ?>
        <div class="col-md-6 col-xl-4">
            <div class="kartu h-100 <?= $k->hari === $hari_ini ? 'kartu-hari-ini' : '' ?>">
                <?php if ($k->hari === $hari_ini): ?><span class="badge text-bg-warning mb-2">Hari ini</span><?php endif; ?>
                <h2 class="h6 mb-1"><?= html_escape($k->matkul) ?> <?= $k->nama_kelas ?></h2>
                <p class="small text-secondary mb-2"><?= $k->kode ?> · <?= $k->hari ?>, <?= $k->jam_mulai ?>–<?= $k->jam_selesai ?> · <?= html_escape($k->ruang) ?> · <?= $k->jumlah_peserta ?> mahasiswa</p>
                <?php if ($k->sesi_aktif): ?>
                    <div class="sesi-mini mb-2">Sesi ke-<?= $k->sesi_aktif->ke ?> dibuka · kode <b class="font-monospace"><?= $k->sesi_aktif->kode ?></b></div>
                    <a class="btn btn-sm btn-success" href="<?= site_url('dosen/mengajar/sesi/'.$k->sesi_aktif->id) ?>">Lihat sesi</a>
                <?php else: ?>
                    <a class="btn btn-sm btn-biru" href="<?= site_url('dosen/mengajar/kelas/'.$k->id) ?>">Buka kelas</a>
                <?php endif; ?>
                <a class="btn btn-sm btn-light" href="<?= site_url('dosen/mengajar/rekap/'.$k->id) ?>">Rekap</a>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if ( ! $kelas): ?><p class="text-secondary">Belum ada kelas yang diampu.</p><?php endif; ?>
</div>
