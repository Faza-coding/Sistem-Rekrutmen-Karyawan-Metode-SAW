<?php
class Lowongan extends Model
{
    public const KOLOM = ['judul', 'divisi', 'deskripsi', 'kuota', 'batas_lamar', 'status', 'min_ipk', 'min_pengalaman',
        'min_tes', 'bobot_ipk', 'bobot_pengalaman', 'bobot_tes', 'bobot_interview'];

    public function cari(int $id): ?array
    {
        $lowongan = $this->satu('SELECT * FROM lowongan WHERE id = ?', 'i', [$id]);
        if (!$lowongan) {
            return null;
        }
        $jurusan = $this->semua(
            'SELECT j.id, j.nama FROM lowongan_jurusan lj JOIN jurusan j ON j.id = lj.jurusan_id WHERE lj.lowongan_id = ? ORDER BY j.nama',
            'i', [$id]
        );
        $lowongan['jurusan_ids'] = array_map(fn($j) => (int) $j['id'], $jurusan);
        $lowongan['jurusan_nama'] = array_column($jurusan, 'nama');
        return $lowongan;
    }

    public function jurusanPerLowongan(): array
    {
        $hasil = [];
        foreach ($this->semua('SELECT lj.lowongan_id, j.nama FROM lowongan_jurusan lj JOIN jurusan j ON j.id = lj.jurusan_id ORDER BY j.nama') as $row) {
            $hasil[(int) $row['lowongan_id']][] = $row['nama'];
        }
        return $hasil;
    }

    public static function teksJurusan(array $nama): string
    {
        return $nama ? implode(', ', $nama) : 'Semua jurusan';
    }

    public function semuaDenganRekap(): array
    {
        return $this->semua(
            "SELECT w.*, COUNT(l.id) AS pelamar,
                    COALESCE(SUM(l.tahap = 'Diterima'), 0) AS diterima,
                    COALESCE(SUM(l.tahap IN ('Seleksi Berkas', 'Tes', 'Interview')), 0) AS proses
             FROM lowongan w
             LEFT JOIN lamaran l ON l.lowongan_id = w.id
             GROUP BY w.id
             ORDER BY w.status, w.batas_lamar DESC"
        );
    }

    public function terbukaUntuk(int $user_id): array
    {
        return $this->semua(
            "SELECT w.*, l.tahap AS tahap_saya
             FROM lowongan w
             LEFT JOIN lamaran l ON l.lowongan_id = w.id AND l.pelamar_id = ?
             WHERE w.status = 'Buka' AND w.batas_lamar >= CURDATE()
             ORDER BY w.batas_lamar",
            'i', [$user_id]
        );
    }

    public function daftarJudul(): array
    {
        return $this->semua('SELECT id, judul FROM lowongan ORDER BY judul');
    }

    public static function bisaDilamar(array $lowongan): bool
    {
        return $lowongan['status'] === 'Buka' && $lowongan['batas_lamar'] >= date('Y-m-d');
    }

    public function simpan(array $d, ?int $id = null): int
    {
        $nilai = [$d['judul'], $d['divisi'], $d['deskripsi'], (int) $d['kuota'], $d['batas_lamar'], $d['status'],
            (float) $d['min_ipk'], (int) $d['min_pengalaman'], (float) $d['min_tes'], (int) $d['bobot_ipk'],
            (int) $d['bobot_pengalaman'], (int) $d['bobot_tes'], (int) $d['bobot_interview']];

        $this->db->begin_transaction();
        try {
            if ($id) {
                $this->jalankan(
                    'UPDATE lowongan SET judul = ?, divisi = ?, deskripsi = ?, kuota = ?, batas_lamar = ?, status = ?,
                     min_ipk = ?, min_pengalaman = ?, min_tes = ?, bobot_ipk = ?, bobot_pengalaman = ?, bobot_tes = ?,
                     bobot_interview = ? WHERE id = ?',
                    'sssissdidiiiii', [...$nilai, $id]
                );
            } else {
                $this->jalankan(
                    'INSERT INTO lowongan (judul, divisi, deskripsi, kuota, batas_lamar, status, min_ipk, min_pengalaman,
                     min_tes, bobot_ipk, bobot_pengalaman, bobot_tes, bobot_interview)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    'sssissdidiiii', $nilai
                );
                $id = $this->db->insert_id;
            }

            $this->jalankan('DELETE FROM lowongan_jurusan WHERE lowongan_id = ?', 'i', [$id]);
            foreach ($d['jurusan_ids'] as $jurusan_id) {
                $this->jalankan('INSERT INTO lowongan_jurusan (lowongan_id, jurusan_id) VALUES (?, ?)', 'ii', [$id, $jurusan_id]);
            }

            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollback();
            throw $ex;
        }
        return $id;
    }

    public function hapus(int $id): bool
    {
        $berkas = $this->semua('SELECT file_cv, file_transkrip FROM lamaran WHERE lowongan_id = ?', 'i', [$id]);
        $stmt = $this->jalankan('DELETE FROM lowongan WHERE id = ?', 'i', [$id]);
        if ($stmt->affected_rows === 0) {
            return false;
        }
        foreach ($berkas as $b) {
            UploadPdf::hapus($b['file_cv']);
            UploadPdf::hapus($b['file_transkrip']);
        }
        return true;
    }

    public static function validasi(array $input): array
    {
        $d = [];
        foreach (self::KOLOM as $k) {
            $d[$k] = trim($input[$k] ?? '');
        }
        $d['min_ipk'] = str_replace(',', '.', $d['min_ipk']);
        $d['min_tes'] = str_replace(',', '.', $d['min_tes']);
        $daftar_jurusan = array_map('intval', array_column((new Jurusan())->daftar(), 'id'));
        $d['jurusan_ids'] = array_values(array_intersect(array_map('intval', (array) ($input['jurusan_ids'] ?? [])), $daftar_jurusan));

        $error = [];
        if ($d['judul'] === '') {
            $error[] = 'Nama posisi wajib diisi.';
        }
        if ($d['divisi'] === '') {
            $error[] = 'Divisi wajib diisi.';
        }
        if (!ctype_digit($d['kuota']) || (int) $d['kuota'] < 1) {
            $error[] = 'Kuota minimal 1 orang.';
        }
        if (!tanggal_valid($d['batas_lamar'])) {
            $error[] = 'Batas lamar tidak valid.';
        }
        if (!in_array($d['status'], ['Buka', 'Tutup'], true)) {
            $error[] = 'Status tidak valid.';
        }
        if (!is_numeric($d['min_ipk']) || $d['min_ipk'] < 0 || $d['min_ipk'] > 4) {
            $error[] = 'Syarat IPK minimal harus 0 sampai 4.';
        }
        if (!ctype_digit($d['min_pengalaman']) || (int) $d['min_pengalaman'] > 40) {
            $error[] = 'Syarat pengalaman minimal harus 0 sampai 40 tahun.';
        }
        if (!is_numeric($d['min_tes']) || $d['min_tes'] < 0 || $d['min_tes'] > 100) {
            $error[] = 'Nilai minimal tes harus 0 sampai 100.';
        }

        $total = 0;
        foreach (['bobot_ipk', 'bobot_pengalaman', 'bobot_tes', 'bobot_interview'] as $b) {
            if (!ctype_digit($d[$b])) {
                $error[] = 'Setiap bobot harus bilangan bulat 0 sampai 100.';
                break;
            }
            $total += (int) $d[$b];
        }
        if ($total !== 100) {
            $error[] = "Total bobot harus 100%, sekarang {$total}%.";
        }

        return [$d, $error];
    }
}
