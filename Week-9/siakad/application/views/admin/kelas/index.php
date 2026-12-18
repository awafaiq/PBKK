<div class="d-flex justify-content-end mb-3"><a class="btn btn-biru" href="<?= site_url('admin/kelas/tambah') ?>">+ Tambah kelas</a></div>
<div class="kartu">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Mata kuliah</th><th>Kelas</th><th>Dosen</th><th>Jadwal</th><th>Ruang</th><th>Peserta</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($daftar as $k): ?>
                    <tr>
                        <td><b><?= html_escape($k->matkul) ?></b><div class="small text-secondary"><?= $k->kode ?> · <?= $k->sks ?> SKS</div></td>
                        <td><span class="badge text-bg-primary"><?= $k->nama_kelas ?></span></td>
                        <td class="small"><?= html_escape($k->dosen) ?></td>
                        <td class="text-nowrap"><?= $k->hari ?>, <?= $k->jam_mulai ?>–<?= $k->jam_selesai ?></td>
                        <td><?= html_escape($k->ruang) ?></td>
                        <td><a href="<?= site_url('admin/kelas/peserta/'.$k->id) ?>"><?= $k->jumlah_peserta ?> mahasiswa</a></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/kelas/ubah/'.$k->id) ?>">Ubah</a>
                            <?= form_open('admin/kelas/hapus', array('class' => 'd-inline'), array('id' => $k->id)) ?><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kelas ini?')">Hapus</button><?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
