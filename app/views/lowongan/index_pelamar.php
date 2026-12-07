<div class="kepala-halaman">
    <div>
        <h2>Lowongan</h2>
        <p class="subjudul">Posisi yang sedang dibuka di <?= e(pengaturan('nama_perusahaan')) ?>.</p>
    </div>
</div>

<p class="keterangan petunjuk">Pilih salah satu lowongan, lalu unggah CV dan transkrip nilai (PDF) di form lamaran.</p>

<?php if (!$daftar): ?>
    <div class="kosong-awal"><h3>Belum ada lowongan</h3><p>Saat ini belum ada posisi yang dibuka.</p></div>
<?php endif; ?>

<div class="daftar-lowongan">
    <?php foreach ($daftar as $w): ?>
        <a class="kartu kartu-lowongan" href="<?= url('lowongan/detail', ['id' => $w['id']]) ?>">
            <div>
                <span class="divisi"><?= e($w['divisi']) ?></span>
                <h3><?= e($w['judul']) ?></h3>
                <p class="subjudul">
                    <?= e(Lowongan::teksJurusan($jurusan[(int) $w['id']] ?? [])) ?>
                </p>
                <p class="subjudul">
                    Kuota <?= (int) $w['kuota'] ?> orang · IPK ≥ <?= angka($w['min_ipk']) ?> ·
                    pengalaman ≥ <?= (int) $w['min_pengalaman'] ?> th · lamar sebelum <?= tgl($w['batas_lamar']) ?>
                </p>
            </div>
            <?php if ($w['tahap_saya']): ?>
                <span class="<?= kelas_tahap($w['tahap_saya']) ?>">Sudah melamar · <?= e($w['tahap_saya']) ?></span>
            <?php else: ?>
                <span class="tombol tombol-abu">Lihat &amp; lamar</span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>
