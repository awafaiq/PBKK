<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Info extends MY_Controller
{
    public function tampil($slug = 'tentang')
    {
        $judul = array(
            'tentang' => 'Tentang ShopEase',
            'cara-pesan' => 'Cara pesan',
            'faq' => 'Pertanyaan umum',
        );

        if ( ! isset($judul[$slug]))
        {
            $this->tidak_ada();
        }

        $this->render('info/'.str_replace('-', '_', $slug), array(
            'judul_halaman' => $judul[$slug],
            'judul' => $judul[$slug],
            'langkah' => $this->katalog_model->langkah_pesan(),
            'faq' => $this->katalog_model->faq(),
        ));
    }

    public function tidak_ditemukan()
    {
        $this->tidak_ada();
    }
}
