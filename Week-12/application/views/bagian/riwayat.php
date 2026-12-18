<ol class="linimasa">
    <?php foreach ($riwayat as $r): ?>
        <li>
            <b><?= Pesanan_model::STATUS[$r->ke][0] ?></b>
            <small><?= waktu_id($r->waktu) ?><?= $r->nama ? ' · '.html_escape($r->nama).' ('.$nama_peran[$r->peran].')' : '' ?></small>
            <?php if ($r->catatan): ?><small class="d-block text-body"><?= html_escape($r->catatan) ?></small><?php endif; ?>
        </li>
    <?php endforeach; ?>
</ol>
