<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    const KATEGORI = array('Lokal', 'Impor');
    const SATUAN = array('kg', 'buah', 'sisir', 'pack');
    const STOK_MENIPIS = 20;

    private $tabel = 'produk';

    public function aturan()
    {
        return array(
            array('field' => 'nama', 'label' => 'Nama buah', 'rules' => 'trim|required|min_length[3]|max_length[100]'),
            array('field' => 'kategori', 'label' => 'Kategori', 'rules' => 'required|in_list['.implode(',', self::KATEGORI).']'),
            array('field' => 'harga', 'label' => 'Harga', 'rules' => 'trim|required|is_natural_no_zero|less_than_equal_to[10000000]'),
            array('field' => 'satuan', 'label' => 'Satuan', 'rules' => 'required|in_list['.implode(',', self::SATUAN).']'),
            array('field' => 'stok', 'label' => 'Stok', 'rules' => 'trim|required|is_natural|less_than_equal_to[100000]'),
            array('field' => 'deskripsi', 'label' => 'Deskripsi', 'rules' => 'trim|max_length[500]'),
        );
    }

    public function semua($kata = '', $kategori = '', $urut = 'nama ASC')
    {
        if ($kata !== '')
        {
            $this->db->group_start()->like('nama', $kata)->or_like('deskripsi', $kata)->group_end();
        }
        if (in_array($kategori, self::KATEGORI, TRUE))
        {
            $this->db->where('kategori', $kategori);
        }
        return $this->db->order_by($urut)->get($this->tabel)->result();
    }

    public function cari($id)
    {
        return $this->db->get_where($this->tabel, array('id' => (int) $id))->row();
    }

    public function tambah(array $data)
    {
        $data['dibuat'] = date('Y-m-d H:i:s');
        $this->db->insert($this->tabel, $data);
        return $this->db->insert_id();
    }

    public function ubah($id, array $data)
    {
        $data['diubah'] = date('Y-m-d H:i:s');
        return $this->db->update($this->tabel, $data, array('id' => (int) $id));
    }

    public function hapus($id)
    {
        return $this->db->delete($this->tabel, array('id' => (int) $id));
    }

    public function serupa($produk, $limit = 4)
    {
        return $this->db->where('kategori', $produk->kategori)
            ->where('id !=', $produk->id)
            ->order_by('stok', 'DESC')
            ->limit($limit)
            ->get($this->tabel)->result();
    }

    public function ringkasan()
    {
        return $this->db->select('COUNT(*) AS jumlah, COALESCE(SUM(stok), 0) AS total_stok, COALESCE(SUM(stok * harga), 0) AS nilai_stok, COALESCE(SUM(stok < '.self::STOK_MENIPIS.'), 0) AS menipis', FALSE)
            ->get($this->tabel)->row();
    }

    public function menipis($limit = 5)
    {
        return $this->db->where('stok <', self::STOK_MENIPIS)->order_by('stok', 'ASC')->limit($limit)->get($this->tabel)->result();
    }

    public function terbaru($limit = 5)
    {
        return $this->db->order_by('id', 'DESC')->limit($limit)->get($this->tabel)->result();
    }
}
