<section class="blok" id="<?= $id_blok ?>">
    <div class="container">
        <div class="kepala-blok">
            <div>
                <h2><?= html_escape($judul_blok) ?></h2>
                <p><?= html_escape($sub_blok) ?></p>
            </div>
        </div>
        <div class="row g-3">
            <?php foreach ($daftar as $item): ?>
                <div class="col-6 col-lg-3"><?php $this->load->view('bagian/kartu', array('p' => $item)); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
