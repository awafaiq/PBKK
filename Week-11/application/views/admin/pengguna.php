<section class="kepala-halaman">
    <div class="container">
        <nav class="remah"><a href="<?= site_url() ?>">Beranda</a> / <a href="<?= site_url('admin') ?>">Dasbor admin</a> / Kelola pengguna</nav>
        <h1>Kelola pengguna</h1>
        <p class="mb-0"><?= count($daftar) ?> akun ditampilkan.</p>
    </div>
</section>

<section class="blok pt-4">
    <div class="container">
        <form class="alat-daftar" method="get">
            <input class="form-control form-control-sm" style="max-width: 260px" type="search" name="q" value="<?= html_escape($kata) ?>" placeholder="Cari nama atau email">
            <?= form_dropdown('peran', array('' => 'Semua peran') + $nama_peran, $filter_peran, 'class="form-select form-select-sm" onchange="this.form.submit()"') ?>
            <button type="submit" class="btn btn-sm btn-pojok-garis">Terapkan</button>
        </form>

        <div class="panel">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Pengguna</th><th>Peran</th><th>Status</th><th>Masuk terakhir</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($daftar as $u): ?>
                            <?php $diri = (int) $u->id === (int) $pengguna->id; ?>
                            <tr>
                                <td>
                                    <b><?= html_escape($u->nama) ?></b><?= $diri ? ' <span class="text-secondary small">(kamu)</span>' : '' ?>
                                    <div class="small text-secondary"><?= html_escape($u->email) ?></div>
                                </td>
                                <td>
                                    <?php if ($diri): ?>
                                        <span class="lencana lencana-peran-<?= $u->peran ?>"><?= $nama_peran[$u->peran] ?></span>
                                    <?php else: ?>
                                        <?= form_open('admin/pengguna/peran', array('class' => 'd-flex gap-1')) ?>
                                            <input type="hidden" name="id" value="<?= $u->id ?>">
                                            <?= form_dropdown('peran', $nama_peran, $u->peran, 'class="form-select form-select-sm" aria-label="Peran '.html_escape($u->nama).'"') ?>
                                            <button type="submit" class="btn btn-sm btn-pojok-garis">Ubah</button>
                                        <?= form_close() ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ( ! $u->aktif): ?>
                                        <span class="lencana lencana-hasil-nonaktif">Nonaktif</span>
                                    <?php elseif ($u->kunci_sampai && strtotime($u->kunci_sampai) > time()): ?>
                                        <span class="lencana lencana-hasil-terkunci">Terkunci</span>
                                    <?php else: ?>
                                        <span class="lencana lencana-hasil-berhasil">Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap small"><?= waktu_id($u->masuk_terakhir) ?></td>
                                <td class="text-end">
                                    <?php if ( ! $diri): ?>
                                        <?= form_open('admin/pengguna/status') ?>
                                            <input type="hidden" name="id" value="<?= $u->id ?>">
                                            <button type="submit" class="btn btn-sm <?= $u->aktif ? 'btn-outline-danger' : 'btn-outline-success' ?>"><?= $u->aktif ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                                        <?= form_close() ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ( ! $daftar): ?><tr><td colspan="5" class="text-secondary">Tidak ada pengguna yang cocok.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
