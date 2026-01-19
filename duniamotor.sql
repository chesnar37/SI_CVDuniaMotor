-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2025 at 02:05 PM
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
-- Database: `duniamotor`
--

-- --------------------------------------------------------

--
-- Table structure for table `detailbayar`
--

CREATE TABLE `detailbayar` (
  `noserial` varchar(20) NOT NULL,
  `invoice` varchar(20) NOT NULL,
  `qty` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detailbayar`
--

INSERT INTO `detailbayar` (`noserial`, `invoice`, `qty`, `jumlah`) VALUES
('D01042', 'JL2500426002', 1, 8400),
('KPB006', 'JL2500426002', 1, 0),
('D82822MBK3LN9', 'JL2500426004', 1, 50000),
('D8294M99Z8YN1', 'JL2500426004', 1, 17000),
('D00198', 'JL2500426004', 1, 27360);

-- --------------------------------------------------------

--
-- Table structure for table `detailservice`
--

CREATE TABLE `detailservice` (
  `id_service` varchar(20) NOT NULL,
  `noserial` varchar(20) NOT NULL,
  `qty` int(11) NOT NULL,
  `estimasi_biaya` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detailservice`
--

INSERT INTO `detailservice` (`id_service`, `noserial`, `qty`, `estimasi_biaya`) VALUES
('SV001', 'D01042', 1, '8400'),
('SV001', 'KPB006', 1, '0'),
('SV002', 'D82822MBK3LN9', 1, '50000'),
('SV002', 'D8294M99Z8YN1', 1, '17000'),
('SV002', 'D00198', 1, '27360');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `noserial` varchar(20) NOT NULL,
  `nama_item` char(20) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `biaya` varchar(20) NOT NULL,
  `diskon` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`noserial`, `nama_item`, `jenis`, `biaya`, `diskon`) VALUES
('D00198', 'KPB 4 SCOOPY FI', 'Jasa', '27.360', ''),
('D01042', 'KPB 1 Vario 160', 'Jasa', '9.400', ''),
('D82822MBK3LN9', 'MPX2 10W30 SLMB 0,65', 'Produk', '50.000', ''),
('D8294M99Z8YN1', 'SCOOTER GEAR OIL (12', 'Produk', '17.000', ''),
('KPB006', 'MPX2, 10W30 SJMB 0,8', 'Produk', '0', '');

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `no_polisi` varchar(20) NOT NULL,
  `id_pemilik` varchar(20) NOT NULL,
  `tipe` varchar(30) NOT NULL,
  `merk` char(30) NOT NULL,
  `no_mesin` varchar(40) NOT NULL,
  `no_rangka` varchar(40) NOT NULL,
  `tahun` int(11) NOT NULL,
  `status_asaldealer` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`no_polisi`, `id_pemilik`, `tipe`, `merk`, `no_mesin`, `no_rangka`, `tahun`, `status_asaldealer`) VALUES
('B4567TES', '002', 'Scoopy FI', 'Honda', 'JMH1K1012113', '', 2018, ''),
('B8290UAN', '001', 'Vario 160', 'Honda', 'KF0161868515', '', 2022, '');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` varchar(20) NOT NULL,
  `nama_pegawai` char(20) NOT NULL,
  `jabatan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nama_pegawai`, `jabatan`) VALUES
('111', 'Usmulyanto', 'ServiceAdvisor'),
('112', 'Rizqi', 'Mekanik'),
('113', 'Dicky', 'Mekanik'),
('114', 'Ica', 'Kasir');

-- --------------------------------------------------------

--
-- Table structure for table `pembawa`
--

CREATE TABLE `pembawa` (
  `id_pembawa` varchar(20) NOT NULL,
  `nama_pembawa` varchar(20) NOT NULL,
  `alamat_pembawa` varchar(20) NOT NULL,
  `no_telppembawa` varchar(20) NOT NULL,
  `hub_pembawadan_pemilik` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembawa`
--

INSERT INTO `pembawa` (`id_pembawa`, `nama_pembawa`, `alamat_pembawa`, `no_telppembawa`, `hub_pembawadan_pemilik`) VALUES
('011', 'Listyani', 'KP.Rawa Semut', '085770907587', ''),
('012', 'Siti Hadliabingsih', 'KP.Sasak TIga', '081817859033', '');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `invoice` varchar(30) NOT NULL,
  `no_polisi` varchar(20) NOT NULL,
  `mekanik` varchar(30) NOT NULL,
  `kasir` varchar(30) NOT NULL,
  `masuk` date NOT NULL,
  `keluar` date NOT NULL,
  `cetak` date NOT NULL,
  `pajak` varchar(20) NOT NULL,
  `total` varchar(20) DEFAULT NULL,
  `terbilang` char(50) DEFAULT NULL,
  `KPB` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`invoice`, `no_polisi`, `mekanik`, `kasir`, `masuk`, `keluar`, `cetak`, `pajak`, `total`, `terbilang`, `KPB`) VALUES
('JL2500426002', 'B8290UAN', '112', '114', '2025-04-26', '2025-04-26', '2025-04-26', '0', '0', 'nol rupiah', '8.400'),
('JL2500426004', 'B4567TES', '113', '114', '2025-04-26', '2025-04-26', '2025-04-26', '0', '67.000', 'enam puluh tujuh ribu', '27.360');

-- --------------------------------------------------------

--
-- Table structure for table `pemilik`
--

CREATE TABLE `pemilik` (
  `id_pemilik` varchar(20) NOT NULL,
  `nama_pemilik` char(20) NOT NULL,
  `alamat_pemilik` varchar(20) NOT NULL,
  `no_telppemilik` varchar(20) NOT NULL,
  `email_pemilik` varchar(20) NOT NULL,
  `sosmed` char(20) NOT NULL,
  `status_member` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemilik`
--

INSERT INTO `pemilik` (`id_pemilik`, `nama_pemilik`, `alamat_pemilik`, `no_telppemilik`, `email_pemilik`, `sosmed`, `status_member`) VALUES
('001', 'Listyani', 'KP.Rawa Semut', '085770907587', '', '', 'Tidak'),
('002', 'Siti Hadlianbingsih', 'KP.Sasak Tiga', '081817859083', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id_service` varchar(20) NOT NULL,
  `no_polisi` varchar(20) NOT NULL,
  `id_pembawa` varchar(20) NOT NULL,
  `mekanik` varchar(20) NOT NULL,
  `serviceadvisor` varchar(20) NOT NULL,
  `no_urut` int(11) NOT NULL,
  `tanggal_service` date NOT NULL,
  `KM` int(11) NOT NULL,
  `kondisi_smh` varchar(50) NOT NULL,
  `pit_express` varchar(50) NOT NULL,
  `keluhan_konsumen` varchar(50) NOT NULL,
  `saran_mekanik` varchar(50) NOT NULL,
  `analisis_serviceadvisor` varchar(50) NOT NULL,
  `alasan_keahas` varchar(50) NOT NULL,
  `waktu_dikerjakan` date NOT NULL,
  `estimasi_selesai` date NOT NULL,
  `total_harga` int(50) NOT NULL,
  `statuspart_bekas` varchar(50) NOT NULL,
  `catatan_lain` varchar(50) NOT NULL,
  `konfirmasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id_service`, `no_polisi`, `id_pembawa`, `mekanik`, `serviceadvisor`, `no_urut`, `tanggal_service`, `KM`, `kondisi_smh`, `pit_express`, `keluhan_konsumen`, `saran_mekanik`, `analisis_serviceadvisor`, `alasan_keahas`, `waktu_dikerjakan`, `estimasi_selesai`, `total_harga`, `statuspart_bekas`, `catatan_lain`, `konfirmasi`) VALUES
('SV001', 'B8290UAN', '011', '112', '111', 1, '2025-04-26', 1200, '', '', '', '', '', '', '2025-04-26', '2025-04-26', 8400, '', '', ''),
('SV002', 'B4567TES', '012', '113', '111', 2, '2025-04-26', 6450, '', '', '', '', '', '', '2025-04-26', '2025-04-26', 94360, '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detailbayar`
--
ALTER TABLE `detailbayar`
  ADD KEY `serial` (`noserial`),
  ADD KEY `invoice` (`invoice`);

--
-- Indexes for table `detailservice`
--
ALTER TABLE `detailservice`
  ADD KEY `id_service` (`id_service`),
  ADD KEY `serial` (`noserial`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`noserial`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`no_polisi`),
  ADD KEY `id_pemilik` (`id_pemilik`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- Indexes for table `pembawa`
--
ALTER TABLE `pembawa`
  ADD PRIMARY KEY (`id_pembawa`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`invoice`),
  ADD KEY `nopol` (`no_polisi`),
  ADD KEY `mekanik` (`mekanik`),
  ADD KEY `kasir` (`kasir`);

--
-- Indexes for table `pemilik`
--
ALTER TABLE `pemilik`
  ADD PRIMARY KEY (`id_pemilik`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id_service`),
  ADD KEY `no_polisi` (`no_polisi`),
  ADD KEY `id_pembawa` (`id_pembawa`),
  ADD KEY `serviceadvisor` (`serviceadvisor`),
  ADD KEY `mekanik` (`mekanik`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detailbayar`
--
ALTER TABLE `detailbayar`
  ADD CONSTRAINT `detailbayar_ibfk_1` FOREIGN KEY (`noserial`) REFERENCES `item` (`noserial`) ON DELETE CASCADE,
  ADD CONSTRAINT `detailbayar_ibfk_2` FOREIGN KEY (`invoice`) REFERENCES `pembayaran` (`invoice`) ON DELETE CASCADE;

--
-- Constraints for table `detailservice`
--
ALTER TABLE `detailservice`
  ADD CONSTRAINT `detailservice_ibfk_1` FOREIGN KEY (`id_service`) REFERENCES `service` (`id_service`),
  ADD CONSTRAINT `detailservice_ibfk_2` FOREIGN KEY (`noserial`) REFERENCES `item` (`noserial`);

--
-- Constraints for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `kendaraan_ibfk_1` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik` (`id_pemilik`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`no_polisi`) REFERENCES `kendaraan` (`no_polisi`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`mekanik`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_3` FOREIGN KEY (`kasir`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE;

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`no_polisi`) REFERENCES `kendaraan` (`no_polisi`),
  ADD CONSTRAINT `service_ibfk_2` FOREIGN KEY (`id_pembawa`) REFERENCES `pembawa` (`id_pembawa`),
  ADD CONSTRAINT `service_ibfk_3` FOREIGN KEY (`serviceadvisor`) REFERENCES `pegawai` (`id_pegawai`),
  ADD CONSTRAINT `service_ibfk_4` FOREIGN KEY (`mekanik`) REFERENCES `pegawai` (`id_pegawai`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
