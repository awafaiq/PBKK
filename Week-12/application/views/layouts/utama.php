<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul_halaman) ?> · <?= html_escape($toko->nama) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/pojok.css') ?>" rel="stylesheet">
</head>
<body>
    <?php $this->load->view('bagian/navbar'); ?>

    <main><?= $konten ?></main>

    <?php $this->load->view('bagian/footer'); ?>

    <?php if ($notif = $this->session->flashdata('notif')): ?>
        <div class="notif" role="status">
            <?= html_escape($notif) ?>
            <?php if ($this->session->flashdata('notif_keranjang')): ?><a href="<?= site_url('keranjang') ?>">Lihat keranjang</a><?php endif; ?>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(function () {
            var n = document.querySelector('.notif');
            if (n) n.remove();
        }, 5000);
    </script>
</body>
</html>
