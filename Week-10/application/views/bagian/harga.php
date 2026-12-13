<span class="harga<?= $p->diskon ? ' harga-diskon' : '' ?>">
    <?php if ($p->diskon): ?><s><?= rupiah($p->harga) ?></s><?php endif; ?>
    <b><?= rupiah($p->harga_akhir) ?></b>
</span>
