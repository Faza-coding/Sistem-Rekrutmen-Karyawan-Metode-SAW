<?php
class Database
{
    private static ?mysqli $koneksi = null;

    public static function koneksi(): mysqli
    {
        if (self::$koneksi === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            try {
                self::$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            } catch (mysqli_sql_exception $ex) {
                http_response_code(500);
                exit('Koneksi database gagal. Pastikan MySQL menyala dan database ' . DB_NAME . ' sudah diimport.');
            }
            self::$koneksi->set_charset('utf8mb4');
            self::$koneksi->query("SET time_zone = '+07:00'");
        }
        return self::$koneksi;
    }
}
