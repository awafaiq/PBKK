<?php $seg = $this->uri->segment(2, 'dasbor'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul) ?> · Admin MerchHima</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="panel">
<div class="kerangka">
    <aside class="sidebar">
        <a class="merek d-block mb-4" href="<?= site_url('admin') ?>">Merch<span>Hima</span></a>
        <?php foreach (array('dasbor' => 'Dasbor', 'pesanan' => 'Pesanan', 'rekap' => 'Rekap produksi', 'produk' => 'Produk', 'batch' => 'Batch PO') as $k => $l): ?>
            <a class="menu <?= $seg === $k ? 'aktif' : '' ?>" href="<?= site_url($k === 'dasbor' ? 'admin' : 'admin/'.$k) ?>"><?= $l ?></a>
        <?php endforeach; ?>
        <a class="menu" href="<?= site_url() ?>" target="_blank">Lihat toko ↗</a>
        <?= form_open('keluar', array('class' => 'mt-auto')) ?><button class="btn btn-sm btn-outline-light w-100">Keluar</button><?= form_close() ?>
    </aside>
    <div class="isi">
        <header class="topbar"><h1 class="h5 mb-0"><?= html_escape($judul) ?></h1><span class="small text-secondary"><?= html_escape($saya->nama) ?></span></header>
        <main class="p-4">
            <?php $this->load->view('bagian/pesan'); ?>
            <?= $konten ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
