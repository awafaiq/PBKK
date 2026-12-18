<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="get"><input class="form-control form-control-sm" type="search" name="q" value="<?= html_escape($kata) ?>" placeholder="Cari NRP atau nama"></form>
    <a class="btn btn-biru" href="<?= site_url('admin/mahasiswa/tambah') ?>">+ Tambah mahasiswa</a>
</div>
<div class="kartu">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>NRP</th><th>Nama</th><th>L/P</th><th>Angkatan</th><th>Email</th><th>Kelas</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($daftar as $m): ?>
                    <tr>
                        <td class="font-monospace"><?= $m->nrp ?></td>
                        <td><?= html_escape($m->nama) ?></td>
                        <td><?= $m->gender ?></td>
                        <td><?= $m->angkatan ?></td>
                        <td class="small"><?= html_escape($m->email) ?></td>
                        <td><?= $m->jumlah_kelas ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/mahasiswa/ubah/'.$m->id) ?>">Ubah</a>
                            <?= form_open('admin/mahasiswa/reset_sandi', array('class' => 'd-inline'), array('id' => $m->id)) ?><button class="btn btn-sm btn-outline-secondary" onclick="return confirm('Kembalikan kata sandi ke NRP?')">Reset sandi</button><?= form_close() ?>
                            <?= form_open('admin/mahasiswa/hapus', array('class' => 'd-inline'), array('id' => $m->id)) ?><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus <?= html_escape($m->nama) ?> beserta akun dan presensinya?')">Hapus</button><?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ( ! $daftar): ?><tr><td colspan="7" class="text-secondary">Tidak ada data.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
