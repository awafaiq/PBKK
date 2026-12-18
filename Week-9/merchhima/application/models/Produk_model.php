<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends MY_Model
{
    protected $tabel = 'produk';
    const UKURAN = array('S', 'M', 'L', 'XL', 'XXL');
    const JENIS = array('kaos' => 'Kaos', 'hoodie' => 'Hoodie', 'totebag' => 'Totebag', 'stiker' => 'Stiker', 'lanyard' => 'Lanyard', 'topi' => 'Topi');

    public function aturan()
    {
        return array(
            array('field' => 'batch_id', 'label' => 'Batch PO', 'rules' => 'required|is_natural_no_zero'),
            array('field' => 'nama', 'label' => 'Nama produk', 'rules' => 'trim|required|max_length[100]'),
            array('field' => 'jenis', 'label' => 'Jenis', 'rules' => 'required|in_list['.implode(',', array_keys(self::JENIS)).']'),
            array('field' => 'warna', 'label' => 'Warna', 'rules' => array('required', 'regex_match[/^#[0-9a-fA-F]{6}$/]')),
            array('field' => 'harga', 'label' => 'Harga', 'rules' => 'trim|required|is_natural_no_zero'),
            array('field' => 'kuota', 'label' => 'Kuota', 'rules' => 'trim|is_natural_no_zero'),
            array('field' => 'deskripsi', 'label' => 'Deskripsi', 'rules' => 'trim|max_length[500]'),
        );
    }

    private function _dasar()
    {
        return $this->db->select("p.*, b.nama AS batch, (SELECT COALESCE(SUM(i.qty), 0) FROM pesanan_item i JOIN pesanan o ON o.id = i.pesanan_id WHERE i.produk_id = p.id AND o.status != 'batal') AS terpesan", FALSE)
            ->from('produk p')->join('batch_po b', 'b.id = p.batch_id');
    }

    public function milik_batch($batch_id)
    {
        return $this->_dasar()->where('p.batch_id', (int) $batch_id)->order_by('p.id', 'ASC')->get()->result();
    }

    public function semua_lengkap()
    {
        return $this->_dasar()->order_by('b.dibuka', 'DESC')->order_by('p.id', 'ASC')->get()->result();
    }

    public function rinci($id)
    {
        return $this->_dasar()->where('p.id', (int) $id)->get()->row();
    }

    public static function sisa($p)
    {
        return $p->kuota === NULL ? NULL : max(0, (int) $p->kuota - (int) $p->terpesan);
    }

    public function pernah_dipesan($id)
    {
        return $this->db->where('produk_id', (int) $id)->count_all_results('pesanan_item') > 0;
    }
}
