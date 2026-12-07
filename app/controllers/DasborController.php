<?php
class DasborController extends Controller
{
    public function beranda(): void
    {
        $this->wajibLogin();
        $tujuan = ['admin' => 'admin', 'hrd' => 'dasbor'][$_SESSION['role']] ?? 'lamaran';
        $this->redirect($tujuan);
    }

    public function index(): void
    {
        $this->wajibLogin('hrd');
        $lamaran = new Lamaran();
        $lowongan = array_filter((new Lowongan())->semuaDenganRekap(), fn($w) => Lowongan::bisaDilamar($w));

        $this->view('dasbor/index', [
            'judul'    => 'Dasbor',
            'ringkas'  => $lamaran->ringkasan(),
            'tertunda' => $lamaran->tertunda(),
            'lowongan' => $lowongan,
        ]);
    }
}
