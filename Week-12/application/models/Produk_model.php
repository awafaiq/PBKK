<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    private $tabel = 'produk';

    public function aturan()
    {
        return array(
            array('field' => 'nama', 'label' => 'Nama produk', 'rules' => 'trim|required|min_length[3]|max_length[100]'),
            array('field' => 'kategori_id', 'label' => 'Kategori', 'rules' => 'required|is_natural_no_zero'),
            array('field' => 'harga', 'label' => 'Harga', 'rules' => 'trim|required|is_natural_no_zero|less_than_equal_to[50000000]'),
            array('field' => 'stok', 'label' => 'Stok / kuota', 'rules' => 'trim|required|is_natural|less_than_equal_to[10000]'),
            array('field' => 'bahan', 'label' => 'Bahan', 'rules' => 'trim|required|max_length[60]'),
            array('field' => 'ukuran', 'label' => 'Ukuran', 'rules' => 'trim|required|max_length[40]'),
            array('field' => 'status', 'label' => 'Status', 'rules' => 'required|in_list[ready,po]'),
            array('field' => 'tutup_po', 'label' => 'Tanggal tutup PO', 'rules' => 'callback__wajib_jika_po'),
            array('field' => 'rilis', 'label' => 'Estimasi rilis', 'rules' => 'trim|max_length[30]'),
            array('field' => 'warna', 'label' => 'Warna ilustrasi', 'rules' => array('required', 'regex_match[/^#[0-9a-fA-F]{6}$/]')),
            array('field' => 'deskripsi', 'label' => 'Deskripsi', 'rules' => 'trim|required|max_length[1000]'),
        );
    }

    private function _filter($kata, $kategori_id, $status)
    {
        $this->db->from('produk p')->join('kategori k', 'k.id = p.kategori_id');
        if ($kata !== '')
        {
            $this->db->group_start()->like('p.nama', $kata)->or_like('p.slug', $kata)->group_end();
        }
        if ($kategori_id) $this->db->where('p.kategori_id', (int) $kategori_id);
        if ($status === 'aktif') $this->db->where('p.aktif', 1);
        if ($status === 'nonaktif') $this->db->where('p.aktif', 0);
        if ($status === 'menipis') $this->db->where('p.aktif', 1)->where('p.stok <=', 20);
    }

    public function jumlah_panel($kata = '', $kategori_id = 0, $status = '')
    {
        $this->_filter($kata, $kategori_id, $status);
        return $this->db->count_all_results();
    }

    public function daftar_panel($kata, $kategori_id, $status, $limit, $offset)
    {
        $this->db->select('p.*, k.nama AS kategori_nama, k.slug AS kategori_slug');
        $this->_filter($kata, $kategori_id, $status);
        return $this->db->order_by('p.id', 'DESC')->limit($limit, $offset)->get()->result();
    }

    public function cari($id)
    {
        return $this->db->get_where($this->tabel, array('id' => (int) $id))->row();
    }

    public function slug_unik($nama, $kecuali = NULL)
    {
        $dasar = url_title(convert_accented_characters($nama), '-', TRUE) ?: 'produk';
        $slug = $dasar;
        $n = 2;
        while (TRUE)
        {
            $this->db->where('slug', $slug);
            if ($kecuali) $this->db->where('id !=', (int) $kecuali);
            if ($this->db->count_all_results($this->tabel) === 0) return $slug;
            $slug = $dasar.'-'.$n++;
        }
    }

    public function tambah(array $data)
    {
        $data['slug'] = $this->slug_unik($data['nama']);
        $data['masuk'] = date('Y-m-d');
        $this->db->insert($this->tabel, $data);
        return $this->db->insert_id();
    }

    public function ubah($id, array $data)
    {
        if (isset($data['nama']))
        {
            $data['slug'] = $this->slug_unik($data['nama'], $id);
        }
        return $this->db->update($this->tabel, $data, array('id' => (int) $id));
    }

    public function pernah_dipesan($id)
    {
        return $this->db->where('produk_id', (int) $id)->count_all_results('pesanan_item') > 0;
    }

    public function hapus($id)
    {
        return $this->db->delete($this->tabel, array('id' => (int) $id));
    }
}
