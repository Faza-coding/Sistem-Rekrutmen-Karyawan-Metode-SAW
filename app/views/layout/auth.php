<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'Masuk') ?> · <?= e(NAMA_SISTEM) ?></title>
    <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(ROOT_PATH . '/assets/style.css') ?>">
</head>
<body class="halaman-auth">
<main class="kotak-auth">
    <div class="logo-auth"><span class="logo"><?= e(NAMA_SISTEM) ?></span><span class="logo-sub-auth">Sistem rekrutmen <?= e(pengaturan('nama_perusahaan')) ?></span></div>
    <?php if ($pesan = ambil_pesan()): ?>
        <div class="alert alert-sukses"><?= e($pesan) ?></div>
    <?php endif; ?>
    <?= $konten ?>
</main>
</body>
</html>
