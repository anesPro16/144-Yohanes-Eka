-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Agu 2025 pada 09.30
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_05_29_115809_pengguna', 1),
(5, '2024_05_29_120314_simpanan', 1),
(6, '2024_05_29_120526_pinjaman', 1),
(7, '2024_05_29_120610_pembayaran', 1),
(8, '2025_02_07_033329_create_personal_access_tokens_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_pinjaman` bigint(20) UNSIGNED NOT NULL,
  `jumlah_bayar` bigint(20) NOT NULL,
  `waktu_bayar` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `metode_bayar` varchar(16) NOT NULL,
  `status` varchar(12) NOT NULL,
  `bukti_bayar` varchar(65) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `id_pinjaman`, `jumlah_bayar`, `waktu_bayar`, `metode_bayar`, `status`, `bukti_bayar`) VALUES
(1, 1, 300000, '2024-04-03 05:24:18', 'BCA', 'Lunas', 'BebH0Bj2J8BL4hiZl2YH2QwAzzxXuy1Abygrw5d2.jpg'),
(2, 1, 700000, '2024-04-03 05:24:24', 'BCA', 'Lunas', NULL),
(3, 3, 500000, '2024-04-03 09:01:47', 'BCA', 'Lunas', NULL),
(4, 4, 1000000, '2024-04-03 09:06:02', 'BCA', 'Lunas', NULL),
(5, 2, 500000, '2024-04-03 09:17:21', 'BRI', 'Lunas', NULL),
(6, 2, 500000, '2024-05-06 09:19:24', 'BRI', 'Lunas', NULL),
(7, 7, 100000, '2024-06-24 09:57:31', 'BCA', 'Lunas', 'Icn7jaR7cAZ3HalNvNxXm4iIj4LavJA2q7l0Ri5F.jpg'),
(8, 7, 400000, '2025-01-16 02:08:59', 'BCA', 'Lunas', 'zYH0QCIjqZXB4UO6zgw1FiHdpttGkaAKKb5CxGLK.png'),
(9, 8, 500000, '2024-06-25 04:31:21', 'BCA', 'Lunas', 'cuiyoJTYJJMFvP0LwBV1rPVKCmHl6jWSZZD1Awan.png'),
(10, 7, 500000, '2025-01-16 02:08:54', 'BCA', 'Lunas', 'O7XkGDnW5UryRvVOYI7Eo9jnc06GHzYhCT1gwHH3.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(20) NOT NULL,
  `email` varchar(35) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` varchar(35) NOT NULL,
  `no_telepon` bigint(20) NOT NULL,
  `pekerjaan` varchar(22) NOT NULL,
  `gaji` int(11) NOT NULL,
  `no_rekening` bigint(20) NOT NULL,
  `foto` varchar(65) NOT NULL,
  `foto_ktp` varchar(65) NOT NULL,
  `role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `email`, `password`, `alamat`, `no_telepon`, `pekerjaan`, `gaji`, `no_rekening`, `foto`, `foto_ktp`, `role`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$12$oJhe77UJYDubpZWYJtMJYOzDCK/vTevFePiUQwDjLUkhDrpnVGRVS', 'Babelan', 8456783672, 'Adminstrator', 5000000, 56783967834, 'user.jpg', 'k8aEAimEnm1ZPzrjKVwsnzRekPfxfT8OHd1oiOPW.jpg', 1),
(2, 'Aliya', 'aliya@gmail.com', '$2y$12$Ly3ay3qXoEhnySZ0vo/x5umcgskPjkcnx01HcjYVk5/KWAVCBQDLC', 'Tambun', 85673867, 'Sekretaris', 9000000, 7474726925, 'user.jpg', 'b93C7khK72KCNSuf79S2zGjrIQeELZDE7uK6x5XR.jpg', 2),
(3, 'Aji', 'aji@gmail.com', '$2y$12$vgkSHh8rFIuAbJ9yjGLm.ODO2GEVDlPdH4eLJzHlvyDV0sl.mN7T2', 'Indoporlen', 8567386721, 'Manager', 9000000, 82749502859, 'user.jpg', 'Q60ai0pJ59cgI1ffjx86RN839yyFgshOEL6OfWyZ.jpg', 2),
(4, 'Mutiara', 'muti@gmail.com', '$2y$12$B9ALwGqR9Pp5eMbMOC57IOCw2p6Qsv6KiJ5evvKpQXMOOFNui5Fva', 'Tarumajaya', 86739024822, 'Content Creator', 9000000, 34567985433, 'user.jpg', 'hpPWLgerXKOpDaInG6aSl8uVxZquJaxwvQ4DbGy6.jpg', 2),
(5, 'Yohanes', 'anes@gmail.com', '$2y$12$v39AamjmM2jcuEOe4EDhJ.I.JsE7UIYq2ksZT7L67ndLWetCzGge6', 'Babelan', 844394272, 'Operator', 5000000, 6789429409295, 'user.jpg', 'xkQoikzWlzr98zpHjFuAUIPKxbqEVPHylW8RIZY9.jpg', 2),
(6, 'Anes', 'anes@gmail.com', '$2y$12$7IjFfZavYmmU/Bp9SD5oxuXZCDXXRbB5W52w5YivmL4Gf4p5seCEe', 'Bekasi', 8456783, 'Operator', 5000000, 678496286623, 'user.jpg', 'rJgrSfyWnhBtSavDQrPNnioPqPfeQnT8RuNgeB0t.png', 2),
(7, 'Anes', 'nes@gmail.com', '$2y$12$rV8WPIIsu0h1x0p2nztWTeYLt6xT.vZPM54SWbmTQtL5/iJkUpImS', 'bekasi', 845678, 'Operator', 5000000, 45678935, 'user.jpg', '6i5UIdm1WvduWaATgqD4IyBes8OvaV6sGje1Yop4.png', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pinjaman`
--

CREATE TABLE `pinjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pengguna` bigint(20) UNSIGNED NOT NULL,
  `alasan_pinjam` varchar(20) NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL,
  `sisa_angsuran` int(11) NOT NULL,
  `waktu_pinjam` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `jatuh_tempo` date DEFAULT NULL,
  `jangka_waktu` int(11) NOT NULL,
  `status` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `id_pengguna`, `alasan_pinjam`, `jumlah_pinjam`, `sisa_angsuran`, `waktu_pinjam`, `jatuh_tempo`, `jangka_waktu`, `status`) VALUES
(1, 2, 'Bisnis', 1000000, 0, '2024-04-03 05:27:24', NULL, 3, 'Lunas'),
(2, 3, 'Bisnis', 1000000, 0, '2024-04-03 07:19:00', NULL, 2, 'Lunas'),
(3, 2, 'Bisnis', 500000, 0, '2024-04-03 09:03:27', NULL, 2, 'Lunas'),
(4, 4, 'Bisnis', 1000000, 0, '2024-04-03 09:06:44', NULL, 3, 'Lunas'),
(5, 2, 'Pendidikan', 1000000, 5000000, '2024-05-06 09:28:09', '2024-06-06', 10, 'Disetujui'),
(6, 4, 'Bisnis', 1000000, 1000000, '2025-01-16 02:09:38', '2025-02-16', 4, 'Disetujui'),
(7, 5, 'Bisnis', 1000000, 0, '2025-01-16 02:09:33', '2024-07-24', 4, 'Lunas'),
(8, 7, 'Bisnis', 1000000, 500000, '2024-06-25 04:30:42', '2024-07-25', 6, 'Disetujui');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3ksrpiWGr6isfeeMFVClVTXEcAH2bQp2koNa8Fy9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib25CYTYzT3pHN0U0ekplTUt3Z3NiYUR2OUhIWFo2OWdTUUtaS2gyWiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL2xvZ2luIjt9fQ==', 1736999751),
('6dfdkEyey58LKE1McxP4PhD2MF0XzrTupobTFPAE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YToxMTp7czo2OiJfdG9rZW4iO3M6NDA6IlVScXlxbWdabjBUN2N0NGNNMlk1U1kzYWVSeUxFTmxjZXZCN3J4V3kiO3M6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjI3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvdXNlcnMiO31zOjg6ImlzTG9nZ2VkIjtiOjE7czo2OiJ1c2VySWQiO2k6NTtzOjQ6Im5hbWEiO3M6NzoiWW9oYW5lcyI7czo1OiJlbWFpbCI7czoxNDoiYW5lc0BnbWFpbC5jb20iO3M6NjoiYWxhbWF0IjtzOjc6IkJhYmVsYW4iO3M6Njoibm9fcmVrIjtpOjY3ODk0Mjk0MDkyOTU7czo0OiJmb3RvIjtzOjg6InVzZXIuanBnIjtzOjQ6InJvbGUiO3M6NDoidXNlciI7fQ==', 1736999760),
('6SIz7NTR1tlrzj5E1kuB62gevkZJDVQauovJVOlU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1Ftdmw3ZlhJQkdjbUtNYUJrMnFSdFRDRFJ5RjlhN1RsTHB3aVQ2RCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1736992875),
('D8MQHrgI4dVgo9VgJQgkISaK4Kswmx5fAiZZpjuf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MDp7fX1zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2F1dGgvbG9naW4iO31zOjY6Il90b2tlbiI7czo0MDoic3ZPQ3VqVk9rWGNhd081VW1KYzJzVUlGZmVTcVo2djhlSjZpNTRRMCI7fQ==', 1736993941),
('GzIYkNH0TyJYOvZjtyBdeEgZvMshtz1USbrFYzma', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MDp7fX1zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2F1dGgvbG9naW4iO31zOjY6Il90b2tlbiI7czo0MDoiMGFzUjFWT3ZKWlJDd1c1cDhaZk9HYlVrOVV5MVFob2xnR2dSUVVjNyI7fQ==', 1736993929),
('LeFTKaE1GuhLbkR64gdwMMR4XE0K97uu4ofYxhcf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YToxMjp7czo2OiJfdG9rZW4iO3M6NDA6IlViY04zakZQN0taYVJzQmd2WHcxdEM4RzVrVTRUcWtybENPQnBCVWkiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMyOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXV0aC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjE6e2k6MDtzOjc6Im1lc3NhZ2UiO31zOjM6Im5ldyI7YTowOnt9fXM6ODoiaXNMb2dnZWQiO2I6MTtzOjY6InVzZXJJZCI7aTo1O3M6NDoibmFtYSI7czo3OiJZb2hhbmVzIjtzOjU6ImVtYWlsIjtzOjE0OiJhbmVzQGdtYWlsLmNvbSI7czo2OiJhbGFtYXQiO3M6NzoiQmFiZWxhbiI7czo2OiJub19yZWsiO2k6Njc4OTQyOTQwOTI5NTtzOjQ6ImZvdG8iO3M6ODoidXNlci5qcGciO3M6NDoicm9sZSI7czo0OiJ1c2VyIjtzOjc6Im1lc3NhZ2UiO3M6MjM6IlBlbmdndW5hIEJlcmhhc2lsIExvZ2luIjt9', 1736993196),
('ndg8TnG0cqzr61xmKHxAreAqHnSOFU02DaUiWqVH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTnpyVHg4dFRwQlZoZHJkSTkzQkRZZUZIZ3owMVhMUjVCTDh3T2tZYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1736993184),
('q4rWyfwEFVVhYXgi3xW3s8i0E4NjF5HYeg16zGjN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaXVNc3Y0aG9HMzc5VlZhamtPa1QzMVBDeVIyNGo3VXFIcVdSc0pVdiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL3JlZ2lzdGVyIjt9fQ==', 1756434562),
('SyAMUeuKInN8gnATygG3P3hVZgRxuc07m5ULWOtk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MDp7fX1zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2F1dGgvbG9naW4iO31zOjY6Il90b2tlbiI7czo0MDoiVjJOZHJucDdiQllkRjFsQXpmMlpRNXRCYm9pUFh6aklNb1hHRmpEdSI7fQ==', 1736993040),
('zTmMnxU3rHyWvyzcKlxtKNtgg1oyMxgLgy4OtHd3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YToxMjp7czo2OiJfdG9rZW4iO3M6NDA6ImdMVnY2OU9tNTVSWmFUTWo2U0l6d0Z1TUZKWXNLMk1zWUNYNjVWbnEiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMyOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXV0aC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjE6e2k6MDtzOjc6Im1lc3NhZ2UiO31zOjM6Im5ldyI7YTowOnt9fXM6ODoiaXNMb2dnZWQiO2I6MTtzOjY6InVzZXJJZCI7aTo1O3M6NDoibmFtYSI7czo3OiJZb2hhbmVzIjtzOjU6ImVtYWlsIjtzOjE0OiJhbmVzQGdtYWlsLmNvbSI7czo2OiJhbGFtYXQiO3M6NzoiQmFiZWxhbiI7czo2OiJub19yZWsiO2k6Njc4OTQyOTQwOTI5NTtzOjQ6ImZvdG8iO3M6ODoidXNlci5qcGciO3M6NDoicm9sZSI7czo0OiJ1c2VyIjtzOjc6Im1lc3NhZ2UiO3M6MjM6IlBlbmdndW5hIEJlcmhhc2lsIExvZ2luIjt9', 1736993197);

-- --------------------------------------------------------

--
-- Struktur dari tabel `simpanan`
--

CREATE TABLE `simpanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_pengguna` bigint(20) UNSIGNED NOT NULL,
  `jumlah_simpan` bigint(20) NOT NULL,
  `jenis_simpan` varchar(20) NOT NULL,
  `waktu_simpan` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `saldo` bigint(20) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `simpanan`
--

INSERT INTO `simpanan` (`id`, `id_pengguna`, `jumlah_simpan`, `jenis_simpan`, `waktu_simpan`, `saldo`) VALUES
(1, 2, 1000000, 'Wajib', '2024-04-02 13:12:48', 1000000),
(2, 3, 1000000, 'Wajib', '2024-04-03 09:14:06', 1500000),
(3, 4, 1000000, 'Wajib', '2024-04-03 09:14:15', 1000000),
(4, 2, 1400000, 'Sukarela', '2024-05-06 09:22:17', 2400000),
(5, 3, 800000, 'Sukarela', '2024-05-06 09:23:32', 1800000),
(6, 4, 500000, 'Sukarela', '2024-05-06 09:28:55', 1500000),
(7, 5, 1000000, 'Wajib', '2024-06-24 09:54:23', 1000000),
(8, 5, 1000000, 'Wajib', '2024-06-25 04:27:03', 2000000),
(9, 5, 10000000, 'Wajib', '2025-01-16 02:07:06', 12000000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayaran_id_pinjaman_foreign` (`id_pinjaman`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pinjaman_id_pengguna_foreign` (`id_pengguna`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `simpanan`
--
ALTER TABLE `simpanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `simpanan_id_pengguna_foreign` (`id_pengguna`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `simpanan`
--
ALTER TABLE `simpanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_id_pinjaman_foreign` FOREIGN KEY (`id_pinjaman`) REFERENCES `pinjaman` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD CONSTRAINT `pinjaman_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `simpanan`
--
ALTER TABLE `simpanan`
  ADD CONSTRAINT `simpanan_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
