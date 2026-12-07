<div class="kepala-halaman">
    <div>
        <h2>Dasbor admin</h2>
        <p class="subjudul">Kondisi sistem <?= e(NAMA_SISTEM) ?> untuk <?= e(pengaturan('nama_perusahaan')) ?>.</p>
    </div>
    <a href="<?= url('admin/pengguna/tambah') ?>" class="tombol">Tambah akun HRD</a>
</div>

<div class="ringkasan">
    <div class="kotak-ringkasan"><span class="angka"><?= $pengguna['hrd'] ?></span>Akun HRD</div>
    <div class="kotak-ringkasan"><span class="angka"><?= $pengguna['pelamar'] ?></span>Akun pelamar</div>
    <div class="kotak-ringkasan"><span class="angka"><?= $pengguna['nonaktif'] ?></span>Akun nonaktif</div>
    <div class="kotak-ringkasan"><span class="angka"><?= $lowongan ?></span>Lowongan</div>
    <div class="kotak-ringkasan"><span class="angka"><?= $lamaran ?></span>Lamaran</div>
</div>

<div class="grid-dua">
    <div class="kartu">
        <h3>Penyimpanan berkas</h3>
        <p class="keterangan">CV dan transkrip yang diunggah pelamar.</p>
        <table class="tabel-detail">
            <tr><th>Jumlah berkas</th><td><?= $berkas['jumlah'] ?> file PDF</td></tr>
            <tr><th>Total ukuran</th><td><?= angka($berkas['mb']) ?> MB</td></tr>
            <tr><th>Batas per file</th><td><?= MAKS_UKURAN_BERKAS / 1048576 ?> MB</td></tr>
        </table>
    </div>
    <div class="kartu">
        <h3>Data master</h3>
        <p class="keterangan">Pengaturan yang dipakai HRD dan pelamar.</p>
        <table class="tabel-detail">
            <tr><th>Nama perusahaan</th><td><?= e(pengaturan('nama_perusahaan')) ?></td></tr>
            <tr><th>Daftar jurusan</th><td><?= $jurusan ?> jurusan</td></tr>
            <tr><th>Batas tertunda</th><td><?= (int) pengaturan('batas_tertunda') ?> hari</td></tr>
        </table>
        <div class="baris-tombol">
            <a href="<?= url('admin/jurusan') ?>" class="tombol tombol-abu">Kelola jurusan</a>
            <a href="<?= url('admin/pengaturan') ?>" class="tombol tombol-abu">Pengaturan</a>
        </div>
    </div>
</div>

<div class="kartu kartu-flush">
    <div class="kepala-kartu kepala-kartu-baris">
        <h3>Aktivitas terbaru</h3>
        <a href="<?= url('admin/log') ?>" class="link-aksi">Lihat semua</a>
    </div>
    <?php $log = $aktivitas; require VIEW_PATH . '/admin/_log_tabel.php'; ?>
</div>
