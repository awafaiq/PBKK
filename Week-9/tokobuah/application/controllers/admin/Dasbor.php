<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dasbor extends Admin_Controller
{
    public function index()
    {
        $this->load->model('produk_model');

        $this->render('admin/dasbor', array(
            'judul' => 'Dasbor',
            'remah' => array('Dasbor' => NULL),
            'ringkas' => $this->produk_model->ringkasan(),
            'menipis' => $this->produk_model->menipis(),
            'terbaru' => $this->produk_model->terbaru(),
        ));
    }
}
