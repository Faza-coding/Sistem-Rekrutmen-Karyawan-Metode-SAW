<?php
class LogAktivitas extends Model
{
    public const PER_HALAMAN = 30;

    public function daftar(string $aksi, string $cari, int $halaman): array
    {
        [$where, $tipe, $nilai] = $this->filter($aksi, $cari);
        $offset = ($halaman - 1) * self::PER_HALAMAN;
        return $this->semua(
            "SELECT g.*, u.nama, u.role FROM log_aktivitas g LEFT JOIN users u ON u.id = g.user_id
             $where ORDER BY g.waktu DESC, g.id DESC LIMIT " . self::PER_HALAMAN . " OFFSET $offset",
            $tipe, $nilai
        );
    }

    public function jumlah(string $aksi, string $cari): int
    {
        [$where, $tipe, $nilai] = $this->filter($aksi, $cari);
        return (int) $this->satu("SELECT COUNT(*) AS jml FROM log_aktivitas g LEFT JOIN users u ON u.id = g.user_id $where",
            $tipe, $nilai)['jml'];
    }

    public function terbaru(int $jumlah): array
    {
        return $this->semua(
            'SELECT g.*, u.nama, u.role FROM log_aktivitas g LEFT JOIN users u ON u.id = g.user_id
             ORDER BY g.waktu DESC, g.id DESC LIMIT ' . $jumlah
        );
    }

    public function daftarAksi(): array
    {
        return array_column($this->semua('SELECT DISTINCT aksi FROM log_aktivitas ORDER BY aksi'), 'aksi');
    }

    private function filter(string $aksi, string $cari): array
    {
        $syarat = [];
        $tipe = '';
        $nilai = [];
        if ($aksi !== '') {
            $syarat[] = 'g.aksi = ?';
            $tipe .= 's';
            $nilai[] = $aksi;
        }
        if ($cari !== '') {
            $syarat[] = '(u.nama LIKE ? OR g.detail LIKE ?)';
            $tipe .= 'ss';
            $nilai[] = "%$cari%";
            $nilai[] = "%$cari%";
        }
        return [$syarat ? 'WHERE ' . implode(' AND ', $syarat) : '', $tipe, $nilai];
    }
}
