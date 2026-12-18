<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Batch extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('batch_model');
    }

    public function index()
    {
        $this->render('admin/batch/index', array(
            'judul' => 'Batch PO',
            'daftar' => $this->batch_model->dengan_ringkasan(),
        ));
    }

    public function tambah()
    {
        $this->_simpan(NULL);
    }

    public function ubah($id = NULL)
    {
        $b = $this->batch_model->cari($id) OR show_404();
        $this->_simpan($b);
    }

    public function _setelah_dibuka($ditutup)
    {
        if ($this->_waktu($ditutup) <= $this->_waktu($this->input->post('dibuka')))
        {
            $this->form_validation->set_message('_setelah_dibuka', '{field} harus setelah waktu dibuka.');
            return FALSE;
        }
        return TRUE;
    }

    private function _simpan($b)
    {
        $this->form_validation->set_rules($this->batch_model->aturan());

        if ($this->form_validation->run())
        {
            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'deskripsi' => $this->input->post('deskripsi', TRUE),
                'dibuka' => $this->_waktu($this->input->post('dibuka')),
                'ditutup' => $this->_waktu($this->input->post('ditutup')),
                'estimasi_ambil' => date('Y-m-d', strtotime($this->input->post('estimasi_ambil'))),
                'rekening' => $this->input->post('rekening', TRUE),
            );
            if ($b) $this->batch_model->ubah($b->id, $data);
            else $this->batch_model->tambah($data);
            $this->pesan('success', 'Batch '.$data['nama'].' disimpan.');
            redirect('admin/batch');
        }

        $this->render('admin/batch/form', array('judul' => $b ? 'Ubah batch' : 'Tambah batch', 'b' => $b));
    }

    private function _waktu($nilai)
    {
        $t = strtotime((string) $nilai);
        return $t ? date('Y-m-d H:i:s', $t) : '';
    }
}
