<label>Email
    <input type="email" name="email" maxlength="100" required value="<?= e($profil['email']) ?>">
</label>
<div class="grid-dua grid-rapat">
    <label>Jenjang
        <select name="jenjang" required>
            <?php foreach (DAFTAR_JENJANG as $j): ?>
                <option value="<?= e($j) ?>" <?= $profil['jenjang'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Jurusan
        <select name="jurusan_id" required>
            <option value="">Pilih jurusan</option>
            <?php foreach ($jurusan as $j): ?>
                <option value="<?= (int) $j['id'] ?>" <?= (int) $profil['jurusan_id'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>IPK (0 - 4)
        <input type="number" name="ipk" step="0.01" min="0" max="4" required value="<?= e($profil['ipk']) ?>">
    </label>
    <label>Pengalaman kerja (tahun)
        <input type="number" name="pengalaman" min="0" max="40" required value="<?= e($profil['pengalaman']) ?>">
    </label>
</div>
<label>Nomor HP / WhatsApp
    <input type="tel" name="no_hp" maxlength="20" placeholder="081234567890" value="<?= e($profil['no_hp'] ?? '') ?>">
</label>
