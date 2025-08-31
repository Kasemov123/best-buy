-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 02 يوليو 2025 الساعة 02:32
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `store`
--

-- --------------------------------------------------------

--
-- بنية الجدول `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('best_store_cache_user@example.com|127.0.0.1', 'i:1;', 1751188075),
('best_store_cache_user@example.com|127.0.0.1:timer', 'i:1751188075;', 1751188075);

-- --------------------------------------------------------

--
-- بنية الجدول `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `session_id`, `coupon_id`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, NULL, '2025-07-01 20:38:00', '2025-07-01 20:43:05'),
(2, 5, NULL, NULL, '2025-07-01 20:45:10', '2025-07-01 20:47:57');

-- --------------------------------------------------------

--
-- بنية الجدول `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `inventory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `parent_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Fashion', 'fashion', 'Collection of Clothes', 'images/categories/1751409993.jpg', 1, NULL, '2025-07-01 18:41:08', '2025-07-01 19:46:33', NULL),
(2, 'Baby Clothes', 'baby-clothes', 'cute outfits for your baby', 'images/categories/1751409552.jpg', 1, 1, '2025-07-01 18:42:17', '2025-07-01 19:39:12', NULL),
(3, 'Books', 'books', 'All kind of books that you might look for', 'images/categories/1751410186.jpg', 1, NULL, '2025-07-01 18:51:25', '2025-07-01 19:49:46', NULL),
(4, 'Electronics', 'electronics', 'All Electronics you might need at your home', 'images/categories/1751409575.jfif', 1, NULL, '2025-07-01 18:52:20', '2025-07-01 19:39:35', NULL),
(5, 'Beauty Products', 'beauty-products', 'we know your needs and we will afford it', 'images/categories/1751409615.jpg', 1, NULL, '2025-07-01 18:53:13', '2025-07-01 19:40:15', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `category_product`
--

CREATE TABLE `category_product` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `category_product`
--

INSERT INTO `category_product` (`id`, `category_id`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 5, 1, NULL, NULL),
(2, 5, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 1, 4, NULL, NULL),
(5, 4, 5, NULL, NULL),
(6, 4, 6, NULL, NULL),
(7, 2, 7, NULL, NULL),
(8, 2, 8, NULL, NULL),
(9, 5, 9, NULL, NULL),
(10, 2, 10, NULL, NULL),
(11, 1, 11, NULL, NULL),
(12, 1, 12, NULL, NULL),
(13, 4, 13, NULL, NULL),
(14, 5, 14, NULL, NULL),
(15, 1, 15, NULL, NULL),
(16, 3, 16, NULL, NULL),
(17, 3, 17, NULL, NULL),
(18, 3, 18, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `countries`
--

INSERT INTO `countries` (`id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 'Syria', 'SY', '2025-07-01 20:21:44', '2025-07-01 20:21:44'),
(2, 'Saudi Arabia', 'SA', '2025-07-01 20:22:04', '2025-07-01 20:22:04'),
(3, 'United Sates', 'US', '2025-07-01 20:22:15', '2025-07-01 20:22:15'),
(4, 'Egypt', 'EG', '2025-07-01 20:22:24', '2025-07-01 20:22:24'),
(5, 'United Kingdom', 'UK', '2025-07-01 20:22:48', '2025-07-01 20:22:48');

-- --------------------------------------------------------

--
-- بنية الجدول `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) DEFAULT NULL,
  `max_uses` int(11) DEFAULT NULL,
  `used_times` int(11) NOT NULL DEFAULT 0,
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `min_order_amount`, `max_uses`, `used_times`, `starts_at`, `expires_at`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'KK21@', 'percentage', 10.00, 100.00, 3, 1, '2025-06-28 21:00:00', '2025-07-06 21:00:00', 1, '2025-07-01 20:18:27', '2025-07-01 20:43:05', NULL),
(2, 'MM19#', 'fixed', 10.00, 80.00, 2, 0, NULL, NULL, 1, '2025-07-01 20:19:51', '2025-07-01 20:19:51', NULL),
(3, 'SS20%', 'percentage', 15.00, 200.00, 3, 1, '2025-06-30 21:00:00', '2025-07-16 21:00:00', 1, '2025-07-01 20:20:51', '2025-07-01 20:47:57', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `failed_jobs`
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
-- بنية الجدول `inventories`
--

CREATE TABLE `inventories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `inventories`
--

INSERT INTO `inventories` (`id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 11, 16, '2025-07-01 20:27:09', '2025-07-01 20:27:09'),
(2, 13, 7, '2025-07-01 20:27:09', '2025-07-01 20:47:57'),
(3, 15, 11, '2025-07-01 20:27:09', '2025-07-01 20:27:09'),
(4, 17, 11, '2025-07-01 20:29:21', '2025-07-01 20:46:20'),
(5, 16, 18, '2025-07-01 20:29:21', '2025-07-01 20:46:20'),
(6, 7, 9, '2025-07-01 20:29:21', '2025-07-01 20:42:12'),
(7, 8, 16, '2025-07-01 20:29:21', '2025-07-01 20:42:12'),
(8, 12, 16, '2025-07-01 20:29:21', '2025-07-01 20:29:21'),
(9, 3, 20, '2025-07-01 20:29:21', '2025-07-01 20:29:21'),
(10, 10, 11, '2025-07-01 20:29:21', '2025-07-01 20:29:21'),
(11, 2, 16, '2025-07-01 20:29:21', '2025-07-01 20:29:21'),
(12, 9, 17, '2025-07-01 20:29:21', '2025-07-01 20:43:05'),
(13, 6, 6, '2025-07-01 20:29:21', '2025-07-01 20:29:21'),
(14, 1, 18, '2025-07-01 20:29:21', '2025-07-01 20:29:21'),
(15, 18, 6, '2025-07-01 20:29:21', '2025-07-01 20:42:12'),
(16, 14, 11, '2025-07-01 20:29:21', '2025-07-01 20:43:05'),
(17, 4, 0, '2025-07-01 20:29:21', '2025-07-01 20:29:21'),
(18, 5, 12, '2025-07-01 20:29:21', '2025-07-01 20:29:21');

-- --------------------------------------------------------

--
-- بنية الجدول `jobs`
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
-- بنية الجدول `job_batches`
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
-- بنية الجدول `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_06_01_000001_create_categories_table', 1),
(5, '2025_06_02_000002_create_products_table', 1),
(6, '2025_06_02_000003_create_category_product_table', 1),
(7, '2025_06_02_000004_create_tags_table', 1),
(8, '2025_06_02_000005_create_product_tag_table', 1),
(9, '2025_06_02_000006_create_countries_table', 1),
(10, '2025_06_02_000007_create_states_table', 1),
(11, '2025_06_02_000008_create_profiles_table', 1),
(12, '2025_06_02_000009_create_product_images_table', 1),
(13, '2025_06_02_000010_create_inventories_table', 1),
(14, '2025_06_02_000011_create_coupons_table', 1),
(15, '2025_06_02_000012_create_sliders_table', 1),
(16, '2025_06_02_000013_create_carts_table', 1),
(17, '2025_06_02_000014_create_cart_items_table', 1),
(18, '2025_06_02_000015_create_wishlists_table', 1),
(19, '2025_06_02_000016_create_orders_table', 1),
(20, '2025_06_02_000017_create_order_items_table', 1),
(21, '2025_06_02_000018_create_product_reviews_table', 1),
(22, '2025_06_02_000019_create_shipping_methods_table', 1),
(23, '2025_06_02_000020_create_payment_methods_table', 1),
(24, '2025_06_02_000021_add_role_to_users_table', 1),
(25, '2025_06_02_000022_create_transactions_table', 1),
(26, '2025_06_02_182106_create_personal_access_tokens_table', 1),
(27, '2025_06_02_add_stock_quantity_to_products_table', 1),
(28, '2025_06_05_183110_create_notifications_table', 1),
(29, '2025_06_05_201228_fix_coupons_table', 1),
(30, '2025_06_25_075353_add_soft_deletes_to_all_tables', 2),
(31, '2025_06_25_183042_fix_order_table_foreign_keys', 3),
(32, '2025_06_26_090901_fix_transaction_payment_method_column', 4),
(33, '2025_06_26_112011_remove_image_column_from_products_table', 5),
(34, '2025_06_26_124029_remove_stock_quantity_from_products_table', 6),
(35, '2025_06_26_125115_remove_short_description_from_products_table', 7),
(36, '2025_06_26_150643_fix_order_location_columns', 8),
(37, '2025_06_26_161623_remove_sku_from_inventories_table', 9),
(38, '2025_06_26_162554_remove_options_from_cart_items_table', 10),
(39, '2025_06_26_163216_remove_options_from_order_items_table', 11),
(40, '2025_06_26_165543_remove_attributes_from_inventories_table', 12),
(41, '2025_06_27_123726_create_refunds_table', 13),
(42, '2025_06_28_074047_remove_soft_deletes_from_countries_and_states', 14),
(43, '2025_01_15_000001_remove_transactions_refunds_add_wishlist_items', 15),
(44, '2025_01_15_000002_create_wishlist_and_wishlist_items', 16);

-- --------------------------------------------------------

--
-- بنية الجدول `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `data` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `message`, `data`, `link`, `is_read`, `is_admin`, `created_at`, `updated_at`) VALUES
(1, NULL, 'order_placed', 'New order #ORD-GN2H1ZHOPY has been placed by Myas', '{\"order_id\":1,\"order_number\":\"ORD-GN2H1ZHOPY\"}', 'http://127.0.0.1:8000/admin/orders/1', 0, 1, '2025-07-01 20:42:12', '2025-07-01 20:42:12'),
(2, NULL, 'order_placed', 'New order #ORD-OWWKY0E4PQ has been placed by Myas', '{\"order_id\":2,\"order_number\":\"ORD-OWWKY0E4PQ\"}', 'http://127.0.0.1:8000/admin/orders/2', 0, 1, '2025-07-01 20:43:05', '2025-07-01 20:43:05'),
(3, NULL, 'order_placed', 'New order #ORD-ZSTZXCU4LB has been placed by sandy', '{\"order_id\":3,\"order_number\":\"ORD-ZSTZXCU4LB\"}', 'http://127.0.0.1:8000/admin/orders/3', 0, 1, '2025-07-01 20:46:20', '2025-07-01 20:46:20'),
(4, NULL, 'order_placed', 'New order #ORD-7GHLMD0BJV has been placed by sandy', '{\"order_id\":4,\"order_number\":\"ORD-7GHLMD0BJV\"}', 'http://127.0.0.1:8000/admin/orders/4', 0, 1, '2025-07-01 20:47:57', '2025-07-01 20:47:57');

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `billing_name` varchar(255) NOT NULL,
  `billing_email` varchar(255) NOT NULL,
  `billing_phone` varchar(255) DEFAULT NULL,
  `billing_address` varchar(255) NOT NULL,
  `billing_zipcode` varchar(255) DEFAULT NULL,
  `shipping_name` varchar(255) NOT NULL,
  `shipping_email` varchar(255) NOT NULL,
  `shipping_phone` varchar(255) DEFAULT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `shipping_zipcode` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `shipping_method_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_method_id` bigint(20) UNSIGNED DEFAULT NULL,
  `billing_state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `billing_country_id` bigint(20) UNSIGNED DEFAULT NULL,
  `shipping_state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `shipping_country_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `status`, `subtotal`, `tax`, `shipping`, `discount`, `total`, `payment_status`, `billing_name`, `billing_email`, `billing_phone`, `billing_address`, `billing_zipcode`, `shipping_name`, `shipping_email`, `shipping_phone`, `shipping_address`, `shipping_zipcode`, `notes`, `coupon_id`, `created_at`, `updated_at`, `deleted_at`, `shipping_method_id`, `payment_method_id`, `billing_state_id`, `billing_country_id`, `shipping_state_id`, `shipping_country_id`) VALUES
(1, 'ORD-GN2H1ZHOPY', 4, 'pending', 72.00, 0.00, 20.00, 0.00, 92.00, 'pending', 'Myas', 'myas@example.com', '0949056668', 'my address', '0555', 'Myas', 'myas@example.com', '0949056668', 'my address', '0555', NULL, NULL, '2025-07-01 20:42:12', '2025-07-01 20:42:12', NULL, 1, 2, 5, 1, 5, 1),
(2, 'ORD-OWWKY0E4PQ', 4, 'pending', 382.00, 0.00, 20.00, 38.20, 363.80, 'pending', 'Myas', 'myas@example.com', '0949056668', 'my address', '0555', 'Myas', 'myas@example.com', '0949056668', 'my address', '0555', NULL, 1, '2025-07-01 20:43:05', '2025-07-01 20:43:05', NULL, 1, 2, 5, 1, 5, 1),
(3, 'ORD-ZSTZXCU4LB', 5, 'pending', 37.00, 0.00, 20.00, 0.00, 57.00, 'pending', 'sandy', 'sandy@example.com', '0949056668', 'my address', '0444', 'sandy', 'sandy@example.com', '0949056668', 'my address', '0444', NULL, NULL, '2025-07-01 20:46:20', '2025-07-01 20:46:20', NULL, 1, 2, 3, 2, 3, 2),
(4, 'ORD-7GHLMD0BJV', 5, 'pending', 730.00, 0.00, 13.00, 109.50, 633.50, 'pending', 'sandy', 'sandy@example.com', '0949056668', 'my address', '0444', 'kasem', 'kasem@example.com', '0949056699', 'my address', '217', NULL, 3, '2025-07-01 20:47:57', '2025-07-01 20:47:57', NULL, 2, 2, 4, 2, 5, 1);

-- --------------------------------------------------------

--
-- بنية الجدول `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 18, 'Math Books for Preschool', 10.00, 2, 20.00, '2025-07-01 20:42:12', '2025-07-01 20:42:12'),
(2, 1, 8, 'Bee Dress', 28.00, 1, 28.00, '2025-07-01 20:42:12', '2025-07-01 20:42:12'),
(3, 1, 7, 'BabyBlue Dress', 24.00, 1, 24.00, '2025-07-01 20:42:12', '2025-07-01 20:42:12'),
(4, 2, 14, 'Nivea Skincare Collection', 244.00, 1, 244.00, '2025-07-01 20:43:05', '2025-07-01 20:43:05'),
(5, 2, 9, 'Dove Body Collection', 138.00, 1, 138.00, '2025-07-01 20:43:05', '2025-07-01 20:43:05'),
(6, 3, 17, 'A Global History of War', 20.00, 1, 20.00, '2025-07-01 20:46:20', '2025-07-01 20:46:20'),
(7, 3, 16, 'Ancient World', 17.00, 1, 17.00, '2025-07-01 20:46:20', '2025-07-01 20:46:20'),
(8, 4, 13, 'Washing Machine', 730.00, 1, 730.00, '2025-07-01 20:47:57', '2025-07-01 20:47:57');

-- --------------------------------------------------------

--
-- بنية الجدول `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Buy now Pay later', 'BNPL', 'buy whenever', 1, '2025-07-01 20:31:57', '2025-07-01 20:31:57', NULL),
(2, 'Cash on Delivery', 'COD', 'cash', 1, '2025-07-01 20:33:48', '2025-07-01 20:33:48', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `personal_access_tokens`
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
-- بنية الجدول `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `sku` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `price`, `sale_price`, `sku`, `is_active`, `featured`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Lipstacks', 'lipstacks', 'A collection of lipstacks', 60.00, 49.00, 'SKU-5TM6KORG', 1, 1, '2025-07-01 18:55:48', '2025-07-01 18:55:48', NULL),
(2, 'Dior Fundation', 'dior-fundation', 'peace of your fancy makeup', 30.00, NULL, 'SKU-AQ1JR36S', 1, 0, '2025-07-01 19:05:45', '2025-07-01 19:05:45', NULL),
(3, 'Comfy Pjama', 'comfy-pjama', 'Good Quality Good Sleep', 35.00, 29.00, 'SKU-TY2UJKZV', 1, 0, '2025-07-01 19:08:49', '2025-07-01 19:08:49', NULL),
(4, 'Old Style Shirt', 'old-style-shirt', 'made to fit your hard work', 15.00, NULL, 'SKU-JM7NS4MB', 1, 0, '2025-07-01 19:11:48', '2025-07-01 19:11:48', NULL),
(5, 'Oven', 'oven', 'good choice for a small Kitchen', 450.00, 400.00, 'SKU-XKZISROX', 1, 0, '2025-07-01 19:14:34', '2025-07-01 19:31:55', NULL),
(6, 'Fridge', 'fridge', 'Huge Black Fridge to Fit your family needs', 1800.00, 1700.00, 'SKU-QNJ0FRB5', 1, 0, '2025-07-01 19:17:26', '2025-07-01 19:17:26', NULL),
(7, 'BabyBlue Dress', 'babyblue-dress', 'cute dress for newborn', 30.00, 24.00, 'SKU-TKQKZLGR', 1, 1, '2025-07-01 19:20:20', '2025-07-01 19:20:20', NULL),
(8, 'Bee Dress', 'bee-dress', 'let your newborn be a sunshine', 28.00, NULL, 'SKU-SLNPSVF6', 1, 0, '2025-07-01 19:22:27', '2025-07-01 19:22:27', NULL),
(9, 'Dove Body Collection', 'dove-body-collection', 'Healthy Fresh Clean', 150.00, 138.00, 'SKU-NLIF7KF6', 1, 1, '2025-07-01 19:24:42', '2025-07-01 19:24:42', NULL),
(10, 'Cool BB', 'cool-bb', 'wanna him look cool ? \r\nbuy your newborn this outfit\r\ncomes with 3 peace', 40.00, 39.00, 'SKU-Q5JO5QQ3', 1, 1, '2025-07-01 19:27:23', '2025-07-01 19:27:23', NULL),
(11, 'Summer Outfit', 'summer-outfit', 'BE ready for your vacation', 130.00, 125.00, 'SKU-KPFSMFD6', 1, 0, '2025-07-01 19:29:02', '2025-07-01 19:29:02', NULL),
(12, 'Black Hoody', 'black-hoody', 'Comfy outfit for daily use', 45.00, NULL, 'SKU-KPBB1LUZ', 1, 0, '2025-07-01 19:31:33', '2025-07-01 19:31:33', NULL),
(13, 'Washing Machine', 'washing-machine', 'High Quality \r\n7 Kg', 800.00, 730.00, 'SKU-YQSXZFG4', 1, 0, '2025-07-01 19:33:38', '2025-07-01 19:33:38', NULL),
(14, 'Nivea Skincare Collection', 'nivea-skincare-collection', 'wanna loo young ?\r\nwe can help you to achieve that\r\nBuy the new collection', 250.00, 244.00, 'SKU-T1MCPRAZ', 1, 0, '2025-07-01 19:36:35', '2025-07-01 19:36:35', NULL),
(15, 'Wedding Suit', 'wedding-suit', 'made for you', 120.00, NULL, 'SKU-QNHQZ8WZ', 1, 1, '2025-07-01 19:38:33', '2025-07-01 19:38:33', NULL),
(16, 'Ancient World', 'ancient-world', 'The History of the Ancient World: From the Earliest Accounts to the Fall of Rome', 20.00, 17.00, 'SKU-UEHEEFJI', 1, 1, '2025-07-01 19:52:33', '2025-07-01 19:52:33', NULL),
(17, 'A Global History of War', 'a-global-history-of-war', 'From Assyria to the Twenty-First Century', 20.00, NULL, 'SKU-QRMKKENU', 1, 0, '2025-07-01 19:54:18', '2025-07-01 19:54:18', NULL),
(18, 'Math Books for Preschool', 'math-books-for-preschool', 'teach your kids early', 10.00, NULL, 'SKU-A32NT3KS', 1, 1, '2025-07-01 19:56:38', '2025-07-01 19:56:38', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `is_primary`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'products/NCNQBH37Cehq3MkHSIA4eIOw6StX7eZhj88n3NhL.jpg', 1, 1, '2025-07-01 18:55:48', '2025-07-01 19:02:49'),
(2, 2, 'products/cB9x225tHA8TD7qF4YGI9H5HpgUNFJObU9BBKprn.jpg', 1, 1, '2025-07-01 19:05:45', '2025-07-01 19:05:45'),
(3, 3, 'products/PTSGpDTJ1uVPfSKrR1jui8mJZ50My0CIZHTxAWj3.jpg', 1, 1, '2025-07-01 19:08:49', '2025-07-01 19:12:23'),
(4, 4, 'products/oQyzESEM1loAGxsmNMMoQZ08s6w64ghsOuki7Nnq.jpg', 1, 1, '2025-07-01 19:11:48', '2025-07-01 19:11:48'),
(5, 5, 'products/TwgkowLxz0sQFI8OXPSpZvcSRNL3GQApv9rv2fiP.jpg', 0, 1, '2025-07-01 19:14:34', '2025-07-01 19:31:55'),
(6, 5, 'products/w05E2TBI6mepoRe76fvai1hMvnbXr2my6Db1p1SY.jpg', 1, 2, '2025-07-01 19:14:57', '2025-07-01 19:31:55'),
(7, 6, 'products/k0dHTU3Iwg4iJsGzk1wTSAvhtmUa62TgYCppKakd.jpg', 1, 1, '2025-07-01 19:17:26', '2025-07-01 19:22:53'),
(8, 6, 'products/nOHoUWR0VM3NrymHUOthQCCMkyKCnCN8pcV0kwzv.jpg', 0, 2, '2025-07-01 19:18:38', '2025-07-01 19:22:53'),
(9, 7, 'products/6KfagMPZQDu20DhHybSLnSkBqrpZulmHcWoq1sf8.jpg', 1, 1, '2025-07-01 19:20:20', '2025-07-01 19:20:20'),
(10, 8, 'products/5m9g1VElUnJxYviINASx3JKEmYFDGIyi96NZm2m2.jpg', 1, 1, '2025-07-01 19:22:27', '2025-07-01 19:22:27'),
(11, 6, 'products/WCFvIytZh1Ok1xP71ca6uOpBLw0ryspeBucWXslG.jpg', 0, 3, '2025-07-01 19:22:53', '2025-07-01 19:22:53'),
(12, 9, 'products/Xvc1Xv7mH2Md9H23uhnNwFfEQ8bLtjzlJNfP2xII.jpg', 1, 1, '2025-07-01 19:24:43', '2025-07-01 19:24:43'),
(13, 10, 'products/AHnoL0t0DwqY700xr0SwKhGFQsvruYuEJEHiwNP0.jpg', 1, 1, '2025-07-01 19:27:23', '2025-07-01 19:29:52'),
(14, 11, 'products/NdCcpUD5q5CB4O4IeE4xgW6Vau5ZnHoIaVift0r1.jpg', 1, 1, '2025-07-01 19:29:02', '2025-07-01 19:29:02'),
(15, 10, 'products/zuMxiA8LtSu9PEIoPQ7KtthsHuOIx5TVbYMFGRX1.jpg', 0, 2, '2025-07-01 19:29:52', '2025-07-01 19:29:52'),
(16, 12, 'products/A26yOqQEVQlsbwg9H3UiFCwO9Ky8OsSBgaBu6GfW.jpg', 1, 1, '2025-07-01 19:31:33', '2025-07-01 19:31:33'),
(17, 13, 'products/SWb0juYETFksdxf1mCuA58CMaGP9Ax4v5eDgtIgp.jpg', 1, 1, '2025-07-01 19:33:38', '2025-07-01 19:33:38'),
(18, 14, 'products/OLXizN6h9zMAphauMzBD86lWUx9UyDHV8TRJ7WCG.jpg', 1, 1, '2025-07-01 19:36:35', '2025-07-01 19:36:35'),
(19, 15, 'products/5H7xe2zvw5sGb3d2fHGdjqgKSUB3dqJtD62ZelqH.jpg', 1, 1, '2025-07-01 19:38:33', '2025-07-01 19:38:33'),
(20, 16, 'products/zZHrMrdbYdkGTe1yS11A3yxd6pLdIgnF61VYD2bo.jpg', 1, 1, '2025-07-01 19:52:33', '2025-07-01 19:52:33'),
(21, 17, 'products/QH2Yma0SX4H9tI3qJn7rOdYeSbYRjOg7mxfJEdGq.jpg', 1, 1, '2025-07-01 19:54:18', '2025-07-01 19:54:18'),
(22, 18, 'products/yhyMyFVb0Zel6ypnTM2kkcodolgknwgAvFSfVIfu.jpg', 1, 1, '2025-07-01 19:56:38', '2025-07-01 19:56:38');

-- --------------------------------------------------------

--
-- بنية الجدول `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `review` text NOT NULL,
  `rating` int(11) NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `user_id`, `title`, `review`, `rating`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, 18, 4, 'recommended', 'it\'s really helpful', 5, 0, '2025-07-01 20:37:57', '2025-07-01 20:37:57'),
(2, 9, 4, 'my dream !', 'I like it', 5, 0, '2025-07-01 20:41:18', '2025-07-01 20:41:18');

-- --------------------------------------------------------

--
-- بنية الجدول `product_tag`
--

CREATE TABLE `product_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `product_tag`
--

INSERT INTO `product_tag` (`id`, `product_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 1, 4, NULL, NULL),
(2, 1, 6, NULL, NULL),
(3, 1, 7, NULL, NULL),
(4, 1, 11, NULL, NULL),
(5, 1, 18, NULL, NULL),
(6, 2, 4, NULL, NULL),
(7, 2, 11, NULL, NULL),
(8, 2, 19, NULL, NULL),
(9, 3, 3, NULL, NULL),
(10, 3, 8, NULL, NULL),
(11, 4, 3, NULL, NULL),
(12, 4, 7, NULL, NULL),
(13, 3, 21, NULL, NULL),
(14, 5, 14, NULL, NULL),
(15, 6, 14, NULL, NULL),
(16, 7, 1, NULL, NULL),
(17, 7, 8, NULL, NULL),
(18, 7, 10, NULL, NULL),
(19, 7, 21, NULL, NULL),
(20, 8, 1, NULL, NULL),
(21, 8, 9, NULL, NULL),
(22, 8, 21, NULL, NULL),
(23, 10, 2, NULL, NULL),
(24, 10, 7, NULL, NULL),
(25, 10, 8, NULL, NULL),
(26, 10, 21, NULL, NULL),
(27, 11, 3, NULL, NULL),
(28, 11, 7, NULL, NULL),
(29, 11, 18, NULL, NULL),
(30, 11, 21, NULL, NULL),
(31, 11, 22, NULL, NULL),
(32, 10, 18, NULL, NULL),
(33, 12, 3, NULL, NULL),
(34, 12, 5, NULL, NULL),
(35, 12, 21, NULL, NULL),
(36, 13, 5, NULL, NULL),
(37, 13, 10, NULL, NULL),
(38, 13, 14, NULL, NULL),
(39, 14, 4, NULL, NULL),
(40, 14, 11, NULL, NULL),
(41, 14, 18, NULL, NULL),
(42, 15, 3, NULL, NULL),
(43, 15, 5, NULL, NULL),
(44, 15, 8, NULL, NULL),
(45, 15, 18, NULL, NULL),
(46, 16, 12, NULL, NULL),
(47, 16, 19, NULL, NULL),
(48, 17, 11, NULL, NULL),
(49, 17, 12, NULL, NULL),
(50, 18, 1, NULL, NULL),
(51, 18, 2, NULL, NULL),
(52, 18, 13, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `country_id` bigint(20) UNSIGNED DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `phone`, `address`, `city`, `postal_code`, `state_id`, `country_id`, `avatar`, `created_at`, `updated_at`) VALUES
(1, 4, '0949056668', 'my address', 'kafrsousa', '0555', NULL, 1, NULL, '2025-07-01 20:36:51', '2025-07-01 20:36:51');

-- --------------------------------------------------------

--
-- بنية الجدول `sessions`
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
-- إرجاع أو استيراد بيانات الجدول `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('sg76oJL55yl5zknYzpnrSqCGAiWUzpxIwWVW9i1G', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibkJvalREbmFZUXRuZUtmZWRKVkpQcUdqV2FXSjduTXR6azNZVnlJdCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1751416102);

-- --------------------------------------------------------

--
-- بنية الجدول `shipping_methods`
--

CREATE TABLE `shipping_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `shipping_methods`
--

INSERT INTO `shipping_methods` (`id`, `name`, `description`, `price`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ground Shipping', 'cost effective', 20.00, 1, '2025-07-01 20:30:10', '2025-07-01 20:30:10', NULL),
(2, 'FlatRate', 'Fixed price', 13.00, 1, '2025-07-01 20:30:48', '2025-07-01 20:30:48', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `description`, `image`, `link`, `button_text`, `sort_order`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Latest Tecnology', NULL, 'images/sliders/1751416013.jpg', NULL, 'new~', 1, 1, '2025-07-01 20:56:49', '2025-07-01 21:26:53', NULL),
(2, 'Healthy Hair', NULL, 'images/sliders/1751416072.jpg', NULL, 'wow~', 2, 1, '2025-07-01 21:27:52', '2025-07-01 21:27:52', NULL),
(3, 'New Fashion', NULL, 'images/sliders/1751416096.jpg', NULL, NULL, 0, 1, '2025-07-01 21:28:16', '2025-07-01 21:28:16', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `states`
--

INSERT INTO `states` (`id`, `name`, `code`, `country_id`, `created_at`, `updated_at`) VALUES
(1, 'Giza', 'GZ', 4, '2025-07-01 20:23:10', '2025-07-01 20:23:10'),
(2, 'Cairo', 'C', 4, '2025-07-01 20:23:27', '2025-07-01 20:23:27'),
(3, 'AlQassim', '05', 2, '2025-07-01 20:23:39', '2025-07-01 20:23:39'),
(4, 'AlRiyadh', '01', 2, '2025-07-01 20:24:27', '2025-07-01 20:24:27'),
(5, 'Damascus', 'DI', 1, '2025-07-01 20:24:38', '2025-07-01 20:24:44'),
(6, 'Homs', 'HI', 1, '2025-07-01 20:25:02', '2025-07-01 20:25:02'),
(7, 'Los Angeles', 'LA', 3, '2025-07-01 20:25:15', '2025-07-01 20:25:15'),
(8, 'California', 'CA', 3, '2025-07-01 20:25:31', '2025-07-01 20:25:31');

-- --------------------------------------------------------

--
-- بنية الجدول `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Girl', 'girl', '2025-07-01 18:56:05', '2025-07-01 18:56:05', NULL),
(2, 'Boy', 'boy', '2025-07-01 18:56:12', '2025-07-01 18:56:12', NULL),
(3, 'Man', 'man', '2025-07-01 18:56:21', '2025-07-01 18:56:21', NULL),
(4, 'Women', 'women', '2025-07-01 18:56:28', '2025-07-01 18:56:28', NULL),
(5, 'Black', 'black', '2025-07-01 18:56:43', '2025-07-01 18:56:43', NULL),
(6, 'Red', 'red', '2025-07-01 18:56:48', '2025-07-01 18:56:48', NULL),
(7, 'colorful', 'colorful', '2025-07-01 18:56:55', '2025-07-01 18:56:55', NULL),
(8, 'White', 'white', '2025-07-01 18:57:10', '2025-07-01 18:57:10', NULL),
(9, 'yellow', 'yellow', '2025-07-01 18:57:19', '2025-07-01 18:57:19', NULL),
(10, 'Brand New', 'brand-new', '2025-07-01 18:57:31', '2025-07-01 18:57:31', NULL),
(11, 'Trend', 'trend', '2025-07-01 18:57:36', '2025-07-01 18:57:36', NULL),
(12, 'History', 'history', '2025-07-01 18:57:48', '2025-07-01 18:57:48', NULL),
(13, 'Math', 'math', '2025-07-01 18:57:54', '2025-07-01 18:57:54', NULL),
(14, 'Kitchen', 'kitchen', '2025-07-01 18:58:05', '2025-07-01 18:58:05', NULL),
(15, 'Horror', 'horror', '2025-07-01 18:58:43', '2025-07-01 18:58:43', NULL),
(16, 'physics', 'physics', '2025-07-01 19:00:15', '2025-07-01 19:02:13', NULL),
(17, 'wood', 'wood', '2025-07-01 19:00:44', '2025-07-01 19:00:54', '2025-07-01 19:00:54'),
(18, 'collection', 'collection', '2025-07-01 19:01:06', '2025-07-01 19:01:06', NULL),
(19, 'one peace', 'one-peace', '2025-07-01 19:01:39', '2025-07-01 19:01:39', NULL),
(20, 'sciences', 'sciences', '2025-07-01 19:02:06', '2025-07-01 19:02:06', NULL),
(21, 'cotton', 'cotton', '2025-07-01 19:12:00', '2025-07-01 19:12:00', NULL),
(22, 'Jeans', 'jeans', '2025-07-01 19:12:09', '2025-07-01 19:12:09', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `deleted_at`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$12$K3aGe.P7DWYKiG8Tb3Rmee/IzcTmVkTVpxwT7YMy.wLaOdDYsXdi6', NULL, '2025-07-01 18:37:14', '2025-07-01 18:37:14', 'admin', NULL),
(2, 'User', 'user@example.com', NULL, '$2y$12$I0rtPuFys1b.u9Tcy6fBuumnQxyxGC7V6GPdDxGg3jyzuoSVP7hWK', NULL, '2025-07-01 18:37:14', '2025-07-01 18:37:14', 'user', NULL),
(3, 'kasem', 'kasem@example.com', NULL, '$2y$12$DC13i/TAns30JlDyLg3xFuhhHElHfxu53ugtKbZifKTeDjJSb1I9G', NULL, '2025-07-01 20:08:37', '2025-07-01 20:08:37', 'admin', NULL),
(4, 'Myas', 'myas@example.com', NULL, '$2y$12$nipVEUHaKaKdKwCZO19AReyphw23sJoIhgZcvhwF7v7LxpFXp8GPK', NULL, '2025-07-01 20:09:01', '2025-07-01 20:09:01', 'user', NULL),
(5, 'sandy', 'sandy@example.com', NULL, '$2y$12$4.GSoFFXHF1AFZexwE6EZujPoYA.an2PZDRr8yGjFfTR2/Q85kim.', NULL, '2025-07-01 20:09:30', '2025-07-01 20:09:30', 'user', NULL),
(6, 'Ramez', 'ramez@example.com', NULL, '$2y$12$inL7EhOg6H4jKu2ymUzuDeG6tTbGKmnLIkZXEGfu8OpSKdvbAjSei', NULL, '2025-07-01 20:10:13', '2025-07-01 20:10:13', 'user', NULL),
(7, 'Shahody', 'shahody@example.com', NULL, '$2y$12$Omc.FGtt0xna0lxndypWkOZ2P2rmGVDWme4/hfQxX05YBswa8pKvS', NULL, '2025-07-01 20:11:34', '2025-07-01 20:11:34', 'user', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'My Wishlist',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'My Wishlist', '2025-07-01 20:07:31', '2025-07-01 20:07:31'),
(2, 4, 'My Wishlist', '2025-07-01 20:38:10', '2025-07-01 20:38:10');

-- --------------------------------------------------------

--
-- بنية الجدول `wishlist_items`
--

CREATE TABLE `wishlist_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `wishlist_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `wishlist_items`
--

INSERT INTO `wishlist_items` (`id`, `wishlist_id`, `product_id`, `created_at`, `updated_at`) VALUES
(2, 2, 10, '2025-07-01 20:40:25', '2025-07-01 20:40:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_coupon_id_foreign` (`coupon_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`),
  ADD KEY `cart_items_inventory_id_foreign` (`inventory_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `category_product`
--
ALTER TABLE `category_product`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_product_category_id_product_id_unique` (`category_id`,`product_id`),
  ADD KEY `category_product_product_id_foreign` (`product_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `countries_code_unique` (`code`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventories_product_id_foreign` (`product_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_coupon_id_foreign` (`coupon_id`),
  ADD KEY `orders_shipping_method_id_foreign` (`shipping_method_id`),
  ADD KEY `orders_payment_method_id_foreign` (`payment_method_id`),
  ADD KEY `orders_billing_state_id_foreign` (`billing_state_id`),
  ADD KEY `orders_billing_country_id_foreign` (`billing_country_id`),
  ADD KEY `orders_shipping_state_id_foreign` (`shipping_state_id`),
  ADD KEY `orders_shipping_country_id_foreign` (`shipping_country_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_methods_code_unique` (`code`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_reviews_product_id_foreign` (`product_id`),
  ADD KEY `product_reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `product_tag`
--
ALTER TABLE `product_tag`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_tag_product_id_tag_id_unique` (`product_id`,`tag_id`),
  ADD KEY `product_tag_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profiles_user_id_foreign` (`user_id`),
  ADD KEY `profiles_state_id_foreign` (`state_id`),
  ADD KEY `profiles_country_id_foreign` (`country_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD KEY `states_country_id_foreign` (`country_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_user_id_foreign` (`user_id`);

--
-- Indexes for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlist_items_wishlist_id_product_id_unique` (`wishlist_id`,`product_id`),
  ADD KEY `wishlist_items_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `category_product`
--
ALTER TABLE `category_product`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_tag`
--
ALTER TABLE `product_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `category_product`
--
ALTER TABLE `category_product`
  ADD CONSTRAINT `category_product_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_product_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `inventories`
--
ALTER TABLE `inventories`
  ADD CONSTRAINT `inventories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_billing_country_id_foreign` FOREIGN KEY (`billing_country_id`) REFERENCES `countries` (`id`),
  ADD CONSTRAINT `orders_billing_state_id_foreign` FOREIGN KEY (`billing_state_id`) REFERENCES `states` (`id`),
  ADD CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`),
  ADD CONSTRAINT `orders_shipping_country_id_foreign` FOREIGN KEY (`shipping_country_id`) REFERENCES `countries` (`id`),
  ADD CONSTRAINT `orders_shipping_method_id_foreign` FOREIGN KEY (`shipping_method_id`) REFERENCES `shipping_methods` (`id`),
  ADD CONSTRAINT `orders_shipping_state_id_foreign` FOREIGN KEY (`shipping_state_id`) REFERENCES `states` (`id`),
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `product_tag`
--
ALTER TABLE `product_tag`
  ADD CONSTRAINT `product_tag_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `profiles_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `states`
--
ALTER TABLE `states`
  ADD CONSTRAINT `states_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `wishlist_items`
--
ALTER TABLE `wishlist_items`
  ADD CONSTRAINT `wishlist_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_items_wishlist_id_foreign` FOREIGN KEY (`wishlist_id`) REFERENCES `wishlists` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
