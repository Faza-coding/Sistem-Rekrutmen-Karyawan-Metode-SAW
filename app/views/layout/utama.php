<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'Rekrutmen') ?> · <?= e(NAMA_SISTEM) ?></title>
    <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(ROOT_PATH . '/assets/style.css') ?>">
</head>
<body>
<header class="navbar">
    <div class="container nav-isi">
        <a href="<?= url('beranda') ?>" class="logo"><?= e(NAMA_SISTEM) ?><span class="logo-sub"><?= e(pengaturan('nama_perusahaan')) ?></span></a>
        <nav class="menu">
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="<?= url('admin') ?>" class="<?= rute_aktif(['admin']) ?>">Dasbor</a>
                <a href="<?= url('admin/pengguna') ?>" class="<?= rute_aktif(['admin/pengguna', 'admin/pengguna/tambah']) ?>">Pengguna</a>
                <a href="<?= url('admin/jurusan') ?>" class="<?= rute_aktif(['admin/jurusan']) ?>">Jurusan</a>
                <a href="<?= url('admin/log') ?>" class="<?= rute_aktif(['admin/log']) ?>">Log aktivitas</a>
                <a href="<?= url('admin/pengaturan') ?>" class="<?= rute_aktif(['admin/pengaturan']) ?>">Pengaturan</a>
            <?php elseif (is_hrd()): ?>
                <a href="<?= url('dasbor') ?>" class="<?= rute_aktif(['dasbor']) ?>">Dasbor</a>
                <a href="<?= url('lowongan') ?>" class="<?= rute_aktif(['lowongan', 'lowongan/detail', 'lowongan/form', 'lamaran/detail']) ?>">Lowongan</a>
                <a href="<?= url('statistik') ?>" class="<?= rute_aktif(['statistik']) ?>">Statistik</a>
            <?php else: ?>
                <a href="<?= url('lowongan') ?>" class="<?= rute_aktif(['lowongan', 'lowongan/detail']) ?>">Lowongan</a>
                <a href="<?= url('lamaran') ?>" class="<?= rute_aktif(['lamaran', 'lamaran/detail']) ?>">Lamaran saya</a>
                <a href="<?= url('profil') ?>" class="<?= rute_aktif(['profil']) ?>">Profil</a>
            <?php endif; ?>
            <span class="pemisah-menu"></span>
            <span class="nama-user"><?= e($_SESSION['nama'] ?? '') ?></span>
            <form method="post" action="<?= url('auth/logout') ?>" class="form-logout">
                <button type="submit" class="link-aksi">Keluar</button>
            </form>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($pesan = ambil_pesan()): ?>
        <div class="alert alert-sukses"><?= e($pesan) ?></div>
    <?php endif; ?>
    <?= $konten ?>
</main>
<footer class="container footer"><?= e(NAMA_SISTEM) ?> · Sistem rekrutmen <?= e(pengaturan('nama_perusahaan')) ?></footer>
</body>
</html>
