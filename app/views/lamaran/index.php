<div class="kepala-halaman">
    <div>
        <h2>Lamaran saya</h2>
        <p class="subjudul">Pantau sampai tahap mana setiap lamaranmu berjalan.</p>
    </div>
    <a href="<?= url('lowongan') ?>" class="tombol">Cari lowongan</a>
</div>

<?php if (!$daftar): ?>
    <div class="kosong-awal">
        <h3>Belum ada lamaran</h3>
        <p>Lihat posisi yang sedang dibuka dan kirim lamaran pertamamu.</p>
        <a href="<?= url('lowongan') ?>" class="tombol">Lihat lowongan</a>
    </div>
<?php else: ?>
    <div class="kartu kartu-flush">
        <div class="tabel-scroll">
            <table class="tabel">
                <thead><tr><th>Posisi</th><th>Divisi</th><th>Dilamar</th><th>Tahap</th><th>Berkas</th><th>Update terakhir</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($daftar as $l): ?>
                    <tr>
                        <td><a href="<?= url('lamaran/detail', ['id' => $l['id']]) ?>"><b><?= e($l['judul']) ?></b></a></td>
                        <td class="redup"><?= e($l['divisi']) ?></td>
                        <td class="redup"><?= tgl($l['tanggal_lamar']) ?></td>
                        <td><span class="<?= kelas_tahap($l['tahap']) ?>"><?= e($l['tahap']) ?></span></td>
                        <td class="redup"><?= $l['verifikasi'] === 'Belum' ? 'Menunggu verifikasi' : 'Sudah diverifikasi' ?></td>
                        <td class="redup"><?= tgl($l['terakhir']) ?></td>
                        <td><div class="aksi"><a href="<?= url('lamaran/detail', ['id' => $l['id']]) ?>" class="link-aksi">Detail</a></div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
