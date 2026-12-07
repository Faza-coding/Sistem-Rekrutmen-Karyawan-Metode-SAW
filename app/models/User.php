<?php
class User extends Model
{
    public function cariUsername(string $username): ?array
    {
        return $this->satu('SELECT * FROM users WHERE username = ?', 's', [$username]);
    }

    public function cariId(int $id): ?array
    {
        return $this->satu('SELECT id, nama, username, role, aktif FROM users WHERE id = ?', 'i', [$id]);
    }

    public function daftarPengguna(string $role, string $cari): array
    {
        $syarat = [];
        $tipe = '';
        $nilai = [];
        if (in_array($role, ['admin', 'hrd', 'pelamar'], true)) {
            $syarat[] = 'u.role = ?';
            $tipe .= 's';
            $nilai[] = $role;
        }
        if ($cari !== '') {
            $syarat[] = '(u.nama LIKE ? OR u.username LIKE ?)';
            $tipe .= 'ss';
            $nilai[] = "%$cari%";
            $nilai[] = "%$cari%";
        }
        $where = $syarat ? 'WHERE ' . implode(' AND ', $syarat) : '';
        return $this->semua(
            "SELECT u.id, u.nama, u.username, u.role, u.aktif, u.created_at, p.email,
                    (SELECT MAX(g.waktu) FROM log_aktivitas g WHERE g.user_id = u.id AND g.aksi = 'Login') AS login_terakhir
             FROM users u LEFT JOIN profil_pelamar p ON p.user_id = u.id
             $where ORDER BY CASE u.role WHEN 'admin' THEN 1 WHEN 'hrd' THEN 2 ELSE 3 END, u.nama",
            $tipe, $nilai
        );
    }

    public function ringkasanRole(): array
    {
        $hasil = ['admin' => 0, 'hrd' => 0, 'pelamar' => 0, 'nonaktif' => 0];
        foreach ($this->semua('SELECT role, aktif, COUNT(*) AS jml FROM users GROUP BY role, aktif') as $row) {
            $hasil[$row['role']] += (int) $row['jml'];
            if (!(int) $row['aktif']) {
                $hasil['nonaktif'] += (int) $row['jml'];
            }
        }
        return $hasil;
    }

    public function buatStaf(string $nama, string $username, string $password, string $role): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->jalankan('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)', 'ssss', [$nama, $username, $hash, $role]);
        return $this->db->insert_id;
    }

    public function ubahAktif(int $id, bool $aktif): void
    {
        $this->jalankan('UPDATE users SET aktif = ? WHERE id = ?', 'ii', [$aktif ? 1 : 0, $id]);
    }

    public function gantiPassword(int $id, string $password): void
    {
        $this->jalankan('UPDATE users SET password = ? WHERE id = ?', 'si', [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function daftarPelamar(string $nama, string $username, string $password, array $profil): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $no_hp = $profil['no_hp'] !== '' ? $profil['no_hp'] : null;

        $this->db->begin_transaction();
        try {
            $this->jalankan("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'pelamar')",
                'sss', [$nama, $username, $hash]);
            $user_id = $this->db->insert_id;

            $this->jalankan(
                'INSERT INTO profil_pelamar (user_id, email, jenjang, jurusan_id, ipk, pengalaman, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?)',
                'issidis', [$user_id, $profil['email'], $profil['jenjang'], (int) $profil['jurusan_id'], (float) $profil['ipk'],
                    (int) $profil['pengalaman'], $no_hp]
            );

            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollback();
            throw $ex;
        }
    }
}
