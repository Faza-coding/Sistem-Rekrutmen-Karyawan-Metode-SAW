<?= $id ? kembali('lowongan/detail', ['id' => $id], 'Detail lowongan') : kembali('lowongan', [], 'Semua lowongan') ?>
<div class="kepala-halaman">
    <div>
        <h2><?= $id ? 'Edit lowongan' : 'Buka lowongan' ?></h2>
        <p class="subjudul">Syarat minimal menyaring pelamar otomatis. Bobot menentukan peringkat pelamar yang lolos.</p>
    </div>
</div>

<div class="kartu kartu-sempit">
    <?php require VIEW_PATH . '/layout/_error.php'; ?>
    <form method="post" class="form">
        <label>Nama posisi
            <input type="text" name="judul" maxlength="100" required value="<?= e($data['judul']) ?>">
        </label>
        <div class="grid-dua grid-rapat">
            <label>Divisi
                <input type="text" name="divisi" maxlength="50" required value="<?= e($data['divisi']) ?>">
            </label>
            <label>Kuota (orang)
                <input type="number" name="kuota" min="1" required value="<?= e($data['kuota']) ?>">
            </label>
            <label>Batas lamar
                <input type="date" name="batas_lamar" required value="<?= e($data['batas_lamar']) ?>">
            </label>
            <label>Status
                <select name="status">
                    <option value="Buka" <?= $data['status'] === 'Buka' ? 'selected' : '' ?>>Buka</option>
                    <option value="Tutup" <?= $data['status'] === 'Tutup' ? 'selected' : '' ?>>Tutup</option>
                </select>
            </label>
        </div>
        <label>Deskripsi pekerjaan
            <textarea name="deskripsi" rows="3"><?= e($data['deskripsi']) ?></textarea>
        </label>

        <fieldset class="kelompok">
            <legend>Syarat · disaring otomatis oleh sistem</legend>
            <div class="grid-dua grid-rapat">
                <label>Nilai minimal tes (0 - 100)
                    <input type="number" name="min_tes" step="0.01" min="0" max="100" required value="<?= e($data['min_tes']) ?>">
                </label>
                <label>IPK minimal
                    <input type="number" name="min_ipk" step="0.01" min="0" max="4" required value="<?= e($data['min_ipk']) ?>">
                </label>
                <label>Pengalaman minimal (tahun)
                    <input type="number" name="min_pengalaman" min="0" max="40" required value="<?= e($data['min_pengalaman']) ?>">
                </label>
            </div>
            <div class="label-kelompok">Jurusan yang diterima <span class="keterangan">· kosongkan jika semua jurusan diterima</span></div>
            <div class="pilihan-jurusan">
                <?php foreach ($jurusan as $j): ?>
                    <label class="centang">
                        <input type="checkbox" name="jurusan_ids[]" value="<?= (int) $j['id'] ?>" <?= in_array((int) $j['id'], $data['jurusan_ids'], true) ? 'checked' : '' ?>>
                        <?= e($j['nama']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset class="kelompok" id="kelompok-bobot">
            <legend>Bobot SAW · total 100% <span id="total-bobot"></span></legend>
            <div class="grid-dua grid-rapat">
                <label>IPK (%)
                    <input type="number" name="bobot_ipk" min="0" max="100" required value="<?= e($data['bobot_ipk']) ?>">
                </label>
                <label>Pengalaman (%)
                    <input type="number" name="bobot_pengalaman" min="0" max="100" required value="<?= e($data['bobot_pengalaman']) ?>">
                </label>
                <label>Nilai tes (%)
                    <input type="number" name="bobot_tes" min="0" max="100" required value="<?= e($data['bobot_tes']) ?>">
                </label>
                <label>Nilai interview (%)
                    <input type="number" name="bobot_interview" min="0" max="100" required value="<?= e($data['bobot_interview']) ?>">
                </label>
            </div>
        </fieldset>

        <div class="baris-tombol">
            <button type="submit" class="tombol"><?= $id ? 'Simpan perubahan' : 'Buka lowongan' ?></button>
            <a href="<?= $id ? url('lowongan/detail', ['id' => $id]) : url('lowongan') ?>" class="tombol tombol-abu">Batal</a>
        </div>
    </form>
</div>

<script>
const kolomBobot = document.querySelectorAll('#kelompok-bobot input');
const labelTotal = document.getElementById('total-bobot');
function hitungTotal() {
    let total = 0;
    kolomBobot.forEach(k => total += Number(k.value) || 0);
    labelTotal.textContent = '· sekarang ' + total + '%';
    labelTotal.className = total === 100 ? 'total-pas' : 'total-salah';
}
kolomBobot.forEach(k => k.addEventListener('input', hitungTotal));
hitungTotal();
</script>
