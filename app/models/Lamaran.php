<?php
class Lamaran extends Model
{
    public function cari(int $id): ?array
    {
        return $this->satu(
            'SELECT l.*, u.nama, p.email, p.no_hp, j.nama AS jurusan, w.judul, w.divisi, w.kuota, w.min_tes
             FROM lamaran l
             JOIN users u ON u.id = l.pelamar_id
             JOIN profil_pelamar p ON p.user_id = l.pelamar_id
             JOIN jurusan j ON j.id = l.jurusan_id
             JOIN lowongan w ON w.id = l.lowongan_id
             WHERE l.id = ?',
            'i', [$id]
        );
    }

    public function milikPelamar(int $user_id): array
    {
        return $this->semua(
            'SELECT l.id, l.tahap, l.tanggal_lamar, l.verifikasi, w.judul, w.divisi, MAX(r.tanggal) AS terakhir
             FROM lamaran l
             JOIN lowongan w ON w.id = l.lowongan_id
             JOIN riwayat_tahap r ON r.lamaran_id = l.id
             WHERE l.pelamar_id = ?
             GROUP BY l.id, l.tahap, l.tanggal_lamar, l.verifikasi, w.judul, w.divisi
             ORDER BY l.tanggal_lamar DESC, l.id DESC',
            'i', [$user_id]
        );
    }

    public function lamaranPelamarDi(int $lowongan_id, int $user_id): ?array
    {
        return $this->satu('SELECT id, tahap FROM lamaran WHERE lowongan_id = ? AND pelamar_id = ?',
            'ii', [$lowongan_id, $user_id]);
    }

    public function riwayat(int $id): array
    {
        return $this->semua('SELECT * FROM riwayat_tahap WHERE lamaran_id = ? ORDER BY tanggal, id', 'i', [$id]);
    }

    public function kirim(array $lowongan, int $user_id, string $sumber, array $profil, string $cv, string $transkrip): array
    {
        $alasan = Screening::cek($profil, $lowongan);
        $tahap = $alasan ? 'Ditolak' : 'Seleksi Berkas';
        $hari_ini = date('Y-m-d');

        $this->db->begin_transaction();
        try {
            $this->jalankan(
                'INSERT INTO lamaran (lowongan_id, pelamar_id, sumber, tahap, jenjang, jurusan_id, ipk, pengalaman,
                 file_cv, file_transkrip, tanggal_lamar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                'iisssidisss', [(int) $lowongan['id'], $user_id, $sumber, $tahap, $profil['jenjang'], (int) $profil['jurusan_id'],
                    (float) $profil['ipk'], (int) $profil['pengalaman'], $cv, $transkrip, $hari_ini]
            );
            $id = $this->db->insert_id;

            $this->catatRiwayat($id, 'Seleksi Berkas', $hari_ini, $alasan ? null : 'Lolos screening otomatis');
            if ($alasan) {
                $this->catatRiwayat($id, 'Ditolak', $hari_ini, 'Otomatis: ' . implode('; ', $alasan));
            }

            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollback();
            throw $ex;
        }

        return [$id, $alasan];
    }

    public function ubahTahap(int $id, string $tahap, ?string $keterangan): void
    {
        $this->db->begin_transaction();
        try {
            $this->jalankan('UPDATE lamaran SET tahap = ? WHERE id = ?', 'si', [$tahap, $id]);
            $this->catatRiwayat($id, $tahap, date('Y-m-d'), $keterangan);
            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollback();
            throw $ex;
        }
    }

    public function simpanNilai(array $lamaran, array $lowongan, ?float $tes, ?float $interview): ?string
    {
        $alasan = null;
        if ($lamaran['tahap'] === 'Tes' && $tes !== null) {
            $alasan = Screening::cekNilaiTes($tes, $lowongan);
        }

        $this->db->begin_transaction();
        try {
            $this->jalankan('UPDATE lamaran SET nilai_tes = ?, nilai_interview = ? WHERE id = ?', 'ddi',
                [$tes, $interview, (int) $lamaran['id']]);
            if ($alasan) {
                $this->jalankan("UPDATE lamaran SET tahap = 'Ditolak' WHERE id = ?", 'i', [(int) $lamaran['id']]);
                $this->catatRiwayat((int) $lamaran['id'], 'Ditolak', date('Y-m-d'), 'Otomatis: ' . $alasan);
            }
            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollback();
            throw $ex;
        }
        return $alasan;
    }

    public function simpanVerifikasi(array $lamaran, array $lowongan, array $data, ?string $catatan): array
    {
        $sama = abs($data['ipk'] - (float) $lamaran['ipk']) < 0.001
            && $data['pengalaman'] === (int) $lamaran['pengalaman']
            && $data['jurusan_id'] === (int) $lamaran['jurusan_id']
            && $data['jenjang'] === $lamaran['jenjang'];
        $status = $sama ? 'Sesuai' : 'Dikoreksi';
        $alasan = Screening::cek($data, $lowongan);

        $this->db->begin_transaction();
        try {
            $this->jalankan(
                'UPDATE lamaran SET jenjang = ?, jurusan_id = ?, ipk = ?, pengalaman = ?, verifikasi = ?, catatan_verifikasi = ?
                 WHERE id = ?',
                'sidissi', [$data['jenjang'], $data['jurusan_id'], $data['ipk'], $data['pengalaman'], $status, $catatan,
                    (int) $lamaran['id']]
            );
            if ($alasan) {
                $this->jalankan("UPDATE lamaran SET tahap = 'Ditolak' WHERE id = ?", 'i', [(int) $lamaran['id']]);
                $this->catatRiwayat((int) $lamaran['id'], 'Ditolak', date('Y-m-d'),
                    'Otomatis setelah verifikasi: ' . implode('; ', $alasan));
            }
            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollback();
            throw $ex;
        }

        return [$status, $alasan];
    }

    public function kandidatAktif(int $lowongan_id): array
    {
        return $this->semua(
            "SELECT l.id, l.tahap, l.jenjang, l.ipk, l.pengalaman, l.nilai_tes, l.nilai_interview, l.verifikasi, u.nama,
                    j.nama AS jurusan
             FROM lamaran l
             JOIN users u ON u.id = l.pelamar_id
             JOIN jurusan j ON j.id = l.jurusan_id
             WHERE l.lowongan_id = ? AND l.tahap <> 'Ditolak'",
            'i', [$lowongan_id]
        );
    }

    public function ditolak(int $lowongan_id): array
    {
        return $this->semua(
            "SELECT l.id, u.nama, l.sumber, l.tanggal_lamar, MAX(r.keterangan) AS alasan
             FROM lamaran l
             JOIN users u ON u.id = l.pelamar_id
             LEFT JOIN riwayat_tahap r ON r.lamaran_id = l.id AND r.tahap = 'Ditolak'
             WHERE l.lowongan_id = ? AND l.tahap = 'Ditolak'
             GROUP BY l.id, u.nama, l.sumber, l.tanggal_lamar
             ORDER BY u.nama",
            'i', [$lowongan_id]
        );
    }

    public function jumlahDiterima(int $lowongan_id): int
    {
        return (int) $this->satu("SELECT COUNT(*) AS jml FROM lamaran WHERE lowongan_id = ? AND tahap = 'Diterima'",
            'i', [$lowongan_id])['jml'];
    }

    public function tertunda(): array
    {
        return $this->semua(
            "SELECT l.id, l.tahap, u.nama, w.judul, DATEDIFF(CURDATE(), MAX(r.tanggal)) AS hari
             FROM lamaran l
             JOIN users u ON u.id = l.pelamar_id
             JOIN lowongan w ON w.id = l.lowongan_id
             JOIN riwayat_tahap r ON r.lamaran_id = l.id
             WHERE l.tahap IN ('Seleksi Berkas', 'Tes', 'Interview')
             GROUP BY l.id, l.tahap, u.nama, w.judul
             HAVING hari > ?
             ORDER BY hari DESC",
            'i', [(int) pengaturan('batas_tertunda')]
        );
    }

    public function ringkasan(): array
    {
        return $this->satu(
            "SELECT
                (SELECT COUNT(*) FROM lowongan WHERE status = 'Buka' AND batas_lamar >= CURDATE()) AS lowongan_buka,
                (SELECT COUNT(*) FROM lamaran) AS total,
                (SELECT COUNT(*) FROM lamaran WHERE tahap IN ('Seleksi Berkas', 'Tes', 'Interview')) AS proses,
                (SELECT COUNT(*) FROM lamaran WHERE tahap = 'Seleksi Berkas' AND verifikasi = 'Belum') AS belum_verifikasi,
                (SELECT COUNT(*) FROM lamaran WHERE tahap = 'Diterima') AS diterima"
        );
    }

    public function dataStatistik(int $lowongan_id): array
    {
        return $this->semua(
            "SELECT l.id, l.sumber, l.tahap, l.tanggal_lamar, l.verifikasi,
                    MAX(CASE r.tahap WHEN 'Tes' THEN 2 WHEN 'Interview' THEN 3 WHEN 'Diterima' THEN 4 ELSE 1 END) AS tahap_maks,
                    MAX(CASE WHEN r.tahap IN ('Diterima', 'Ditolak') THEN r.tanggal END) AS tanggal_keputusan
             FROM lamaran l
             JOIN riwayat_tahap r ON r.lamaran_id = l.id
             WHERE (? = 0 OR l.lowongan_id = ?)
             GROUP BY l.id, l.sumber, l.tahap, l.tanggal_lamar, l.verifikasi",
            'ii', [$lowongan_id, $lowongan_id]
        );
    }

    private function catatRiwayat(int $id, string $tahap, string $tanggal, ?string $keterangan): void
    {
        $this->jalankan('INSERT INTO riwayat_tahap (lamaran_id, tahap, tanggal, keterangan) VALUES (?, ?, ?, ?)',
            'isss', [$id, $tahap, $tanggal, $keterangan]);
    }
}
