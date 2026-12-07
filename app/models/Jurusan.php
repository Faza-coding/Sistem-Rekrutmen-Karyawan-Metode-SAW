<?php
class Jurusan extends Model
{
    public function daftar(): array
    {
        return $this->semua('SELECT id, nama FROM jurusan ORDER BY nama');
    }

    public function ada(int $id): bool
    {
        return (bool) $this->satu('SELECT id FROM jurusan WHERE id = ?', 'i', [$id]);
    }

    public function cari(int $id): ?array
    {
        return $this->satu('SELECT * FROM jurusan WHERE id = ?', 'i', [$id]);
    }

    public function daftarDenganPemakaian(): array
    {
        return $this->semua(
            'SELECT j.id, j.nama,
                    (SELECT COUNT(*) FROM profil_pelamar p WHERE p.jurusan_id = j.id) AS pelamar,
                    (SELECT COUNT(*) FROM lowongan_jurusan lj WHERE lj.jurusan_id = j.id) AS lowongan,
                    (SELECT COUNT(*) FROM lamaran l WHERE l.jurusan_id = j.id) AS lamaran
             FROM jurusan j ORDER BY j.nama'
        );
    }

    public function namaDipakai(string $nama, int $kecuali = 0): bool
    {
        return (bool) $this->satu('SELECT id FROM jurusan WHERE LOWER(nama) = LOWER(?) AND id <> ?', 'si', [$nama, $kecuali]);
    }

    public function tambah(string $nama): void
    {
        $this->jalankan('INSERT INTO jurusan (nama) VALUES (?)', 's', [$nama]);
    }

    public function ubah(int $id, string $nama): void
    {
        $this->jalankan('UPDATE jurusan SET nama = ? WHERE id = ?', 'si', [$nama, $id]);
    }

    public function hapus(int $id): bool
    {
        $j = $this->satu(
            'SELECT (SELECT COUNT(*) FROM profil_pelamar WHERE jurusan_id = ?) + (SELECT COUNT(*) FROM lowongan_jurusan WHERE jurusan_id = ?)
                    + (SELECT COUNT(*) FROM lamaran WHERE jurusan_id = ?) AS total',
            'iii', [$id, $id, $id]
        );
        if ((int) $j['total'] > 0) {
            return false;
        }
        $this->jalankan('DELETE FROM jurusan WHERE id = ?', 'i', [$id]);
        return true;
    }
}
