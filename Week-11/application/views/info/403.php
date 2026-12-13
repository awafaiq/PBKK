<section class="blok">
    <div class="container text-center halaman-404">
        <div class="kapsul-404 kapsul-403" aria-hidden="true"><span>403</span></div>
        <h1 class="h3 mt-4">Kapsul ini terkunci</h1>
        <p class="text-secondary">Halaman ini hanya untuk peran tertentu. Kamu masuk sebagai <b><?= $nama_peran[$pengguna->peran] ?></b>.</p>
        <div class="d-flex justify-content-center gap-2">
            <a class="btn btn-pojok" href="<?= site_url($beranda) ?>">Ke halamanku</a>
            <a class="btn btn-pojok-garis" href="<?= site_url() ?>">Ke beranda</a>
        </div>
    </div>
</section>
