<?php $id = (int) $lamaran['id']; ?>
<?= is_hrd()
    ? kembali('lowongan/detail', ['id' => $lamaran['lowongan_id']], 'Peringkat pelamar ' . $lamaran['judul'])
    : kembali('lamaran', [], 'Lamaran saya') ?>
<div class="kepala-halaman">
    <div>
        <span class="divisi">
            <?php if (is_hrd()): ?>
                <a href="<?= url('lowongan/detail', ['id' => $lamaran['lowongan_id']]) ?>"><?= e($lamaran['judul']) ?></a>
            <?php else: ?>
                <?= e($lamaran['divisi']) ?>
            <?php endif; ?>
        </span>
        <h2><?= is_hrd() ? e($lamaran['nama']) : e($lamaran['judul']) ?></h2>
        <p class="subjudul">Melamar <?= tgl($lamaran['tanggal_lamar']) ?> · lewat <?= e($lamaran['sumber']) ?></p>
    </div>
    <span class="<?= kelas_tahap($lamaran['tahap']) ?> badge-besar"><?= e($lamaran['tahap']) ?></span>
</div>

<?php require VIEW_PATH . '/layout/_error.php'; ?>

<div class="grid-dua">
    <div>
        <div class="kartu">
            <h3><?= is_hrd() ? 'Data pelamar' : 'Data lamaran' ?></h3>
            <table class="tabel-detail">
                <tr><th>Pendidikan</th><td><?= e($lamaran['jenjang'] . ' ' . $lamaran['jurusan']) ?></td></tr>
                <tr><th>IPK</th><td><?= angka($lamaran['ipk']) ?></td></tr>
                <tr><th>Pengalaman</th><td><?= (int) $lamaran['pengalaman'] ?> tahun</td></tr>
                <tr><th>Status data</th><td>
                    <?php if ($lamaran['verifikasi'] === 'Belum'): ?>
                        <span class="badge badge-tes">Belum diverifikasi</span>
                    <?php elseif ($lamaran['verifikasi'] === 'Sesuai'): ?>
                        <span class="badge badge-diterima">Sesuai dokumen</span>
                    <?php else: ?>
                        <span class="badge badge-ditolak">Dikoreksi HRD</span>
                    <?php endif; ?>
                </td></tr>
                <?php if ($lamaran['catatan_verifikasi']): ?>
                    <tr><th>Catatan verifikasi</th><td><?= e($lamaran['catatan_verifikasi']) ?></td></tr>
                <?php endif; ?>
                <?php if (is_hrd()): ?>
                    <tr><th>Nilai tes</th><td><?= angka($lamaran['nilai_tes'], 0) ?></td></tr>
                    <tr><th>Nilai interview</th><td><?= angka($lamaran['nilai_interview'], 0) ?></td></tr>
                    <?php if ($posisi_saw): ?>
                        <tr><th>Skor SAW</th><td><b><?= angka($posisi_saw['skor']) ?></b> · peringkat <?= $posisi_saw['peringkat'] ?> dari <?= $posisi_saw['total'] ?></td></tr>
                    <?php endif; ?>
                <?php endif; ?>
            </table>
            <div class="berkas">
                <a href="<?= url('berkas', ['id' => $id, 'jenis' => 'cv']) ?>" target="_blank" rel="noopener" class="tombol tombol-abu">Buka CV</a>
                <a href="<?= url('berkas', ['id' => $id, 'jenis' => 'transkrip']) ?>" target="_blank" rel="noopener" class="tombol tombol-abu">Buka transkrip</a>
            </div>
        </div>

        <?php if (is_hrd() && $lamaran['tahap'] === 'Seleksi Berkas'): ?>
            <div class="kartu">
                <h3>Verifikasi berkas</h3>
                <p class="keterangan">Cocokkan data pelamar dengan transkrip dan CV. Jika berbeda, isi data yang benar. Sistem akan menyaring ulang dengan syarat lowongan: <?= e(Lowongan::teksJurusan($lowongan['jurusan_nama'])) ?>, IPK ≥ <?= angka($lowongan['min_ipk']) ?>, pengalaman ≥ <?= (int) $lowongan['min_pengalaman'] ?> th.</p>
                <form method="post" action="<?= url('lamaran/verifikasi', ['id' => $id]) ?>" class="form">
                    <div class="grid-dua grid-rapat">
                        <label>Jenjang sesuai ijazah
                            <select name="jenjang">
                                <?php foreach (DAFTAR_JENJANG as $j): ?>
                                    <option value="<?= e($j) ?>" <?= $lamaran['jenjang'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>Jurusan sesuai transkrip
                            <select name="jurusan_id">
                                <?php foreach ($jurusan as $j): ?>
                                    <option value="<?= (int) $j['id'] ?>" <?= (int) $lamaran['jurusan_id'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>IPK sesuai transkrip
                            <input type="number" name="ipk" step="0.01" min="0" max="4" required value="<?= e($lamaran['ipk']) ?>">
                        </label>
                        <label>Pengalaman sesuai CV (tahun)
                            <input type="number" name="pengalaman" min="0" max="40" required value="<?= (int) $lamaran['pengalaman'] ?>">
                        </label>
                    </div>
                    <label>Catatan
                        <input type="text" name="catatan" maxlength="255" placeholder="mis. Transkrip sesuai" value="<?= e($lamaran['catatan_verifikasi']) ?>">
                    </label>
                    <button type="submit" class="tombol">Simpan verifikasi</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (is_hrd() && !$final): ?>
            <div class="kartu">
                <h3>Input nilai</h3>
                <p class="keterangan">Batas minimal nilai tes <?= angka($lamaran['min_tes'], 0) ?>. Jika nilai tes di bawah batas saat pelamar di tahap Tes, sistem otomatis menolak.</p>
                <form method="post" action="<?= url('lamaran/nilai', ['id' => $id]) ?>" class="form">
                    <div class="grid-dua grid-rapat">
                        <label>Nilai tes (0 - 100)
                            <input type="number" name="nilai_tes" step="0.01" min="0" max="100" value="<?= e($lamaran['nilai_tes']) ?>">
                        </label>
                        <label>Nilai interview (0 - 100)
                            <input type="number" name="nilai_interview" step="0.01" min="0" max="100" value="<?= e($lamaran['nilai_interview']) ?>">
                        </label>
                    </div>
                    <button type="submit" class="tombol tombol-abu">Simpan nilai</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (is_hrd()): ?>
            <?php $link_wa = Pesan::linkWhatsApp($lamaran['no_hp'], $pesan); ?>
            <div class="kartu">
                <h3>Hubungi pelamar</h3>
                <table class="tabel-detail">
                    <tr><th>Email</th><td><?= e($lamaran['email']) ?></td></tr>
                    <tr><th>Nomor HP</th><td><?= e($lamaran['no_hp'] ?: '-') ?></td></tr>
                </table>
                <p class="keterangan">Pesan disusun otomatis sesuai tahap <b><?= e($lamaran['tahap']) ?></b>. Isi pesan bisa diubah sebelum dikirim.</p>
                <div class="pratinjau-pesan"><?= nl2br(e($pesan['isi'])) ?></div>
                <div class="baris-tombol">
                    <a href="<?= e(Pesan::linkEmail($lamaran['email'], $pesan)) ?>" class="tombol">Kirim email</a>
                    <?php if ($link_wa): ?>
                        <a href="<?= e($link_wa) ?>" target="_blank" rel="noopener" class="tombol tombol-abu">Kirim WhatsApp</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!is_hrd()): ?>
            <div class="kartu">
                <h3>Status lamaran</h3>
                <p>
                    <?php if ($lamaran['tahap'] === 'Diterima'): ?>
                        Selamat, kamu diterima. Tim HRD akan menghubungimu untuk langkah selanjutnya.
                    <?php elseif ($lamaran['tahap'] === 'Ditolak'): ?>
                        Lamaranmu belum berhasil untuk posisi ini. Alasannya tercatat di riwayat tahap.
                    <?php else: ?>
                        Lamaranmu sedang di tahap <b><?= e($lamaran['tahap']) ?></b>. Perkembangan berikutnya akan muncul di riwayat.
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <div class="kartu">
        <?php if (is_hrd()): ?>
            <h3>Ubah tahap</h3>
            <?php if ($final): ?>
                <p class="keterangan">Lamaran ini sudah final (<?= e($lamaran['tahap']) ?>).</p>
            <?php else: ?>
                <?php if ($lamaran['verifikasi'] === 'Belum'): ?>
                    <p class="keterangan">Pelamar baru bisa dipindah ke tahap Tes setelah berkasnya diverifikasi.</p>
                <?php endif; ?>
                <form method="post" action="<?= url('lamaran/tahap', ['id' => $id]) ?>" class="form">
                    <label>Pindahkan ke
                        <select name="tahap">
                            <?php foreach ($pilihan_tahap as $t): ?>
                                <option value="<?= e($t) ?>"><?= e($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Keterangan
                        <input type="text" name="keterangan" maxlength="255" placeholder="mis. Lolos seleksi berkas">
                    </label>
                    <button type="submit" class="tombol">Simpan tahap</button>
                </form>
            <?php endif; ?>
            <hr class="pemisah">
        <?php endif; ?>

        <h3>Riwayat tahap</h3>
        <ol class="timeline">
            <?php foreach ($riwayat as $r): ?>
                <li>
                    <span class="<?= kelas_tahap($r['tahap']) ?>"><?= e($r['tahap']) ?></span>
                    <span class="tanggal"><?= tgl($r['tanggal']) ?></span>
                    <?php if ($r['keterangan']): ?>
                        <div class="ket"><?= e($r['keterangan']) ?></div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</div>
