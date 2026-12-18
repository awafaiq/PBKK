<?php $aktif = $this->uri->segment(2, 'dasbor'); ?>
<aside class="sidebar">
    <a class="merek d-block mb-4" href="<?= site_url('admin') ?>"><span class="ikon-merek">🍊</span> Tokobuah</a>
    <div class="judul-menu">Menu</div>
    <a class="menu <?= $aktif === 'dasbor' ? 'aktif' : '' ?>" href="<?= site_url('admin') ?>">📊 Dasbor</a>
    <a class="menu <?= $aktif === 'produk' ? 'aktif' : '' ?>" href="<?= site_url('admin/produk') ?>">🍎 Produk</a>
    <a class="menu" href="<?= site_url() ?>" target="_blank">🛒 Lihat toko</a>
</aside>
