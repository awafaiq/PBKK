<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alamat_model extends CI_Model
{
    private $tabel = 'alamat';

    public function aturan()
    {
        return array(
            array('field' => 'label', 'label' => 'Label', 'rules' => 'trim|required|max_length[30]'),
            array('field' => 'penerima', 'label' => 'Nama penerima', 'rules' => 'trim|required|min_length[3]|max_length[60]'),
            array('field' => 'hp', 'label' => 'Nomor HP', 'rules' => array('trim', 'required', 'regex_match[/^08[0-9]{8,11}$/]')),
            array('field' => 'alamat', 'label' => 'Alamat lengkap', 'rules' => 'trim|required|min_length[10]|max_length[255]'),
            array('field' => 'kota', 'label' => 'Kota/kabupaten', 'rules' => 'trim|required|max_length[60]'),
            array('field' => 'kode_pos', 'label' => 'Kode pos', 'rules' => 'trim|required|numeric|exact_length[5]'),
        );
    }

    public function milik($pengguna_id)
    {
        return $this->db->where('pengguna_id', (int) $pengguna_id)->order_by('utama', 'DESC')->order_by('id', 'ASC')->get($this->tabel)->result();
    }

    public function cari_milik($id, $pengguna_id)
    {
        return $this->db->get_where($this->tabel, array('id' => (int) $id, 'pengguna_id' => (int) $pengguna_id))->row();
    }

    public function utama($pengguna_id)
    {
        return $this->db->where('pengguna_id', (int) $pengguna_id)->order_by('utama', 'DESC')->order_by('id', 'ASC')->limit(1)->get($this->tabel)->row();
    }

    public function tambah($pengguna_id, array $data)
    {
        $data['pengguna_id'] = (int) $pengguna_id;
        $data['utama'] = $this->db->where('pengguna_id', (int) $pengguna_id)->count_all_results($this->tabel) === 0 ? 1 : 0;
        $this->db->insert($this->tabel, $data);
        return $this->db->insert_id();
    }

    public function ubah($id, array $data)
    {
        return $this->db->update($this->tabel, $data, array('id' => (int) $id));
    }

    public function jadikan_utama($alamat)
    {
        $this->db->trans_start();
        $this->db->update($this->tabel, array('utama' => 0), array('pengguna_id' => (int) $alamat->pengguna_id));
        $this->db->update($this->tabel, array('utama' => 1), array('id' => (int) $alamat->id));
        $this->db->trans_complete();
    }

    public function hapus($alamat)
    {
        $this->db->trans_start();
        $this->db->delete($this->tabel, array('id' => (int) $alamat->id));
        if ($alamat->utama)
        {
            $pengganti = $this->utama($alamat->pengguna_id);
            if ($pengganti) $this->db->update($this->tabel, array('utama' => 1), array('id' => (int) $pengganti->id));
        }
        $this->db->trans_complete();
    }
}
