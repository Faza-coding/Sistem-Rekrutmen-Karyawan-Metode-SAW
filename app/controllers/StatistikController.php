<?php
class StatistikController extends Controller
{
    public function index(): void
    {
        $this->wajibLogin('hrd');
        $pilih = (int) ($_GET['lowongan'] ?? 0);

        $this->view('statistik/index', [
            'judul'    => 'Statistik',
            'pilih'    => $pilih,
            'lowongan' => (new Lowongan())->daftarJudul(),
            'hasil'    => Analisis::olah((new Lamaran())->dataStatistik($pilih)),
        ]);
    }
}
