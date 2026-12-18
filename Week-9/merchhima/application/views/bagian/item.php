<table class="table align-middle mb-0">
    <thead><tr><th>Produk</th><th>Ukuran</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
        <?php foreach ($item as $it): ?>
            <tr><td><?= html_escape($it->nama) ?><div class="small text-secondary"><?= rupiah($it->harga) ?></div></td><td><?= $it->ukuran ?: '-' ?></td><td><?= $it->qty ?></td><td class="text-end"><?= rupiah($it->subtotal) ?></td></tr>
        <?php endforeach; ?>
        <tr><th colspan="3">Total</th><th class="text-end"><?= rupiah($o->total) ?></th></tr>
    </tbody>
</table>
