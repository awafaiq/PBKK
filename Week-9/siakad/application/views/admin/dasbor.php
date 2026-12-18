<div class="row g-3 mb-4">
    <?php foreach ($jumlah as $label => $n): ?>
        <div class="col-sm-4"><div class="kotak-angka"><span><?= $label ?></span><b><?= $n ?></b></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="kartu">
            <h2 class="h6">Sesi presensi yang sedang dibuka</h2>
            <?php foreach ($sesi_aktif as $s): ?>
                <div class="baris-sesi">
                    <div><b><?= html_escape($s->matkul) ?> <?= $s->nama_kelas ?></b><div class="small text-secondary"><?= html_escape($s->dosen) ?> · <?= $s->ruang ?> · pertemuan ke-<?= $s->ke ?></div></div>
                    <span class="badge text-bg-success">s.d. <?= date('H.i', strtotime($s->berakhir)) ?></span>
                </div>
            <?php endforeach; ?>
            <?php if ( ! $sesi_aktif): ?><p class="text-secondary mb-0">Tidak ada sesi yang dibuka saat ini.</p><?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="kartu">
            <h2 class="h6">Kehadiran di bawah <?= $this->config->item('batas_uas') ?>%</h2>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Mahasiswa</th><th>Kelas</th><th class="text-end">Hadir</th></tr></thead>
                <tbody>
                    <?php foreach ($rawan as $r): ?>
                        <tr>
                            <td><?= html_escape($r->nama) ?><div class="small text-secondary"><?= $r->nrp ?></div></td>
                            <td class="small"><?= html_escape($r->matkul) ?> <?= $r->nama_kelas ?></td>
                            <td class="text-end"><span class="badge text-bg-danger"><?= $r->persen ?>%</span><div class="small text-secondary"><?= $r->hadir ?>/<?= $r->total ?></div></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ( ! $rawan): ?><tr><td colspan="3" class="text-secondary">Semua mahasiswa memenuhi syarat.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
