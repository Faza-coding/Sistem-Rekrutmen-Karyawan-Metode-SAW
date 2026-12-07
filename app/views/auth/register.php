<h2>Akun pelamar</h2>
<p class="subjudul">IPK dan pengalaman dipakai sebagai kriteria seleksi.</p>
<?php require VIEW_PATH . '/layout/_error.php'; ?>
<form method="post" class="form">
    <label>Nama lengkap
        <input type="text" name="nama" maxlength="100" required value="<?= e($nama) ?>">
    </label>
    <label>Username
        <input type="text" name="username" maxlength="30" required value="<?= e($username) ?>">
    </label>
    <div class="grid-dua grid-rapat">
        <label>Password
            <input type="password" name="password" minlength="6" required>
        </label>
        <label>Ulangi password
            <input type="password" name="konfirmasi" minlength="6" required>
        </label>
    </div>
    <?php require VIEW_PATH . '/profil/_form.php'; ?>
    <button type="submit" class="tombol tombol-penuh">Daftar</button>
</form>
<p class="catatan-auth">Sudah punya akun? <a href="<?= url('auth/login') ?>">Masuk</a></p>
