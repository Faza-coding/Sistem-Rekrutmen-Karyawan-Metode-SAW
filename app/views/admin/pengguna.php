<div class="kepala-halaman">
    <div>
        <h2>Pengguna</h2>
        <p class="subjudul">Akun admin, HRD, dan pelamar. Akun nonaktif tidak bisa masuk.</p>
    </div>
    <a href="<?= url('admin/pengguna/tambah') ?>" class="tombol">Tambah akun</a>
</div>

<?php require VIEW_PATH . '/layout/_error.php'; ?>

<div class="kartu kartu-flush">
    <form method="get" class="form-filter">
        <input type="hidden" name="r" value="admin/pengguna">
        <input type="text" name="cari" placeholder="Cari nama atau username" value="<?= e($cari) ?>" aria-label="Cari pengguna">
        <select name="role" aria-label="Peran">
            <option value="">Semua peran</option>
            <?php foreach (['admin' => 'Admin', 'hrd' => 'HRD', 'pelamar' => 'Pelamar'] as $k => $v): ?>
                <option value="<?= $k ?>" <?= $role === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="tombol tombol-abu">Terapkan</button>
    </form>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Peran</th><th>Status</th><th>Login terakhir</th><th></th></tr></thead>
            <tbody>
            <?php if (!$daftar): ?>
                <tr><td colspan="5" class="kosong">Tidak ada pengguna yang cocok.</td></tr>
            <?php endif; ?>
            <?php foreach ($daftar as $u): ?>
                <tr>
                    <td>
                        <b><?= e($u['nama']) ?></b>
                        <span class="sub-nama"><?= e($u['username']) ?><?= $u['email'] ? ' · ' . e($u['email']) : '' ?></span>
                    </td>
                    <td><span class="label-peran peran-<?= e($u['role']) ?>"><?= e(strtoupper($u['role'])) ?></span></td>
                    <td><span class="badge <?= (int) $u['aktif'] ? 'badge-buka' : 'badge-ditolak' ?>"><?= (int) $u['aktif'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                    <td class="redup nowrap"><?= $u['login_terakhir'] ? tgl($u['login_terakhir']) . ' · ' . date('H:i', strtotime($u['login_terakhir'])) : 'Belum pernah' ?></td>
                    <td>
                        <div class="aksi">
                            <details class="menu-reset">
                                <summary class="link-aksi">Reset password</summary>
                                <form method="post" action="<?= url('admin/pengguna/password') ?>" class="form-reset">
                                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                    <input type="text" name="password" minlength="8" required placeholder="Password baru (min. 8)" aria-label="Password baru">
                                    <button type="submit" class="tombol tombol-kecil">Simpan</button>
                                </form>
                            </details>
                            <?php if ((int) $u['id'] !== (int) $_SESSION['user_id']): ?>
                                <form method="post" action="<?= url('admin/pengguna/status') ?>"
                                      onsubmit="return confirm('<?= (int) $u['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?> akun <?= e($u['nama']) ?>?');">
                                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                    <button type="submit" class="link-aksi <?= (int) $u['aktif'] ? 'hapus' : '' ?>"><?= (int) $u['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                                </form>
                            <?php else: ?>
                                <span class="redup">Akun Anda</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
