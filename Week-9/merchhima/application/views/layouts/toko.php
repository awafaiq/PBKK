<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul) ?> · MerchHima</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="toko">
    <nav class="navbar navbar-expand-md navbar-merch">
        <div class="container">
            <a class="navbar-brand merek" href="<?= site_url() ?>">Merch<span>Hima</span></a>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <a class="btn btn-sm btn-light" href="<?= site_url('keranjang') ?>">Keranjang<?= $jumlah_keranjang ? ' <span class="badge text-bg-warning">'.$jumlah_keranjang.'</span>' : '' ?></a>
                <?php if ($saya): ?>
                    <?php if ($saya->peran === 'admin'): ?><a class="btn btn-sm btn-outline-light" href="<?= site_url('admin') ?>">Panel admin</a><?php else: ?><a class="btn btn-sm btn-outline-light" href="<?= site_url('pesanan') ?>">Pesanan saya</a><?php endif; ?>
                    <?= form_open('keluar', array('class' => 'd-inline')) ?><button class="btn btn-sm btn-link text-white">Keluar</button><?= form_close() ?>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-light" href="<?= site_url('masuk') ?>">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        <?php $this->load->view('bagian/pesan'); ?>
        <?= $konten ?>
    </main>
    <footer class="container py-4 small text-secondary">MerchHima · Preorder merchandise himpunan · pengambilan di sekretariat</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
