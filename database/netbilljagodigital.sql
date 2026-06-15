-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 04 Bulan Mei 2025 pada 15.29
-- Versi server: 10.6.21-MariaDB-cll-lve
-- Versi PHP: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jagodig1_netbilljagodigital`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `logmasuk`
--

CREATE TABLE `logmasuk` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `level` double DEFAULT NULL,
  `locationname` varchar(100) DEFAULT NULL,
  `locationcode` varchar(100) DEFAULT NULL,
  `datelogin` date DEFAULT NULL,
  `datetimelogin` datetime DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `logmasuk`
--

INSERT INTO `logmasuk` (`id`, `firstname`, `lastname`, `email`, `level`, `locationname`, `locationcode`, `datelogin`, `datetimelogin`, `ip`) VALUES
(299, 'admin', 'admin', 'admin@admin.com', 0, 'NONE', 'NONE', '2024-08-14', '2024-08-14 10:46:13', '103.245.179.131'),
(834, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-11-29', '2024-11-29 05:11:32', '::1'),
(835, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-11-29', '2024-11-29 19:27:05', '::1'),
(836, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-01', '2024-12-01 09:22:37', '::1'),
(837, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-01', '2024-12-01 09:22:39', '::1'),
(838, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-02', '2024-12-02 05:25:40', '::1'),
(839, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-02', '2024-12-02 09:21:41', '::1'),
(840, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-02', '2024-12-02 09:23:32', '::1'),
(841, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-02', '2024-12-02 09:28:31', '::1'),
(842, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-02', '2024-12-02 09:42:09', '::1'),
(843, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-02', '2024-12-02 09:42:31', '::1'),
(844, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 03:53:58', '::1'),
(845, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 03:57:53', '::1'),
(846, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 04:03:58', '::1'),
(847, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 04:06:00', '::1'),
(848, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 04:11:11', '::1'),
(849, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 05:01:34', '::1'),
(850, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 05:04:30', '::1'),
(851, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 05:07:25', '::1'),
(852, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 05:12:05', '::1'),
(853, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 05:31:51', '::1'),
(854, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 07:20:20', '::1'),
(855, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-03', '2024-12-03 09:50:27', '::1'),
(856, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 01:30:35', '::1'),
(857, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 01:46:58', '::1'),
(858, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 03:08:54', '::1'),
(859, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 03:39:39', '::1'),
(860, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 08:20:00', '::1'),
(861, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 08:41:00', '::1'),
(862, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 20:40:53', '::1'),
(863, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 20:52:41', '::1'),
(864, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 21:42:41', '::1'),
(865, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 22:28:27', '::1'),
(866, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 22:56:48', '::1'),
(867, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 23:42:28', '::1'),
(868, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-04', '2024-12-04 23:43:54', '::1'),
(869, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-05', '2024-12-05 00:00:52', '::1'),
(870, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-05', '2024-12-05 01:12:29', '::1'),
(871, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-05', '2024-12-05 01:17:18', '::1'),
(872, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-05', '2024-12-05 07:23:01', '::1'),
(873, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-05', '2024-12-05 08:07:20', '::1'),
(874, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 02:54:08', '::1'),
(875, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 05:45:48', '::1'),
(876, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 07:04:01', '::1'),
(877, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 07:26:40', '::1'),
(878, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 08:04:21', '::1'),
(879, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 08:40:57', '::1'),
(880, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 19:24:09', '::1'),
(881, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 19:28:58', '::1'),
(882, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 19:29:41', '::1'),
(883, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-06', '2024-12-06 19:39:07', '::1'),
(884, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 03:15:43', '::1'),
(885, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 03:29:12', '::1'),
(886, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 17:50:44', '::1'),
(887, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 18:15:25', '::1'),
(888, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 19:44:07', '::1'),
(889, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 19:44:28', '::1'),
(890, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 21:52:13', '::1'),
(891, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 22:25:52', '::1'),
(892, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 22:59:58', '::1'),
(893, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-07', '2024-12-07 23:24:11', '::1'),
(894, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-08', '2024-12-08 01:05:08', '::1'),
(895, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-08', '2024-12-08 09:02:17', '::1'),
(896, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-09', '2024-12-09 07:01:56', '::1'),
(897, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-09', '2024-12-09 07:45:32', '::1'),
(898, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-09', '2024-12-09 07:45:32', '::1'),
(899, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-09', '2024-12-09 08:17:41', '::1'),
(900, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-09', '2024-12-09 08:54:15', '::1'),
(901, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-10', '2024-12-10 02:26:19', '::1'),
(902, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 08:17:35', '::1'),
(903, 'admin', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 09:14:59', '::1'),
(904, 'admin123', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:04:55', '::1'),
(905, 'admin1235', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:14:14', '::1'),
(906, 'admin1235', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:15:21', '::1'),
(907, 'admin1235admin1235', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:33:20', '::1'),
(908, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:36:33', '::1'),
(909, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:39:49', '::1'),
(910, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:40:53', '::1'),
(911, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:42:33', '::1'),
(912, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:43:07', '::1'),
(913, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:47:20', '::1'),
(914, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:48:17', '::1'),
(915, 'admin1234', NULL, 'admin@admin.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 21:53:29', '::1'),
(916, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 22:11:34', '::1'),
(917, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-11', '2024-12-11 22:18:15', '::1'),
(918, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-12', '2024-12-12 00:50:47', '::1'),
(919, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-12', '2024-12-12 01:56:18', '::1'),
(920, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-12', '2024-12-12 08:26:32', '::1'),
(921, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-13', '2024-12-13 09:03:28', '::1'),
(922, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-15', '2024-12-15 04:24:31', '::1'),
(923, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-15', '2024-12-15 05:15:13', '::1'),
(924, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-15', '2024-12-15 07:02:37', '::1'),
(925, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-15', '2024-12-15 07:22:34', '::1'),
(926, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-15', '2024-12-15 08:27:29', '::1'),
(927, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-15', '2024-12-15 09:08:57', '::1'),
(928, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 01:34:46', '::1'),
(929, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 01:52:14', '::1'),
(930, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 02:23:13', '::1'),
(931, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 02:31:36', '::1'),
(932, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 02:54:34', '::1'),
(933, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 08:28:50', '::1'),
(934, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 09:10:37', '::1'),
(935, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 09:41:18', '::1'),
(936, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 19:42:15', '::1'),
(937, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-16', '2024-12-16 20:35:54', '::1'),
(938, 'herimunandar', NULL, 'admin@gmail.com', 1, 'NONE', 'NONE', '2024-12-17', '2024-12-17 01:59:23', '::1'),
(939, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-17', '2024-12-17 06:53:27', '::1'),
(940, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-17', '2024-12-17 07:37:57', '::1'),
(941, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-17', '2024-12-17 07:51:40', '::1'),
(942, 'herimunandar oke', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-17', '2024-12-17 08:53:12', '::1'),
(943, 'herimunandar oke', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-17', '2024-12-17 09:02:01', '::1'),
(944, 'herimunandar oke', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 00:59:33', '::1'),
(945, 'herimunandar oke', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 02:12:25', '::1'),
(946, 'herimunandar oke', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 02:52:13', '::1'),
(947, 'herimunandar oke', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 03:10:01', '::1'),
(948, 'herimunandar oke', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 03:22:05', '::1'),
(949, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 03:32:08', '::1'),
(950, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 03:34:37', '192.168.1.3'),
(951, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 03:35:23', '192.168.1.3'),
(952, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 07:53:59', '192.168.1.7'),
(953, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-18', '2024-12-18 08:14:58', '192.168.1.7'),
(954, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 01:44:22', '192.168.1.7'),
(955, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 01:44:33', '192.168.1.7'),
(956, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 02:33:53', '192.168.1.7'),
(957, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 03:35:51', '192.168.1.7'),
(958, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 19:32:53', '::1'),
(959, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 19:43:24', '::1'),
(960, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 21:01:52', '::1'),
(961, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 21:17:52', '::1'),
(962, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-19', '2024-12-19 22:00:57', '::1'),
(963, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 01:03:54', '::1'),
(964, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 01:45:32', '::1'),
(965, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 01:55:51', '::1'),
(966, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 03:27:45', '::1'),
(967, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 04:02:57', '::1'),
(968, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 06:16:54', '::1'),
(969, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 06:29:26', '::1'),
(970, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-20', '2024-12-20 06:55:23', '::1'),
(971, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-22', '2024-12-22 05:10:12', '::1'),
(972, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-22', '2024-12-22 06:42:54', '::1'),
(973, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-22', '2024-12-22 07:05:10', '::1'),
(974, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-22', '2024-12-22 08:01:28', '::1'),
(975, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-22', '2024-12-22 09:24:50', '::1'),
(976, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2024-12-22', '2024-12-22 09:56:52', '::1'),
(977, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-01', '2025-01-01 05:07:33', '::1'),
(978, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-01', '2025-01-01 05:23:45', '::1'),
(979, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-01', '2025-01-01 20:15:46', '::1'),
(980, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-02', '2025-01-02 01:42:53', '::1'),
(981, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-02', '2025-01-02 02:03:04', '::1'),
(982, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-02', '2025-01-02 02:32:22', '::1'),
(983, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-11', '2025-01-11 05:16:51', '::1'),
(984, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-11', '2025-01-11 05:50:56', '::1'),
(985, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 18:16:08', '::1'),
(986, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 19:34:53', '::1'),
(987, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 20:47:47', '::1'),
(988, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 21:08:31', '::1'),
(989, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 21:21:56', '::1'),
(990, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 21:57:06', '::1'),
(991, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 22:03:26', '::1'),
(992, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 22:06:22', '::1'),
(993, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-23', '2025-01-23 22:30:23', '::1'),
(994, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 06:47:43', '::1'),
(995, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 06:56:00', '::1'),
(996, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 08:36:37', '::1'),
(997, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 09:56:56', '::1'),
(998, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 09:56:56', '::1'),
(999, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 10:00:02', '::1'),
(1000, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 20:12:04', '::1'),
(1001, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 20:13:10', '::1'),
(1002, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-24', '2025-01-24 23:02:14', '::1'),
(1003, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-25', '2025-01-25 05:03:12', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-25', '2025-01-25 09:07:33', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-25', '2025-01-25 09:52:29', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-25', '2025-01-25 10:32:56', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 02:35:06', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 03:09:40', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 03:27:28', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 03:28:56', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 04:06:55', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 08:47:21', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 10:19:27', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 10:37:48', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 11:19:02', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 11:40:55', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-26', '2025-01-26 22:01:12', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 00:38:01', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 00:51:05', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 01:09:30', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 01:13:02', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 03:39:29', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 03:44:23', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 03:55:10', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 04:02:15', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 04:03:32', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 04:19:44', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 08:12:53', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 09:27:51', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 09:43:29', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 10:18:04', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 22:17:54', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 22:46:09', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 22:58:48', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-27', '2025-01-27 23:29:55', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-28', '2025-01-28 00:06:39', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-28', '2025-01-28 07:01:51', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-28', '2025-01-28 08:19:51', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-28', '2025-01-28 08:48:17', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-28', '2025-01-28 23:40:56', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-28', '2025-01-28 23:51:54', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-29', '2025-01-29 00:26:46', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-29', '2025-01-29 07:53:21', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-29', '2025-01-29 08:29:56', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 01:06:19', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 01:51:14', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 02:18:11', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 02:39:00', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 02:39:01', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 03:06:25', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 03:54:49', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 08:02:07', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 08:15:17', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 08:31:47', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 19:06:48', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-30', '2025-01-30 19:53:44', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 07:49:56', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 08:23:00', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 09:39:46', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 10:14:06', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 22:38:32', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 23:03:40', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 23:18:17', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 23:31:31', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-01-31', '2025-01-31 23:59:28', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-01', '2025-02-01 02:47:55', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-01', '2025-02-01 08:20:26', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-01', '2025-02-01 08:40:35', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-01', '2025-02-01 09:09:44', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-01', '2025-02-01 09:45:31', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-01', '2025-02-01 22:50:08', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-01', '2025-02-01 23:03:56', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-02', '2025-02-02 01:20:10', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-02', '2025-02-02 03:52:13', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-02', '2025-02-02 06:58:02', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-02', '2025-02-02 08:35:24', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-02', '2025-02-02 09:18:28', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-02', '2025-02-02 23:02:57', '::1'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-03', '2025-02-03 02:09:59', '192.168.1.2'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-03', '2025-02-03 02:11:13', '192.168.1.2'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-03', '2025-02-03 04:48:00', '192.168.1.7'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-03', '2025-02-03 06:39:28', '192.168.1.2'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-03', '2025-02-03 06:53:53', '192.168.1.6'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-03', '2025-02-03 08:56:38', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-03', '2025-02-03 19:49:10', '114.10.98.89'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 06:25:34', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 07:03:06', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 07:20:10', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 08:02:46', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 08:33:44', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 08:42:57', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 08:43:29', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 08:44:32', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 10:10:13', '103.247.21.83'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 10:48:02', '36.81.219.142'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 19:24:31', '125.162.104.46'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 19:24:54', '118.96.249.9'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 21:19:58', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-04', '2025-02-04 22:28:59', '125.167.56.92'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-06', '2025-02-06 01:17:08', '125.167.57.134'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-06', '2025-02-06 18:46:23', '125.167.57.79'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-06', '2025-02-06 22:00:43', '202.65.225.67'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-06', '2025-02-06 22:10:09', '202.65.225.67'),
(0, 'misran', NULL, 'misranperian123@gmail.com', NULL, 'NONE', 'NONE', '2025-02-06', '2025-02-06 22:12:08', '202.65.225.67'),
(0, 'misran', NULL, 'misranperian123@gmail.com', NULL, 'NONE', 'NONE', '2025-02-06', '2025-02-06 22:13:01', '202.65.225.67'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-06', '2025-02-06 23:04:14', '125.167.57.79'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 03:19:51', '125.167.57.79'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 03:35:09', '125.167.57.79'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 03:59:24', '125.167.57.79'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 04:18:15', '125.167.58.122'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 07:50:09', '125.167.58.122'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 08:04:34', '125.167.58.122'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 08:46:11', '36.68.185.237'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-07', '2025-02-07 23:39:29', '180.254.169.22'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-08', '2025-02-08 00:32:12', '180.254.169.22'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-09', '2025-02-09 00:56:48', '180.254.169.22'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-09', '2025-02-09 00:57:13', '180.254.169.22'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-09', '2025-02-09 07:03:34', '180.254.169.22'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-09', '2025-02-09 07:54:14', '180.254.169.22'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-09', '2025-02-09 18:55:04', '125.162.111.54'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-09', '2025-02-09 19:08:53', '125.162.111.54'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 00:26:59', '182.1.230.171'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 00:59:41', '140.213.69.54'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 01:35:03', '182.1.230.171'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 02:00:28', '182.1.230.171'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 03:46:59', '180.242.50.172'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 17:41:18', '180.242.50.172'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 17:44:21', '180.242.50.172'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-10', '2025-02-10 18:57:15', '182.1.231.33'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-11', '2025-02-11 20:05:11', '103.148.44.88'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-11', '2025-02-11 20:52:29', '125.167.56.20'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-12', '2025-02-12 08:44:34', '125.167.56.20'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-13', '2025-02-13 08:57:42', '125.167.56.20'),
(0, 'herimunandar', NULL, 'admin@gmail.com', NULL, 'NONE', 'NONE', '2025-02-14', '2025-02-14 08:36:13', '125.167.56.20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `owners`
--

CREATE TABLE `owners` (
  `owner_id` int(11) NOT NULL,
  `nama_owner` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `domain` varchar(255) NOT NULL,
  `database_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `owners`
--

INSERT INTO `owners` (`owner_id`, `nama_owner`, `email`, `password`, `no_hp`, `domain`, `database_name`, `created_at`) VALUES
(1, 'Owner A', 'owner@example.com', '$2y$10$6adg2ZWcyQY.3hCV610I0.zmVxN02WBj5k6JaN7QEhariarqpq6Ay', '08123456789', 'owner-a.com', 'jagodig1_db_owner_a', '2025-02-14 15:19:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket_internet`
--

CREATE TABLE `paket_internet` (
  `paket_id` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `kecepatan` varchar(50) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `paket_internet`
--

INSERT INTO `paket_internet` (`paket_id`, `nama_paket`, `kecepatan`, `harga`, `deskripsi`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Paket Combo', '10Mbps', 150000.00, 'Untuk combo\r\n', 0, '2025-01-25 16:22:01', '2025-04-23 08:27:39'),
(2, 'paket hemat', '5', 5000.00, 'untuk paket hemat', 0, '2025-01-26 16:21:29', '2025-01-26 16:50:54'),
(6, 'paket ultimate', '150', 300000.00, 'ini adalah paket keren', 0, '2025-02-10 23:45:27', '2025-04-23 08:27:36'),
(7, 'pake kocak', '100', 214000.00, '6yy', 0, '2025-02-21 02:39:22', '2025-04-23 08:27:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `pelanggan_id` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `latitude` varchar(20) NOT NULL,
  `longitude` varchar(20) NOT NULL,
  `map_url` text DEFAULT NULL,
  `telepon` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `tanggal_daftar` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`pelanggan_id`, `nama_pelanggan`, `alamat`, `latitude`, `longitude`, `map_url`, `telepon`, `email`, `paket_id`, `status`, `tanggal_daftar`, `created_at`, `updated_at`) VALUES
(23, 'heri', 'jlnghfdg', '-6.039504781196217', '107.07275390625001', NULL, '0828217121', 'admin@example.com', 1, 'Nonaktif', '2025-02-09', '2025-02-09 21:28:23', '2025-04-30 16:12:14'),
(24, 'xxx', 'jlnn', '-6.180491574836041', '106.79466247558595', 'https://www.google.com/maps?q=-6.180491574836041,106.79466247558595', '23423', 'Herimunandar041@gmail.com', 2, 'Nonaktif', '2025-02-09', '2025-02-09 21:32:38', '2025-04-26 13:23:58'),
(25, 'sasa', 'dsds', '-6.1827101973201115', '106.81217193603517', 'https://www.google.com/maps?q=-6.1827101973201115,106.81217193603517', '12121', 'admin@example.com', 2, 'Aktif', '2025-02-09', '2025-02-09 22:28:11', '2025-02-09 22:28:11'),
(26, 'x', 'wee', '14.093957177836224', '100.19531250000001', 'https://www.google.com/maps?q=14.093957177836224,100.19531250000001', '2', 'e@sdmail.com', 2, 'Nonaktif', '2025-02-09', '2025-02-09 22:38:41', '2025-02-11 07:47:51'),
(27, 'rico', 'jln kenangan bersama ', '-6.234973123971357', '106.98877930641176', 'https://www.google.com/maps?q=-6.234973123971357,106.98877930641176', '08127363532', 'rico@gmail.com', 6, 'Aktif', '2025-02-11', '2025-02-11 07:47:38', '2025-02-11 07:47:38'),
(28, 'kawulo', 'jl melati Perumnas No 79sukajadi prabumulih timur', '', '', 'https://www.google.com/maps?q=,', '08112514477', 'siskaeee@gmail.com', 6, 'Aktif', '2025-02-12', '2025-02-12 10:53:31', '2025-02-12 10:53:31'),
(29, 'Fadil', 'jl melati Perumnas No 79sukajadi prabumulih timur', '-3.434585676547659', '104.24056871248877', 'https://www.google.com/maps?q=-3.434585676547659,104.24056871248877', '0866548755', 'admin@gmail.com', 1, 'Aktif', '2025-02-22', '2025-02-22 12:48:12', '2025-02-22 12:48:12'),
(30, 'test', 'blok bunder', '', '', 'https://www.google.com/maps?q=,', '0000000000', 'bunder@gmail.com', 7, 'Aktif', '2025-02-01', '2025-03-03 15:41:34', '2025-03-03 15:41:34'),
(31, 'usmansayursecret', 'pasar patrol', '', '', 'https://www.google.com/maps?q=,', '00000', 'admin@gmail.com', 6, 'Aktif', '2025-01-15', '2025-03-03 15:50:28', '2025-03-03 15:53:27'),
(32, 'iyan', 'rc', '', '', 'https://www.google.com/maps?q=,', '085222592052', 'abbu.jabbar@gmail.com', 1, 'Aktif', '2025-04-06', '2025-04-06 22:45:29', '2025-04-06 22:45:29'),
(33, 'komat kamit', '', '', '', 'https://www.google.com/maps?q=,', '082221319990', 'lamanasa@gmail.com', 2, 'Aktif', '2025-04-08', '2025-04-08 15:31:35', '2025-04-08 15:31:35'),
(34, 'zain', 'Jl. Solo-Purwodadi Km. 10, Ds. Bulurejo Rt02 / Rw 09, Gondangrejo, Karanganyar, Jawa Tengah', '', '', 'https://www.google.com/maps?q=,', '08977719300', 'benibudiprasetyo@gmail.com', 6, 'Aktif', '2025-04-15', '2025-04-15 10:11:24', '2025-04-15 10:11:24'),
(35, 'heri', 'jl melati Perumnas No 79sukajadi prabumulih timur', '-6.197728320014506', '106.80882453918458', 'https://www.google.com/maps?q=-6.197728320014506,106.80882453918458', '081273830547', 'johndoe@example.com', 2, 'Aktif', '2025-04-25', '2025-04-25 17:58:15', '2025-04-25 17:58:15'),
(36, 'Bambang', 'Jdjwjksbx', '-6.204011601060134', '106.8231765384719', 'https://www.google.com/maps?q=-6.204011601060134,106.8231765384719', '18458148', 'admin@gmail.com', 7, 'Aktif', '2025-04-10', '2025-04-26 09:42:03', '2025-04-26 09:42:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_aplikasi`
--

CREATE TABLE `profil_aplikasi` (
  `id` int(11) NOT NULL,
  `nama_aplikasi` varchar(100) NOT NULL,
  `versi_aplikasi` varchar(10) DEFAULT '1.0',
  `alamat_aplikasi` text DEFAULT NULL,
  `kontak_aplikasi` varchar(50) DEFAULT NULL,
  `website_aplikasi` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `logo_aplikasi` varchar(255) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT current_timestamp(),
  `tanggal_diupdate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `profil_aplikasi`
--

INSERT INTO `profil_aplikasi` (`id`, `nama_aplikasi`, `versi_aplikasi`, `alamat_aplikasi`, `kontak_aplikasi`, `website_aplikasi`, `deskripsi`, `logo_aplikasi`, `tanggal_dibuat`, `tanggal_diupdate`) VALUES
(1, 'Sistem Informasi Posyandu', '1.0', 'Jl. Raya Posyandu No. 123, Jakarta', '08123456789', 'https://posyandu.id', 'Aplikasi untuk manajemen data Posyandu', 'images/logo_posyandu.png', '2024-12-06 21:45:58', '2024-12-06 21:45:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `nama_aplikasi` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `keterangan` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp(),
  `level` enum('admin','user') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `nama_aplikasi`, `alamat`, `keterangan`, `logo`, `created_at`, `updated_at`, `level`) VALUES
(1, 'Tester', 'Kp Citangtu ', 'Terima Kasih Pelanggan WifiKita\r\nSimpanlah Struk Ini Sebagai Bukti Pembayaran ', '1744894146_3a058a147922e58de0bb.jpg', '2024-12-17 15:04:06', '2025-04-25 20:32:41', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siklus_tagihan`
--

CREATE TABLE `siklus_tagihan` (
  `siklus_id` int(11) NOT NULL,
  `nama_siklus` enum('Bulanan','3 Bulan','6 Bulan','Tahunan') NOT NULL,
  `jumlah_bulan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siklus_tagihan`
--

INSERT INTO `siklus_tagihan` (`siklus_id`, `nama_siklus`, `jumlah_bulan`) VALUES
(1, 'Bulanan', 1),
(2, '3 Bulan', 3),
(3, '6 Bulan', 6),
(4, 'Tahunan', 12);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan`
--

CREATE TABLE `tagihan` (
  `tagihan_id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_akhir` date NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `status_tagihan` enum('Belum Lunas','Lunas') NOT NULL DEFAULT 'Belum Lunas',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tagihan`
--

INSERT INTO `tagihan` (`tagihan_id`, `pelanggan_id`, `paket_id`, `total`, `tanggal_mulai`, `tanggal_akhir`, `jatuh_tempo`, `status_tagihan`, `created_at`, `updated_at`) VALUES
(72, 31, 6, 300000.00, '1969-12-31', '1969-12-31', '2025-03-15', 'Lunas', '2025-03-03 08:12:56', '2025-03-03 08:15:28'),
(73, 29, 1, 15000.00, '2025-01-03', '2025-01-04', '2025-04-02', 'Belum Lunas', '2025-03-06 05:39:51', '2025-03-06 05:39:51'),
(74, 24, 2, 5000.00, '2025-01-03', '2025-01-04', '2025-04-02', 'Lunas', '2025-03-06 05:39:51', '2025-04-03 04:11:24'),
(75, 25, 2, 5000.00, '1969-12-31', '1969-12-31', '2025-04-15', 'Lunas', '2025-03-14 19:27:19', '2025-03-14 19:27:35'),
(76, 23, 1, 15000.00, '2025-01-04', '2025-01-05', '2025-05-02', 'Lunas', '2025-03-28 10:30:08', '2025-04-03 04:12:26'),
(77, 25, 2, 5000.00, '1969-12-31', '1969-12-31', '2025-04-30', 'Belum Lunas', '2025-03-29 18:43:49', '2025-03-29 18:43:49'),
(78, 32, 1, 150000.00, '2025-06-04', '2025-06-05', '2025-05-07', 'Belum Lunas', '2025-04-06 14:45:54', '2025-04-06 14:45:54'),
(79, 26, 2, 5000.00, '2025-03-04', '2025-03-05', '2025-05-04', 'Belum Lunas', '2025-04-08 07:30:00', '2025-04-08 07:30:00'),
(80, 33, 2, 5000.00, '2025-04-03', '2025-04-04', '2025-04-05', 'Belum Lunas', '2025-04-08 07:32:02', '2025-04-08 07:32:02'),
(81, 27, 6, 300000.00, '2025-08-04', '2025-08-05', '2025-05-09', 'Belum Lunas', '2025-04-09 03:42:12', '2025-04-09 03:42:12'),
(82, 28, 6, 300000.00, '1969-12-31', '1969-12-31', '2025-05-15', 'Belum Lunas', '2025-04-15 02:09:08', '2025-04-15 02:09:08'),
(83, 34, 6, 300000.00, '1969-12-31', '1969-12-31', '2025-05-15', 'Belum Lunas', '2025-04-15 02:13:28', '2025-04-15 02:13:28'),
(84, 24, 2, 5000.00, '1969-12-31', '1969-12-31', '2025-05-18', 'Belum Lunas', '2025-04-17 12:20:24', '2025-04-17 12:20:24'),
(85, 23, 1, 150000.00, '1969-12-31', '1969-12-31', '2025-05-18', 'Lunas', '2025-04-17 12:45:22', '2025-04-17 12:45:56'),
(86, 30, 7, 214000.00, '1969-12-31', '1969-12-31', '2025-05-26', 'Belum Lunas', '2025-04-25 07:24:57', '2025-04-25 07:24:57'),
(87, 23, 1, 150000.00, '1969-12-31', '1969-12-31', '2025-05-26', 'Belum Lunas', '2025-04-25 07:30:44', '2025-04-25 07:30:44'),
(88, 23, 1, 150000.00, '1969-12-31', '1969-12-31', '2025-05-26', 'Belum Lunas', '2025-04-25 07:30:48', '2025-04-25 07:30:48'),
(98, 31, 6, 300000.00, '2025-04-25', '2025-05-25', '2025-05-26', 'Belum Lunas', '2025-04-25 11:05:55', '2025-04-25 11:05:55'),
(99, 35, 2, 5000.00, '2025-04-25', '2025-05-25', '2025-05-26', 'Belum Lunas', '2025-04-26 01:40:52', '2025-04-26 01:40:52'),
(100, 36, 7, 214000.00, '2025-04-25', '2025-05-25', '2025-05-26', 'Lunas', '2025-04-26 01:43:07', '2025-04-26 01:43:59'),
(101, 36, 7, 1284000.00, '2025-04-29', '2025-10-29', '2025-10-30', 'Lunas', '2025-04-29 06:55:13', '2025-04-29 06:55:28'),
(102, 36, 7, 214000.00, '2025-04-29', '2025-05-29', '2025-05-30', 'Belum Lunas', '2025-04-29 10:45:37', '2025-04-29 10:45:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `nohape` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','operator') NOT NULL DEFAULT 'operator',
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `nohape`, `email`, `password`, `level`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(11, 'fadil', '081273830547', 'fadil@gmail.com', '$2y$10$365zYMw2M/dy.6wS.jyft.QgBdYbigpejDtAUX5.hNaGovEKPbIQu', 'operator', NULL, 'aktif', '2025-03-20 19:09:03', '2025-04-15 02:27:56'),
(10, 'AWAN', '088214361734', 'duniahobi5@gmail.com', '$2y$10$p2nXqoIwypHhqALgeCa4fOhBh4n3HvbnmyOVU/aBLy0L4D.1QN7Ji', 'operator', '1742486071_8f9238ba52bae25e8090.png', 'nonaktif', '2025-03-20 02:54:31', '2025-03-20 02:54:31'),
(8, '', '', 'admin@gmail.com', '$2y$10$PMdgmjUS3LofxMhvEHO7buO3MGp7pXlpRyOCOymZ86RyoUS05LnQC', 'admin', '1745066769_5699e22082971b75eadc.png', 'aktif', '2025-03-14 19:31:20', '2025-04-23 08:25:52'),
(9, 'sumar', '081111', 'sumar@1', '', 'operator', NULL, 'nonaktif', '2025-03-14 19:31:48', '2025-03-21 07:41:54'),
(12, 'ANGGY YUNANTO', '082221746664', 'anggy.yunanto1419@gmail.com', '$2y$10$qStq4Lt/TkPP6ixogt1dCOiDWuqUwf5vtZoj6hHDUp9jFoE7ZtQn.', 'operator', NULL, 'nonaktif', '2025-04-25 15:45:54', '2025-04-25 15:45:54');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`owner_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `paket_internet`
--
ALTER TABLE `paket_internet`
  ADD PRIMARY KEY (`paket_id`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`pelanggan_id`),
  ADD KEY `paket_id` (`paket_id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `siklus_tagihan`
--
ALTER TABLE `siklus_tagihan`
  ADD PRIMARY KEY (`siklus_id`);

--
-- Indeks untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`tagihan_id`),
  ADD KEY `tagihan_ibfk_1` (`pelanggan_id`),
  ADD KEY `tagihan_ibfk_2` (`paket_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `owners`
--
ALTER TABLE `owners`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `paket_internet`
--
ALTER TABLE `paket_internet`
  MODIFY `paket_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `pelanggan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `siklus_tagihan`
--
ALTER TABLE `siklus_tagihan`
  MODIFY `siklus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `tagihan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `pelanggan_ibfk_1` FOREIGN KEY (`paket_id`) REFERENCES `paket_internet` (`paket_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tagihan_ibfk_2` FOREIGN KEY (`paket_id`) REFERENCES `paket_internet` (`paket_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
