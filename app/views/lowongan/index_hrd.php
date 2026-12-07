<div class="kepala-halaman">
    <div>
        <h2>Lowongan</h2>
        <p class="subjudul">Kelola posisi, syarat minimal, dan bobot penilaian.</p>
    </div>
    <a href="<?= url('lowongan/form') ?>" class="tombol">Buka lowongan</a>
</div>

<div class="kartu kartu-flush">
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr><th>Posisi</th><th>Divisi</th><th>Batas lamar</th><th>Status</th><th>Pelamar</th><th>Diterima / kuota</th><th></th></tr>
            </thead>
            <tbody>
            <?php if (!$daftar): ?>
                <tr><td colspan="7" class="kosong">Belum ada lowongan.</td></tr>
            <?php endif; ?>
            <?php foreach ($daftar as $w): ?>
                <tr>
                    <td><a href="<?= url('lowongan/detail', ['id' => $w['id']]) ?>"><b><?= e($w['judul']) ?></b></a></td>
                    <td class="redup"><?= e($w['divisi']) ?></td>
                    <td class="redup"><?= tgl($w['batas_lamar']) ?></td>
                    <td>
                        <?php if (Lowongan::bisaDilamar($w)): ?>
                            <span class="badge badge-buka">Dibuka</span>
                        <?php else: ?>
                            <span class="badge badge-tutup">Ditutup</span>
                        <?php endif; ?>
                    </td>
                    <td><?= (int) $w['pelamar'] ?></td>
                    <td><?= (int) $w['diterima'] ?> / <?= (int) $w['kuota'] ?></td>
                    <td><div class="aksi">
                        <a href="<?= url('lowongan/detail', ['id' => $w['id']]) ?>" class="link-aksi">Seleksi</a>
                        <a href="<?= url('lowongan/form', ['id' => $w['id']]) ?>" class="link-aksi">Edit</a>
                        <form method="post" action="<?= url('lowongan/hapus') ?>" onsubmit="return confirm('Hapus lowongan ini beserta semua lamaran dan berkasnya?');">
                            <input type="hidden" name="id" value="<?= (int) $w['id'] ?>">
                            <button type="submit" class="link-aksi hapus">Hapus</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
