<?php if ($pesan = $this->session->flashdata('pesan')): ?>
    <div class="alert alert-<?= $pesan['jenis'] ?> alert-dismissible fade show" role="alert">
        <?= html_escape($pesan['teks']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>
