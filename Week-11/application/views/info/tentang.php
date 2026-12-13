<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / Tentang</nav>
        <h1><?= html_escape($judul) ?></h1>
        <p class="mb-0"><?= html_escape($toko->slogan) ?></p>
    </div>
</section>
<section class="blok pt-4">
    <div class="container teks-baca">
        <p><?= html_escape($toko->nama) ?> adalah toko online merch anime dan gacha dari <?= html_escape($toko->kota) ?>. Kami lahir dari kebiasaan antre panjang di event: merch incaran sering habis sebelum sempat dibeli, sementara kolektor di luar kota hampir tidak kebagian.</p>
        <p>Karena itu semua katalog bisa dipesan dari mana saja. Barang ready dikemas dalam 1×24 jam, sedangkan barang pre-order punya periode PO yang jelas beserta estimasi rilisnya.</p>
        <h2 class="h5 mt-4">Siapa yang memakai toko ini</h2>
        <ul>
            <li><b>Pengunjung</b> menjelajahi katalog, mencari merch, dan mengisi keranjang.</li>
            <li><b>Pelanggan</b> memiliki akun untuk checkout dan melihat riwayat pesanan.</li>
            <li><b>Admin</b> mengelola katalog, event diskon, dan pesanan yang masuk.</li>
        </ul>
        <h2 class="h5 mt-4">Pembayaran & pengiriman</h2>
        <p class="mb-1">Pembayaran: <?= html_escape(implode(', ', $toko->bank)) ?>.</p>
        <p>Kurir: <?= html_escape(implode(', ', $toko->kurir)) ?>.</p>
    </div>
</section>
