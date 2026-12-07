<?php
require __DIR__ . '/config/config.php';
require APP_PATH . '/core/helpers.php';

spl_autoload_register(function (string $kelas) {
    foreach (['core', 'models', 'controllers', 'services'] as $folder) {
        $file = APP_PATH . "/$folder/$kelas.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

session_start();

$rute = [
    'auth/login'         => [AuthController::class, 'login'],
    'auth/register'      => [AuthController::class, 'register'],
    'auth/logout'        => [AuthController::class, 'logout'],
    'beranda'            => [DasborController::class, 'beranda'],
    'dasbor'             => [DasborController::class, 'index'],
    'lowongan'           => [LowonganController::class, 'index'],
    'lowongan/detail'    => [LowonganController::class, 'detail'],
    'lowongan/form'      => [LowonganController::class, 'form'],
    'lowongan/hapus'     => [LowonganController::class, 'hapus'],
    'lamaran'            => [LamaranController::class, 'index'],
    'lamaran/kirim'      => [LamaranController::class, 'kirim'],
    'lamaran/detail'     => [LamaranController::class, 'detail'],
    'lamaran/verifikasi' => [LamaranController::class, 'verifikasi'],
    'lamaran/nilai'      => [LamaranController::class, 'nilai'],
    'lamaran/tahap'      => [LamaranController::class, 'tahap'],
    'berkas'             => [BerkasController::class, 'lihat'],
    'profil'             => [ProfilController::class, 'index'],
    'statistik'          => [StatistikController::class, 'index'],
    'admin'              => [AdminController::class, 'index'],
    'admin/pengguna'     => [AdminController::class, 'pengguna'],
    'admin/pengguna/tambah'   => [AdminController::class, 'penggunaTambah'],
    'admin/pengguna/status'   => [AdminController::class, 'penggunaStatus'],
    'admin/pengguna/password' => [AdminController::class, 'penggunaPassword'],
    'admin/jurusan'           => [AdminController::class, 'jurusan'],
    'admin/jurusan/ubah'      => [AdminController::class, 'jurusanUbah'],
    'admin/jurusan/hapus'     => [AdminController::class, 'jurusanHapus'],
    'admin/log'               => [AdminController::class, 'log'],
    'admin/pengaturan'        => [AdminController::class, 'pengaturan'],
];

$r = $_GET['r'] ?? 'beranda';
[$kelas, $aksi] = $rute[$r] ?? $rute['beranda'];
(new $kelas())->$aksi();
