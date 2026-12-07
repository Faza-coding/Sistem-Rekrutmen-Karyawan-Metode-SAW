<?php
class Pengaturan extends Model
{
    public const DEFAULT = [
        'nama_perusahaan' => 'PT Nusantara Digital',
        'batas_tertunda'  => '7',
    ];

    public function semuaNilai(): array
    {
        $hasil = self::DEFAULT;
        foreach ($this->semua('SELECT kunci, nilai FROM pengaturan') as $row) {
            $hasil[$row['kunci']] = $row['nilai'];
        }
        return $hasil;
    }

    public function simpan(array $data): void
    {
        $this->db->begin_transaction();
        try {
            foreach ($data as $kunci => $nilai) {
                $this->jalankan('DELETE FROM pengaturan WHERE kunci = ?', 's', [$kunci]);
                $this->jalankan('INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?)', 'ss', [$kunci, (string) $nilai]);
            }
            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollback();
            throw $ex;
        }
    }

    public static function validasi(array $input): array
    {
        $data = [
            'nama_perusahaan' => trim($input['nama_perusahaan'] ?? ''),
            'batas_tertunda'  => trim($input['batas_tertunda'] ?? ''),
        ];
        $error = [];
        if ($data['nama_perusahaan'] === '' || mb_strlen($data['nama_perusahaan']) > 100) {
            $error[] = 'Nama perusahaan wajib diisi, maksimal 100 karakter.';
        }
        if (!ctype_digit($data['batas_tertunda']) || (int) $data['batas_tertunda'] < 1 || (int) $data['batas_tertunda'] > 60) {
            $error[] = 'Batas hari tertunda harus 1 sampai 60.';
        }
        return [$data, $error];
    }
}
