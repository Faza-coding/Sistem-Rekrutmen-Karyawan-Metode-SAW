DROP DATABASE IF EXISTS sistem_rekrutmen;
CREATE DATABASE sistem_rekrutmen CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sistem_rekrutmen;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    username   VARCHAR(30)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin','hrd','pelamar') NOT NULL DEFAULT 'pelamar',
    aktif      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pengaturan (
    kunci VARCHAR(50)  PRIMARY KEY,
    nilai VARCHAR(255) NOT NULL
);

CREATE TABLE log_aktivitas (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    aksi    VARCHAR(50)  NOT NULL,
    detail  VARCHAR(255) NULL,
    ip      VARCHAR(45)  NULL,
    waktu   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE jurusan (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE profil_pelamar (
    user_id    INT PRIMARY KEY,
    email      VARCHAR(100) NOT NULL,
    jenjang    ENUM('D3','D4','S1','S2') NOT NULL,
    jurusan_id INT NOT NULL,
    ipk        DECIMAL(3,2) NOT NULL,
    pengalaman TINYINT      NOT NULL DEFAULT 0,
    no_hp      VARCHAR(20)  NULL,
    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (jurusan_id) REFERENCES jurusan(id)
);

CREATE TABLE lowongan (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    judul             VARCHAR(100) NOT NULL,
    divisi            VARCHAR(50)  NOT NULL,
    deskripsi         TEXT         NULL,
    kuota             INT          NOT NULL,
    batas_lamar       DATE         NOT NULL,
    status            ENUM('Buka','Tutup') NOT NULL DEFAULT 'Buka',
    min_ipk           DECIMAL(3,2) NOT NULL DEFAULT 0,
    min_pengalaman    TINYINT      NOT NULL DEFAULT 0,
    min_tes           DECIMAL(5,2) NOT NULL DEFAULT 0,
    bobot_ipk         INT NOT NULL,
    bobot_pengalaman  INT NOT NULL,
    bobot_tes         INT NOT NULL,
    bobot_interview   INT NOT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE lowongan_jurusan (
    lowongan_id INT NOT NULL,
    jurusan_id  INT NOT NULL,
    PRIMARY KEY (lowongan_id, jurusan_id),
    FOREIGN KEY (lowongan_id) REFERENCES lowongan(id) ON DELETE CASCADE,
    FOREIGN KEY (jurusan_id)  REFERENCES jurusan(id)
);

CREATE TABLE lamaran (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    lowongan_id        INT NOT NULL,
    pelamar_id         INT NOT NULL,
    sumber             VARCHAR(50) NOT NULL,
    tahap              ENUM('Seleksi Berkas','Tes','Interview','Diterima','Ditolak') NOT NULL DEFAULT 'Seleksi Berkas',
    jenjang            ENUM('D3','D4','S1','S2') NOT NULL,
    jurusan_id         INT NOT NULL,
    ipk                DECIMAL(3,2) NOT NULL,
    pengalaman         TINYINT NOT NULL,
    file_cv            VARCHAR(100) NOT NULL,
    file_transkrip     VARCHAR(100) NOT NULL,
    verifikasi         ENUM('Belum','Sesuai','Dikoreksi') NOT NULL DEFAULT 'Belum',
    catatan_verifikasi VARCHAR(255) NULL,
    nilai_tes          DECIMAL(5,2) NULL,
    nilai_interview    DECIMAL(5,2) NULL,
    tanggal_lamar      DATE NOT NULL,
    UNIQUE (lowongan_id, pelamar_id),
    FOREIGN KEY (lowongan_id) REFERENCES lowongan(id) ON DELETE CASCADE,
    FOREIGN KEY (pelamar_id)  REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (jurusan_id)  REFERENCES jurusan(id)
);

CREATE TABLE riwayat_tahap (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    lamaran_id  INT NOT NULL,
    tahap       ENUM('Seleksi Berkas','Tes','Interview','Diterima','Ditolak') NOT NULL,
    tanggal     DATE NOT NULL,
    keterangan  VARCHAR(255) NULL,
    FOREIGN KEY (lamaran_id) REFERENCES lamaran(id) ON DELETE CASCADE
);

INSERT INTO jurusan (nama) VALUES
('Teknik Informatika'),
('Sistem Informasi'),
('Ilmu Komputer'),
('Manajemen Informatika'),
('Statistika'),
('Matematika'),
('Desain Komunikasi Visual'),
('Manajemen'),
('Akuntansi'),
('Ilmu Komunikasi'),
('Hukum'),
('Psikologi');

INSERT INTO users (nama, username, password, role) VALUES
('Rina Hapsari', 'hrd', '$2y$10$bTrdeiFhgcFBLEhWizxN2.0I6rQ0ph1GBx1aCJYnxywA73usM/IH2', 'hrd'),
('Andi Pratama', 'andi', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Bunga Lestari', 'bunga', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Citra Maharani', 'citra', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Dimas Saputra', 'dimas', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Eka Wulandari', 'eka', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Fajar Nugroho', 'fajar', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Gita Permata', 'gita', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Hadi Kurniawan', 'hadi', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Intan Sari', 'intan', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Joko Susilo', 'joko', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Kirana Dewi', 'kirana', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Lukman Hakim', 'lukman', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Rafael Moses', 'rafael', '$2y$10$RIhzKBuWK2cwX3ukLldxhOKboEyMEB6B8MBG.QF3dM2RMugjWbu1C', 'pelamar'),
('Admin Sistem', 'admin', '$2y$10$P5a76570FcO.SsCk5H5onudZU88iLNzP3Fzzi5L4KPIkB0XIHIXbu', 'admin');

INSERT INTO pengaturan (kunci, nilai) VALUES
('nama_perusahaan', 'PT Nusantara Digital'),
('batas_tertunda', '7');

INSERT INTO profil_pelamar (user_id, email, jenjang, jurusan_id, ipk, pengalaman, no_hp) VALUES
(2, 'andi@example.com', 'S1', 1, 3.65, 1, '081200000002'),
(3, 'bunga@example.com', 'S1', 2, 3.82, 0, '081200000003'),
(4, 'citra@example.com', 'S1', 1, 3.40, 2, '081200000004'),
(5, 'dimas@example.com', 'D3', 4, 3.10, 3, '081200000005'),
(6, 'eka@example.com', 'S1', 7, 3.55, 1, '081200000006'),
(7, 'fajar@example.com', 'S1', 5, 3.75, 0, '081200000007'),
(8, 'gita@example.com', 'S1', 6, 3.90, 1, '081200000008'),
(9, 'hadi@example.com', 'S1', 1, 3.20, 4, '081200000009'),
(10, 'intan@example.com', 'S1', 7, 3.70, 2, '081200000010'),
(11, 'joko@example.com', 'S1', 2, 2.95, 1, '081200000011'),
(12, 'kirana@example.com', 'S1', 5, 3.60, 2, '081200000012'),
(13, 'lukman@example.com', 'S1', 1, 3.35, 0, '081200000013'),
(14, 'rafael@example.com', 'S1', 11, 3.60, 2, '081200000014');

INSERT INTO lowongan (judul, divisi, deskripsi, kuota, batas_lamar, status, min_ipk, min_pengalaman, min_tes, bobot_ipk, bobot_pengalaman, bobot_tes, bobot_interview) VALUES
('Backend Developer Intern', 'IT', 'Membangun dan merawat API layanan internal menggunakan PHP dan MySQL.', 2, CURDATE() + INTERVAL 10 DAY, 'Buka', 3.00, 0, 70, 20, 15, 35, 30),
('UI/UX Designer', 'Produk', 'Merancang alur dan tampilan aplikasi mobile serta web.', 1, CURDATE() + INTERVAL 5 DAY, 'Buka', 3.00, 1, 70, 15, 25, 30, 30),
('Data Analyst', 'Bisnis', 'Mengolah data penjualan dan menyusun laporan rutin untuk manajemen.', 2, CURDATE() - INTERVAL 3 DAY, 'Tutup', 3.25, 0, 75, 25, 15, 30, 30);

INSERT INTO lowongan_jurusan (lowongan_id, jurusan_id) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 6),
(2, 7),
(2, 1),
(2, 2),
(3, 5),
(3, 6),
(3, 1),
(3, 2);

INSERT INTO lamaran (lowongan_id, pelamar_id, sumber, tahap, jenjang, jurusan_id, ipk, pengalaman, file_cv, file_transkrip, verifikasi, nilai_tes, nilai_interview, tanggal_lamar) VALUES
(1, 2, 'LinkedIn', 'Interview', 'S1', 1, 3.65, 1, 'contoh-cv-1.pdf', 'contoh-transkrip-1.pdf', 'Sesuai', 85, 84, CURDATE() - INTERVAL 20 DAY),
(1, 4, 'Job Fair Kampus', 'Interview', 'S1', 1, 3.40, 2, 'contoh-cv-2.pdf', 'contoh-transkrip-2.pdf', 'Sesuai', 78, 76, CURDATE() - INTERVAL 19 DAY),
(1, 9, 'Referensi Karyawan', 'Tes', 'S1', 1, 3.20, 4, 'contoh-cv-3.pdf', 'contoh-transkrip-3.pdf', 'Sesuai', 88, NULL, CURDATE() - INTERVAL 18 DAY),
(1, 5, 'JobStreet', 'Tes', 'D3', 4, 3.10, 3, 'contoh-cv-4.pdf', 'contoh-transkrip-4.pdf', 'Sesuai', NULL, NULL, CURDATE() - INTERVAL 17 DAY),
(1, 11, 'JobStreet', 'Ditolak', 'S1', 2, 2.95, 1, 'contoh-cv-5.pdf', 'contoh-transkrip-5.pdf', 'Belum', NULL, NULL, CURDATE() - INTERVAL 20 DAY),
(1, 13, 'Website Perusahaan', 'Seleksi Berkas', 'S1', 1, 3.35, 0, 'contoh-cv-6.pdf', 'contoh-transkrip-6.pdf', 'Belum', NULL, NULL, CURDATE() - INTERVAL 2 DAY),
(1, 8, 'LinkedIn', 'Seleksi Berkas', 'S1', 6, 3.90, 1, 'contoh-cv-7.pdf', 'contoh-transkrip-7.pdf', 'Belum', NULL, NULL, CURDATE() - INTERVAL 11 DAY),
(1, 14, 'LinkedIn', 'Ditolak', 'S1', 11, 3.60, 2, 'contoh-cv-8.pdf', 'contoh-transkrip-8.pdf', 'Belum', NULL, NULL, CURDATE() - INTERVAL 4 DAY),
(2, 6, 'LinkedIn', 'Interview', 'S1', 7, 3.55, 1, 'contoh-cv-9.pdf', 'contoh-transkrip-9.pdf', 'Sesuai', 82, 80, CURDATE() - INTERVAL 15 DAY),
(2, 10, 'Referensi Karyawan', 'Interview', 'S1', 7, 3.70, 2, 'contoh-cv-10.pdf', 'contoh-transkrip-10.pdf', 'Sesuai', 90, NULL, CURDATE() - INTERVAL 14 DAY),
(2, 3, 'JobStreet', 'Ditolak', 'S1', 2, 3.82, 0, 'contoh-cv-11.pdf', 'contoh-transkrip-11.pdf', 'Belum', NULL, NULL, CURDATE() - INTERVAL 13 DAY),
(2, 12, 'Job Fair Kampus', 'Ditolak', 'S1', 5, 3.60, 2, 'contoh-cv-12.pdf', 'contoh-transkrip-12.pdf', 'Belum', NULL, NULL, CURDATE() - INTERVAL 1 DAY),
(3, 7, 'LinkedIn', 'Diterima', 'S1', 5, 3.75, 0, 'contoh-cv-13.pdf', 'contoh-transkrip-13.pdf', 'Sesuai', 86, 88, CURDATE() - INTERVAL 40 DAY),
(3, 8, 'Referensi Karyawan', 'Diterima', 'S1', 6, 3.90, 1, 'contoh-cv-14.pdf', 'contoh-transkrip-14.pdf', 'Sesuai', 91, 85, CURDATE() - INTERVAL 41 DAY),
(3, 12, 'JobStreet', 'Ditolak', 'S1', 5, 3.60, 2, 'contoh-cv-15.pdf', 'contoh-transkrip-15.pdf', 'Sesuai', 80, 70, CURDATE() - INTERVAL 39 DAY),
(3, 3, 'Website Perusahaan', 'Ditolak', 'S1', 2, 3.82, 0, 'contoh-cv-16.pdf', 'contoh-transkrip-16.pdf', 'Sesuai', 62, NULL, CURDATE() - INTERVAL 38 DAY),
(3, 11, 'Job Fair Kampus', 'Ditolak', 'S1', 2, 2.95, 1, 'contoh-cv-17.pdf', 'contoh-transkrip-17.pdf', 'Belum', NULL, NULL, CURDATE() - INTERVAL 37 DAY);

INSERT INTO riwayat_tahap (lamaran_id, tahap, tanggal, keterangan) VALUES
(1, 'Seleksi Berkas', CURDATE() - INTERVAL 20 DAY, 'Lolos screening otomatis'),
(1, 'Tes', CURDATE() - INTERVAL 14 DAY, 'Berkas sesuai'),
(1, 'Interview', CURDATE() - INTERVAL 6 DAY, 'Nilai tes di atas batas'),
(2, 'Seleksi Berkas', CURDATE() - INTERVAL 19 DAY, 'Lolos screening otomatis'),
(2, 'Tes', CURDATE() - INTERVAL 14 DAY, 'Berkas sesuai'),
(2, 'Interview', CURDATE() - INTERVAL 5 DAY, NULL),
(3, 'Seleksi Berkas', CURDATE() - INTERVAL 18 DAY, 'Lolos screening otomatis'),
(3, 'Tes', CURDATE() - INTERVAL 12 DAY, 'Direferensikan tim IT'),
(4, 'Seleksi Berkas', CURDATE() - INTERVAL 17 DAY, 'Lolos screening otomatis'),
(4, 'Tes', CURDATE() - INTERVAL 10 DAY, 'Berkas sesuai'),
(5, 'Seleksi Berkas', CURDATE() - INTERVAL 20 DAY, NULL),
(5, 'Ditolak', CURDATE() - INTERVAL 20 DAY, 'Otomatis: IPK 2,95 di bawah syarat minimal 3,00'),
(6, 'Seleksi Berkas', CURDATE() - INTERVAL 2 DAY, 'Lolos screening otomatis'),
(7, 'Seleksi Berkas', CURDATE() - INTERVAL 11 DAY, 'Lolos screening otomatis'),
(8, 'Seleksi Berkas', CURDATE() - INTERVAL 4 DAY, NULL),
(8, 'Ditolak', CURDATE() - INTERVAL 4 DAY, 'Otomatis: jurusan Hukum tidak termasuk syarat'),
(9, 'Seleksi Berkas', CURDATE() - INTERVAL 15 DAY, 'Lolos screening otomatis'),
(9, 'Tes', CURDATE() - INTERVAL 10 DAY, 'Portofolio kuat'),
(9, 'Interview', CURDATE() - INTERVAL 3 DAY, NULL),
(10, 'Seleksi Berkas', CURDATE() - INTERVAL 14 DAY, 'Lolos screening otomatis'),
(10, 'Tes', CURDATE() - INTERVAL 9 DAY, 'Berkas sesuai'),
(10, 'Interview', CURDATE() - INTERVAL 2 DAY, NULL),
(11, 'Seleksi Berkas', CURDATE() - INTERVAL 13 DAY, NULL),
(11, 'Ditolak', CURDATE() - INTERVAL 13 DAY, 'Otomatis: pengalaman 0 tahun, syarat minimal 1 tahun'),
(12, 'Seleksi Berkas', CURDATE() - INTERVAL 1 DAY, NULL),
(12, 'Ditolak', CURDATE() - INTERVAL 1 DAY, 'Otomatis: jurusan Statistika tidak termasuk syarat'),
(13, 'Seleksi Berkas', CURDATE() - INTERVAL 40 DAY, 'Lolos screening otomatis'),
(13, 'Tes', CURDATE() - INTERVAL 33 DAY, 'Berkas sesuai'),
(13, 'Interview', CURDATE() - INTERVAL 25 DAY, NULL),
(13, 'Diterima', CURDATE() - INTERVAL 18 DAY, 'Mulai bulan depan'),
(14, 'Seleksi Berkas', CURDATE() - INTERVAL 41 DAY, 'Lolos screening otomatis'),
(14, 'Tes', CURDATE() - INTERVAL 34 DAY, 'Berkas sesuai'),
(14, 'Interview', CURDATE() - INTERVAL 26 DAY, NULL),
(14, 'Diterima', CURDATE() - INTERVAL 18 DAY, NULL),
(15, 'Seleksi Berkas', CURDATE() - INTERVAL 39 DAY, 'Lolos screening otomatis'),
(15, 'Tes', CURDATE() - INTERVAL 33 DAY, 'Berkas sesuai'),
(15, 'Interview', CURDATE() - INTERVAL 25 DAY, NULL),
(15, 'Ditolak', CURDATE() - INTERVAL 19 DAY, 'Kuota sudah terpenuhi'),
(16, 'Seleksi Berkas', CURDATE() - INTERVAL 38 DAY, 'Lolos screening otomatis'),
(16, 'Tes', CURDATE() - INTERVAL 32 DAY, 'Berkas sesuai'),
(16, 'Ditolak', CURDATE() - INTERVAL 27 DAY, 'Otomatis: nilai tes 62 di bawah batas minimal 75'),
(17, 'Seleksi Berkas', CURDATE() - INTERVAL 37 DAY, NULL),
(17, 'Ditolak', CURDATE() - INTERVAL 37 DAY, 'Otomatis: IPK 2,95 di bawah syarat minimal 3,25');

INSERT INTO log_aktivitas (user_id, aksi, detail, ip, waktu) VALUES
(8, 'Kirim lamaran', 'Data Analyst · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 41 DAY + INTERVAL 9 HOUR)),
(7, 'Kirim lamaran', 'Data Analyst · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 40 DAY + INTERVAL 9 HOUR)),
(12, 'Kirim lamaran', 'Data Analyst · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 39 DAY + INTERVAL 9 HOUR)),
(3, 'Kirim lamaran', 'Data Analyst · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 38 DAY + INTERVAL 9 HOUR)),
(11, 'Kirim lamaran', 'Data Analyst · ditolak otomatis: IPK 2,95 di bawah syarat minimal 3,25', '127.0.0.1', (CURDATE() - INTERVAL 37 DAY + INTERVAL 9 HOUR)),
(1, 'Verifikasi berkas', 'Gita Permata · Data Analyst · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 34 DAY + INTERVAL 10 HOUR)),
(1, 'Ubah tahap', 'Gita Permata · Data Analyst · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 34 DAY + INTERVAL 11 HOUR)),
(1, 'Verifikasi berkas', 'Fajar Nugroho · Data Analyst · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 33 DAY + INTERVAL 10 HOUR)),
(1, 'Verifikasi berkas', 'Kirana Dewi · Data Analyst · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 33 DAY + INTERVAL 10 HOUR)),
(1, 'Ubah tahap', 'Fajar Nugroho · Data Analyst · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 33 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Kirana Dewi · Data Analyst · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 33 DAY + INTERVAL 11 HOUR)),
(1, 'Verifikasi berkas', 'Bunga Lestari · Data Analyst · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 32 DAY + INTERVAL 10 HOUR)),
(1, 'Ubah tahap', 'Bunga Lestari · Data Analyst · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 32 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Bunga Lestari · Data Analyst · Tes → Ditolak', '127.0.0.1', (CURDATE() - INTERVAL 27 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Gita Permata · Data Analyst · Tes → Interview', '127.0.0.1', (CURDATE() - INTERVAL 26 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Fajar Nugroho · Data Analyst · Tes → Interview', '127.0.0.1', (CURDATE() - INTERVAL 25 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Kirana Dewi · Data Analyst · Tes → Interview', '127.0.0.1', (CURDATE() - INTERVAL 25 DAY + INTERVAL 11 HOUR)),
(2, 'Kirim lamaran', 'Backend Developer Intern · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 20 DAY + INTERVAL 9 HOUR)),
(11, 'Kirim lamaran', 'Backend Developer Intern · ditolak otomatis: IPK 2,95 di bawah syarat minimal 3,00', '127.0.0.1', (CURDATE() - INTERVAL 20 DAY + INTERVAL 9 HOUR)),
(4, 'Kirim lamaran', 'Backend Developer Intern · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 19 DAY + INTERVAL 9 HOUR)),
(1, 'Ubah tahap', 'Kirana Dewi · Data Analyst · Interview → Ditolak', '127.0.0.1', (CURDATE() - INTERVAL 19 DAY + INTERVAL 11 HOUR)),
(9, 'Kirim lamaran', 'Backend Developer Intern · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 18 DAY + INTERVAL 9 HOUR)),
(1, 'Ubah tahap', 'Fajar Nugroho · Data Analyst · Interview → Diterima', '127.0.0.1', (CURDATE() - INTERVAL 18 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Gita Permata · Data Analyst · Interview → Diterima', '127.0.0.1', (CURDATE() - INTERVAL 18 DAY + INTERVAL 11 HOUR)),
(5, 'Kirim lamaran', 'Backend Developer Intern · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 17 DAY + INTERVAL 9 HOUR)),
(6, 'Kirim lamaran', 'UI/UX Designer · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 15 DAY + INTERVAL 9 HOUR)),
(10, 'Kirim lamaran', 'UI/UX Designer · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 14 DAY + INTERVAL 9 HOUR)),
(1, 'Verifikasi berkas', 'Andi Pratama · Backend Developer Intern · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 14 DAY + INTERVAL 10 HOUR)),
(1, 'Verifikasi berkas', 'Citra Maharani · Backend Developer Intern · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 14 DAY + INTERVAL 10 HOUR)),
(1, 'Ubah tahap', 'Andi Pratama · Backend Developer Intern · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 14 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Citra Maharani · Backend Developer Intern · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 14 DAY + INTERVAL 11 HOUR)),
(3, 'Kirim lamaran', 'UI/UX Designer · ditolak otomatis: pengalaman 0 tahun, syarat minimal 1 tahun', '127.0.0.1', (CURDATE() - INTERVAL 13 DAY + INTERVAL 9 HOUR)),
(1, 'Verifikasi berkas', 'Hadi Kurniawan · Backend Developer Intern · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 12 DAY + INTERVAL 10 HOUR)),
(1, 'Ubah tahap', 'Hadi Kurniawan · Backend Developer Intern · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 12 DAY + INTERVAL 11 HOUR)),
(8, 'Kirim lamaran', 'Backend Developer Intern · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 11 DAY + INTERVAL 9 HOUR)),
(1, 'Verifikasi berkas', 'Dimas Saputra · Backend Developer Intern · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 10 DAY + INTERVAL 10 HOUR)),
(1, 'Verifikasi berkas', 'Eka Wulandari · UI/UX Designer · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 10 DAY + INTERVAL 10 HOUR)),
(1, 'Ubah tahap', 'Dimas Saputra · Backend Developer Intern · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 10 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Eka Wulandari · UI/UX Designer · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 10 DAY + INTERVAL 11 HOUR)),
(1, 'Verifikasi berkas', 'Intan Sari · UI/UX Designer · data Sesuai', '127.0.0.1', (CURDATE() - INTERVAL 9 DAY + INTERVAL 10 HOUR)),
(1, 'Ubah tahap', 'Intan Sari · UI/UX Designer · Seleksi Berkas → Tes', '127.0.0.1', (CURDATE() - INTERVAL 9 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Andi Pratama · Backend Developer Intern · Tes → Interview', '127.0.0.1', (CURDATE() - INTERVAL 6 DAY + INTERVAL 11 HOUR)),
(1, 'Ubah tahap', 'Citra Maharani · Backend Developer Intern · Tes → Interview', '127.0.0.1', (CURDATE() - INTERVAL 5 DAY + INTERVAL 11 HOUR)),
(14, 'Kirim lamaran', 'Backend Developer Intern · ditolak otomatis: jurusan Hukum tidak termasuk syarat', '127.0.0.1', (CURDATE() - INTERVAL 4 DAY + INTERVAL 9 HOUR)),
(1, 'Ubah tahap', 'Eka Wulandari · UI/UX Designer · Tes → Interview', '127.0.0.1', (CURDATE() - INTERVAL 3 DAY + INTERVAL 11 HOUR)),
(13, 'Kirim lamaran', 'Backend Developer Intern · lolos screening', '127.0.0.1', (CURDATE() - INTERVAL 2 DAY + INTERVAL 9 HOUR)),
(1, 'Ubah tahap', 'Intan Sari · UI/UX Designer · Tes → Interview', '127.0.0.1', (CURDATE() - INTERVAL 2 DAY + INTERVAL 11 HOUR)),
(15, 'Login', 'Masuk sebagai admin', '127.0.0.1', (CURDATE() - INTERVAL 1 DAY + INTERVAL 8 HOUR)),
(15, 'Tambah jurusan', 'Psikologi', '127.0.0.1', (CURDATE() - INTERVAL 1 DAY + INTERVAL 8 HOUR)),
(12, 'Kirim lamaran', 'UI/UX Designer · ditolak otomatis: jurusan Statistika tidak termasuk syarat', '127.0.0.1', (CURDATE() - INTERVAL 1 DAY + INTERVAL 9 HOUR)),
(1, 'Login', 'Masuk sebagai hrd', '127.0.0.1', (CURDATE() - INTERVAL 1 DAY + INTERVAL 9 HOUR));
