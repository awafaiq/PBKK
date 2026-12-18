<div class="kartu">
    <table class="table align-middle mb-0">
        <thead><tr><th>Tanggal</th><th>Mata kuliah</th><th>Pertemuan</th><th>Status</th><th>Waktu</th><th>Keterangan</th></tr></thead>
        <tbody>
            <?php foreach ($riwayat as $r): ?>
                <tr>
                    <td class="text-nowrap"><?= tanggal_id($r->tanggal) ?></td>
                    <td><?= html_escape($r->matkul) ?></td>
                    <td>Ke-<?= $r->ke ?><div class="small text-secondary"><?= html_escape($r->topik) ?></div></td>
                    <td><span class="sel sel-<?= $r->status ?>"><?= $r->status ?></span> <?= Presensi_model::STATUS[$r->status] ?></td>
                    <td class="small"><?= $r->waktu ? date('H.i', strtotime($r->waktu)) : '-' ?></td>
                    <td class="small"><?= html_escape((string) $r->keterangan) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $riwayat): ?><tr><td colspan="6" class="text-secondary">Belum ada riwayat.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
