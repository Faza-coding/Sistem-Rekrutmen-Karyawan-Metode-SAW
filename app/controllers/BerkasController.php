<?php
class BerkasController extends Controller
{
    public function lihat(): void
    {
        $user_id = $this->wajibLogin();
        $lamaran = (new Lamaran())->cari($this->idDariUrl());
        $jenis = $_GET['jenis'] ?? '';

        if (!$lamaran || (!is_hrd() && (int) $lamaran['pelamar_id'] !== $user_id) || !in_array($jenis, ['cv', 'transkrip'], true)) {
            http_response_code(404);
            exit('Berkas tidak ditemukan.');
        }

        $nama = $lamaran['file_' . $jenis];
        $path = BERKAS_PATH . '/' . $nama;
        if (!$nama || !preg_match('/^[a-z0-9_-]+\.pdf$/', $nama) || !is_file($path)) {
            http_response_code(404);
            exit('Berkas tidak ditemukan.');
        }

        $nama_unduh = $jenis . '-' . preg_replace('/[^a-z0-9]+/i', '-', $lamaran['nama']) . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: inline; filename="' . $nama_unduh . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
}
