<?php
$total = $hasil['total'];
$total_gugur = array_sum($hasil['gugur']);
?>
<div class="kepala-halaman">
    <div>
        <h2>Statistik rekrutmen</h2>
        <p class="subjudul">Efektivitas proses seleksi dan sumber pelamar.</p>
    </div>
    <form method="get" class="form-pilih">
        <input type="hidden" name="r" value="statistik">
        <select name="lowongan" onchange="this.form.submit()" aria-label="Pilih lowongan">
            <option value="0">Semua lowongan</option>
            <?php foreach ($lowongan as $w): ?>
                <option value="<?= (int) $w['id'] ?>" <?= $pilih === (int) $w['id'] ? 'selected' : '' ?>><?= e($w['judul']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if ($total === 0): ?>
    <div class="kosong-awal"><h3>Belum ada data</h3><p>Statistik muncul setelah ada lamaran masuk.</p></div>
<?php else: ?>

<div class="ringkasan">
    <div class="kotak-ringkasan"><span class="angka"><?= $total ?></span>Total lamaran</div>
    <div class="kotak-ringkasan"><span class="angka"><?= persen($hasil['funnel']['Diterima'], $total) ?>%</span>Tingkat penerimaan</div>
    <div class="kotak-ringkasan"><span class="angka"><?= $hasil['rata_proses'] ?? '-' ?></span>Rata-rata hari sampai keputusan</div>
    <div class="kotak-ringkasan"><span class="angka"><?= $hasil['rata_terima'] ?? '-' ?></span>Rata-rata hari sampai diterima</div>
    <div class="kotak-ringkasan"><span class="angka"><?= persen($hasil['dikoreksi'], $hasil['diverifikasi']) ?>%</span>Data dikoreksi saat verifikasi</div>
</div>

<div class="grid-dua">
    <div class="kartu">
        <h3>Funnel seleksi</h3>
        <p class="keterangan">Jumlah lamaran yang pernah mencapai setiap tahap, dihitung dari riwayat.</p>
        <?php foreach ($hasil['funnel'] as $nama => $jml): ?>
            <div class="funnel-baris">
                <div class="funnel-label"><?= e($nama) ?></div>
                <div class="funnel-bar"><div class="funnel-isi" style="width: <?= persen($jml, $total) ?>%"></div></div>
                <div class="funnel-angka"><?= $jml ?> · <?= persen($jml, $total) ?>%</div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="kartu">
        <h3>Tahap pelamar gugur</h3>
        <p class="keterangan">Dari <?= $total_gugur ?> pelamar yang ditolak, di tahap mana mereka berhenti.</p>
        <?php foreach ($hasil['gugur'] as $nama => $jml): ?>
            <div class="funnel-baris">
                <div class="funnel-label"><?= e($nama) ?></div>
                <div class="funnel-bar"><div class="funnel-isi funnel-merah" style="width: <?= persen($jml, $total_gugur) ?>%"></div></div>
                <div class="funnel-angka"><?= $jml ?> · <?= persen($jml, $total_gugur) ?>%</div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="kartu kartu-flush">
    <div class="kepala-kartu">
        <div>
            <h3>Efektivitas sumber pelamar</h3>
            <?php $terbaik = array_key_first($hasil['per_sumber']); $t = $hasil['per_sumber'][$terbaik]; ?>
            <p class="keterangan">
                Sumber terbaik: <b><?= e($terbaik) ?></b>, <?= persen($t['interview'], $t['total']) ?>% pelamarnya lolos sampai interview.
                Jika seri, diurutkan berdasarkan persentase diterima, lalu jumlah pelamar.
            </p>
        </div>
    </div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead><tr><th>Sumber</th><th>Pelamar</th><th>Sampai interview</th><th>Diterima</th></tr></thead>
            <tbody>
            <?php foreach ($hasil['per_sumber'] as $nama => $s): ?>
                <tr>
                    <td><b><?= e($nama) ?></b></td>
                    <td><?= $s['total'] ?></td>
                    <td><?= $s['interview'] ?> · <?= persen($s['interview'], $s['total']) ?>%</td>
                    <td><?= $s['diterima'] ?> · <?= persen($s['diterima'], $s['total']) ?>%</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>
