<table class="table align-middle mb-0">
    <thead><tr><th colspan="2">Produk</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
        <?php foreach ($item as $it): ?>
            <tr>
                <td style="width:56px"><div class="foto-kecil"><?php $this->load->view('bagian/gambar', array('p' => (object) array('kategori' => $it->kategori, 'warna' => $it->warna, 'foto' => $it->foto, 'nama' => $it->nama))); ?></div></td>
                <td><?= html_escape($it->nama) ?></td>
                <td><?= rupiah($it->harga) ?></td>
                <td><?= $it->qty ?></td>
                <td class="text-end"><?= rupiah($it->subtotal) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><td colspan="4" class="text-end text-secondary">Subtotal</td><td class="text-end"><?= rupiah($o->subtotal) ?></td></tr>
        <tr><td colspan="4" class="text-end text-secondary">Ongkir</td><td class="text-end"><?= $o->ongkir ? rupiah($o->ongkir) : 'Gratis' ?></td></tr>
        <tr><th colspan="4" class="text-end">Total</th><th class="text-end"><?= rupiah($o->total) ?></th></tr>
    </tbody>
</table>
