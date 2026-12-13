<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends MY_Controller
{
    public function detail($slug = NULL)
    {
        $produk = $this->katalog_model->by_slug((string) $slug);
        if ( ! $produk)
        {
            $this->tidak_ada();
        }

        $keranjang = (array) $this->session->userdata('keranjang');

        $this->render('produk/detail', array(
            'judul_halaman' => $produk->nama,
            'p' => $produk,
            'di_keranjang' => isset($keranjang[$produk->slug]) ? $keranjang[$produk->slug] : 0,
            'serupa' => $this->katalog_model->serupa($produk),
        ));
    }
}
