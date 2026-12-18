<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna_model extends CI_Model
{
    private $tabel = 'pengguna';

    public function cari($id)
    {
        return $this->db->get_where($this->tabel, array('id' => (int) $id))->row();
    }

    public function periksa($username, $sandi)
    {
        $pengguna = $this->db->get_where($this->tabel, array('username' => strtolower(trim($username))))->row();
        if ( ! $pengguna || ! password_verify($sandi, $pengguna->sandi_hash))
        {
            return NULL;
        }
        $this->db->update($this->tabel, array('masuk_terakhir' => date('Y-m-d H:i:s')), array('id' => $pengguna->id));
        return $pengguna;
    }

    public function buat($username, $nama, $sandi, $peran)
    {
        $this->db->insert($this->tabel, array(
            'username' => $username,
            'nama' => $nama,
            'sandi_hash' => password_hash($sandi, PASSWORD_DEFAULT),
            'peran' => $peran,
            'dibuat' => date('Y-m-d H:i:s'),
        ));
    }
}
