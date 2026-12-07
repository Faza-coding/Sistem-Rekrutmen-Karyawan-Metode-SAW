<div class="kepala-halaman">
    <div>
        <h2>Pengaturan</h2>
        <p class="subjudul">Berlaku untuk seluruh sistem.</p>
    </div>
</div>
<div class="kartu kartu-sempit">
    <?php require VIEW_PATH . '/layout/_error.php'; ?>
    <form method="post" class="form">
        <label>Nama perusahaan
            <input type="text" name="nama_perusahaan" maxlength="100" required value="<?= e($data['nama_perusahaan']) ?>">
        </label>
        <p class="keterangan">Tampil di navigasi, halaman masuk, dan isi pesan email atau WhatsApp ke pelamar.</p>
        <label>Batas hari lamaran tertunda
            <input type="number" name="batas_tertunda" min="1" max="60" required value="<?= e($data['batas_tertunda']) ?>">
        </label>
        <p class="keterangan">Lamaran yang tidak berpindah tahap lebih lama dari batas ini muncul di "Perlu ditindaklanjuti" pada dasbor HRD.</p>
        <button type="submit" class="tombol">Simpan pengaturan</button>
    </form>
</div>
