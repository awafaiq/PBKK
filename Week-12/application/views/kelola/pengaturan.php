<?php $this->load->view('kelola/_kepala'); ?>
<section class="blok pt-4">
    <div class="container">
        <div class="panel" style="max-width: 640px">
            <?= form_open('kelola/pengaturan', array('novalidate' => '')) ?>
                <div class="row g-3">
                    <div class="col-sm-6"><label class="form-label" for="ongkir_flat">Ongkir flat (Rp)</label><input class="form-control" type="number" id="ongkir_flat" name="ongkir_flat" value="<?= set_value('ongkir_flat', $atur['ongkir_flat']) ?>"><?= form_error('ongkir_flat') ?></div>
                    <div class="col-sm-6"><label class="form-label" for="gratis_ongkir_min">Gratis ongkir mulai (Rp)</label><input class="form-control" type="number" id="gratis_ongkir_min" name="gratis_ongkir_min" value="<?= set_value('gratis_ongkir_min', $atur['gratis_ongkir_min']) ?>"><?= form_error('gratis_ongkir_min') ?></div>
                    <div class="col-sm-8"><label class="form-label" for="rekening">Rekening tujuan transfer</label><input class="form-control" id="rekening" name="rekening" value="<?= set_value('rekening', $atur['rekening']) ?>"><?= form_error('rekening') ?></div>
                    <div class="col-sm-4"><label class="form-label" for="batas_bayar_jam">Batas bayar (jam)</label><input class="form-control" type="number" id="batas_bayar_jam" name="batas_bayar_jam" value="<?= set_value('batas_bayar_jam', $atur['batas_bayar_jam']) ?>"><?= form_error('batas_bayar_jam') ?></div>
                </div>
                <button class="btn btn-pojok mt-3">Simpan pengaturan</button>
            <?= form_close() ?>
        </div>
    </div>
</section>
