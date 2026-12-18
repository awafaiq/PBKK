<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dasbor extends Admin_Controller
{
    public function index()
    {
        $this->load->model(array('mahasiswa_model', 'dosen_model', 'kelas_model', 'pertemuan_model'));
        $this->pertemuan_model->tutup_kedaluwarsa();

        $this->render('admin/dasbor', array(
            'judul' => 'Dasbor admin',
            'jumlah' => array(
                'Mahasiswa' => $this->mahasiswa_model->jumlah(),
                'Dosen' => $this->dosen_model->jumlah(),
                'Kelas' => $this->kelas_model->jumlah(),
            ),
            'sesi_aktif' => $this->pertemuan_model->semua_aktif(),
            'rawan' => $this->mahasiswa_model->di_bawah_batas($this->config->item('batas_uas')),
        ));
    }
}
