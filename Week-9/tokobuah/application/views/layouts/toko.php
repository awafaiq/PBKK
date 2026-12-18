<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul) ?> · Tokobuah</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="toko">
    <nav class="navbar navbar-expand bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand merek" href="<?= site_url() ?>"><span class="ikon-merek">🍊</span> Tokobuah</a>
            <form class="d-none d-md-flex ms-auto me-3" action="<?= site_url() ?>" method="get">
                <input class="form-control form-control-sm cari" type="search" name="q" placeholder="Cari buah..." value="<?= isset($kata) ? html_escape($kata) : '' ?>">
            </form>
            <a class="btn btn-sm btn-hijau-garis" href="<?= site_url('masuk') ?>">Panel admin</a>
        </div>
    </nav>

    <main><?= $konten ?></main>

    <footer class="kaki-toko">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span><b>Tokobuah</b> · Buah lokal & impor pilihan, Surabaya</span>
            <span>Buka setiap hari 07.00–20.00</span>
        </div>
    </footer>
</body>
</html>
