<?php
class Saw
{
    public static function hitung(array $lowongan, array $kandidat): array
    {
        $bobot = [
            'ipk'             => $lowongan['bobot_ipk'] / 100,
            'pengalaman'      => $lowongan['bobot_pengalaman'] / 100,
            'nilai_tes'       => $lowongan['bobot_tes'] / 100,
            'nilai_interview' => $lowongan['bobot_interview'] / 100,
        ];

        $maks = [];
        foreach ($bobot as $k => $w) {
            $maks[$k] = $kandidat ? max(array_map(fn($row) => (float) $row[$k], $kandidat)) : 0;
        }

        foreach ($kandidat as &$row) {
            $row['normal'] = [];
            $row['skor'] = 0;
            $row['lengkap'] = true;
            foreach ($bobot as $k => $w) {
                if ($row[$k] === null) {
                    $row['lengkap'] = false;
                }
                $r = $maks[$k] > 0 ? (float) $row[$k] / $maks[$k] : 0;
                $row['normal'][$k] = $r;
                $row['skor'] += $w * $r;
            }
            $row['skor'] = round($row['skor'] * 100, 2);
        }
        unset($row);

        usort($kandidat, fn($a, $b) => $b['skor'] <=> $a['skor']);

        foreach ($kandidat as $i => &$row) {
            $row['peringkat'] = $i + 1;
            $row['rekomendasi'] = $i < (int) $lowongan['kuota'];
        }
        unset($row);

        return ['kandidat' => $kandidat, 'maks' => $maks, 'bobot' => $bobot];
    }
}
