-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 24, 2017 at 09:39 
-- Server version: 10.1.21-MariaDB
-- PHP Version: 7.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ipcam`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `full_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`id`, `username`, `password`, `full_name`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `tipcam`
--

CREATE TABLE `tipcam` (
  `ip_id` int(11) NOT NULL,
  `ipaddress` varchar(20) NOT NULL,
  `user` varchar(15) NOT NULL,
  `password` varchar(15) NOT NULL,
  `typelocation` varchar(15) NOT NULL,
  `location` varchar(50) NOT NULL,
  `merk` varchar(30) NOT NULL,
  `model` varchar(30) NOT NULL,
  `sn` varchar(30) NOT NULL,
  `ket` varchar(50) NOT NULL,
  `stat` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tipcam`
--

INSERT INTO `tipcam` (`ip_id`, `ipaddress`, `user`, `password`, `typelocation`, `location`, `merk`, `model`, `sn`, `ket`, `stat`) VALUES
(4, '10.66.23.146', 'admin', 'TCUcenter47', '2', 'GD. LGTP Out', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(5, '10.66.23.137', 'admin', 'T3lk0M47', '1', 'GD_BAA', 'DLink', 'DCS-5029/5222/5229 H.264', 'SN/', '', ''),
(6, '192.168.47.208', 'admin', 'T3lk0M47', '3', 'Masjid Lama A', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(7, '192.168.47.206', 'admin', 'T3lk0M47', '2', 'GD. DILO Belakang', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(8, '10.66.23.140', 'admin', 'TCUcenter', '1', 'Leadership&Global Talent Lt-1 Lobby', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(9, '192.168.47.207', 'admin', 'T3lk0M47', '2', 'GD. DILO Teras Depan', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(10, '10.66.23.170', 'admin', 'TCUcenter47', '1', 'GD. Knowledge Management (Lobby)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(11, '10.66.23.214', 'admin', 'T3lk0M', '3', 'NITS Kelas', 'Linksys', 'WVCxx MPEG4', 'SN/', '', ''),
(12, '192.168.47.176', 'admin', 'T3lk0M47', '2', 'Gerbang Utama Pos Security 1', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(13, '10.66.23.171', 'admin', 'TCUcenter47', '1', 'GD.LEA lll Jabar&Banten P.Selatan', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(14, '192.168.47.177', 'admin', 'TCUcenter47', '2', 'FIX Masjid', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(15, '10.66.23.142', 'admin', 'T3lk0M47', '1', 'LGTP Lt2 Staff', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(16, '10.66.23.138', 'admin', 'T3lk0M47', '3', 'Gd.BAA - Lt4 Indoor', 'DLink', 'DCS-942L H.264', 'SN/', '', ''),
(17, '192.168.47.178', 'admin', 'TCUcenter47', '2', 'PTZ Masjid', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(19, '10.66.23.245', 'admin', 'T3lk0M47', '1', 'Telkom_Group_Leadership_Center_Lobby', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(20, '10.66.23.190', 'admin', 'TCUcenter47', '2', 'GD. Marketing Academy Lt-1 (Lobby)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(21, '10.66.23.221', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Rapat 1', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(22, '192.168.47.211', 'admin', 'T3lk0M47', '1', 'DILO R.PANEL', 'DLink', 'DCS-900/920/930/2/3/934L MJPEG', 'SN/', '', ''),
(23, '10.66.23.227', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Rapat 4', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(24, '192.168.47.179', 'admin', 'T3lk0M47', '2', 'POS 1 Kedalam', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(25, '10.66.23.226', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Kerja', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(26, '10.66.23.213', 'admin', 'admin', '3', 'GPDC1', 'Linksys', 'WVCxx MPEG4', 'SN/', '', ''),
(27, '10.66.23.194', 'admin', 'T3lk0M', '1', 'ExplorationSpace-2', 'DLink', 'DCS-942L H.264 (older firmware', 'SN/', '', ''),
(28, '192.168.47.69', 'admin', 'TCUcenter47', '3', 'Gd.Media Lecture Room Lt1 - R 104 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(29, '10.66.23.144', 'admin', 'TCUcenter47', '1', 'LGTP Lt3 P.Utara', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(30, '10.66.23.172', 'admin', 'TCUcenter47', '2', 'GD. LEA III Jabar & Banten P. Utara', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(31, '10.66.23.141', 'admin', 'TCUcenter47', '1', 'LGTP Lt1 P.Selatan', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(32, '192.168.47.72', 'admin', 'T3lk0M47', '3', 'Gd.Media Lecture Room Lt2 - R 201 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(33, '10.66.23.223', 'admin', 'T3lk0M47', '2', 'Lobby GD. CACUk', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(34, '10.66.23.182', 'admin', 'TCUcenter47', '2', 'GD. BAA Lt1 Pintu Utara', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(35, '192.168.47.74', 'admin', 'TCUcenter47', '3', 'Gd.Media Lecture Room Lt2 - R 203 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(36, '10.66.23.181', 'admin', 'TCUcenter47', '1', 'Gd. BAA Lt-1 P.Selatan', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(37, '192.168.47.75', 'admin', 'TCUcenter47', '3', 'Gd.Media Lecture Room Lt2 - R 205 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(38, '10.66.23.180', 'admin', 'TCUcenter47', '2', 'GD. BAA Lt.1 Lobby', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(39, '10.66.23.143', 'admin', 'T3lk0M47', '1', 'LGTP Lt2 P.Utara', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(40, '10.66.23.216', 'admin', 'T3lk0M', '3', 'NITS Kelas 208', 'Linksys', 'WVCxx MPEG4', 'SN/', '', ''),
(41, '10.66.23.203', 'admin', 'TCUcenter47', '2', 'POOL KBM', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(42, '10.66.23.145', 'admin', 'TCUcenter47', '1', 'GD. LGTP Lt-3 P.Selatan', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(43, '10.66.23.202', 'admin', 'TCUcenter47', '2', 'POL KBM', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(44, '10.66.23.231', 'admin', 'T3lk0M', '3', 'Telkom Group Leadership Center Lt1 Brt', 'DLink', 'DCS-942L H.264', 'SN/', '', ''),
(45, '10.66.23.150', 'admin', 'TCUcenter47', '1', 'GD. BIA Lt-1 Lobby', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(46, '192.168.47.71', 'admin', 'TCUcenter47', '3', 'Gd.Media Lecture Room Lt1 - R 106 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(47, '10.66.23.220', 'admin', 'T3lk0M47', '1', 'Gd.Cacuk Selasar', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(48, '192.168.47.73', 'admin', 'TCUcenter47', '3', 'Gd.Media Lecture Room Lt2 - R 202 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(50, '10.66.23.135', 'admin', 'T3lk0M47', '2', 'Parkiran GD. LGTP', 'DLink', 'DCS-2130/2/2310/32/2630/5222/5', 'SN/', '', ''),
(51, '192.168.47.68', 'admin', 'T3lk0M47', '3', 'Gd.Media Lecture Room Lt1 - R 103 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(52, '10.66.23.222', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Rapat 2', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(53, '10.66.23.136', 'admin', 'T3lk0M47', '1', 'Gd_BAA Lt3', 'DLink', 'DCS-5029/5222/5229 H.264', 'SN/', '', ''),
(54, '10.66.23.204', 'admin', 'T3lk0M', '1', 'ExplorationspaceGD.F', 'DLink', 'DCS-942L H.264 (older firmware', 'SN/', '', ''),
(55, '192.168.47.70', 'admin', 'T3lk0M47', '3', 'Gd.Media Lecture Room Lt1 - R 105 (Kelas)', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', ''),
(56, '192.168.47.24', 'admin', '-', '2', 'INDIGO LOBBY', 'DLink', 'DCS-900/920/930/2/3 MJPEG 11KH', 'SN/', '', ''),
(57, '10.66.23.193', 'admin', 'T3lk0M', '1', 'ExplorationSpace-1', 'DLink', 'DCS-942L H.264 (older firmware', 'SN/', '', ''),
(58, '10.66.23.228', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Kelas 2', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(60, '10.66.23.201', 'admin', 'TCUcenter47', '1', 'GD. NITS Academy Lt-2 P.Barat', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(61, '10.66.23.200', 'admin', 'TCUcenter47', '1', 'GD. NITS Academy Lt-2 P.Timur', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(62, '10.66.23.152', 'admin', 'T3lk0M', '3', 'Inex Timur', 'DLink', 'DCS-2130/2/2310/32/2630/5222/5', 'SN/', '', ''),
(63, '10.66.23.229', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Kelas 1', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(64, '10.66.23.191', 'admin', 'TCUcenter47', '1', 'GD.Marketing Academy Lt-1 P.Utara', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(65, '10.66.23.192', 'admin', 'TCUcenter47', '1', 'GD.Marketing Academy Lt-2 P.Selatan', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(66, '192.168.47.66', 'admin', 'T3lk0M47', '3', 'Gd.Media Lecture Room Lt1 - R 101 (Instalasi)', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(67, '10.66.23.233', 'admin', 'T3lk0M', '3', 'Telkom Group Leadership Center Lt1 Tmr', 'DLink', 'DCS-942L H.264', 'SN/', '', ''),
(68, '10.66.23.183', 'admin', 'TCUcenter47', '1', 'Gd_BAA Lt2 Koridor', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(69, '10.66.23.225', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Utama 8', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(70, '10.66.23.205', 'admin', 'T3lk0M47', '1', 'RD1_Dilo_Ruang_Utama', 'Foscam', 'C1/C2/R2/R4/FI98xx/990x RTSP', 'SN/', '', ''),
(71, '10.66.23.153', 'admin', 'T3lk0M47', '3', 'Telkom Group Leadership Center Lt2 Tmr', 'DLink', 'DCS-2130/2/2310/32/2630/5222/5', 'SN/', '', ''),
(72, '10.66.23.154', 'admin', 'T3lk0M47', '3', 'Telkom Group Leadership Center Lt2 Brt', 'DLink', 'DCS-2130/2/2310/32/2630/5222/5', 'SN/', '', ''),
(73, '10.66.23.151', 'admin', 'T3lk0M', '3', 'Inex Barat', 'DLink', 'DCS-2130/2/2310/32/2630/5222/5', 'SN/', '', ''),
(74, '192.168.47.67', 'admin', 'T3lk0M47', '3', 'Gd.Media Lecture Room Lt1 - R 102 (Kelas)', 'Linksys', 'WVCxx MPEG4', 'SN/', '', ''),
(75, '10.66.23.215', 'admin', 'T3lk0M', '3', 'NITS Kelas 209', 'Linksys', 'WVCxx MPEG4', 'SN/', '', ''),
(76, '10.66.23.235', 'admin', 'admin', '3', 'GPDC2', 'Linksys', 'WVCxx MPEG4', 'SN/', '', ''),
(77, '192.168.47.23', 'admin', '-', '3', 'INDIGO BARAT', 'DLink', 'DCS-5029/5222/5229 H.264', 'SN/', '', ''),
(78, '10.66.23.224', 'admin', 'T3lk0M47', '3', 'Gd.Cacuk - R.Utama A', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(79, '192.168.47.209', 'admin', 'T3lk0M47', '3', 'Masjid Lama B', 'Hikvision', 'DS-2DExxxx RTSP', 'SN/', '', ''),
(80, '192.168.47.210', 'admin', 'T3lk0M47', '3', 'Masjid Lama C', 'Hikvision', 'DS-2CDxxxx RTSP', 'SN/', '', ''),
(81, '192.168.47.180', 'admin', 'T3lk0M47', '2', 'PTZ Marketing', 'IPC', 'GMI RTSP', 'SN/', '', ''),
(82, '10.66.23.132', 'admin', 'T3lk0M47', '2', 'GDS', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(83, '10.66.23.131', 'admin', 'T3lk0M47', '2', 'GD_S', 'AVTech', 'AVI321/AVM328/365', 'SN/', '', ''),
(84, '192.168.47.22', 'admin', '-', '3', 'INDIGO UTARA', 'DLink', 'DCS-2130/2/2310/32/2630/5222/5', 'SN/', '', ''),
(85, '192.168.47.21', 'admin', '-', '3', 'INDIGO SELATAN', 'DLink', 'DCS-2130/2/2310/32/2630/5222/5', 'SN/', '', ''),
(87, '10.66.23.167', 'admin', 'T3lk0M47', '3', 'Gd.BAA - Lt.4', 'AVTech', 'AVD744C,KPD675C', 'SN/', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `ttypelocation`
--

CREATE TABLE `ttypelocation` (
  `id_tl` int(11) NOT NULL,
  `name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ttypelocation`
--

INSERT INTO `ttypelocation` (`id_tl`, `name`) VALUES
(1, 'office'),
(2, 'outdoor'),
(3, 'kelas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tipcam`
--
ALTER TABLE `tipcam`
  ADD PRIMARY KEY (`ip_id`);

--
-- Indexes for table `ttypelocation`
--
ALTER TABLE `ttypelocation`
  ADD PRIMARY KEY (`id_tl`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tipcam`
--
ALTER TABLE `tipcam`
  MODIFY `ip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;
--
-- AUTO_INCREMENT for table `ttypelocation`
--
ALTER TABLE `ttypelocation`
  MODIFY `id_tl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
