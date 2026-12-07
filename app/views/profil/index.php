<div class="kepala-halaman">
    <div>
        <h2>Profil</h2>
        <p class="subjudul">Data ini dipakai saat kamu mengirim lamaran berikutnya.</p>
    </div>
</div>
<div class="kartu kartu-sempit">
    <p class="keterangan">Mengubah profil tidak memengaruhi lamaran yang sudah terkirim. Lamaran memakai data saat dikirim, lalu diverifikasi HRD dengan transkrip dan CV.</p>
    <?php require VIEW_PATH . '/layout/_error.php'; ?>
    <form method="post" class="form">
        <?php require VIEW_PATH . '/profil/_form.php'; ?>
        <button type="submit" class="tombol">Simpan profil</button>
    </form>
</div>
