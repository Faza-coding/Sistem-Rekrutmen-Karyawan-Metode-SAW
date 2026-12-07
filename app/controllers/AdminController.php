<?php
class AdminController extends Controller
{
    public function index(): void
    {
        $this->wajibLogin('admin');
        $db = new Lowongan();
        $this->view('admin/index', [
            'judul'     => 'Dasbor admin',
            'pengguna'  => (new User())->ringkasanRole(),
            'lowongan'  => count($db->semuaDenganRekap()),
            'lamaran'   => (int) (new Lamaran())->ringkasan()['total'],
            'jurusan'   => count((new Jurusan())->daftar()),
            'berkas'    => $this->ukuranBerkas(),
            'aktivitas' => (new LogAktivitas())->terbaru(10),
        ]);
    }

    public function pengguna(): void
    {
        $this->wajibLogin('admin');
        $role = $_GET['role'] ?? '';
        $cari = trim($_GET['cari'] ?? '');
        $this->view('admin/pengguna', [
            'judul'  => 'Pengguna',
            'daftar' => (new User())->daftarPengguna($role, $cari),
            'role'   => $role,
            'cari'   => $cari,
            'error'  => ambil_error(),
        ]);
    }

    public function penggunaTambah(): void
    {
        $this->wajibLogin('admin');
        $data = ['nama' => '', 'username' => '', 'role' => 'hrd'];
        $error = [];

        if ($this->isPost()) {
            $data = [
                'nama'     => trim($_POST['nama'] ?? ''),
                'username' => trim($_POST['username'] ?? ''),
                'role'     => $_POST['role'] ?? '',
            ];
            $password = $_POST['password'] ?? '';
            $model = new User();

            if ($data['nama'] === '') {
                $error[] = 'Nama wajib diisi.';
            }
            if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $data['username'])) {
                $error[] = 'Username 3-30 karakter, hanya huruf, angka, dan underscore.';
            } elseif ($model->cariUsername($data['username'])) {
                $error[] = 'Username sudah dipakai.';
            }
            if (!in_array($data['role'], ['hrd', 'admin'], true)) {
                $error[] = 'Peran tidak valid.';
            }
            if (strlen($password) < 8) {
                $error[] = 'Password awal minimal 8 karakter.';
            }

            if (!$error) {
                $model->buatStaf($data['nama'], $data['username'], $password, $data['role']);
                Log::catat('Tambah akun', strtoupper($data['role']) . ': ' . $data['nama'] . ' (' . $data['username'] . ')');
                $this->redirect('admin/pengguna', [], 'Akun ' . $data['nama'] . ' berhasil dibuat.');
            }
        }

        $this->view('admin/pengguna_form', ['judul' => 'Tambah akun', 'data' => $data, 'error' => $error]);
    }

    public function penggunaStatus(): void
    {
        $admin_id = $this->wajibLogin('admin');
        $id = (int) ($_POST['id'] ?? 0);
        $model = new User();
        $user = $model->cariId($id);

        if (!$this->isPost() || !$user) {
            $this->redirect('admin/pengguna', [], 'Pengguna tidak ditemukan.');
        }
        if ($id === $admin_id) {
            $this->redirect('admin/pengguna', [], 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $aktif = !(int) $user['aktif'];
        $model->ubahAktif($id, $aktif);
        Log::catat($aktif ? 'Aktifkan akun' : 'Nonaktifkan akun', $user['nama'] . ' (' . $user['username'] . ')');
        $this->redirect('admin/pengguna', [], 'Akun ' . $user['nama'] . ($aktif ? ' diaktifkan kembali.' : ' dinonaktifkan.'));
    }

    public function penggunaPassword(): void
    {
        $this->wajibLogin('admin');
        $id = (int) ($_POST['id'] ?? 0);
        $model = new User();
        $user = $model->cariId($id);
        $password = $_POST['password'] ?? '';

        if (!$this->isPost() || !$user) {
            $this->redirect('admin/pengguna', [], 'Pengguna tidak ditemukan.');
        }
        if (strlen($password) < 8) {
            simpan_error(['Password baru untuk ' . $user['nama'] . ' minimal 8 karakter.']);
            $this->redirect('admin/pengguna');
        }

        $model->gantiPassword($id, $password);
        Log::catat('Reset password', $user['nama'] . ' (' . $user['username'] . ')');
        $this->redirect('admin/pengguna', [], 'Password ' . $user['nama'] . ' berhasil direset.');
    }

    public function jurusan(): void
    {
        $this->wajibLogin('admin');
        $model = new Jurusan();

        if ($this->isPost()) {
            $nama = trim($_POST['nama'] ?? '');
            if ($nama === '' || mb_strlen($nama) > 100) {
                simpan_error(['Nama jurusan wajib diisi, maksimal 100 karakter.']);
            } elseif ($model->namaDipakai($nama)) {
                simpan_error(["Jurusan $nama sudah ada."]);
            } else {
                $model->tambah($nama);
                Log::catat('Tambah jurusan', $nama);
                $this->redirect('admin/jurusan', [], "Jurusan $nama ditambahkan.");
            }
            $this->redirect('admin/jurusan');
        }

        $this->view('admin/jurusan', [
            'judul'  => 'Jurusan',
            'daftar' => $model->daftarDenganPemakaian(),
            'error'  => ambil_error(),
        ]);
    }

    public function jurusanUbah(): void
    {
        $this->wajibLogin('admin');
        $model = new Jurusan();
        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $lama = $model->cari($id);

        if (!$this->isPost() || !$lama) {
            $this->redirect('admin/jurusan', [], 'Jurusan tidak ditemukan.');
        }
        if ($nama === '' || mb_strlen($nama) > 100) {
            simpan_error(['Nama jurusan wajib diisi, maksimal 100 karakter.']);
            $this->redirect('admin/jurusan');
        }
        if ($model->namaDipakai($nama, $id)) {
            simpan_error(["Jurusan $nama sudah ada."]);
            $this->redirect('admin/jurusan');
        }

        $model->ubah($id, $nama);
        Log::catat('Ubah jurusan', $lama['nama'] . " → $nama");
        $this->redirect('admin/jurusan', [], 'Nama jurusan diperbarui.');
    }

    public function jurusanHapus(): void
    {
        $this->wajibLogin('admin');
        $model = new Jurusan();
        $id = (int) ($_POST['id'] ?? 0);
        $jurusan = $model->cari($id);

        if (!$this->isPost() || !$jurusan) {
            $this->redirect('admin/jurusan', [], 'Jurusan tidak ditemukan.');
        }
        if (!$model->hapus($id)) {
            simpan_error(['Jurusan ' . $jurusan['nama'] . ' masih dipakai pelamar, lowongan, atau lamaran sehingga tidak bisa dihapus.']);
            $this->redirect('admin/jurusan');
        }

        Log::catat('Hapus jurusan', $jurusan['nama']);
        $this->redirect('admin/jurusan', [], 'Jurusan ' . $jurusan['nama'] . ' dihapus.');
    }

    public function log(): void
    {
        $this->wajibLogin('admin');
        $model = new LogAktivitas();
        $aksi = $_GET['aksi'] ?? '';
        $cari = trim($_GET['cari'] ?? '');
        $total = $model->jumlah($aksi, $cari);
        $jumlah_halaman = max(1, (int) ceil($total / LogAktivitas::PER_HALAMAN));
        $halaman = min(max(1, (int) ($_GET['hal'] ?? 1)), $jumlah_halaman);

        $this->view('admin/log', [
            'judul'          => 'Log aktivitas',
            'daftar'         => $model->daftar($aksi, $cari, $halaman),
            'daftar_aksi'    => $model->daftarAksi(),
            'aksi'           => $aksi,
            'cari'           => $cari,
            'total'          => $total,
            'halaman'        => $halaman,
            'jumlah_halaman' => $jumlah_halaman,
        ]);
    }

    public function pengaturan(): void
    {
        $this->wajibLogin('admin');
        $model = new Pengaturan();
        $data = $model->semuaNilai();
        $error = [];

        if ($this->isPost()) {
            [$data, $error] = Pengaturan::validasi($_POST);
            if (!$error) {
                $model->simpan($data);
                Log::catat('Ubah pengaturan', 'Perusahaan: ' . $data['nama_perusahaan'] . ' · batas tertunda ' . $data['batas_tertunda'] . ' hari');
                $this->redirect('admin/pengaturan', [], 'Pengaturan disimpan.');
            }
        }

        $this->view('admin/pengaturan', ['judul' => 'Pengaturan', 'data' => $data, 'error' => $error]);
    }

    private function ukuranBerkas(): array
    {
        $jumlah = 0;
        $ukuran = 0;
        foreach (glob(BERKAS_PATH . '/*.pdf') as $file) {
            $jumlah++;
            $ukuran += filesize($file);
        }
        return ['jumlah' => $jumlah, 'mb' => round($ukuran / 1048576, 2)];
    }
}
