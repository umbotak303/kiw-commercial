-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2026 pada 05.15
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kiw-commercial`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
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
-- Struktur dari tabel `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `interest` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

DROP TABLE IF EXISTS `jobs`;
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

DROP TABLE IF EXISTS `job_batches`;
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

DROP TABLE IF EXISTS `migrations`;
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
(4, '2026_11_13_051444_create_site_settings_table', 1),
(5, '2026_11_13_051445_create_slides_table', 1),
(6, '2026_11_13_051446_create_inquiries_table', 1),
(7, '2026_11_13_051446_create_slide_items_table', 1),
(8, '2026_11_15_041939_add_banner_to_slides_table', 2),
(9, '2026_11_16_035620_add_styling_columns_to_slides_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
(1, 'brand_name', 'PT Kawasan Industri Wijayakusuma', 'general', '2026-11-13 05:16:15', '2026-11-13 05:16:15'),
(2, 'brand_short', 'KIW COMMERCIAL', 'general', '2026-11-13 05:16:15', '2026-11-13 05:16:15'),
(3, 'brand_tagline', 'Integrated & Sustainable Industrial Estate', 'general', '2026-11-13 05:16:15', '2026-11-13 05:16:15'),
(4, 'phone', '+62 24 8662156', 'general', '2026-11-13 05:16:15', '2026-11-13 05:16:15'),
(5, 'whatsapp', '6281211118022', 'general', '2026-11-13 05:16:15', '2026-12-01 18:44:47'),
(6, 'whatsapp_display', '+62 811-2345-678', 'general', '2026-11-13 05:16:15', '2026-11-16 06:17:27'),
(7, 'email', 'marketing@kiw.co.id', 'general', '2026-11-13 05:16:15', '2026-11-13 05:16:15'),
(8, 'address', 'Jl. Raya Semarang - Kendal Km. 12, Semarang 50153, Jawa Tengah', 'general', '2026-11-13 05:16:15', '2026-11-24 00:05:49'),
(9, 'maps_url', 'https://maps.google.com/?q=PT+Kawasan+Industri+Wijayakusuma', 'general', '2026-11-13 05:16:15', '2026-11-13 05:16:15'),
(10, 'theme_bg', '#f5f7fb', 'general', '2026-11-13 05:16:15', '2026-12-03 11:21:00'),
(11, 'theme_accent', '#38bdf8', 'general', '2026-11-13 05:16:15', '2026-12-03 11:21:00'),
(12, 'badge_footer', 'Made with KIW Commercial Engine', 'general', '2026-11-13 05:16:15', '2026-11-13 05:16:15'),
(13, 'name', 'PT Kawasan Industri Wijayakusuma', 'general', '2026-11-13 07:50:24', '2026-11-15 04:23:25'),
(14, 'short', 'ONE KIW', 'general', '2026-11-13 07:50:24', '2026-12-01 18:44:47'),
(15, 'tagline', 'Expanding Bigger Evolving Better', 'general', '2026-11-13 07:50:24', '2026-12-01 18:45:38'),
(16, 'website', 'https://www.kiw.co.id', 'general', '2026-11-13 07:50:24', '2026-11-13 07:50:24'),
(17, 'logo', 'assets/logo kiw.png', 'general', '2026-11-13 07:50:24', '2026-11-13 07:50:24'),
(18, 'footer_badge', 'WIJAYAKUSUMA INDUSTRIAL PARK', 'general', '2026-11-13 07:50:24', '2026-12-01 18:44:47'),
(19, 'theme_style', 'corporate_light', 'general', '2026-11-13 07:50:24', '2026-12-03 11:21:00'),
(20, 'theme_primary', '#1d55cf', 'general', '2026-11-13 07:50:24', '2026-12-03 11:21:00'),
(21, 'theme_card_bg', '#ffffff', 'general', '2026-11-16 04:02:54', '2026-12-03 11:21:00'),
(22, 'theme_card_text', '#0f172a', 'general', '2026-11-16 04:02:54', '2026-12-03 11:21:00'),
(23, 'theme_card_border', '#1d55cf', 'general', '2026-11-16 04:02:54', '2026-12-03 11:21:00'),
(24, 'theme_card_radius', 'rounded-[20px]', 'general', '2026-11-16 04:03:44', '2026-12-03 11:21:00'),
(25, 'theme_button_bg', '#f8fafc', 'general', '2026-11-16 04:03:44', '2026-12-03 11:21:00'),
(26, 'theme_button_text', '#1e293b', 'general', '2026-11-16 04:03:44', '2026-12-03 11:21:00'),
(27, 'theme_button_border', '#cbd5e1', 'general', '2026-11-16 04:03:44', '2026-12-03 11:21:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `slides`
--

DROP TABLE IF EXISTS `slides`;
CREATE TABLE `slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `nav_label` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `banner_image` varchar(255) DEFAULT NULL,
  `banner_text` varchar(255) DEFAULT NULL,
  `banner_grad` varchar(255) DEFAULT NULL,
  `card_bg` varchar(255) DEFAULT NULL,
  `card_text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `slides`
--

INSERT INTO `slides` (`id`, `title`, `subtitle`, `nav_label`, `icon`, `order`, `is_active`, `banner_image`, `banner_text`, `banner_grad`, `card_bg`, `card_text`, `created_at`, `updated_at`) VALUES
(27, 'Discover KIW', 'Explore. Connect. Grow', 'Website & Profil', 'globe', 1, 1, NULL, 'PT KAWASAN INDUSTRI WIJAYAKUSUMA • Kawasan industri terintegrasi dan ramah lingkungan di Jawa Tengah', NULL, NULL, NULL, '2026-11-24 00:06:44', '2026-12-01 18:31:19'),
(28, 'Contact Us', 'Connect with US', 'Kontak & Sosmed', 'message-circle', 2, 1, NULL, 'HUBUNGI KAMI • Layanan WhatsApp Marketing, Telepon, dan Akun Media Sosial Resmi', NULL, NULL, NULL, '2026-11-24 00:06:44', '2026-12-01 18:37:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `slide_items`
--

DROP TABLE IF EXISTS `slide_items`;
CREATE TABLE `slide_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slide_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `action_type` varchar(255) NOT NULL DEFAULT 'link',
  `badge` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `detail_content` text DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `slide_items`
--

INSERT INTO `slide_items` (`id`, `slide_id`, `title`, `subtitle`, `url`, `action_type`, `badge`, `icon`, `detail_content`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 27, 'Official Website', NULL, 'https://kiw.co.id', 'link', NULL, 'globe', NULL, 1, 1, '2026-11-24 00:06:44', '2026-12-01 18:32:24'),
(2, 27, 'Company Profile', NULL, 'https://kiw.co.id/id/profil-perusahaan', 'link', NULL, 'building-2', NULL, 2, 1, '2026-11-24 00:06:44', '2026-12-01 18:33:31'),
(3, 27, 'Facebook', NULL, 'https://www.facebook.com/PT.KIW?locale=id_ID', 'link', NULL, 'factory', NULL, 3, 1, '2026-11-24 00:06:44', '2026-12-01 18:34:08'),
(4, 27, 'Linkedin', NULL, 'https://www.linkedin.com/company/ptkiw/home/', 'link', NULL, 'newspaper', NULL, 4, 1, '2026-11-24 00:06:44', '2026-12-01 18:35:14'),
(5, 28, 'Customer Service', NULL, 'https://wa.me/628112990888', 'whatsapp', NULL, 'message-square', NULL, 1, 1, '2026-11-24 00:06:44', '2026-12-01 18:38:31'),
(6, 28, 'Official Telephone', NULL, 'tel:+62248662156', 'call', NULL, 'instagram', NULL, 2, 1, '2026-11-24 00:06:44', '2026-12-01 18:39:08'),
(7, 28, 'Instagram KIW Commercial', NULL, 'https://www.instagram.com/kiw_commercial/', 'link', NULL, 'linkedin', NULL, 3, 1, '2026-11-24 00:06:44', '2026-12-01 18:39:59'),
(8, 28, 'Email Commercial KIW', NULL, 'mailto:pemasaran@kiw.co.id', 'email', NULL, 'phone', NULL, 4, 1, '2026-11-24 00:06:44', '2026-12-01 18:41:09'),
(9, 28, 'Our Location', NULL, 'https://maps.app.goo.gl/eNtJRpntQeTv64tt5', 'map', NULL, 'map-pin', NULL, 5, 1, '2026-11-24 00:06:44', '2026-12-01 18:41:59'),
(10, 27, 'X / Twitter', NULL, 'https://x.com/pt_kiw', 'link', NULL, NULL, NULL, 5, 1, '2026-12-01 18:35:40', '2026-12-01 18:35:40'),
(11, 27, 'Youtube', NULL, 'https://www.youtube.com/@PTKIW', 'link', NULL, NULL, NULL, 6, 1, '2026-12-01 18:36:13', '2026-12-01 18:36:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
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
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Marketing KIW', 'admin@kiw.co.id', NULL, '$2y$12$bbeI7KSHuVNgPiN21VpwxerrxDgn/dm7I4dKYqGxM3hpgfQXcqFZq', NULL, '2026-11-13 07:50:24', '2026-11-24 00:06:44');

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
-- Indeks untuk tabel `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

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
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indeks untuk tabel `slides`
--
ALTER TABLE `slides`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `slide_items`
--
ALTER TABLE `slide_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slide_items_slide_id_foreign` (`slide_id`);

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
-- AUTO_INCREMENT untuk tabel `inquiries`
--
ALTER TABLE `inquiries`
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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `slides`
--
ALTER TABLE `slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `slide_items`
--
ALTER TABLE `slide_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `slide_items`
--
ALTER TABLE `slide_items`
  ADD CONSTRAINT `slide_items_slide_id_foreign` FOREIGN KEY (`slide_id`) REFERENCES `slides` (`id`) ON DELETE CASCADE;
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
