<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Batch_model extends MY_Model
{
    protected $tabel = 'batch_po';
    protected $urutan = 'dibuka DESC';

    public static function status($batch)
    {
        $sekarang = date('Y-m-d H:i:s');
        if ( ! $batch) return 'ditutup';
        if ($sekarang < $batch->dibuka) return 'segera';
        if ($sekarang > $batch->ditutup) return 'ditutup';
        return 'dibuka';
    }

    public function aturan()
    {
        return array(
            array('field' => 'nama', 'label' => 'Nama batch', 'rules' => 'trim|required|max_length[100]'),
            array('field' => 'deskripsi', 'label' => 'Deskripsi', 'rules' => 'trim|max_length[500]'),
            array('field' => 'dibuka', 'label' => 'Waktu dibuka', 'rules' => 'required'),
            array('field' => 'ditutup', 'label' => 'Waktu ditutup', 'rules' => 'required|callback__setelah_dibuka'),
            array('field' => 'estimasi_ambil', 'label' => 'Estimasi pengambilan', 'rules' => 'required'),
            array('field' => 'rekening', 'label' => 'Rekening', 'rules' => 'trim|required|max_length[150]'),
        );
    }

    public function aktif()
    {
        $sekarang = date('Y-m-d H:i:s');
        return $this->db->where('dibuka <=', $sekarang)->where('ditutup >=', $sekarang)->order_by('ditutup', 'ASC')->limit(1)->get($this->tabel)->row();
    }

    public function dengan_ringkasan()
    {
        return $this->db->select("b.*, (SELECT COUNT(*) FROM produk p WHERE p.batch_id = b.id) AS jumlah_produk, (SELECT COUNT(*) FROM pesanan o WHERE o.batch_id = b.id AND o.status IN ('lunas', 'siap_ambil', 'selesai')) AS pesanan_sah", FALSE)
            ->from('batch_po b')->order_by('b.dibuka', 'DESC')->get()->result();
    }
}
