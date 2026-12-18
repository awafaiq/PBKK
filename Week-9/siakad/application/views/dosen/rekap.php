<p class="text-secondary"><a href="<?= site_url('dosen/mengajar/kelas/'.$k->id) ?>"><?= html_escape($k->matkul) ?> <?= $k->nama_kelas ?></a> · syarat ikut UAS: kehadiran ≥ <?= $batas ?>% dari pertemuan yang sudah ditutup</p>
<div class="kartu">
    <div class="table-responsive">
        <table class="table table-sm align-middle text-center mb-0 matriks">
            <thead>
                <tr>
                    <th class="text-start">Mahasiswa</th>
                    <?php foreach ($pertemuan as $p): ?><th title="<?= html_escape($p->topik) ?>"><?= $p->ke ?></th><?php endforeach; ?>
                    <th>H</th><th>I</th><th>S</th><th>A</th><th>%</th><th>UAS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rekap as $r): ?>
                    <?php $layak = $r->total > 0 && $r->persen >= $batas; ?>
                    <tr>
                        <td class="text-start"><?= html_escape($r->nama) ?><div class="small text-secondary"><?= $r->nrp ?></div></td>
                        <?php foreach ($pertemuan as $p): ?>
                            <?php $st = isset($matriks[$r->id][$p->id]) ? $matriks[$r->id][$p->id] : ''; ?>
                            <td><span class="sel sel-<?= $st ?: 'kosong' ?>"><?= $st ?: '·' ?></span></td>
                        <?php endforeach; ?>
                        <td><?= $r->hadir ?></td><td><?= $r->izin ?></td><td><?= $r->sakit ?></td><td><?= $r->alpa ?></td>
                        <td class="fw-bold"><?= $r->total ? $r->persen.'%' : '-' ?></td>
                        <td><?= $r->total ? ($layak ? '<span class="badge text-bg-success">Layak</span>' : '<span class="badge text-bg-danger">Tidak</span>') : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
