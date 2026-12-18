<div class="row g-3">
    <?php foreach ($per_hari as $hari => $daftar): ?>
        <div class="col-md-6 col-xl-4">
            <div class="kartu h-100 <?= $hari === $hari_ini ? 'kartu-hari-ini' : '' ?>">
                <h2 class="h6"><?= $hari ?><?= $hari === $hari_ini ? ' <span class="badge text-bg-warning">Hari ini</span>' : '' ?></h2>
                <?php foreach ($daftar as $k): ?>
                    <div class="baris-sesi"><div><b><?= $k->jam_mulai ?>–<?= $k->jam_selesai ?></b> · <?= html_escape($k->matkul) ?> <?= $k->nama_kelas ?><div class="small text-secondary"><?= $k->kode ?> · <?= html_escape($k->ruang) ?> · <?= html_escape($k->dosen) ?></div></div></div>
                <?php endforeach; ?>
                <?php if ( ! $daftar): ?><p class="small text-secondary mb-0">Kosong</p><?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
