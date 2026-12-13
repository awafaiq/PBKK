<section class="pita-event">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <strong><?= html_escape($event->judul) ?></strong>
            <span class="ms-1"><?= html_escape($event->ket) ?> Berakhir <?= tanggal_id($event->selesai) ?>, tinggal <?= sisa_hari($event->selesai) ?> hari.</span>
        </div>
        <a class="btn btn-light btn-sm fw-semibold" href="<?= site_url('kategori/'.$event->kategori) ?>">Lihat <?= html_escape($event->kategori_nama) ?></a>
    </div>
</section>
