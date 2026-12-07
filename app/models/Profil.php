<?php
class Profil extends Model
{
    public function ambil(int $user_id): ?array
    {
        return $this->satu(
            'SELECT p.*, j.nama AS jurusan FROM profil_pelamar p JOIN jurusan j ON j.id = p.jurusan_id WHERE p.user_id = ?',
            'i', [$user_id]
        );
    }

    public function simpan(int $user_id, array $profil): void
    {
        $no_hp = $profil['no_hp'] !== '' ? $profil['no_hp'] : null;
        $this->jalankan(
            'UPDATE profil_pelamar SET email = ?, jenjang = ?, jurusan_id = ?, ipk = ?, pengalaman = ?, no_hp = ? WHERE user_id = ?',
            'ssidisi', [$profil['email'], $profil['jenjang'], (int) $profil['jurusan_id'], (float) $profil['ipk'],
                (int) $profil['pengalaman'], $no_hp, $user_id]
        );
    }

    public static function validasi(array $input): array
    {
        $data = [
            'email'      => trim($input['email'] ?? ''),
            'jenjang'    => $input['jenjang'] ?? '',
            'jurusan_id' => trim($input['jurusan_id'] ?? ''),
            'ipk'        => str_replace(',', '.', trim($input['ipk'] ?? '')),
            'pengalaman' => trim($input['pengalaman'] ?? ''),
            'no_hp'      => trim($input['no_hp'] ?? ''),
        ];

        $error = [];
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $error[] = 'Format email tidak valid.';
        }
        if (!in_array($data['jenjang'], DAFTAR_JENJANG, true)) {
            $error[] = 'Pilih jenjang pendidikan.';
        }
        if (!ctype_digit($data['jurusan_id']) || !(new Jurusan())->ada((int) $data['jurusan_id'])) {
            $error[] = 'Pilih jurusan dari daftar.';
        }
        if (!is_numeric($data['ipk']) || $data['ipk'] < 0 || $data['ipk'] > 4) {
            $error[] = 'IPK harus angka 0 sampai 4.';
        }
        if (!ctype_digit($data['pengalaman']) || (int) $data['pengalaman'] > 40) {
            $error[] = 'Pengalaman kerja diisi jumlah tahun, 0 sampai 40.';
        }
        if ($data['no_hp'] !== '' && !preg_match('/^(\+62|62|0)8[0-9]{7,12}$/', $data['no_hp'])) {
            $error[] = 'Nomor HP harus nomor seluler Indonesia, misalnya 081234567890.';
        }
        return [$data, $error];
    }
}
