<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna_model extends MY_Model
{
    protected $tabel = 'pengguna';

    public function periksa($email, $sandi)
    {
        $p = $this->db->get_where($this->tabel, array('email' => strtolower(trim($email))))->row();
        return ($p && password_verify($sandi, $p->sandi_hash)) ? $p : NULL;
    }

    public function daftar($nama, $email, $no_wa, $sandi, $peran = 'pembeli')
    {
        return $this->tambah(array(
            'nama' => $nama,
            'email' => strtolower(trim($email)),
            'no_wa' => $no_wa,
            'sandi_hash' => password_hash($sandi, PASSWORD_DEFAULT),
            'peran' => $peran,
            'dibuat' => date('Y-m-d H:i:s'),
        ));
    }
}
