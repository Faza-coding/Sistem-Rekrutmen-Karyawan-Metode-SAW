<?php
class Analisis
{
    public static function olah(array $data): array
    {
        $total = count($data);

        $funnel = ['Seleksi Berkas' => 0, 'Tes' => 0, 'Interview' => 0, 'Diterima' => 0];
        foreach ($data as $row) {
            foreach ($funnel as $nama => $jml) {
                if ($row['tahap_maks'] >= tahap($nama)) {
                    $funnel[$nama]++;
                }
            }
        }

        $gugur = ['Seleksi Berkas' => 0, 'Tes' => 0, 'Interview' => 0];
        $nama_tahap = [1 => 'Seleksi Berkas', 2 => 'Tes', 3 => 'Interview'];
        foreach ($data as $row) {
            if ($row['tahap'] === 'Ditolak') {
                $gugur[$nama_tahap[(int) $row['tahap_maks']]]++;
            }
        }

        $per_sumber = [];
        foreach ($data as $row) {
            $s = $row['sumber'];
            $per_sumber[$s] ??= ['total' => 0, 'interview' => 0, 'diterima' => 0];
            $per_sumber[$s]['total']++;
            if ($row['tahap_maks'] >= tahap('Interview')) {
                $per_sumber[$s]['interview']++;
            }
            if ($row['tahap_maks'] >= tahap('Diterima')) {
                $per_sumber[$s]['diterima']++;
            }
        }
        uasort($per_sumber, fn($a, $b) =>
            [$b['interview'] / $b['total'], $b['diterima'] / $b['total'], $b['total']]
            <=> [$a['interview'] / $a['total'], $a['diterima'] / $a['total'], $a['total']]);

        $durasi_semua = [];
        $durasi_terima = [];
        foreach ($data as $row) {
            if ($row['tanggal_keputusan']) {
                $hari = (strtotime($row['tanggal_keputusan']) - strtotime($row['tanggal_lamar'])) / 86400;
                $durasi_semua[] = $hari;
                if ($row['tahap'] === 'Diterima') {
                    $durasi_terima[] = $hari;
                }
            }
        }

        $diverifikasi = array_filter($data, fn($row) => $row['verifikasi'] !== 'Belum');
        $dikoreksi = array_filter($data, fn($row) => $row['verifikasi'] === 'Dikoreksi');

        return [
            'total'         => $total,
            'funnel'        => $funnel,
            'gugur'         => $gugur,
            'per_sumber'    => $per_sumber,
            'rata_proses'   => $durasi_semua ? round(array_sum($durasi_semua) / count($durasi_semua), 1) : null,
            'rata_terima'   => $durasi_terima ? round(array_sum($durasi_terima) / count($durasi_terima), 1) : null,
            'diverifikasi'  => count($diverifikasi),
            'dikoreksi'     => count($dikoreksi),
        ];
    }
}
