<?= kembali('lowongan', [], 'Semua lowongan') ?>
<div class="kepala-halaman">
    <div>
        <span class="divisi"><?= e($lowongan['divisi']) ?></span>
        <h2><?= e($lowongan['judul']) ?></h2>
        <p class="subjudul">Kuota <?= (int) $lowongan['kuota'] ?> orang · batas lamar <?= tgl($lowongan['batas_lamar']) ?></p>
    </div>
</div>

<div class="grid-dua">
    <div class="kartu">
        <h3>Deskripsi pekerjaan</h3>
        <p><?= nl2br(e($lowongan['deskripsi'] ?: 'Belum ada deskripsi.')) ?></p>
        <h3>Syarat minimal</h3>
        <table class="tabel-detail">
            <tr><th>Jurusan</th><td><?= e(Lowongan::teksJurusan($lowongan['jurusan_nama'])) ?></td></tr>
            <tr><th>IPK minimal</th><td><?= angka($lowongan['min_ipk']) ?></td></tr>
            <tr><th>Pengalaman minimal</th><td><?= (int) $lowongan['min_pengalaman'] ?> tahun</td></tr>
            <tr><th>Nilai minimal tes</th><td><?= angka($lowongan['min_tes'], 0) ?></td></tr>
        </table>
        <h3>Bobot penilaian</h3>
        <table class="tabel-detail">
            <tr><th>IPK</th><td><?= (int) $lowongan['bobot_ipk'] ?>%</td></tr>
            <tr><th>Pengalaman kerja</th><td><?= (int) $lowongan['bobot_pengalaman'] ?>%</td></tr>
            <tr><th>Nilai tes</th><td><?= (int) $lowongan['bobot_tes'] ?>%</td></tr>
            <tr><th>Nilai interview</th><td><?= (int) $lowongan['bobot_interview'] ?>%</td></tr>
        </table>
    </div>

    <div class="kartu">
        <?php if ($lamaran_saya): ?>
            <h3>Kamu sudah melamar</h3>
            <p>Tahap saat ini: <span class="<?= kelas_tahap($lamaran_saya['tahap']) ?>"><?= e($lamaran_saya['tahap']) ?></span></p>
            <a href="<?= url('lamaran/detail', ['id' => $lamaran_saya['id']]) ?>" class="tombol tombol-abu">Lihat perkembangan</a>
        <?php else: ?>
            <h3>Lamar posisi ini</h3>
            <p class="keterangan">Lengkapi sumber informasi, lalu unggah CV dan transkrip nilai.</p>
            <?php require VIEW_PATH . '/layout/_error.php'; ?>
            <?php if ($alasan): ?>
                <div class="alert alert-peringatan">Profilmu belum memenuhi syarat: <?= e(implode('; ', $alasan)) ?>. Lamaran tetap bisa dikirim, tetapi akan ditolak otomatis.</div>
            <?php else: ?>
                <div class="alert alert-sukses">Profilmu memenuhi syarat minimal posisi ini.</div>
            <?php endif; ?>
            <form method="post" action="<?= url('lamaran/kirim') ?>" enctype="multipart/form-data" class="form">
                <input type="hidden" name="lowongan_id" value="<?= (int) $lowongan['id'] ?>">
                <label>Dari mana kamu tahu lowongan ini?
                    <select name="sumber" required>
                        <?php foreach (DAFTAR_SUMBER as $s): ?>
                            <option value="<?= e($s) ?>"><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>CV (PDF, maks. 2 MB)
                    <input type="file" name="cv" accept="application/pdf,.pdf" required>
                </label>
                <label>Transkrip nilai (PDF, maks. 2 MB)
                    <input type="file" name="transkrip" accept="application/pdf,.pdf" required>
                </label>
                <p class="keterangan">Jurusan, IPK, dan pengalaman diambil dari profilmu, lalu dicocokkan HRD dengan berkas yang kamu unggah.</p>
                <div class="baris-tombol">
                    <button type="submit" class="tombol">Kirim lamaran</button>
                    <a href="<?= url('profil') ?>" class="tombol tombol-abu">Cek profil</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
