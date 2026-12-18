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
<body class="halaman-masuk">
    <main class="kartu-masuk">
        <div class="text-center mb-3">
            <span class="ikon-merek fs-1">🍊</span>
            <h1 class="h4 mt-2 mb-0">Panel Tokobuah</h1>
            <p class="text-secondary small">Masuk sebagai admin atau staf</p>
        </div>
        <?php $this->load->view('admin/_bagian/notif'); ?>
        <?= form_open('masuk') ?>
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" value="<?= set_value('username') ?>" autofocus>
                <?= form_error('username', '<div class="text-danger small mt-1">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="sandi">Kata sandi</label>
                <input class="form-control" type="password" id="sandi" name="sandi">
                <?= form_error('sandi', '<div class="text-danger small mt-1">', '</div>') ?>
            </div>
            <button class="btn btn-hijau w-100">Masuk</button>
        <?= form_close() ?>
        <p class="text-center small mt-3 mb-0"><a href="<?= site_url() ?>">← Kembali ke katalog</a></p>
    </main>
</body>
</html>
