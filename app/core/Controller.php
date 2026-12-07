<?php
abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'utama'): void
    {
        extract($data);
        ob_start();
        require VIEW_PATH . "/$view.php";
        $konten = ob_get_clean();
        require VIEW_PATH . "/layout/$layout.php";
    }

    protected function redirect(string $rute, array $param = [], ?string $pesan = null): never
    {
        if ($pesan !== null) {
            $_SESSION['pesan'] = $pesan;
        }
        header('Location: ' . url($rute, $param));
        exit;
    }

    protected function wajibLogin(?string $role = null): int
    {
        static $sudah_dicek = false;

        if (empty($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }

        if (!$sudah_dicek) {
            $user = (new User())->cariId((int) $_SESSION['user_id']);
            if (!$user || !(int) $user['aktif']) {
                $_SESSION = [];
                $this->redirect('auth/login', [], 'Akun Anda tidak aktif. Hubungi admin.');
            }
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama'];
            $sudah_dicek = true;
        }

        if ($role !== null && $_SESSION['role'] !== $role) {
            $this->redirect('beranda');
        }
        return (int) $_SESSION['user_id'];
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function idDariUrl(): int
    {
        return (int) ($_GET['id'] ?? 0);
    }
}
