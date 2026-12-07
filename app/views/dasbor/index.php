<div class="kepala-halaman">
    <div>
        <h2>Dasbor rekrutmen</h2>
        <p class="subjudul">Ringkasan proses seleksi yang sedang berjalan.</p>
    </div>
    <a href="<?= url('lowongan/form') ?>" class="tombol">Buka lowongan</a>
</div>

<div class="ringkasan">
    <div class="kotak-ringkasan"><span class="angka"><?= (int) $ringkas['lowongan_buka'] ?></span>Lowongan dibuka</div>
    <div class="kotak-ringkasan"><span class="angka"><?= (int) $ringkas['total'] ?></span>Total lamaran</div>
    <div class="kotak-ringkasan"><span class="angka"><?= (int) $ringkas['proses'] ?></span>Dalam proses</div>
    <div class="kotak-ringkasan"><span class="angka"><?= (int) $ringkas['belum_verifikasi'] ?></span>Menunggu verifikasi</div>
    <div class="kotak-ringkasan"><span class="angka"><?= (int) $ringkas['diterima'] ?></span>Diterima</div>
</div>

<div class="kartu">
    <h3>Perlu ditindaklanjuti</h3>
    <p class="keterangan">Lamaran yang lebih dari <?= (int) pengaturan('batas_tertunda') ?> hari belum dipindah ke tahap berikutnya.</p>
    <?php if (!$tertunda): ?>
        <p class="subjudul">Tidak ada lamaran yang tertunda.</p>
    <?php else: ?>
        <ul class="daftar-pengingat">
            <?php foreach ($tertunda as $t): ?>
                <li class="pengingat-jadwal">
                    <a href="<?= url('lamaran/detail', ['id' => $t['id']]) ?>">
                        <b><?= e($t['nama']) ?></b> · <?= e($t['judul']) ?> · tahap <?= e($t['tahap']) ?> sejak <?= (int) $t['hari'] ?> hari lalu
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<div class="kartu kartu-flush">
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr><th>Lowongan dibuka</th><th>Divisi</th><th>Batas lamar</th><th>Pelamar</th><th>Dalam proses</th><th>Diterima / kuota</th></tr>
            </thead>
            <tbody>
            <?php if (!$lowongan): ?>
                <tr><td colspan="6" class="kosong">Belum ada lowongan yang dibuka.</td></tr>
            <?php endif; ?>
            <?php foreach ($lowongan as $w): ?>
                <tr>
                    <td><a href="<?= url('lowongan/detail', ['id' => $w['id']]) ?>"><b><?= e($w['judul']) ?></b></a></td>
                    <td class="redup"><?= e($w['divisi']) ?></td>
                    <td class="redup"><?= tgl($w['batas_lamar']) ?></td>
                    <td><?= (int) $w['pelamar'] ?></td>
                    <td><?= (int) $w['proses'] ?></td>
                    <td><?= (int) $w['diterima'] ?> / <?= (int) $w['kuota'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
