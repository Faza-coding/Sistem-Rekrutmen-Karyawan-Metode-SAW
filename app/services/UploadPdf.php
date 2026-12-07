<?php
class UploadPdf
{
    public static function periksa(?array $file, string $label): ?string
    {
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return "$label wajib diunggah.";
        }
        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return "$label maksimal 2 MB.";
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return "$label gagal diunggah.";
        }
        if ($file['size'] > MAKS_UKURAN_BERKAS) {
            return "$label maksimal 2 MB.";
        }
        if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
            return "$label harus berformat PDF.";
        }
        $awal = file_get_contents($file['tmp_name'], false, null, 0, 5);
        if ($awal !== '%PDF-') {
            return "$label bukan file PDF yang valid.";
        }
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            if ($mime !== 'application/pdf') {
                return "$label bukan file PDF yang valid.";
            }
        }
        return null;
    }

    public static function simpan(array $file): string
    {
        $nama = bin2hex(random_bytes(16)) . '.pdf';
        if (!move_uploaded_file($file['tmp_name'], BERKAS_PATH . '/' . $nama)) {
            throw new RuntimeException('Berkas gagal disimpan.');
        }
        return $nama;
    }

    public static function hapus(?string $nama): void
    {
        if ($nama && preg_match('/^[a-z0-9_-]+\.pdf$/', $nama) && is_file(BERKAS_PATH . '/' . $nama)) {
            unlink(BERKAS_PATH . '/' . $nama);
        }
    }
}
