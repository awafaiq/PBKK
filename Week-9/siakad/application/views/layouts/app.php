<?php
$menu = array(
    'admin' => array('admin' => 'Dasbor', 'admin/mahasiswa' => 'Mahasiswa', 'admin/kelas' => 'Kelas & jadwal'),
    'dosen' => array('dosen' => 'Kelas saya'),
    'mahasiswa' => array('mahasiswa' => 'Beranda', 'mahasiswa/kuliah/jadwal' => 'Jadwal', 'mahasiswa/kuliah/riwayat' => 'Riwayat presensi'),
);
$uri = uri_string();
$aktif = '';
foreach (array_keys($menu[$saya->peran]) as $tautan)
{
    if (($uri === $tautan || strpos($uri, $tautan.'/') === 0) && strlen($tautan) > strlen($aktif)) $aktif = $tautan;
}
if ($aktif === '' ) $aktif = $saya->peran;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul) ?> · SIAKAD Presensi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="kerangka">
    <aside class="sidebar">
        <div class="merek">SIAKAD<span>Presensi</span></div>
        <div class="profil-mini">
            <div class="avatar"><?= html_escape(mb_strtoupper(mb_substr($saya->nama, 0, 1))) ?></div>
            <div>
                <b><?= html_escape($saya->nama) ?></b>
                <small><?= ucfirst($saya->peran) ?> · <?= html_escape($saya->username) ?></small>
            </div>
        </div>
        <nav>
            <?php foreach ($menu[$saya->peran] as $tautan => $label): ?>
                <a class="menu <?= $aktif === $tautan ? 'aktif' : '' ?>" href="<?= site_url($tautan) ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
        <?= form_open('keluar', array('class' => 'mt-auto')) ?>
            <button class="btn btn-sm btn-outline-light w-100">Keluar</button>
        <?= form_close() ?>
    </aside>
    <div class="isi">
        <header class="topbar">
            <h1 class="h5 mb-0"><?= html_escape($judul) ?></h1>
            <span class="text-secondary small"><?= hari_id() ?>, <?= tanggal_id(date('Y-m-d')) ?></span>
        </header>
        <main class="p-4">
            <?php if ($pesan = $this->session->flashdata('pesan')): ?>
                <div class="alert alert-<?= $pesan['jenis'] ?> alert-dismissible fade show"><?= html_escape($pesan['teks']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            <?php endif; ?>
            <?= $konten ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
