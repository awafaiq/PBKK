<article class="kartu-produk">
    <a class="kartu-foto" href="<?= site_url('produk/'.$p->slug) ?>" aria-label="<?= html_escape($p->nama) ?>">
        <?php $this->load->view('bagian/gambar', array('p' => $p)); ?>
        <span class="lencana-grup">
            <?php if ($p->is_po): ?><span class="lencana lencana-po">Pre-order</span><?php endif; ?>
            <?php if ($p->diskon): ?><span class="lencana lencana-diskon">-<?= $p->diskon ?>%</span><?php endif; ?>
            <?php if ($p->baru): ?><span class="lencana lencana-baru">Baru</span><?php endif; ?>
        </span>
    </a>
    <div class="kartu-isi">
        <div class="kartu-meta"><?= html_escape($p->kategori_nama) ?> · <?= html_escape($p->ukuran) ?></div>
        <a class="kartu-nama" href="<?= site_url('produk/'.$p->slug) ?>"><?= html_escape($p->nama) ?></a>
        <?php $this->load->view('bagian/harga', array('p' => $p)); ?>
        <?php if ($p->is_po && $p->po_buka): ?>
            <div class="kartu-catatan">PO tutup <?= tanggal_id($p->tutup_po) ?></div>
        <?php else: ?>
            <div class="kartu-catatan"><?= $p->terjual ?> terjual</div>
        <?php endif; ?>
        <?= form_open('keranjang/tambah', array('class' => 'mt-auto')) ?>
            <input type="hidden" name="slug" value="<?= $p->slug ?>">
            <input type="hidden" name="kembali" value="<?= html_escape(uri_string()) ?>">
            <button type="submit" class="btn btn-pojok-garis w-100" <?= $p->bisa_dibeli ? '' : 'disabled' ?>>
                <?= ! $p->bisa_dibeli ? ($p->is_po ? 'PO ditutup' : 'Stok habis') : ($p->is_po ? 'Ikut pre-order' : '+ Keranjang') ?>
            </button>
        <?= form_close() ?>
    </div>
</article>
