<?php
class ProfilController extends Controller
{
    public function index(): void
    {
        $user_id = $this->wajibLogin('pelamar');
        $model = new Profil();
        $profil = $model->ambil($user_id);
        $error = [];

        if ($this->isPost()) {
            [$profil, $error] = Profil::validasi($_POST);
            if (!$error) {
                $model->simpan($user_id, $profil);
                Log::catat('Ubah profil');
                $this->redirect('profil', [], 'Profil berhasil diperbarui.');
            }
        }

        $this->view('profil/index', ['judul' => 'Profil', 'profil' => $profil, 'error' => $error, 'jurusan' => (new Jurusan())->daftar()]);
    }
}
