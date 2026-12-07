<?php
class LowonganController extends Controller
{
    public function index(): void
    {
        $user_id = $this->wajibLogin();
        if (is_admin()) {
            $this->redirect('admin');
        }
        $model = new Lowongan();

        if (is_hrd()) {
            $this->view('lowongan/index_hrd', ['judul' => 'Lowongan', 'daftar' => $model->semuaDenganRekap()]);
            return;
        }
        $this->view('lowongan/index_pelamar', [
            'judul'   => 'Lowongan',
            'daftar'  => $model->terbukaUntuk($user_id),
            'jurusan' => $model->jurusanPerLowongan(),
        ]);
    }

    public function detail(): void
    {
        $user_id = $this->wajibLogin();
        if (is_admin()) {
            $this->redirect('admin');
        }
        $lowongan = (new Lowongan())->cari($this->idDariUrl());

        if (!$lowongan || (!is_hrd() && !Lowongan::bisaDilamar($lowongan))) {
            $this->redirect('lowongan', [], 'Lowongan tidak ditemukan atau sudah ditutup.');
        }

        $lamaran = new Lamaran();

        if (is_hrd()) {
            $saw = Saw::hitung($lowongan, $lamaran->kandidatAktif((int) $lowongan['id']));
            $this->view('lowongan/detail_hrd', [
                'judul'    => $lowongan['judul'],
                'lowongan' => $lowongan,
                'saw'      => $saw,
                'ditolak'  => $lamaran->ditolak((int) $lowongan['id']),
                'diterima' => $lamaran->jumlahDiterima((int) $lowongan['id']),
            ]);
            return;
        }

        $profil = (new Profil())->ambil($user_id);
        $this->view('lowongan/detail_pelamar', [
            'judul'        => $lowongan['judul'],
            'lowongan'     => $lowongan,
            'lamaran_saya' => $lamaran->lamaranPelamarDi((int) $lowongan['id'], $user_id),
            'alasan'       => $profil ? Screening::cek($profil, $lowongan) : ['profil belum lengkap'],
            'error'        => ambil_error(),
        ]);
    }

    public function form(): void
    {
        $this->wajibLogin('hrd');
        $model = new Lowongan();
        $id = $this->idDariUrl();

        $data = [
            'judul' => '', 'divisi' => '', 'deskripsi' => '', 'kuota' => '1',
            'batas_lamar' => date('Y-m-d', strtotime('+14 day')), 'status' => 'Buka',
            'min_ipk' => '3.00', 'min_pengalaman' => '0', 'min_tes' => '70', 'jurusan_ids' => [],
            'bobot_ipk' => '25', 'bobot_pengalaman' => '25', 'bobot_tes' => '25', 'bobot_interview' => '25',
        ];
        if ($id) {
            $data = $model->cari($id) ?? $this->redirect('lowongan', [], 'Lowongan tidak ditemukan.');
        }

        $error = [];
        if ($this->isPost()) {
            [$data, $error] = Lowongan::validasi($_POST);
            if (!$error) {
                $tujuan = $model->simpan($data, $id ?: null);
                Log::catat($id ? 'Ubah lowongan' : 'Buka lowongan', $data['judul']);
                $this->redirect('lowongan/detail', ['id' => $tujuan], $id ? 'Lowongan berhasil diperbarui.' : 'Lowongan berhasil dibuka.');
            }
        }

        $this->view('lowongan/form', [
            'judul'   => $id ? 'Edit lowongan' : 'Buka lowongan',
            'data'    => $data,
            'id'      => $id,
            'error'   => $error,
            'jurusan' => (new Jurusan())->daftar(),
        ]);
    }

    public function hapus(): void
    {
        $this->wajibLogin('hrd');
        if (!$this->isPost()) {
            $this->redirect('lowongan');
        }
        $model = new Lowongan();
        $lowongan = $model->cari((int) ($_POST['id'] ?? 0));
        $berhasil = $model->hapus((int) ($_POST['id'] ?? 0));
        if ($berhasil) {
            Log::catat('Hapus lowongan', $lowongan['judul']);
        }
        $this->redirect('lowongan', [], $berhasil ? 'Lowongan beserta lamaran dan berkasnya berhasil dihapus.' : 'Lowongan tidak ditemukan.');
    }
}
