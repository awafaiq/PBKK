<?php $this->load->view('admin/_bagian/kepala'); ?>
<div class="kerangka">
    <?php $this->load->view('admin/_bagian/sidebar'); ?>
    <div class="isi">
        <?php $this->load->view('admin/_bagian/topbar'); ?>
        <main class="p-4">
            <?php $this->load->view('admin/_bagian/notif'); ?>
            <?= $konten ?>
        </main>
        <footer class="small text-secondary px-4 pb-4">© <?= date('Y') ?> Tokobuah · Panel admin</footer>
    </div>
</div>
<?php $this->load->view('admin/_bagian/kaki'); ?>
