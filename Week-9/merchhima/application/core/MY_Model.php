<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Model extends CI_Model
{
    protected $tabel;
    protected $urutan = 'id ASC';

    public function semua()
    {
        return $this->db->order_by($this->urutan)->get($this->tabel)->result();
    }

    public function cari($id)
    {
        return $this->db->get_where($this->tabel, array('id' => (int) $id))->row();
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

    public function jumlah()
    {
        return $this->db->count_all($this->tabel);
    }

    public function pilihan($label)
    {
        $hasil = array();
        foreach ($this->semua() as $baris)
        {
            $hasil[$baris->id] = $baris->$label;
        }
        return $hasil;
    }

    public function sudah_dipakai($kolom, $nilai, $kecuali_id = NULL)
    {
        $this->db->where($kolom, $nilai);
        if ($kecuali_id)
        {
            $this->db->where('id !=', (int) $kecuali_id);
        }
        return $this->db->count_all_results($this->tabel) > 0;
    }
}
