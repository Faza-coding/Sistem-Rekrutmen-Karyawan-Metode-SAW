<?php
class Screening
{
    public static function cek(array $data, array $lowongan): array
    {
        $alasan = [];
        if ($lowongan['jurusan_ids'] && !in_array((int) $data['jurusan_id'], $lowongan['jurusan_ids'], true)) {
            $alasan[] = 'jurusan ' . $data['jurusan'] . ' tidak termasuk syarat';
        }
        if ((float) $data['ipk'] < (float) $lowongan['min_ipk']) {
            $alasan[] = 'IPK ' . angka($data['ipk']) . ' di bawah syarat minimal ' . angka($lowongan['min_ipk']);
        }
        if ((int) $data['pengalaman'] < (int) $lowongan['min_pengalaman']) {
            $alasan[] = 'pengalaman ' . (int) $data['pengalaman'] . ' tahun, syarat minimal ' . (int) $lowongan['min_pengalaman'] . ' tahun';
        }
        return $alasan;
    }

    public static function cekNilaiTes(float $nilai, array $lowongan): ?string
    {
        if ($nilai < (float) $lowongan['min_tes']) {
            return 'nilai tes ' . angka($nilai, 0) . ' di bawah batas minimal ' . angka($lowongan['min_tes'], 0);
        }
        return null;
    }
}
