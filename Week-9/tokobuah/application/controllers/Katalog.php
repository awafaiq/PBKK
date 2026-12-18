<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
    }

    public function index()
    {
        $kata = trim((string) $this->input->get('q', TRUE));
        $kategori = (string) $this->input->get('kategori', TRUE);
        $urutan = array(
            'nama' => 'nama ASC',
            'murah' => 'harga ASC',
            'mahal' => 'harga DESC',
            'baru' => 'id DESC',
        );
        $urut = (string) $this->input->get('urut', TRUE);
        if ( ! isset($urutan[$urut])) $urut = 'nama';

        $this->render('toko/katalog', array(
            'judul' => 'Buah segar setiap hari',
            'produk' => $this->produk_model->semua($kata, $kategori, $urutan[$urut]),
            'kata' => $kata,
            'kategori' => in_array($kategori, Produk_model::KATEGORI, TRUE) ? $kategori : '',
            'urut' => $urut,
        ));
    }

    public function detail($id = NULL)
    {
        $produk = $this->produk_model->cari($id);
        if ( ! $produk)
        {
            show_404();
        }

        $this->render('toko/detail', array(
            'judul' => $produk->nama,
            'p' => $produk,
            'serupa' => $this->produk_model->serupa($produk),
        ));
    }
}
