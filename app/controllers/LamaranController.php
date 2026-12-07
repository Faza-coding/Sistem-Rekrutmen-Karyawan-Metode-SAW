<?php
class LamaranController extends Controller
{
    public function index(): void
    {
        $user_id = $this->wajibLogin('pelamar');
        $this->view('lamaran/index', ['judul' => 'Lamaran saya', 'daftar' => (new Lamaran())->milikPelamar($user_id)]);
    }

    public function kirim(): void
    {
        $user_id = $this->wajibLogin('pelamar');
        if (!$this->isPost()) {
            $this->redirect('lowongan');
        }

        $lowongan_id = (int) ($_POST['lowongan_id'] ?? 0);
        $sumber = $_POST['sumber'] ?? '';
        $lowongan = (new Lowongan())->cari($lowongan_id);
        $model = new Lamaran();

        if (!$lowongan || !Lowongan::bisaDilamar($lowongan)) {
            $this->redirect('lowongan', [], 'Lowongan sudah ditutup.');
        }
        if ($model->lamaranPelamarDi($lowongan_id, $user_id)) {
            $this->redirect('lowongan/detail', ['id' => $lowongan_id], 'Kamu sudah melamar posisi ini.');
        }

        $error = [];
        if (!in_array($sumber, DAFTAR_SUMBER, true)) {
            $error[] = 'Sumber informasi tidak valid.';
        }
        $profil = (new Profil())->ambil($user_id);
        if (!$profil) {
            $error[] = 'Lengkapi profil terlebih dahulu.';
        }
        foreach (['cv' => 'CV', 'transkrip' => 'Transkrip nilai'] as $kunci => $label) {
            $pesan = UploadPdf::periksa($_FILES[$kunci] ?? null, $label);
            if ($pesan) {
                $error[] = $pesan;
            }
        }

        if ($error) {
            simpan_error($error);
            $this->redirect('lowongan/detail', ['id' => $lowongan_id]);
        }

        $cv = UploadPdf::simpan($_FILES['cv']);
        $transkrip = UploadPdf::simpan($_FILES['transkrip']);

        try {
            [$id, $alasan] = $model->kirim($lowongan, $user_id, $sumber, $profil, $cv, $transkrip);
        } catch (Throwable $ex) {
            UploadPdf::hapus($cv);
            UploadPdf::hapus($transkrip);
            $this->redirect('lowongan/detail', ['id' => $lowongan_id], 'Gagal mengirim lamaran.');
        }

        Log::catat('Kirim lamaran', $lowongan['judul'] . ($alasan ? ' · ditolak otomatis: ' . implode('; ', $alasan) : ' · lolos screening'));
        $pesan = $alasan
            ? 'Lamaran tidak memenuhi syarat minimal: ' . implode('; ', $alasan) . '.'
            : 'Lamaran berhasil dikirim dan lolos screening otomatis.';
        $this->redirect('lamaran/detail', ['id' => $id], $pesan);
    }

    public function detail(): void
    {
        $lamaran = $this->ambilLamaranYangBoleh();
        $model = new Lamaran();

        $lowongan = (new Lowongan())->cari((int) $lamaran['lowongan_id']);
        $posisi_saw = null;
        if (is_hrd() && $lamaran['tahap'] !== 'Ditolak') {
            $saw = Saw::hitung($lowongan, $model->kandidatAktif((int) $lamaran['lowongan_id']));
            foreach ($saw['kandidat'] as $k) {
                if ((int) $k['id'] === (int) $lamaran['id']) {
                    $posisi_saw = $k + ['total' => count($saw['kandidat'])];
                }
            }
        }

        $this->view('lamaran/detail', [
            'judul'         => is_hrd() ? $lamaran['nama'] : $lamaran['judul'],
            'lamaran'       => $lamaran,
            'riwayat'       => $model->riwayat((int) $lamaran['id']),
            'posisi_saw'    => $posisi_saw,
            'final'         => in_array($lamaran['tahap'], ['Diterima', 'Ditolak'], true),
            'pilihan_tahap' => array_filter(DAFTAR_TAHAP, fn($t) => $t === 'Ditolak' || tahap($t) > tahap($lamaran['tahap'])),
            'error'         => ambil_error(),
            'lowongan'      => $lowongan,
            'jurusan'       => (new Jurusan())->daftar(),
            'pesan'         => Pesan::buat($lamaran),
        ]);
    }

    public function verifikasi(): void
    {
        $this->wajibLogin('hrd');
        $lamaran = $this->ambilLamaranYangBoleh();
        $id = (int) $lamaran['id'];

        if (!$this->isPost() || $lamaran['tahap'] !== 'Seleksi Berkas') {
            $this->redirect('lamaran/detail', ['id' => $id], 'Verifikasi hanya bisa dilakukan di tahap Seleksi Berkas.');
        }

        $ipk = str_replace(',', '.', trim($_POST['ipk'] ?? ''));
        $pengalaman = trim($_POST['pengalaman'] ?? '');
        $jenjang = $_POST['jenjang'] ?? '';
        $jurusan_id = (int) ($_POST['jurusan_id'] ?? 0);
        $catatan = trim($_POST['catatan'] ?? '');
        $nama_jurusan = array_column((new Jurusan())->daftar(), 'nama', 'id')[$jurusan_id] ?? null;

        $error = [];
        if (!in_array($jenjang, DAFTAR_JENJANG, true)) {
            $error[] = 'Jenjang tidak valid.';
        }
        if ($nama_jurusan === null) {
            $error[] = 'Jurusan tidak valid.';
        }
        if (!is_numeric($ipk) || $ipk < 0 || $ipk > 4) {
            $error[] = 'IPK sesuai dokumen harus angka 0 sampai 4.';
        }
        if (!ctype_digit($pengalaman) || (int) $pengalaman > 40) {
            $error[] = 'Pengalaman sesuai dokumen harus 0 sampai 40 tahun.';
        }
        if ($error) {
            simpan_error($error);
            $this->redirect('lamaran/detail', ['id' => $id]);
        }

        $data = [
            'jenjang'    => $jenjang,
            'jurusan_id' => $jurusan_id,
            'jurusan'    => $nama_jurusan,
            'ipk'        => (float) $ipk,
            'pengalaman' => (int) $pengalaman,
        ];
        $lowongan = (new Lowongan())->cari((int) $lamaran['lowongan_id']);
        [$status, $alasan] = (new Lamaran())->simpanVerifikasi($lamaran, $lowongan, $data, $catatan !== '' ? $catatan : null);

        Log::catat('Verifikasi berkas', $lamaran['nama'] . ' · ' . $lamaran['judul'] . " · data $status" . ($alasan ? ' · ditolak otomatis' : ''));
        $pesan = "Verifikasi disimpan: data $status.";
        if ($alasan) {
            $pesan .= ' Pelamar otomatis ditolak karena ' . implode('; ', $alasan) . '.';
        }
        $this->redirect('lamaran/detail', ['id' => $id], $pesan);
    }

    public function nilai(): void
    {
        $this->wajibLogin('hrd');
        $lamaran = $this->ambilLamaranYangBoleh();
        $id = (int) $lamaran['id'];

        $nilai = [];
        foreach (['nilai_tes', 'nilai_interview'] as $f) {
            $v = str_replace(',', '.', trim($_POST[$f] ?? ''));
            if ($v === '') {
                $nilai[$f] = null;
            } elseif (is_numeric($v) && $v >= 0 && $v <= 100) {
                $nilai[$f] = (float) $v;
            } else {
                simpan_error(['Nilai harus angka 0 sampai 100, atau dikosongkan.']);
                $this->redirect('lamaran/detail', ['id' => $id]);
            }
        }

        if (in_array($lamaran['tahap'], ['Diterima', 'Ditolak'], true)) {
            $this->redirect('lamaran/detail', ['id' => $id], 'Nilai lamaran yang sudah final tidak bisa diubah.');
        }

        $lowongan = (new Lowongan())->cari((int) $lamaran['lowongan_id']);
        $alasan = (new Lamaran())->simpanNilai($lamaran, $lowongan, $nilai['nilai_tes'], $nilai['nilai_interview']);
        Log::catat('Input nilai', $lamaran['nama'] . ' · ' . $lamaran['judul'] . ' · tes ' . angka($nilai['nilai_tes'], 0)
            . ', interview ' . angka($nilai['nilai_interview'], 0) . ($alasan ? ' · ditolak otomatis' : ''));
        $pesan = $alasan ? "Nilai disimpan. Pelamar otomatis ditolak karena $alasan." : 'Nilai berhasil disimpan.';
        $this->redirect('lamaran/detail', ['id' => $id], $pesan);
    }

    public function tahap(): void
    {
        $this->wajibLogin('hrd');
        $lamaran = $this->ambilLamaranYangBoleh();
        $id = (int) $lamaran['id'];
        $baru = $_POST['tahap'] ?? '';
        $keterangan = trim($_POST['keterangan'] ?? '');
        $model = new Lamaran();

        $error = null;
        if (!$this->isPost()) {
            $error = 'Permintaan tidak valid.';
        } elseif (in_array($lamaran['tahap'], ['Diterima', 'Ditolak'], true)) {
            $error = 'Lamaran ini sudah final dan tidak bisa diubah lagi.';
        } elseif (!in_array($baru, DAFTAR_TAHAP, true)) {
            $error = 'Tahap tidak valid.';
        } elseif ($baru !== 'Ditolak' && tahap($baru) <= tahap($lamaran['tahap'])) {
            $error = 'Tahap hanya bisa maju ke tahap berikutnya, atau ditolak.';
        } elseif ($baru !== 'Ditolak' && $lamaran['verifikasi'] === 'Belum') {
            $error = 'Verifikasi berkas pelamar terlebih dahulu.';
        } elseif (tahap($baru) >= tahap('Interview') && $lamaran['nilai_tes'] === null) {
            $error = 'Isi nilai tes sebelum memindahkan pelamar ke tahap Interview.';
        } elseif (tahap($baru) >= tahap('Interview') && (float) $lamaran['nilai_tes'] < (float) $lamaran['min_tes']) {
            $error = 'Nilai tes pelamar di bawah batas minimal ' . angka($lamaran['min_tes'], 0) . '.';
        } elseif ($baru === 'Diterima' && $lamaran['nilai_interview'] === null) {
            $error = 'Isi nilai interview sebelum menerima pelamar.';
        } elseif ($baru === 'Diterima' && $model->jumlahDiterima((int) $lamaran['lowongan_id']) >= (int) $lamaran['kuota']) {
            $error = 'Kuota lowongan ini sudah terpenuhi.';
        }

        if ($error) {
            simpan_error([$error]);
            $this->redirect('lamaran/detail', ['id' => $id]);
        }

        $model->ubahTahap($id, $baru, $keterangan !== '' ? $keterangan : null);
        Log::catat('Ubah tahap', $lamaran['nama'] . ' · ' . $lamaran['judul'] . ' · ' . $lamaran['tahap'] . " → $baru");
        $this->redirect('lamaran/detail', ['id' => $id], "Tahap diubah menjadi $baru.");
    }

    private function ambilLamaranYangBoleh(): array
    {
        $user_id = $this->wajibLogin();
        $lamaran = (new Lamaran())->cari($this->idDariUrl());

        if (!$lamaran || (!is_hrd() && (int) $lamaran['pelamar_id'] !== $user_id)) {
            $this->redirect('beranda', [], 'Lamaran tidak ditemukan.');
        }
        return $lamaran;
    }
}
