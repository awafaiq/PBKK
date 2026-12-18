<?php $this->load->view('kelola/_kepala'); ?>
<section class="blok pt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel mb-3">
                    <div class="d-flex justify-content-between mb-3">
                        <div><b><?= html_escape($o->pembeli) ?></b><div class="small text-secondary"><?= html_escape($o->email) ?> · <?= waktu_id($o->dibuat) ?></div></div>
                        <?php $this->load->view('bagian/status_pesanan', array('status' => $o->status)); ?>
                    </div>
                    <?php $this->load->view('bagian/item_pesanan'); ?>
                </div>
                <div class="panel">
                    <h2 class="h6">Kirim ke</h2>
                    <p class="mb-0"><?= html_escape($o->penerima) ?> · <?= html_escape($o->hp) ?><br><span class="text-secondary"><?= html_escape($o->alamat_kirim) ?></span></p>
                    <?php if ($o->resi): ?><p class="mt-2 mb-0">Resi <b><?= html_escape($o->kurir) ?> <?= html_escape($o->resi) ?></b></p><?php endif; ?>
                    <?php if ($o->catatan): ?><p class="small mt-2 mb-0">Catatan pembeli: <?= html_escape($o->catatan) ?></p><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel mb-3">
                    <h2 class="h6">Aksi</h2>
                    <?php if ($o->bukti_bayar && $pengguna->peran === 'admin'): ?>
                        <a href="<?= site_url('kelola/pesanan/bukti/'.$o->kode) ?>" target="_blank"><?= strtolower(pathinfo($o->bukti_bayar, PATHINFO_EXTENSION)) === 'pdf' ? 'Buka PDF bukti bayar' : '<img class="bukti" src="'.site_url('kelola/pesanan/bukti/'.$o->kode).'" alt="Bukti bayar">' ?></a>
                        <hr>
                    <?php endif; ?>
                    <?php foreach ($aksi as $a): ?>
                        <?= form_open('kelola/pesanan/aksi/'.$o->kode, array('class' => 'mb-2'), array('aksi' => $a)) ?>
                            <?php if ($a === 'kirim'): ?>
                                <div class="d-flex gap-2 mb-1">
                                    <?= form_dropdown('kurir', array_combine($toko->kurir, $toko->kurir), '', 'class="form-select form-select-sm" style="max-width:140px"') ?>
                                    <input class="form-control form-control-sm" name="resi" placeholder="Nomor resi">
                                </div>
                            <?php elseif (in_array($a, array('tolak_bayar', 'batal_admin'), TRUE)): ?>
                                <input class="form-control form-control-sm mb-1" name="catatan" placeholder="<?= $a === 'tolak_bayar' ? 'Alasan penolakan (wajib)' : 'Alasan pembatalan' ?>">
                            <?php endif; ?>
                            <button class="btn btn-sm w-100 <?= in_array($a, array('tolak_bayar', 'batal_admin'), TRUE) ? 'btn-outline-danger' : 'btn-pojok' ?>"><?= Pesanan_model::TRANSISI[$a][3] ?></button>
                        <?= form_close() ?>
                    <?php endforeach; ?>
                    <?php if ( ! $aksi): ?><p class="small text-secondary mb-0">Tidak ada aksi untuk peranmu pada status ini.</p><?php endif; ?>
                </div>
                <div class="panel">
                    <h2 class="h6">Riwayat status</h2>
                    <?php $this->load->view('bagian/riwayat'); ?>
                </div>
            </div>
        </div>
    </div>
</section>
