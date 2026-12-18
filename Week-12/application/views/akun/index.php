<section class="kepala-halaman">
    <div class="container d-flex flex-wrap align-items-center gap-3">
        <span class="avatar"><?= html_escape(mb_strtoupper(mb_substr($pengguna->nama, 0, 1))) ?></span>
        <div>
            <h1 class="mb-1"><?= html_escape($pengguna->nama) ?></h1>
            <p class="mb-0"><?= html_escape($pengguna->email) ?> · <span class="lencana lencana-peran-<?= $pengguna->peran ?>"><?= $nama_peran[$pengguna->peran] ?></span></p>
        </div>
    </div>
</section>

<section class="blok pt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel">
                    <h2 class="h5">Profil</h2>
                    <?= form_open('akun/profil', array('novalidate' => '')) ?>
                        <div class="row g-3">
                            <div class="col-sm-7">
                                <label class="form-label" for="nama">Nama</label>
                                <input class="form-control" id="nama" name="nama" value="<?= set_value('nama', $pengguna->nama) ?>">
                                <?= form_error('nama') ?>
                            </div>
                            <div class="col-sm-5">
                                <label class="form-label" for="hp">Nomor HP</label>
                                <input class="form-control" id="hp" name="hp" value="<?= set_value('hp', $pengguna->hp) ?>">
                                <?= form_error('hp') ?>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="alamat">Alamat pengiriman</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Jalan, kecamatan, kota, kode pos"><?= set_value('alamat', (string) $pengguna->alamat) ?></textarea>
                                <?= form_error('alamat') ?>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-pojok mt-3">Simpan profil</button>
                    <?= form_close() ?>
                </div>

                <div class="panel mt-4">
                    <h2 class="h5">Ganti kata sandi</h2>
                    <?= form_open('akun/sandi', array('novalidate' => '')) ?>
                        <div class="row g-3">
                            <div class="col-sm-4">
                                <label class="form-label" for="sandi_lama">Sandi lama</label>
                                <input class="form-control" type="password" id="sandi_lama" name="sandi_lama" autocomplete="current-password">
                                <?= form_error('sandi_lama') ?>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="sandi_baru">Sandi baru</label>
                                <input class="form-control" type="password" id="sandi_baru" name="sandi_baru" autocomplete="new-password">
                                <?= form_error('sandi_baru') ?>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="sandi_ulang">Ulangi sandi baru</label>
                                <input class="form-control" type="password" id="sandi_ulang" name="sandi_ulang" autocomplete="new-password">
                                <?= form_error('sandi_ulang') ?>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-pojok-garis mt-3">Ganti kata sandi</button>
                    <?= form_close() ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel">
                    <h2 class="h5">Ringkasan akun</h2>
                    <dl class="daftar-info">
                        <div><dt>Bergabung</dt><dd><?= tanggal_id($pengguna->dibuat) ?></dd></div>
                        <div><dt>Masuk terakhir</dt><dd><?= waktu_id($pengguna->masuk_terakhir) ?></dd></div>
                        <div><dt>Isi keranjang</dt><dd><?= $isi_keranjang ?> barang · <a href="<?= site_url('keranjang') ?>">lihat</a></dd></div>
                        <?php if ($pengguna->peran === 'pelanggan'): ?>
                            <div><dt>Belanja</dt><dd><a href="<?= site_url('pesanan') ?>">Pesanan saya</a> · <a href="<?= site_url('akun/alamat') ?>">Buku alamat</a></dd></div>
                        <?php endif; ?>
                    </dl>
                </div>

                <div class="panel mt-4">
                    <h2 class="h5">Aktivitas masuk terakhir</h2>
                    <p class="small text-secondary">Kalau ada yang tidak kamu kenali, segera ganti kata sandi.</p>
                    <ul class="daftar-log">
                        <?php foreach ($riwayat as $r): ?>
                            <li>
                                <span class="titik titik-<?= $r->hasil ?>"></span>
                                <div>
                                    <b><?= ucfirst($r->hasil) ?></b> · <?= waktu_id($r->waktu) ?>
                                    <div class="small text-secondary">IP <?= html_escape($r->ip) ?></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                        <?php if ( ! $riwayat): ?><li class="text-secondary">Belum ada catatan.</li><?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
