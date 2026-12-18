<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model
{
    private $tabel = 'kategori';

    public function aturan($id = NULL)
    {
        return array(
            array('field' => 'nama', 'label' => 'Nama kategori', 'rules' => 'trim|required|min_length[3]|max_length[60]'),
            array('field' => 'slug', 'label' => 'Slug', 'rules' => array('trim', 'strtolower', 'required', 'max_length[40]', 'regex_match[/^[a-z0-9]+(-[a-z0-9]+)*$/]', 'callback__slug_unik')),
            array('field' => 'ket', 'label' => 'Keterangan', 'rules' => 'trim|max_length[200]'),
        );
    }

    public function semua()
    {
        return $this->db->select('k.*, (SELECT COUNT(*) FROM produk p WHERE p.kategori_id = k.id) AS jumlah_produk', FALSE)
            ->from('kategori k')->order_by('k.id', 'ASC')->get()->result();
    }

    public function pilihan()
    {
        $hasil = array();
        foreach ($this->db->order_by('id', 'ASC')->get($this->tabel)->result() as $k)
        {
            $hasil[$k->id] = $k->nama.($k->aktif ? '' : ' (nonaktif)');
        }
        return $hasil;
    }

    public function cari($id)
    {
        return $this->db->get_where($this->tabel, array('id' => (int) $id))->row();
    }

    public function slug_dipakai($slug, $kecuali = NULL)
    {
        $this->db->where('slug', $slug);
        if ($kecuali) $this->db->where('id !=', (int) $kecuali);
        return $this->db->count_all_results($this->tabel) > 0;
    }

    public function tambah(array $data)
    {
        $this->db->insert($this->tabel, $data);
        return $this->db->insert_id();
    }

    public function ubah($id, array $data)
    {
        return $this->db->update($this->tabel, $data, array('id' => (int) $id));
    }

    public function hapus($id)
    {
        return $this->db->delete($this->tabel, array('id' => (int) $id));
    }
}
