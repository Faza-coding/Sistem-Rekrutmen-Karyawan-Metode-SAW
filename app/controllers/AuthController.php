<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('beranda');
        }

        $username = '';
        $error = null;

        if ($this->isPost()) {
            $username = trim($_POST['username'] ?? '');
            $user = (new User())->cariUsername($username);

            if ($user && password_verify($_POST['password'] ?? '', $user['password']) && !(int) $user['aktif']) {
                Log::catat('Login ditolak', "Akun nonaktif: $username", (int) $user['id']);
                $error = 'Akun ini dinonaktifkan. Hubungi admin.';
            } elseif ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['role'] = $user['role'];
                Log::catat('Login', 'Masuk sebagai ' . $user['role']);
                $this->redirect('beranda');
            } else {
                Log::catat('Login gagal', "Username: $username");
                $error = 'Username atau password salah.';
            }
        }

        $this->view('auth/login', ['judul' => 'Masuk', 'username' => $username, 'error' => $error], 'auth');
    }

    public function register(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('beranda');
        }

        $nama = '';
        $username = '';
        $profil = ['email' => '', 'jenjang' => 'S1', 'jurusan_id' => '', 'ipk' => '', 'pengalaman' => '0', 'no_hp' => ''];
        $error = [];

        if ($this->isPost()) {
            $nama = trim($_POST['nama'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            [$profil, $error] = Profil::validasi($_POST);

            if ($nama === '') {
                $error[] = 'Nama wajib diisi.';
            }
            if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
                $error[] = 'Username 3-30 karakter, hanya huruf, angka, dan underscore.';
            }
            if (strlen($password) < 6) {
                $error[] = 'Password minimal 6 karakter.';
            }
            if ($password !== ($_POST['konfirmasi'] ?? '')) {
                $error[] = 'Konfirmasi password tidak sama.';
            }

            $user = new User();
            if (!$error && $user->cariUsername($username)) {
                $error[] = 'Username sudah dipakai.';
            }

            if (!$error) {
                $user->daftarPelamar($nama, $username, $password, $profil);
                Log::catat('Daftar akun', "Pelamar baru: $nama ($username)");
                $this->redirect('auth/login', [], 'Akun berhasil dibuat. Silakan masuk.');
            }
        }

        $this->view('auth/register', compact('nama', 'username', 'profil', 'error') + [
            'judul'   => 'Daftar',
            'jurusan' => (new Jurusan())->daftar(),
        ], 'auth');
    }

    public function logout(): void
    {
        if ($this->isPost()) {
            if (!empty($_SESSION['user_id'])) {
                Log::catat('Logout');
            }
            $_SESSION = [];
            session_destroy();
        }
        header('Location: ' . url('auth/login'));
        exit;
    }
}
