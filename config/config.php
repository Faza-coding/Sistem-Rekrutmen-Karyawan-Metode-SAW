<?php
date_default_timezone_set('Asia/Jakarta');

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'sistem_rekrutmen';

const NAMA_SISTEM = 'Rekrutin';
const MAKS_UKURAN_BERKAS = 2 * 1024 * 1024;

const DAFTAR_JENJANG = ['D3', 'D4', 'S1', 'S2'];
const DAFTAR_TAHAP = ['Seleksi Berkas', 'Tes', 'Interview', 'Diterima', 'Ditolak'];
const DAFTAR_SUMBER = ['LinkedIn', 'JobStreet', 'Website Perusahaan', 'Referensi Karyawan', 'Job Fair Kampus', 'Lainnya'];
const KRITERIA = [
    'ipk'             => 'IPK',
    'pengalaman'      => 'Pengalaman',
    'nilai_tes'       => 'Nilai Tes',
    'nilai_interview' => 'Nilai Interview',
];

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');
define('BERKAS_PATH', ROOT_PATH . '/berkas');
