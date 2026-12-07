<div class="kepala-halaman">
    <div>
        <h2>Log aktivitas</h2>
        <p class="subjudul">Siapa melakukan apa dan kapan. <?= $total ?> catatan.</p>
    </div>
</div>

<div class="kartu kartu-flush">
    <form method="get" class="form-filter">
        <input type="hidden" name="r" value="admin/log">
        <input type="text" name="cari" placeholder="Cari nama atau detail" value="<?= e($cari) ?>" aria-label="Cari log">
        <select name="aksi" aria-label="Jenis aksi">
            <option value="">Semua aksi</option>
            <?php foreach ($daftar_aksi as $a): ?>
                <option value="<?= e($a) ?>" <?= $aksi === $a ? 'selected' : '' ?>><?= e($a) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="tombol tombol-abu">Terapkan</button>
    </form>
    <?php $log = $daftar; require VIEW_PATH . '/admin/_log_tabel.php'; ?>
</div>

<?php if ($jumlah_halaman > 1): ?>
    <nav class="paginasi" aria-label="Halaman">
        <?php if ($halaman > 1): ?>
            <a href="<?= url('admin/log', ['aksi' => $aksi, 'cari' => $cari, 'hal' => $halaman - 1]) ?>" class="tombol tombol-abu">Sebelumnya</a>
        <?php endif; ?>
        <span class="redup">Halaman <?= $halaman ?> dari <?= $jumlah_halaman ?></span>
        <?php if ($halaman < $jumlah_halaman): ?>
            <a href="<?= url('admin/log', ['aksi' => $aksi, 'cari' => $cari, 'hal' => $halaman + 1]) ?>" class="tombol tombol-abu">Berikutnya</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
