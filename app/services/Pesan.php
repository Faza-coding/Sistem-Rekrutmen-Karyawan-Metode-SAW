<?php
class Pesan
{
    public static function buat(array $lamaran): array
    {
        $nama = $lamaran['nama'];
        $posisi = $lamaran['judul'];
        $perusahaan = pengaturan('nama_perusahaan');

        $isi = match ($lamaran['tahap']) {
            'Seleksi Berkas' => "Halo $nama,\n\nTerima kasih telah melamar posisi $posisi di $perusahaan. Berkas Anda sedang kami periksa. Kami akan menghubungi Anda kembali untuk tahap berikutnya.",
            'Tes'            => "Halo $nama,\n\nSelamat, Anda lolos seleksi berkas untuk posisi $posisi di $perusahaan. Anda kami undang mengikuti tes. Mohon konfirmasi kesediaan Anda dengan membalas pesan ini.",
            'Interview'      => "Halo $nama,\n\nSelamat, Anda lolos tahap tes untuk posisi $posisi di $perusahaan. Anda kami undang mengikuti interview. Mohon konfirmasi jadwal yang memungkinkan bagi Anda.",
            'Diterima'       => "Halo $nama,\n\nSelamat, Anda diterima sebagai $posisi di $perusahaan. Tim HRD akan mengirimkan informasi mengenai langkah selanjutnya.",
            default          => "Halo $nama,\n\nTerima kasih atas minat Anda pada posisi $posisi di $perusahaan. Setelah melalui proses seleksi, saat ini kami belum dapat melanjutkan lamaran Anda. Semoga sukses untuk langkah karier Anda berikutnya.",
        };
        $isi .= "\n\nSalam,\nHRD $perusahaan";

        return [
            'subjek' => "Lamaran $posisi - " . $lamaran['tahap'],
            'isi'    => $isi,
        ];
    }

    public static function linkEmail(string $email, array $pesan): string
    {
        return 'mailto:' . $email . '?subject=' . rawurlencode($pesan['subjek']) . '&body=' . rawurlencode($pesan['isi']);
    }

    public static function linkWhatsApp(?string $no_hp, array $pesan): ?string
    {
        if (!$no_hp) {
            return null;
        }
        $nomor = preg_replace('/^(\+62|62|0)/', '62', $no_hp);
        return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan['isi']);
    }
}
