<?php $total_pelamar = count($saw['kandidat']) + count($ditolak); ?>
<?= kembali('lowongan', [], 'Semua lowongan') ?>
<div class="kepala-halaman">
    <div>
        <span class="divisi"><?= e($lowongan['divisi']) ?></span>
        <h2><?= e($lowongan['judul']) ?></h2>
        <p class="subjudul">
            Kuota <?= (int) $lowongan['kuota'] ?> orang · batas lamar <?= tgl($lowongan['batas_lamar']) ?> ·
            <?= Lowongan::bisaDilamar($lowongan) ? 'dibuka' : 'ditutup' ?>
        </p>
        <p class="subjudul">
            Syarat: <?= e(Lowongan::teksJurusan($lowongan['jurusan_nama'])) ?> · IPK ≥ <?= angka($lowongan['min_ipk']) ?> ·
            pengalaman ≥ <?= (int) $lowongan['min_pengalaman'] ?> th · nilai tes ≥ <?= angka($lowongan['min_tes'], 0) ?>
        </p>
    </div>
    <a href="<?= url('lowongan/form', ['id' => $lowongan['id']]) ?>" class="tombol tombol-abu">Edit lowongan</a>
</div>

<div class="ringkasan">
    <div class="kotak-ringkasan"><span class="angka"><?= $total_pelamar ?></span>Total pelamar</div>
    <div class="kotak-ringkasan"><span class="angka"><?= count($saw['kandidat']) ?></span>Masih dinilai</div>
    <div class="kotak-ringkasan"><span class="angka"><?= count($ditolak) ?></span>Ditolak</div>
    <div class="kotak-ringkasan"><span class="angka"><?= $diterima ?> / <?= (int) $lowongan['kuota'] ?></span>Diterima / kuota</div>
</div>

<div class="kartu kartu-flush">
    <div class="kepala-kartu">
        <div>
            <h3>Peringkat pelamar (SAW)</h3>
            <p class="keterangan">
                Bobot IPK <?= (int) $lowongan['bobot_ipk'] ?>% · pengalaman <?= (int) $lowongan['bobot_pengalaman'] ?>% ·
                tes <?= (int) $lowongan['bobot_tes'] ?>% · interview <?= (int) $lowongan['bobot_interview'] ?>%.
                <?= (int) $lowongan['kuota'] ?> peringkat teratas ditandai direkomendasikan.
            </p>
        </div>
    </div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr><th>#</th><th>Pelamar</th><th>Tahap</th><th>IPK</th><th>Pengalaman</th><th>Tes</th><th>Interview</th><th>Skor</th><th></th></tr>
            </thead>
            <tbody>
            <?php if (!$saw['kandidat']): ?>
                <tr><td colspan="9" class="kosong">Belum ada pelamar yang dinilai.</td></tr>
            <?php endif; ?>
            <?php foreach ($saw['kandidat'] as $k): ?>
                <tr class="<?= $k['rekomendasi'] ? 'baris-rekomendasi' : '' ?>">
                    <td class="redup"><?= $k['peringkat'] ?></td>
                    <td class="sel-nama">
                        <a href="<?= url('lamaran/detail', ['id' => $k['id']]) ?>"><b><?= e($k['nama']) ?></b></a>
                        <span class="sub-nama"><?= e($k['jenjang'] . ' ' . $k['jurusan']) ?></span>
                        <span class="label-baris">
                            <?php if ($k['rekomendasi']): ?><span class="label-rekomendasi">Direkomendasikan</span><?php endif; ?>
                            <?php if ($k['verifikasi'] === 'Belum'): ?><span class="label-belum">Belum diverifikasi</span><?php endif; ?>
                            <?php if ($k['verifikasi'] === 'Dikoreksi'): ?><span class="label-koreksi">Data dikoreksi</span><?php endif; ?>
                            <?php if (!$k['lengkap']): ?><span class="label-belum">Nilai belum lengkap</span><?php endif; ?>
                        </span>
                    </td>
                    <td><span class="<?= kelas_tahap($k['tahap']) ?>"><?= e($k['tahap']) ?></span></td>
                    <td><?= angka($k['ipk']) ?></td>
                    <td><?= (int) $k['pengalaman'] ?> th</td>
                    <td><?= angka($k['nilai_tes'], 0) ?></td>
                    <td><?= angka($k['nilai_interview'], 0) ?></td>
                    <td><b><?= angka($k['skor']) ?></b></td>
                    <td><div class="aksi"><a href="<?= url('lamaran/detail', ['id' => $k['id']]) ?>" class="link-aksi">Proses</a></div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($saw['kandidat']): ?>
<details class="kartu rincian-saw">
    <summary>Rincian perhitungan SAW</summary>

    <h4>1. Bobot dan nilai maksimum</h4>
    <p class="keterangan">Semua kriteria bersifat benefit, makin besar makin baik. Nilai pelamar dibagi nilai maksimum di antara pelamar lowongan ini.</p>
    <div class="tabel-scroll">
        <table class="tabel tabel-kecil">
            <thead><tr><th>Kriteria</th><th>Bobot (w)</th><th>Nilai maksimum</th></tr></thead>
            <tbody>
            <?php foreach (KRITERIA as $kode => $nama): ?>
                <tr><td><?= e($nama) ?></td><td><?= angka($saw['bobot'][$kode]) ?></td><td><?= angka($saw['maks'][$kode]) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h4>2. Normalisasi: r = nilai ÷ nilai maksimum</h4>
    <div class="tabel-scroll">
        <table class="tabel tabel-kecil">
            <thead><tr><th>Pelamar</th><?php foreach (KRITERIA as $nama): ?><th>r <?= e($nama) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php foreach ($saw['kandidat'] as $k): ?>
                <tr>
                    <td><?= e($k['nama']) ?></td>
                    <?php foreach (KRITERIA as $kode => $nama): ?><td><?= angka($k['normal'][$kode], 3) ?></td><?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h4>3. Skor akhir: V = Σ (w × r) × 100</h4>
    <div class="tabel-scroll">
        <table class="tabel tabel-kecil">
            <thead><tr><th>Pelamar</th><th>Perhitungan</th><th>Skor</th></tr></thead>
            <tbody>
            <?php foreach ($saw['kandidat'] as $k): ?>
                <?php
                $suku = [];
                foreach (KRITERIA as $kode => $nama) {
                    $suku[] = angka($saw['bobot'][$kode]) . '×' . angka($k['normal'][$kode], 3);
                }
                ?>
                <tr>
                    <td><?= e($k['nama']) ?></td>
                    <td class="redup rumus">(<?= implode(' + ', $suku) ?>) × 100</td>
                    <td><b><?= angka($k['skor']) ?></b></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="keterangan">Nilai yang belum diisi dihitung 0, sehingga peringkat bersifat sementara sampai semua pelamar selesai interview.</p>
</details>
<?php endif; ?>

<?php if ($ditolak): ?>
<div class="kartu kartu-flush">
    <div class="kepala-kartu"><h3>Pelamar ditolak</h3></div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead><tr><th>Pelamar</th><th>Alasan</th><th>Sumber</th><th>Tanggal lamar</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($ditolak as $d): ?>
                <tr>
                    <td><b><?= e($d['nama']) ?></b></td>
                    <td class="redup"><?= e($d['alasan'] ?: '-') ?></td>
                    <td class="redup"><?= e($d['sumber']) ?></td>
                    <td class="redup"><?= tgl($d['tanggal_lamar']) ?></td>
                    <td><div class="aksi"><a href="<?= url('lamaran/detail', ['id' => $d['id']]) ?>" class="link-aksi">Detail</a></div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
