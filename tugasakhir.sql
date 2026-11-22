-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 06:36 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tugasakhir`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_ID` char(2) NOT NULL,
  `admin_USER` char(30) NOT NULL,
  `admin_PASS` char(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_ID`, `admin_USER`, `admin_PASS`) VALUES
('11', 'paes@yahoo.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `bimbinganskripsi`
--

CREATE TABLE `bimbinganskripsi` (
  `dosen_NIDN` char(10) NOT NULL,
  `mhs_NPM` int(9) NOT NULL,
  `tgl_bimbingan` date NOT NULL,
  `isi_bimbingan` text NOT NULL,
  `dokumen_bimbingan` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bimbinganskripsi`
--

INSERT INTO `bimbinganskripsi` (`dosen_NIDN`, `mhs_NPM`, `tgl_bimbingan`, `isi_bimbingan`, `dokumen_bimbingan`) VALUES
('123', 825240012, '2025-12-07', 'dsadasd', 'bird3.jpg'),
('245', 825240015, '2025-12-06', 'Gordon Ramsay', ''),
('123', 825240060, '2025-12-27', 'Haidddd', 'TES.pdf'),
('12345', 825240065, '2025-12-06', 'asasdasdasdasdasdasd', '');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `dosen_NIDN` char(10) NOT NULL,
  `dosen_NIK` char(8) NOT NULL,
  `dosen_Nama` char(30) NOT NULL,
  `dosen_Ket` varchar(160) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`dosen_NIDN`, `dosen_NIK`, `dosen_Nama`, `dosen_Ket`) VALUES
('123', '89789234', 'Gillbert Man', 'Professor X Squad'),
('1234', '24353456', 'Niko', 'Professor Men'),
('321', '34723472', 'Einstein', 'Professor Kimia');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `mhs_NPM` int(9) NOT NULL,
  `mhs_Nama` char(40) NOT NULL,
  `mhs_Alamat` varchar(100) NOT NULL,
  `mhs_DOB` date NOT NULL,
  `mhs_Ket` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`mhs_NPM`, `mhs_Nama`, `mhs_Alamat`, `mhs_DOB`, `mhs_Ket`) VALUES
(825240010, 'Timo', 'Jln. Pademangan No. 22/ A2', '2010-06-08', 'Pinter banget'),
(825240052, 'Lourencia', 'Jln. America Street 1', '1998-05-04', 'Baik banget'),
(825240060, 'Nicholas Ruslim', 'Jln. Sunter Mas Barat No 20/ A10', '2006-08-05', 'Baik');

-- --------------------------------------------------------

--
-- Table structure for table `myself`
--

CREATE TABLE `myself` (
  `foto` char(60) NOT NULL,
  `NPM` int(9) NOT NULL,
  `nama` char(40) NOT NULL,
  `kelas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `myself`
--

INSERT INTO `myself` (`foto`, `NPM`, `nama`, `kelas`) VALUES
('foto_untar.jpg', 825240060, 'Nicholas', 'SI - B');

-- --------------------------------------------------------

--
-- Table structure for table `penasihat`
--

CREATE TABLE `penasihat` (
  `mhs_NPM` int(9) NOT NULL,
  `dosen_NIDN` char(10) NOT NULL,
  `penasihat_FILE` char(60) NOT NULL,
  `penasihat_TGL` date NOT NULL,
  `penasihat_KET` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pesertaskripsi`
--

CREATE TABLE `pesertaskripsi` (
  `mhs_NPM` int(9) NOT NULL,
  `peserta_SEMT` char(6) NOT NULL,
  `peserta_THAKD` char(9) NOT NULL,
  `peserta_TGLDAFTAR` date NOT NULL,
  `peserta_JUDUL` char(80) NOT NULL,
  `peserta_PENJELASAN` text NOT NULL,
  `peserta_DOKUMEN` char(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesertaskripsi`
--

INSERT INTO `pesertaskripsi` (`mhs_NPM`, `peserta_SEMT`, `peserta_THAKD`, `peserta_TGLDAFTAR`, `peserta_JUDUL`, `peserta_PENJELASAN`, `peserta_DOKUMEN`) VALUES
(825240052, 'GANJIL', '2024-2025', '2025-12-07', 'how to cook a steak', 'asdasdasd', 'mountain1.jpg'),
(825240060, 'GENAP', '2024-2025', '2025-12-07', 'How To Make a Villager Farm in 1000 Minute', 'cakap BANGET', 'bird2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ruang`
--

CREATE TABLE `ruang` (
  `no_Ruang` int(9) NOT NULL,
  `tgl_Ujian` date NOT NULL,
  `jam_Mulai` time NOT NULL,
  `Keterangan` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruang`
--

INSERT INTO `ruang` (`no_Ruang`, `tgl_Ujian`, `jam_Mulai`, `Keterangan`) VALUES
(2, '2025-12-07', '22:09:00', 'Ujian Biologi');

-- --------------------------------------------------------

--
-- Table structure for table `ujianskripsi`
--

CREATE TABLE `ujianskripsi` (
  `no_Ujian` int(9) NOT NULL,
  `mhs_NPM` int(9) NOT NULL,
  `dosen_NIDN` char(10) NOT NULL,
  `tanggal_UJIAN` date NOT NULL,
  `jam_UJIAN` time NOT NULL,
  `foto_UJIAN` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ujianskripsi`
--

INSERT INTO `ujianskripsi` (`no_Ujian`, `mhs_NPM`, `dosen_NIDN`, `tanggal_UJIAN`, `jam_UJIAN`, `foto_UJIAN`) VALUES
(1, 825240010, '1234', '2026-01-02', '05:51:00', 'mountain2.jpg'),
(3, 825240060, '1234', '2025-12-07', '03:08:00', 'destruction.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ukm`
--

CREATE TABLE `ukm` (
  `no_Ukm` int(9) NOT NULL,
  `mhs_NPM` int(9) NOT NULL,
  `nama_Ukm` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ukm`
--

INSERT INTO `ukm` (`no_Ukm`, `mhs_NPM`, `nama_Ukm`) VALUES
(1, 0, 'Badminton'),
(2, 0, 'Basket');

-- --------------------------------------------------------

--
-- Table structure for table `ukmmahasiswa`
--

CREATE TABLE `ukmmahasiswa` (
  `mhs_NPM` int(9) NOT NULL,
  `no_Ukm` int(9) NOT NULL,
  `jadwal_Ukm` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ukmmahasiswa`
--

INSERT INTO `ukmmahasiswa` (`mhs_NPM`, `no_Ukm`, `jadwal_Ukm`) VALUES
(825240010, 1, '2025-12-07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_ID`);

--
-- Indexes for table `bimbinganskripsi`
--
ALTER TABLE `bimbinganskripsi`
  ADD PRIMARY KEY (`mhs_NPM`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`dosen_NIDN`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`mhs_NPM`);

--
-- Indexes for table `myself`
--
ALTER TABLE `myself`
  ADD PRIMARY KEY (`NPM`);

--
-- Indexes for table `penasihat`
--
ALTER TABLE `penasihat`
  ADD PRIMARY KEY (`mhs_NPM`);

--
-- Indexes for table `pesertaskripsi`
--
ALTER TABLE `pesertaskripsi`
  ADD PRIMARY KEY (`mhs_NPM`);

--
-- Indexes for table `ruang`
--
ALTER TABLE `ruang`
  ADD PRIMARY KEY (`no_Ruang`);

--
-- Indexes for table `ujianskripsi`
--
ALTER TABLE `ujianskripsi`
  ADD PRIMARY KEY (`no_Ujian`);

--
-- Indexes for table `ukm`
--
ALTER TABLE `ukm`
  ADD PRIMARY KEY (`no_Ukm`);

--
-- Indexes for table `ukmmahasiswa`
--
ALTER TABLE `ukmmahasiswa`
  ADD KEY `fk_no_Ukm` (`no_Ukm`),
  ADD KEY `fk_mhs_NPM` (`mhs_NPM`) USING BTREE;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ukmmahasiswa`
--
ALTER TABLE `ukmmahasiswa`
  ADD CONSTRAINT `fk_mhs_NPM` FOREIGN KEY (`mhs_NPM`) REFERENCES `mahasiswa` (`mhs_NPM`),
  ADD CONSTRAINT `fk_no_Ukm` FOREIGN KEY (`no_Ukm`) REFERENCES `ukm` (`no_Ukm`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
