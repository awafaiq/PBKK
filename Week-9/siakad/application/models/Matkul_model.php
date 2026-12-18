<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matkul_model extends MY_Model
{
    protected $tabel = 'matkul';
    protected $urutan = 'kode ASC';

    public function pilihan_lengkap()
    {
        $hasil = array();
        foreach ($this->semua() as $m)
        {
            $hasil[$m->id] = $m->kode.' — '.$m->nama.' ('.$m->sks.' SKS)';
        }
        return $hasil;
    }
}
