<h2>Masuk</h2>
<p class="subjudul">HRD dan pelamar masuk dari halaman yang sama.</p>
<?php require VIEW_PATH . '/layout/_error.php'; ?>
<form method="post" class="form">
    <label>Username
        <input type="text" name="username" required autofocus value="<?= e($username) ?>">
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <button type="submit" class="tombol tombol-penuh">Masuk</button>
</form>
<p class="catatan-auth">Ingin melamar? <a href="<?= url('auth/register') ?>">Buat akun pelamar</a></p>
