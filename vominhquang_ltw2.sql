-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 16 mars 2026 à 08:45
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `vominhquang_ltw2`
--

-- --------------------------------------------------------

--
-- Structure de la table `0166_banner`
--

CREATE TABLE `0166_banner` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(1000) NOT NULL,
  `link` varchar(1000) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `position` enum('slideshow','advertise') NOT NULL DEFAULT 'slideshow',
  `description` text DEFAULT NULL,
  `image` varchar(1000) DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_banner`
--

INSERT INTO `0166_banner` (`id`, `name`, `link`, `sort_order`, `position`, `description`, `image`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Công nghệ Đỉnh cao', '/khuyen-mai', 1, 'slideshow', 'Trong tầm tay bạn', 'banner_1.png', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 'Giảm Giá Sập Sàn Lên tới 50%', '/khuyen-mai', 2, 'advertise', 'Dành cho linh kiện máy tính', 'banner_2.png', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_brand`
--

CREATE TABLE `0166_brand` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(1000) NOT NULL,
  `slug` varchar(1000) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `description` text NOT NULL,
  `image` varchar(1000) DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_brand`
--

INSERT INTO `0166_brand` (`id`, `name`, `slug`, `sort_order`, `description`, `image`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple', 1, 'Thương hiệu công nghệ hàng đầu Apple', 'brand_apple.png', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 'Samsung', 'samsung', 2, 'Thương hiệu công nghệ hàng đầu Samsung', 'brand_samsung.png', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 'Garmin', 'garmin', 3, 'Thương hiệu công nghệ hàng đầu Garmin', 'brand_garmin.png', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 'Xiaomi', 'xiaomi', 4, 'Thương hiệu công nghệ hàng đầu Xiaomi', 'brand_xiaomi.png', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(5, 'Huawei', 'huawei', 5, 'Thương hiệu công nghệ hàng đầu Huawei', 'brand_huawei.png', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_category`
--

CREATE TABLE `0166_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(1000) NOT NULL,
  `slug` varchar(1000) NOT NULL,
  `image` varchar(1000) DEFAULT NULL,
  `parent_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_category`
--

INSERT INTO `0166_category` (`id`, `name`, `slug`, `image`, `parent_id`, `sort_order`, `description`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Đồng hồ thông minh', 'dong-ho-thong-minh', 'category_1.png', 0, 1, 'Chuyên cung cấp các dòng Đồng hồ thông minh chính hãng', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 'Laptop', 'laptop', 'category_2.png', 0, 2, 'Chuyên cung cấp các dòng Laptop chính hãng', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 'Điện thoại', 'dien-thoai', 'category_3.png', 0, 3, 'Chuyên cung cấp các dòng Điện thoại chính hãng', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 'Phụ kiện', 'phu-kien', 'category_4.png', 0, 4, 'Chuyên cung cấp các dòng Phụ kiện chính hãng', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(5, 'Camera', 'camera', 'category_5.png', 0, 5, 'Chuyên cung cấp các dòng Camera chính hãng', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_contact`
--

CREATE TABLE `0166_contact` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `title` varchar(1000) DEFAULT NULL,
  `content` mediumtext NOT NULL,
  `replay_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_contact`
--

INSERT INTO `0166_contact` (`id`, `user_id`, `name`, `email`, `phone`, `title`, `content`, `replay_id`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Khách hàng 1', 'khachhang1@gmail.com', '0900000001', 'Tiêu đề liên hệ 1', 'Nội dung cần hỗ trợ của khách hàng 1', 0, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 1, 'Khách hàng 2', 'khachhang2@gmail.com', '0900000002', 'Tiêu đề liên hệ 2', 'Nội dung cần hỗ trợ của khách hàng 2', 0, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 1, 'Khách hàng 3', 'khachhang3@gmail.com', '0900000003', 'Tiêu đề liên hệ 3', 'Nội dung cần hỗ trợ của khách hàng 3', 0, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 1, 'Khách hàng 4', 'khachhang4@gmail.com', '0900000004', 'Tiêu đề liên hệ 4', 'Nội dung cần hỗ trợ của khách hàng 4', 0, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(5, 1, 'Khách hàng 5', 'khachhang5@gmail.com', '0900000005', 'Tiêu đề liên hệ 5', 'Nội dung cần hỗ trợ của khách hàng 5', 0, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_menu`
--

CREATE TABLE `0166_menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `table_id` int(10) UNSIGNED DEFAULT NULL,
  `type` enum('category','brand','topic','page','custom') NOT NULL DEFAULT 'custom',
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_menu`
--

INSERT INTO `0166_menu` (`id`, `name`, `link`, `table_id`, `type`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Menu 1', '/menu-1', 1, 'custom', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 'Menu 2', '/menu-2', 2, 'custom', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 'Menu 3', '/menu-3', 3, 'custom', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 'Menu 4', '/menu-4', 4, 'custom', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(5, 'Menu 5', '/menu-5', 5, 'custom', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_migrations`
--

CREATE TABLE `0166_migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_migrations`
--

INSERT INTO `0166_migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_03_16_064405_create_banner_table', 1),
(2, '2026_03_16_064405_create_brand_table', 1),
(3, '2026_03_16_064406_create_category_table', 1),
(4, '2026_03_16_064406_create_contact_table', 1),
(5, '2026_03_16_064407_create_menu_table', 1),
(6, '2026_03_16_064407_create_order_table', 1),
(7, '2026_03_16_064408_create_orderdetail_table', 1),
(8, '2026_03_16_064408_create_post_table', 1),
(9, '2026_03_16_064409_create_product_table', 1),
(10, '2026_03_16_064409_create_topic_table', 1),
(11, '2026_03_16_064458_create_user_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `0166_order`
--

CREATE TABLE `0166_order` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_order`
--

INSERT INTO `0166_order` (`id`, `user_id`, `name`, `phone`, `email`, `address`, `note`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Người nhận 1', '0988888881', 'nguoinhan1@gmail.com', 'Địa chỉ giao hàng 1', 'Giao giờ hành chính', NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 1, 'Người nhận 2', '0988888882', 'nguoinhan2@gmail.com', 'Địa chỉ giao hàng 2', 'Giao giờ hành chính', NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 1, 'Người nhận 3', '0988888883', 'nguoinhan3@gmail.com', 'Địa chỉ giao hàng 3', 'Giao giờ hành chính', NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 1, 'Người nhận 4', '0988888884', 'nguoinhan4@gmail.com', 'Địa chỉ giao hàng 4', 'Giao giờ hành chính', NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(5, 1, 'Người nhận 5', '0988888885', 'nguoinhan5@gmail.com', 'Địa chỉ giao hàng 5', 'Giao giờ hành chính', NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_orderdetail`
--

CREATE TABLE `0166_orderdetail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `price` double NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_orderdetail`
--

INSERT INTO `0166_orderdetail` (`id`, `order_id`, `product_id`, `price`, `qty`, `amount`) VALUES
(1, 1, 1, 150000, 2, 300000),
(2, 2, 2, 150000, 2, 300000),
(3, 3, 3, 150000, 2, 300000),
(4, 4, 4, 150000, 2, 300000),
(5, 5, 5, 150000, 2, 300000);

-- --------------------------------------------------------

--
-- Structure de la table `0166_post`
--

CREATE TABLE `0166_post` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topic_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(1000) NOT NULL,
  `slug` varchar(1000) NOT NULL,
  `detail` mediumtext NOT NULL,
  `image` varchar(1000) NOT NULL,
  `post_type` enum('post','page') NOT NULL DEFAULT 'post',
  `description` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_post`
--

INSERT INTO `0166_post` (`id`, `topic_id`, `title`, `slug`, `detail`, `image`, `post_type`, `description`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bài viết tin tức 1', 'bai-viet-tin-tuc-1', 'Nội dung chi tiết của bài viết số 1', 'post1.png', 'post', 'Mô tả ngắn gọn bài viết 1', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 1, 'Bài viết tin tức 2', 'bai-viet-tin-tuc-2', 'Nội dung chi tiết của bài viết số 2', 'post2.png', 'post', 'Mô tả ngắn gọn bài viết 2', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 1, 'Bài viết tin tức 3', 'bai-viet-tin-tuc-3', 'Nội dung chi tiết của bài viết số 3', 'post3.png', 'post', 'Mô tả ngắn gọn bài viết 3', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 1, 'Bài viết tin tức 4', 'bai-viet-tin-tuc-4', 'Nội dung chi tiết của bài viết số 4', 'post4.png', 'post', 'Mô tả ngắn gọn bài viết 4', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(5, 1, 'Bài viết tin tức 5', 'bai-viet-tin-tuc-5', 'Nội dung chi tiết của bài viết số 5', 'post5.png', 'post', 'Mô tả ngắn gọn bài viết 5', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_product`
--

CREATE TABLE `0166_product` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `brand_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(1000) NOT NULL,
  `slug` varchar(1000) NOT NULL,
  `price_buy` double NOT NULL,
  `price_sale` double DEFAULT NULL,
  `image` varchar(1000) NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `detail` mediumtext NOT NULL,
  `description` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_product`
--

INSERT INTO `0166_product` (`id`, `category_id`, `brand_id`, `name`, `slug`, `price_buy`, `price_sale`, `image`, `qty`, `detail`, `description`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Smart Watch Series 1', 'smart-watch-series-1', 5990000, 4990000, 'smartwatch1.png', 100, 'Đồng hồ thông minh thế hệ mới, tích hợp đo nhịp tim, chống nước...', 'Smart Watch Series 1 mang đến trải nghiệm tuyệt vời.', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 1, 1, 'Smart Watch Series 2', 'smart-watch-series-2', 5990000, 4990000, 'smartwatch2.png', 100, 'Đồng hồ thông minh thế hệ mới, tích hợp đo nhịp tim, chống nước...', 'Smart Watch Series 2 mang đến trải nghiệm tuyệt vời.', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 1, 1, 'Smart Watch Series 3', 'smart-watch-series-3', 5990000, 4990000, 'smartwatch3.png', 100, 'Đồng hồ thông minh thế hệ mới, tích hợp đo nhịp tim, chống nước...', 'Smart Watch Series 3 mang đến trải nghiệm tuyệt vời.', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 1, 1, 'Smart Watch Series 4', 'smart-watch-series-4', 5990000, 4990000, 'smartwatch4.png', 100, 'Đồng hồ thông minh thế hệ mới, tích hợp đo nhịp tim, chống nước...', 'Smart Watch Series 4 mang đến trải nghiệm tuyệt vời.', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_topic`
--

CREATE TABLE `0166_topic` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(1000) NOT NULL,
  `slug` varchar(1000) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_topic`
--

INSERT INTO `0166_topic` (`id`, `name`, `slug`, `sort_order`, `description`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Chủ đề 1', 'chu-de-1', 1, 'Mô tả chủ đề 1', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(2, 'Chủ đề 2', 'chu-de-2', 2, 'Mô tả chủ đề 2', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(3, 'Chủ đề 3', 'chu-de-3', 3, 'Mô tả chủ đề 3', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(4, 'Chủ đề 4', 'chu-de-4', 4, 'Mô tả chủ đề 4', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL),
(5, 'Chủ đề 5', 'chu-de-5', 5, 'Mô tả chủ đề 5', 1, NULL, 1, NULL, '2026-03-16 00:34:39', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `0166_user`
--

CREATE TABLE `0166_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `roles` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_by` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `0166_user`
--

INSERT INTO `0166_user` (`id`, `name`, `email`, `phone`, `username`, `password`, `address`, `image`, `roles`, `created_by`, `updated_by`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Thành viên 1', 'user1@example.com', '0912345671', 'taikhoan1', '$2y$12$QM3TCV8Fco6OwKhte9pQD.h1eqAWKH7fR1NeOdo5PjaVKo6Q4JMJW', 'Địa chỉ thành viên 1', 'user1.png', 'admin', 1, NULL, 1, NULL, '2026-03-16 00:34:40', NULL),
(2, 'Thành viên 2', 'user2@example.com', '0912345672', 'taikhoan2', '$2y$12$eoQJQL36tI/mtpNCm23j8eOu8Rc9xnOs2NvcMRP.u5hzmT6qrELIa', 'Địa chỉ thành viên 2', 'user2.png', 'user', 1, NULL, 1, NULL, '2026-03-16 00:34:40', NULL),
(3, 'Thành viên 3', 'user3@example.com', '0912345673', 'taikhoan3', '$2y$12$hYr5ZjAuxc0sLr9VQXfbCOHCAflrEvTQqapz7NBvGv2WeqwfIFOnG', 'Địa chỉ thành viên 3', 'user3.png', 'user', 1, NULL, 1, NULL, '2026-03-16 00:34:41', NULL),
(4, 'Thành viên 4', 'user4@example.com', '0912345674', 'taikhoan4', '$2y$12$DRGdDY.efKPSZAPHn.AJhuFloPX/pnHPYl57t.7ewnl5riT/ipGTu', 'Địa chỉ thành viên 4', 'user4.png', 'user', 1, NULL, 1, NULL, '2026-03-16 00:34:41', NULL),
(5, 'Thành viên 5', 'user5@example.com', '0912345675', 'taikhoan5', '$2y$12$zEBeAETYUInb/6k1fg.1WeuLgcKM5sFrBBhVpScG4uhlfboJ6o1XG', 'Địa chỉ thành viên 5', 'user5.png', 'user', 1, NULL, 1, NULL, '2026-03-16 00:34:41', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `0166_banner`
--
ALTER TABLE `0166_banner`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_brand`
--
ALTER TABLE `0166_brand`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `0166_brand_name_unique` (`name`) USING HASH;

--
-- Index pour la table `0166_category`
--
ALTER TABLE `0166_category`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_contact`
--
ALTER TABLE `0166_contact`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_menu`
--
ALTER TABLE `0166_menu`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_migrations`
--
ALTER TABLE `0166_migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_order`
--
ALTER TABLE `0166_order`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_orderdetail`
--
ALTER TABLE `0166_orderdetail`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_post`
--
ALTER TABLE `0166_post`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_product`
--
ALTER TABLE `0166_product`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_topic`
--
ALTER TABLE `0166_topic`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `0166_user`
--
ALTER TABLE `0166_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `0166_user_email_unique` (`email`),
  ADD UNIQUE KEY `0166_user_phone_unique` (`phone`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `0166_banner`
--
ALTER TABLE `0166_banner`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `0166_brand`
--
ALTER TABLE `0166_brand`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_category`
--
ALTER TABLE `0166_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_contact`
--
ALTER TABLE `0166_contact`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_menu`
--
ALTER TABLE `0166_menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_migrations`
--
ALTER TABLE `0166_migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `0166_order`
--
ALTER TABLE `0166_order`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_orderdetail`
--
ALTER TABLE `0166_orderdetail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_post`
--
ALTER TABLE `0166_post`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_product`
--
ALTER TABLE `0166_product`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `0166_topic`
--
ALTER TABLE `0166_topic`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `0166_user`
--
ALTER TABLE `0166_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
