<div class="kepala-halaman">
    <div>
        <h2>Jurusan</h2>
        <p class="subjudul">Daftar baku yang dipilih pelamar dan dipakai HRD sebagai syarat lowongan.</p>
    </div>
</div>

<?php require VIEW_PATH . '/layout/_error.php'; ?>

<div class="kartu">
    <form method="post" class="form-sebaris">
        <label>Tambah jurusan
            <input type="text" name="nama" maxlength="100" required placeholder="mis. Teknik Elektro">
        </label>
        <button type="submit" class="tombol">Tambah</button>
    </form>
</div>

<div class="kartu kartu-flush">
    <div class="tabel-scroll">
        <table class="tabel">
            <thead><tr><th>Nama jurusan</th><th>Pelamar</th><th>Lowongan</th><th>Lamaran</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $j): ?>
                <?php $dipakai = $j['pelamar'] + $j['lowongan'] + $j['lamaran']; ?>
                <tr>
                    <td><b><?= e($j['nama']) ?></b></td>
                    <td><?= (int) $j['pelamar'] ?></td>
                    <td><?= (int) $j['lowongan'] ?></td>
                    <td><?= (int) $j['lamaran'] ?></td>
                    <td>
                        <div class="aksi">
                            <details class="menu-reset">
                                <summary class="link-aksi">Ubah nama</summary>
                                <form method="post" action="<?= url('admin/jurusan/ubah') ?>" class="form-reset">
                                    <input type="hidden" name="id" value="<?= (int) $j['id'] ?>">
                                    <input type="text" name="nama" maxlength="100" required value="<?= e($j['nama']) ?>" aria-label="Nama jurusan">
                                    <button type="submit" class="tombol tombol-kecil">Simpan</button>
                                </form>
                            </details>
                            <?php if ($dipakai === 0): ?>
                                <form method="post" action="<?= url('admin/jurusan/hapus') ?>" onsubmit="return confirm('Hapus jurusan <?= e($j['nama']) ?>?');">
                                    <input type="hidden" name="id" value="<?= (int) $j['id'] ?>">
                                    <button type="submit" class="link-aksi hapus">Hapus</button>
                                </form>
                            <?php else: ?>
                                <span class="redup" title="Masih dipakai sehingga tidak bisa dihapus">Dipakai</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
