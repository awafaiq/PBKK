<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="halaman-masuk">
    <main class="kartu-masuk">
        <div class="merek merek-gelap mb-1">SIAKAD<span>Presensi</span></div>
        <p class="text-secondary small mb-4">Presensi kuliah dengan kode sesi</p>
        <?php if ($pesan = $this->session->flashdata('pesan')): ?>
            <div class="alert alert-<?= $pesan['jenis'] ?> py-2 small"><?= html_escape($pesan['teks']) ?></div>
        <?php endif; ?>
        <?= form_open('masuk') ?>
            <div class="mb-3">
                <label class="form-label" for="username">NRP / NIDN / username</label>
                <input class="form-control" id="username" name="username" value="<?= set_value('username') ?>" autofocus>
                <?= form_error('username', '<div class="text-danger small mt-1">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="sandi">Kata sandi</label>
                <input class="form-control" type="password" id="sandi" name="sandi">
                <?= form_error('sandi', '<div class="text-danger small mt-1">', '</div>') ?>
            </div>
            <button class="btn btn-biru w-100">Masuk</button>
        <?= form_close() ?>
    </main>
</body>
</html>
