<header class="topbar">
    <div>
        <h1 class="h4 mb-0"><?= html_escape($judul) ?></h1>
        <?php $this->load->view('admin/_bagian/remah'); ?>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="text-end small">
            <b><?= html_escape($saya->nama) ?></b>
            <div class="text-secondary"><?= ucfirst($saya->peran) ?></div>
        </div>
        <?= form_open('keluar') ?>
            <button class="btn btn-sm btn-outline-secondary">Keluar</button>
        <?= form_close() ?>
    </div>
</header>
