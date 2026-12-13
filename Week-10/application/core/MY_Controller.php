<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('katalog_model');
        $this->load->vars(array(
            'menu_kategori' => $this->katalog_model->kategori(),
            'isi_keranjang' => array_sum((array) $this->session->userdata('keranjang')),
            'toko' => $this->katalog_model->info_toko(),
        ));
    }

    protected function render($view, array $data = array())
    {
        $data['konten'] = $this->load->view($view, $data, TRUE);
        $this->load->view('layouts/utama', $data);
    }

    protected function tidak_ada()
    {
        $this->output->set_status_header(404);
        $this->render('info/404', array(
            'judul_halaman' => 'Halaman tidak ditemukan',
            'saran' => $this->katalog_model->terlaris(4),
        ));
        $this->output->_display();
        exit;
    }
}
