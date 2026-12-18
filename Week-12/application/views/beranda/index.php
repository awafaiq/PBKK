<?php
$this->load->view('beranda/blok/hero');
if ($event) $this->load->view('beranda/blok/event');
$this->load->view('beranda/blok/kategori');
if ($preorder) $this->load->view('beranda/blok/preorder');
$this->load->view('beranda/blok/rak', array('id_blok' => 'terbaru', 'judul_blok' => 'Baru datang', 'sub_blok' => 'Merch yang baru masuk rak minggu ini.', 'daftar' => $terbaru));
$this->load->view('beranda/blok/rak', array('id_blok' => 'terlaris', 'judul_blok' => 'Paling sering diburu', 'sub_blok' => 'Diurutkan dari jumlah terjual.', 'daftar' => $terlaris));
$this->load->view('beranda/blok/langkah');
