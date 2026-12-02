-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Des 2026 pada 10.06
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12
CREATE DATABASE IF NOT EXISTS surat_fst
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE surat_fst;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `surat_fst`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_pengajuan`
--

CREATE TABLE `dokumen_pengajuan` (
  `id_dokumen` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `id_persyaratan` int(11) NOT NULL,
  `nama_file` varchar(120) NOT NULL,
  `tipe_file` varchar(10) NOT NULL,
  `tanggal_upload` datetime NOT NULL DEFAULT current_timestamp(),
  `status_pemeriksaan` enum('belum','sesuai','tidak_sesuai') NOT NULL DEFAULT 'belum',
  `catatan` varchar(255) DEFAULT NULL,
  `id_pemeriksa` int(11) DEFAULT NULL,
  `tanggal_periksa` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dokumen_pengajuan`
--

INSERT INTO `dokumen_pengajuan` (`id_dokumen`, `id_pengajuan`, `id_persyaratan`, `nama_file`, `tipe_file`, `tanggal_upload`, `status_pemeriksaan`, `catatan`, `id_pemeriksa`, `tanggal_periksa`) VALUES
(1, 1, 21, '1c119ee4d3a8d24ed108053aa3dcb6be.png', 'png', '2026-11-30 18:38:24', 'belum', NULL, NULL, NULL),
(2, 2, 22, 'e2ce00f8e85a7dfbd1b92116711e4e0e.png', 'png', '2026-11-30 19:01:23', 'belum', NULL, NULL, NULL),
(3, 2, 23, 'c30830e91130fc474221ae51facbae86.png', 'png', '2026-11-30 19:01:23', 'belum', NULL, NULL, NULL),
(4, 3, 24, '4fee13650fdf7b9ccab68b9ec31048e2.png', 'png', '2026-11-30 19:01:46', 'sesuai', NULL, 2, '2026-11-30 19:09:00'),
(5, 4, 22, 'ab24a2916c7a947bf14869306704c00d.png', 'png', '2026-11-30 19:10:15', 'sesuai', NULL, 2, '2026-11-30 19:23:36'),
(6, 4, 23, '03875f34a25aa74362a0499304b42522.png', 'png', '2026-11-30 19:10:15', 'sesuai', NULL, 2, '2026-11-30 19:23:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_surat`
--

CREATE TABLE `jenis_surat` (
  `id_jenis` int(11) NOT NULL,
  `nama_jenis` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis_surat`
--

INSERT INTO `jenis_surat` (`id_jenis`, `nama_jenis`, `deskripsi`) VALUES
(1, 'Surat Keterangan Aktif Kuliah', NULL),
(2, 'Surat Keterangan Tidak Sedang Menerima Beasiswa', NULL),
(3, 'Surat Keterangan Berakhlak Mulia', NULL),
(4, 'Surat Keterangan Kelulusan', NULL),
(5, 'Surat Izin Penelitian', NULL),
(6, 'Surat Pengantar Kerja Praktek', NULL),
(7, 'Surat Permohonan Izin Observasi', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_pengajuan` int(11) DEFAULT NULL,
  `pesan` varchar(255) NOT NULL,
  `sudah_dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `waktu` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifikasi`
--

INSERT INTO `notifikasi` (`id_notifikasi`, `id_pengguna`, `id_pengajuan`, `pesan`, `sudah_dibaca`, `waktu`) VALUES
(1, 1, 1, 'Pengajuan PGJ-20261130-0001 ditolak. Lihat alasan dan ajukan ulang.', 0, '2026-11-30 18:46:16'),
(2, 2, 2, 'Pengajuan baru dari suci', 0, '2026-11-30 19:01:23'),
(3, 2, 3, 'Pengajuan baru dari suci', 0, '2026-11-30 19:01:46'),
(4, 2, 4, 'Pengajuan baru dari Farhatun nahri', 0, '2026-11-30 19:10:15'),
(5, 1, 4, 'Pengajuan PGJ-20261130-0004 sedang diproses.', 0, '2026-11-30 19:25:35'),
(6, 1, 4, 'Pengajuan PGJ-20261130-0004 disetujui. Surat sedang diterbitkan.', 0, '2026-11-30 19:25:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id_pengajuan` int(11) NOT NULL,
  `nomor_pengajuan` varchar(30) DEFAULT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `keperluan` text NOT NULL,
  `status` enum('Menunggu','Diproses','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `catatan_admin` text DEFAULT NULL,
  `alasan_penolakan` text DEFAULT NULL,
  `tanggal_pengajuan` datetime NOT NULL DEFAULT current_timestamp(),
  `anak_pns` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengajuan`
--

INSERT INTO `pengajuan` (`id_pengajuan`, `nomor_pengajuan`, `id_pengguna`, `id_jenis`, `tujuan`, `keperluan`, `status`, `catatan_admin`, `alasan_penolakan`, `tanggal_pengajuan`, `anak_pns`) VALUES
(1, 'PGJ-20261130-0001', 1, 7, 'adalaj', 'msfdlmlvs', 'Ditolak', NULL, 'kop', '2026-11-30 18:38:24', 0),
(2, 'PGJ-20261130-0002', 5, 2, 'fkals\'lfl,adeh', 'kepobgt', 'Menunggu', NULL, NULL, '2026-11-30 19:01:23', 0),
(3, 'PGJ-20261130-0003', 5, 3, 'adalah', 'adadeh', 'Menunggu', NULL, NULL, '2026-11-30 19:01:46', 0),
(4, 'PGJ-20261130-0004', 1, 2, 'beasiswa', 'addeh', 'Disetujui', NULL, NULL, '2026-11-30 19:10:15', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `prodi` varchar(80) DEFAULT NULL,
  `semester` tinyint(4) DEFAULT NULL,
  `jabatan` varchar(80) DEFAULT NULL,
  `role` enum('mahasiswa','admin') NOT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nim`, `nama`, `email`, `username`, `kata_sandi`, `no_hp`, `alamat`, `prodi`, `semester`, `jabatan`, `role`, `dibuat_pada`) VALUES
(1, '2417020077', 'Farhatun nahri', 'gntng@gmail.com', NULL, '$2y$10$qUXi.iIMWrr8kot5jh1H9uPNPHDr6RtFZAiYZtjFcdO0r.Mjaydyq', '082286194248', NULL, 'Sistem Informasi', 11, NULL, 'mahasiswa', '2026-11-30 17:36:14'),
(2, NULL, 'admin', 'farhatunnahri@gmail.com', 'admin', '$2y$10$x3ZlAgs6ytQwUzGbZOQqEuM3lP2sy7k.7JKalwwgLxK9obwrKmPHi', NULL, NULL, NULL, NULL, 'Staf Akademik', 'admin', '2026-11-30 18:39:28'),
(3, '2417020078', 'fauzan', 'fauzan@gmail.com', NULL, '$2y$10$2aO4n5I7hQmzZAGkqt2ht.V1FtBxTt442UI3poUW1r.0m04EziJde', '01821738930', 'pp', 'Sistem Informasi', 14, NULL, 'mahasiswa', '2026-11-30 18:55:25'),
(4, '2417020088', 'Fa', 'operator@gmail.com', NULL, '$2y$10$mZX1ZKMUwdE.wq3gyngmU.9vpIuLyLC3gin8uHSzoFp/e5Fg1LfNC', '082286194248', 'Lubuak minturun', 'Matematika', 12, NULL, 'mahasiswa', '2026-11-30 18:57:56'),
(5, '2417020075', 'suci', 'suci@gmail.com', NULL, '$2y$10$Kc9Me.8Z3l960KKdhq8kpeB50QEGtcHIgno7z0iEH0w9a.7nmFo86', '0283674839', 'sijunjung', 'Sistem Informasi', 5, NULL, 'mahasiswa', '2026-11-30 19:00:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `persyaratan`
--

CREATE TABLE `persyaratan` (
  `id_persyaratan` int(11) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `nama_persyaratan` varchar(120) NOT NULL,
  `kondisi` enum('semua','anak_pns','bukan_pns','nonaktif') NOT NULL DEFAULT 'semua'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `persyaratan`
--

INSERT INTO `persyaratan` (`id_persyaratan`, `id_jenis`, `nama_persyaratan`, `kondisi`) VALUES
(3, 1, 'Bukti pembayaran UKT', 'semua'),
(18, 6, 'Proposal / rencana kerja praktek', 'semua'),
(21, 7, 'Surat Permohonan dari Mahasiswa', 'nonaktif'),
(22, 2, 'Bukti pembayaran UKT', 'semua'),
(23, 2, 'SK PNS orang tua', 'anak_pns'),
(24, 3, 'Bukti pembayaran UKT', 'semua'),
(26, 5, 'Surat permohonan (dibuat mahasiswa)', 'semua');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_status`
--

CREATE TABLE `riwayat_status` (
  `id_riwayat` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `catatan` text DEFAULT NULL,
  `waktu` datetime NOT NULL DEFAULT current_timestamp(),
  `id_admin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `riwayat_status`
--

INSERT INTO `riwayat_status` (`id_riwayat`, `id_pengajuan`, `status`, `catatan`, `waktu`, `id_admin`) VALUES
(1, 1, 'Menunggu', 'Pengajuan dikirim', '2026-11-30 18:38:24', NULL),
(2, 1, 'Ditolak', 'kop', '2026-11-30 18:46:16', 2),
(3, 2, 'Menunggu', 'Pengajuan dikirim', '2026-11-30 19:01:23', NULL),
(4, 3, 'Menunggu', 'Pengajuan dikirim', '2026-11-30 19:01:46', NULL),
(5, 4, 'Menunggu', 'Pengajuan dikirim', '2026-11-30 19:10:15', NULL),
(6, 4, 'Diproses', 'Dokumen lengkap, pengajuan diproses', '2026-11-30 19:25:35', 2),
(7, 4, 'Disetujui', 'Pengajuan disetujui', '2026-11-30 19:25:46', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat`
--

CREATE TABLE `surat` (
  `id_surat` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `nomor_surat` varchar(60) NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `file_pdf` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `dokumen_pengajuan`
--
ALTER TABLE `dokumen_pengajuan`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD UNIQUE KEY `uq_dok` (`id_pengajuan`,`id_persyaratan`),
  ADD KEY `id_persyaratan` (`id_persyaratan`),
  ADD KEY `id_pemeriksa` (`id_pemeriksa`);

--
-- Indeks untuk tabel `jenis_surat`
--
ALTER TABLE `jenis_surat`
  ADD PRIMARY KEY (`id_jenis`);

--
-- Indeks untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `id_pengguna` (`id_pengguna`,`sudah_dibaca`),
  ADD KEY `id_pengajuan` (`id_pengajuan`);

--
-- Indeks untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id_pengajuan`),
  ADD UNIQUE KEY `nomor_pengajuan` (`nomor_pengajuan`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_jenis` (`id_jenis`),
  ADD KEY `status` (`status`),
  ADD KEY `tanggal_pengajuan` (`tanggal_pengajuan`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `persyaratan`
--
ALTER TABLE `persyaratan`
  ADD PRIMARY KEY (`id_persyaratan`),
  ADD KEY `id_jenis` (`id_jenis`);

--
-- Indeks untuk tabel `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_pengajuan` (`id_pengajuan`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indeks untuk tabel `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id_surat`),
  ADD UNIQUE KEY `id_pengajuan` (`id_pengajuan`),
  ADD UNIQUE KEY `nomor_surat` (`nomor_surat`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `dokumen_pengajuan`
--
ALTER TABLE `dokumen_pengajuan`
  MODIFY `id_dokumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `jenis_surat`
--
ALTER TABLE `jenis_surat`
  MODIFY `id_jenis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `persyaratan`
--
ALTER TABLE `persyaratan`
  MODIFY `id_persyaratan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `riwayat_status`
--
ALTER TABLE `riwayat_status`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `surat`
--
ALTER TABLE `surat`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `dokumen_pengajuan`
--
ALTER TABLE `dokumen_pengajuan`
  ADD CONSTRAINT `dokumen_pengajuan_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE,
  ADD CONSTRAINT `dokumen_pengajuan_ibfk_2` FOREIGN KEY (`id_persyaratan`) REFERENCES `persyaratan` (`id_persyaratan`),
  ADD CONSTRAINT `dokumen_pengajuan_ibfk_3` FOREIGN KEY (`id_pemeriksa`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifikasi_ibfk_2` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD CONSTRAINT `pengajuan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`),
  ADD CONSTRAINT `pengajuan_ibfk_2` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_surat` (`id_jenis`);

--
-- Ketidakleluasaan untuk tabel `persyaratan`
--
ALTER TABLE `persyaratan`
  ADD CONSTRAINT `persyaratan_ibfk_1` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_surat` (`id_jenis`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD CONSTRAINT `riwayat_status_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_status_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `surat`
--
ALTER TABLE `surat`
  ADD CONSTRAINT `surat_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
