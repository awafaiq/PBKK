<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasang extends CI_Controller
{
    public function index()
    {
        if ( ! is_cli()) show_404();

        foreach (array_filter(array_map('trim', explode(';', file_get_contents(FCPATH.'database/skema.sql')))) as $sql)
        {
            $this->db->query($sql);
        }
        $this->db->query('PRAGMA foreign_keys = ON');
        $this->load->model(array('pengguna_model', 'dosen_model', 'mahasiswa_model', 'matkul_model', 'kelas_model', 'pertemuan_model', 'presensi_model'));

        $sandi = 'siakad2026';
        $this->pengguna_model->buat('admin', $sandi, 'admin', 'Admin Akademik');

        $dosen = array();
        foreach (array(array('0012078501', 'Dr. Rina Kartika, S.Kom., M.Kom.', 'rina@its.test'), array('0023118802', 'Bayu Pratama, S.T., M.Sc.', 'bayu@its.test')) as $d)
        {
            $id = $this->dosen_model->tambah(array('nidn' => $d[0], 'nama' => $d[1], 'email' => $d[2]));
            $this->pengguna_model->buat($d[0], $sandi, 'dosen', $d[1], $id);
            $dosen[] = $id;
        }

        $mhs = array();
        $data_mhs = array(
            array('5025241038', 'Danish Faiq Ibad Yuadi', 'L'), array('5025241048', 'Candra Wijaya', 'L'),
            array('5025241052', 'Aulia Rahmawati', 'P'), array('5025241061', 'Galih Prasetyo', 'L'),
            array('5025241070', 'Nadia Rahma', 'P'), array('5025241077', 'Yoga Firmansyah', 'L'),
            array('5025241083', 'Salsabila Putri', 'P'), array('5025241090', 'Bagas Saputra', 'L'),
        );
        foreach ($data_mhs as $m)
        {
            $id = $this->mahasiswa_model->tambah(array('nrp' => $m[0], 'nama' => $m[1], 'gender' => $m[2], 'angkatan' => 2024, 'email' => strtolower(strtok($m[1], ' ')).'.'.substr($m[0], -3).'@student.its.test'));
            $this->pengguna_model->buat($m[0], $sandi, 'mahasiswa', $m[1], NULL, $id);
            $mhs[] = $id;
        }

        $mk = array();
        foreach (array(array('EF234501', 'Pemrograman Berbasis Kerangka Kerja', 3), array('EF234502', 'Basis Data', 3), array('EF234503', 'Pemodelan dan Simulasi', 3)) as $m)
        {
            $mk[] = $this->matkul_model->tambah(array('kode' => $m[0], 'nama' => $m[1], 'sks' => $m[2]));
        }

        $hari = $this->config->item('hari');
        $hari_ini = in_array(hari_id(), $hari, TRUE) ? hari_id() : 'Senin';
        $kelas = array(
            $this->kelas_model->tambah(array('matkul_id' => $mk[0], 'dosen_id' => $dosen[0], 'nama_kelas' => 'C', 'hari' => $hari_ini, 'jam_mulai' => '07:00', 'jam_selesai' => '09:30', 'ruang' => 'IF-106')),
            $this->kelas_model->tambah(array('matkul_id' => $mk[1], 'dosen_id' => $dosen[1], 'nama_kelas' => 'A', 'hari' => 'Selasa', 'jam_mulai' => '10:00', 'jam_selesai' => '12:30', 'ruang' => 'IF-103')),
            $this->kelas_model->tambah(array('matkul_id' => $mk[2], 'dosen_id' => $dosen[0], 'nama_kelas' => 'D', 'hari' => 'Kamis', 'jam_mulai' => '13:00', 'jam_selesai' => '15:30', 'ruang' => 'IF-108')),
        );
        $this->kelas_model->simpan_peserta($kelas[0], $mhs);
        $this->kelas_model->simpan_peserta($kelas[1], array_slice($mhs, 0, 6));
        $this->kelas_model->simpan_peserta($kelas[2], array_slice($mhs, 2, 6));

        $topik = array('Pengenalan framework & MVC', 'Routing dan controller', 'View dan template', 'Model dan query builder', 'Form validation');
        $pola = array(
            array('H', 'H', 'H', 'H', 'H'), array('H', 'H', 'A', 'H', 'H'), array('H', 'I', 'H', 'H', 'H'), array('A', 'H', 'A', 'H', 'A'),
            array('H', 'H', 'H', 'S', 'H'), array('H', 'A', 'H', 'A', 'H'), array('H', 'H', 'H', 'H', 'A'), array('S', 'A', 'A', 'H', 'H'),
        );
        foreach ($kelas as $ki => $kid)
        {
            $peserta = $this->kelas_model->id_peserta($kid);
            for ($ke = 1; $ke <= 5; $ke++)
            {
                $tgl = date('Y-m-d', strtotime('-'.(6 - $ke).' weeks'));
                $pid = $this->pertemuan_model->tambah(array(
                    'kelas_id' => $kid, 'ke' => $ke, 'tanggal' => $tgl, 'topik' => $topik[$ke - 1],
                    'kode' => strtoupper(substr(md5($kid.'-'.$ke), 0, 6)), 'status' => 'ditutup',
                    'dibuka' => $tgl.' 07:10:00', 'berakhir' => $tgl.' 07:25:00',
                ));
                foreach ($peserta as $urut => $mid)
                {
                    $st = $pola[($urut + $ki) % count($pola)][$ke - 1];
                    $this->presensi_model->tambah(array('pertemuan_id' => $pid, 'mahasiswa_id' => $mid, 'status' => $st, 'waktu' => $st === 'H' ? $tgl.' 07:1'.($urut % 10).':00' : NULL, 'keterangan' => $st === 'S' ? 'Surat dokter' : ($st === 'I' ? 'Lomba' : NULL)));
                }
            }
        }

        echo "SIAKAD siap: 2 dosen, ".count($mhs)." mahasiswa, 3 kelas (PBKK C setiap hari $hari_ini), 5 pertemuan per kelas.\n";
        echo "Akun: admin | NIDN dosen 0012078501, 0023118802 | NRP mahasiswa, mis. 5025241038. Kata sandi semua: $sandi\n";
    }
}
