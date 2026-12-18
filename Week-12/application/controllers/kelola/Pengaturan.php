<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('admin'));
        $this->load->model('pengaturan_model');
        $this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
    }

    public function index()
    {
        $this->form_validation->set_rules('ongkir_flat', 'Ongkir flat', 'trim|required|is_natural|less_than_equal_to[200000]');
        $this->form_validation->set_rules('gratis_ongkir_min', 'Minimal gratis ongkir', 'trim|required|is_natural');
        $this->form_validation->set_rules('rekening', 'Rekening tujuan', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('batas_bayar_jam', 'Batas pembayaran', 'trim|required|is_natural_no_zero|less_than_equal_to[168]');

        if ($this->form_validation->run())
        {
            $this->pengaturan_model->simpan($this->input->post(array('ongkir_flat', 'gratis_ongkir_min', 'rekening', 'batas_bayar_jam'), TRUE));
            $this->session->set_flashdata('notif', 'Pengaturan toko disimpan.');
            redirect('kelola/pengaturan');
        }

        $this->render('kelola/pengaturan', array(
            'judul_halaman' => 'Pengaturan toko',
            'atur' => $this->pengaturan_model->semua(),
        ));
    }
}
