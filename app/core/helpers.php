<?php
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function url(string $rute, array $param = []): string
{
    return 'index.php?' . http_build_query(['r' => $rute] + $param);
}

function is_hrd(): bool
{
    return ($_SESSION['role'] ?? '') === 'hrd';
}

function is_admin(): bool
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

function ambil_pesan(): ?string
{
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $pesan;
}

function tahap(string $nama): int
{
    return ['Seleksi Berkas' => 1, 'Tes' => 2, 'Interview' => 3, 'Diterima' => 4][$nama] ?? 0;
}

function kelas_tahap(string $nama): string
{
    return 'badge badge-' . strtolower(str_replace(' ', '-', $nama));
}

function tgl(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

function angka($nilai, int $desimal = 2): string
{
    return $nilai === null || $nilai === '' ? '-' : number_format((float) $nilai, $desimal, ',', '.');
}

function persen(int|float $bagian, int|float $total): float
{
    return $total ? round($bagian / $total * 100, 1) : 0;
}

function tanggal_valid(string $tanggal): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $d && $d->format('Y-m-d') === $tanggal;
}

function kembali(string $rute, array $param, string $label): string
{
    return '<a href="' . e(url($rute, $param)) . '" class="tombol tombol-abu tombol-kembali"><span aria-hidden="true">&larr;</span> ' . e($label) . '</a>';
}

function pengaturan(string $kunci): string
{
    static $cache = null;
    $cache ??= (new Pengaturan())->semuaNilai();
    return $cache[$kunci] ?? '';
}

function rute_aktif(array $rute): string
{
    return in_array($_GET['r'] ?? '', $rute, true) ? 'aktif' : '';
}

function simpan_error(array $error): void
{
    $_SESSION['error'] = $error;
}

function ambil_error(): array
{
    $error = $_SESSION['error'] ?? [];
    unset($_SESSION['error']);
    return $error;
}
