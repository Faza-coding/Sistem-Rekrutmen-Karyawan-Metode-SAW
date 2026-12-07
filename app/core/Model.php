<?php
abstract class Model
{
    protected mysqli $db;

    public function __construct()
    {
        $this->db = Database::koneksi();
    }

    protected function semua(string $sql, string $tipe = '', array $nilai = []): array
    {
        return $this->jalankan($sql, $tipe, $nilai)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    protected function satu(string $sql, string $tipe = '', array $nilai = []): ?array
    {
        return $this->jalankan($sql, $tipe, $nilai)->get_result()->fetch_assoc();
    }

    protected function jalankan(string $sql, string $tipe = '', array $nilai = []): mysqli_stmt
    {
        $stmt = $this->db->prepare($sql);
        if ($tipe !== '') {
            $stmt->bind_param($tipe, ...$nilai);
        }
        $stmt->execute();
        return $stmt;
    }
}
