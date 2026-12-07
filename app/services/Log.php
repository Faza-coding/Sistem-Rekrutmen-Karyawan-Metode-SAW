<?php
class Log
{
    public static function catat(string $aksi, string $detail = '', ?int $user_id = null): void
    {
        $user_id ??= isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = Database::koneksi()->prepare('INSERT INTO log_aktivitas (user_id, aksi, detail, ip) VALUES (?, ?, ?, ?)');
        $detail = mb_substr($detail, 0, 255);
        $stmt->bind_param('isss', $user_id, $aksi, $detail, $ip);
        $stmt->execute();
    }
}
