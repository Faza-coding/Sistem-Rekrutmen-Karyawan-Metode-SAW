<?= kembali('admin/pengguna', [], 'Pengguna') ?>
<div class="kepala-halaman">
    <div>
        <h2>Tambah akun</h2>
        <p class="subjudul">Akun HRD dan admin hanya bisa dibuat dari sini. Pelamar mendaftar sendiri.</p>
    </div>
</div>
<div class="kartu kartu-sempit">
    <?php require VIEW_PATH . '/layout/_error.php'; ?>
    <form method="post" class="form">
        <label>Nama lengkap
            <input type="text" name="nama" maxlength="100" required value="<?= e($data['nama']) ?>">
        </label>
        <div class="grid-dua grid-rapat">
            <label>Username
                <input type="text" name="username" maxlength="30" required value="<?= e($data['username']) ?>">
            </label>
            <label>Peran
                <select name="role">
                    <option value="hrd" <?= $data['role'] === 'hrd' ? 'selected' : '' ?>>HRD</option>
                    <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </label>
        </div>
        <label>Password awal
            <input type="text" name="password" minlength="8" required>
        </label>
        <p class="keterangan">Berikan password awal ini kepada pemilik akun secara langsung.</p>
        <div class="baris-tombol">
            <button type="submit" class="tombol">Buat akun</button>
            <a href="<?= url('admin/pengguna') ?>" class="tombol tombol-abu">Batal</a>
        </div>
    </form>
</div>
