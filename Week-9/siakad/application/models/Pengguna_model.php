<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna_model extends MY_Model
{
    protected $tabel = 'pengguna';

    public function periksa($username, $sandi)
    {
        $p = $this->db->get_where($this->tabel, array('username' => trim($username)))->row();
        if ( ! $p || ! password_verify($sandi, $p->sandi_hash))
        {
            return NULL;
        }
        $this->ubah($p->id, array('masuk_terakhir' => date('Y-m-d H:i:s')));
        return $p;
    }

    public function buat($username, $sandi, $peran, $nama, $dosen_id = NULL, $mahasiswa_id = NULL)
    {
        return $this->tambah(array(
            'username' => $username,
            'sandi_hash' => password_hash($sandi, PASSWORD_DEFAULT),
            'peran' => $peran,
            'nama' => $nama,
            'dosen_id' => $dosen_id,
            'mahasiswa_id' => $mahasiswa_id,
        ));
    }

    public function milik_mahasiswa($mahasiswa_id)
    {
        return $this->db->get_where($this->tabel, array('mahasiswa_id' => (int) $mahasiswa_id))->row();
    }

    public function ganti_sandi($id, $sandi)
    {
        return $this->ubah($id, array('sandi_hash' => password_hash($sandi, PASSWORD_DEFAULT)));
    }
}
