-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2026 at 09:25 AM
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
-- Database: `production`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Comfort Foam', 'comfort-foam', 0, 0, '2026-09-26 01:58:34', '2026-09-27 12:13:33');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(13, 4, 48, 2, '2026-09-28 09:17:05', '2026-09-29 00:09:44'),
(14, 4, 17, 3, '2026-09-28 21:53:55', '2026-09-29 00:09:31');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `navbar_name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `navbar_name`, `slug`, `image`, `parent_id`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Comfort Foam', 'FOAM', 'comfort-foam', NULL, NULL, 0, 1, '2026-09-17 04:54:39', '2026-09-25 10:27:27'),
(2, 'Mattress', 'MATTRESS', 'mattress', NULL, NULL, 0, 1, '2026-09-17 04:54:39', '2026-09-25 10:27:27'),
(3, 'Aram', 'PILLOW & CUSHIONS', 'aram', NULL, NULL, 0, 1, '2026-09-17 04:54:39', '2026-09-25 10:27:27'),
(4, 'Sleep Time', 'DUVETS & QUILTS', 'sleep-time', NULL, NULL, 0, 1, '2026-09-17 04:54:39', '2026-09-25 10:27:30');

-- --------------------------------------------------------

--
-- Table structure for table `content_items`
--

CREATE TABLE `content_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `list` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `content_items`
--

INSERT INTO `content_items` (`id`, `list`, `title`, `text`, `image`, `link`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'categories', 'FOAM', NULL, 'images/comfort-gold-plus.webp', 'product/all-products.html?category=comfort-foam', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(2, 'categories', 'MEMORY FOAM PRODUCTS', NULL, 'images/contour-memory-pillow.webp', 'product/all-products.html?category=comfort-foam', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(3, 'categories', 'MATTRESS', NULL, 'images/matress-protector.webp', 'product/all-products.html?category=mattress', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(4, 'categories', 'PILLOW & CUSHIONS', NULL, 'images/executive-pillows.webp', 'product/all-products.html?category=aram', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(5, 'categories', 'DUVETS & QUILTS', NULL, 'images/duvet.webp', 'product/all-products.html?category=sleep-time', 5, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(6, 'categories', 'BEDDING ACCESSORIES', NULL, 'images/toshok.webp', 'product/all-products.html?category=sleep-time', 6, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(7, 'categories', 'TRAVEL PILLOW', NULL, 'images/travel-pillow.webp', 'product/all-products.html?category=aram', 7, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(8, 'categories', 'MOTHER & BABY', NULL, 'images/pregnancy-pillow.webp', 'product/all-products.html?category=sleep-time', 8, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(9, 'features', 'FAST & FREE SHIPPING', 'Free shipping to 64 Districts and most of Dhaka City with all Bangladesh.', 'images/cash-on-delivery.png', NULL, 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(10, 'features', 'GENEROUS RETURN POLICY', 'Our goal is to make you happy to the best of our ability. Terms and Conditions Apply**', 'images/give-money.png', NULL, 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(11, 'features', '10-YEAR WARRANTY', 'All foam, mattresses, aram include a 10 years warranty for material and workmanship.', 'images/protection.png', NULL, 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(12, 'features', 'CUSTOM SIZING', 'All mattress are made to your chosen size and height.', 'images/hand_ruler.png', NULL, 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(13, 'features', 'OFFER & GIFTS', 'Available all year round', 'images/gift-card.png', NULL, 5, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(14, 'popular', 'LUXURY DUVET - EXCLUSIVE', NULL, 'images/a-07_ex_84x60__282_29_500x500.webp', 'pages/luxury-duvet-exclusive.html', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(15, 'popular', 'AEROLATEX SOFT LATEX LAYER MATTRESS', NULL, 'images/aerolatex-thumbnail-687b8d5da8408_500x500.webp', 'pages/aerolatex-soft-latex-layer-mattress.html', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(16, 'popular', 'ARAM COMFORTER', NULL, 'images/aram-comforter-0000s-0001-acf37-1-6919b399321ef_500x500.webp', 'pages/aram-comforter.html', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(17, 'popular', 'ORTHO CARE MATTRESS', NULL, 'images/orthocaremattress-6707a8523ec5f_500x500.webp', 'pages/ortho-care-hard-cotton-felt-mattress.html', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(18, 'popular', 'ORTHOPEDIC CONTOUR MEMORY FOAM PILLOW', NULL, 'images/contour-memory-pillow-18-2-2020-0_165x165.webp', 'pages/orthopedic-contour-memory-foam-pillow.html', 5, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(19, 'popular', 'LUXURY HOTEL MICRO FIBER HEAD PILLOW', NULL, 'images/premium-micro-fiber-67750ad338478_500x500.webp', 'pages/premium-micro-fiber-head-pillow.html', 6, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(20, 'popular', 'PRESTIGE MATTRESS', NULL, 'images/prestigemattress-6707a857426ac_500x500.webp', 'pages/prestige-memory-foam-spring-mattress.html', 7, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(21, 'popular', 'MEDIPAD - REUSABLE WATERPROOF PAD', NULL, 'images/medipad-pathsa-ezgif.com-png-to-webp-converter_500x500.webp', 'pages/medipad-urine-mat-reusable-waterproof-bed-pads-with-non-slip-back-for-elder-adult-kids-women.html', 8, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(22, 'popular', 'NECK PILLOW - REGULAR', NULL, 'images/smalll-neck-pillow-18-2-2020-g2_500x500.webp', 'pages/neck-pillow-regular.html', 9, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(23, 'popular', 'COOLGEL CONTOUR MEMORY FOAM PILLOW', NULL, 'images/gel-memory-foam-contour-pillow-7-7-2020-4_500x500.webp', 'pages/coolgel-contour-memory-foam-pillow-20x14.html', 10, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(24, 'popular', 'FIBER HEAD PILLOW', NULL, 'images/fiber-pillow-4-3-2020_500x500.webp', 'pages/fiber-head-pillow.html', 11, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(25, 'popular', 'SIDE PILLOW BOLSTER', NULL, 'images/bolster_500x500.webp', 'pages/side-pillow-bolster.html', 12, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(26, 'popular', 'ARAM FIBER CUSHION', NULL, 'images/aram-fiber-cushion2_500x500.webp', 'pages/aram-fiber-cushion-1.html', 13, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(27, 'popular', 'HEART SHAPE VALENTINE PILLOW', NULL, 'images/heart-shape-pillow-282-29_500x500.webp', 'pages/heart-shape-valentine-pillow.html', 14, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(28, 'popular', 'EXECUTIVE FIBER CUSHION', NULL, 'images/executive-cushon-282-29_500x500.webp', 'product/all-products.html', 15, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(29, 'popular', 'TRAVEL PILLOW', NULL, 'images/travel-pillow-282-29_500x500.webp', 'pages/travel-pillow.html', 16, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(30, 'videos', 'Comport Foam', NULL, 'images/a2-1_600x400.webp', 'https://www.youtube.com/watch?v=jlfKlxdG7go', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(31, 'videos', 'Aram', NULL, 'images/a3-1_600x400.webp', 'https://www.youtube.com/watch?v=JZwZ_mLZT-U', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(32, 'videos', 'Comfort Mattress', NULL, 'images/a1-1_600x400.webp', 'https://www.youtube.com/watch?v=gEMWxZhGs7w', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(33, 'videos', 'Sleep Time', NULL, 'images/sleeptime_600x400.webp', 'https://www.youtube.com/watch?v=BL3Ca0C449A', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(34, 'brand_sections', 'EXPLORE COMFORT FOAM BRAND PRODUCTS', NULL, 'images/all-product-img-6.webp', 'comfort-foam', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(35, 'brand_sections', 'EXPLORE COMFORT MATTRESS BRAND PRODUCTS', NULL, 'images/logo.jpg', 'mattress', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(36, 'brand_sections', 'EXPLORE ARAM BRAND PRODUCTS', NULL, 'images/aram-comforter-0001s-0000-acf38-2-6919b39ba2030_600x400.webp', 'aram', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(37, 'brand_sections', 'EXPLORE SLEEP TIME BRAND PRODUCTS', NULL, 'images/sleep-time-logo_600x400.webp', 'sleep-time', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(38, 'footer_about', 'History', NULL, NULL, '#', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(39, 'footer_about', 'Brand of Trust', NULL, NULL, '#', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(40, 'footer_about', 'Why Shop With Us', NULL, NULL, '#', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(41, 'footer_about', 'Privacy Policy', NULL, NULL, '#', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(42, 'footer_service', 'Home', NULL, NULL, 'index.html', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(43, 'footer_service', 'About', NULL, NULL, 'pages/about-us.html', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(44, 'footer_service', 'Products', NULL, NULL, 'product/all-products.html', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(45, 'footer_service', 'Contact', NULL, NULL, 'pages/contact-us.html', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(46, 'footer_help', 'Payment', NULL, NULL, '#', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(47, 'footer_help', 'Shipping', NULL, NULL, '#', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(48, 'footer_help', 'FAQ', NULL, NULL, '#', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(49, 'social_comfort', 'facebook', NULL, NULL, '#', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(50, 'social_comfort', 'instagram', NULL, NULL, '#', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(51, 'social_comfort', 'youtube', NULL, NULL, '#', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(52, 'social_comfort', 'linkedin', NULL, NULL, '#', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(53, 'social_sleeptime', 'facebook', NULL, NULL, 'https://www.facebook.com/SleepTime', 1, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(54, 'social_sleeptime', 'instagram', NULL, NULL, 'https://www.instagram.com/sleeptimebd', 2, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(55, 'social_sleeptime', 'youtube', NULL, NULL, 'https://www.youtube.com/@sleeptimebd', 3, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(56, 'social_sleeptime', 'twitter', NULL, NULL, 'https://www.twitter.com/SleepTimeBD', 4, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(57, 'social_sleeptime', 'linkedin', NULL, NULL, 'http://www.linkedin.com/company/sleeptime', 5, 1, '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(97, 'about_page', 'WHO WE ARE?', 'To manufacture and provide superior quality of PU & Memory foam along with enhanced customer satisfaction through means of ethical business practices.', '../images/1982_200x200.webp', NULL, 1, 1, '2026-09-27 07:39:45', '2026-09-27 07:55:24'),
(99, 'about_page', 'WELCOME TO FOAM', 'To manufacture and provide superior quality of PU & Memory foam along with enhanced customer satisfaction through means of ethical business practices.', '', '', 2, 1, '2026-09-27 07:55:31', '2026-09-27 08:12:54'),
(100, 'about_page', 'Our Mission', 'To become the industrial leader in manufacturing and providing PU foam products while ensuring sustainable development of all the stakeholders. In 1982, FOAM started off by filling the void of customer service in the PU foam manufacturing industry. Its management adapted the ideologies of customer comes first, stringent quality checks and sustainable development and soon took it to be among the largest and the most reputed PU foam manufactures in the country. Today, it is backed up with over 36 years of experience in the PU foam industry and is equipped with a highly customized and fully automatic manufacturing machine.', '', '', 3, 1, '2026-09-27 07:55:39', '2026-09-27 07:55:39'),
(101, 'about_page', 'Our Vision', 'To become the industrial leader in manufacturing and providing PU foam products while ensuring sustainable development of all the stakeholders. In 1982, FOAM started off by filling the void of customer service in the PU foam manufacturing industry. Its management adapted the ideologies of customer comes first, stringent quality checks and sustainable development. Today, it is backed up with over 36 years of experience in the PU foam industry and is equipped with a highly customized and fully automatic manufacturing machine.', '', '', 4, 1, '2026-09-27 07:55:47', '2026-09-27 07:55:47'),
(102, 'about_page', 'BEST PRICES & OFFERS', 'There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour.', '', '', 5, 1, '2026-09-27 08:13:46', '2026-09-27 08:13:46'),
(103, 'about_page', 'GENEROUS RETURN POLICY', 'Our goal is to make you happy to the best of our ability.', '', '', 7, 1, '2026-09-27 08:15:14', '2026-09-27 08:15:14'),
(104, 'about_page', 'FAST & FREE SHIPPING', 'Free shipping to 64 Districts and most of Dhaka City with all Bangladesh.', '', '', 8, 1, '2026-09-27 08:15:22', '2026-09-27 08:15:22'),
(105, 'about_page', '100% SATISFACTION GUARANTEE', 'There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour.', '', '', 9, 1, '2026-09-27 08:15:55', '2026-09-27 08:15:55'),
(106, 'about_page', 'GREAT DAILY DEALS DISCOUNT', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', '', '', 10, 1, '2026-09-27 08:16:03', '2026-09-27 08:16:03'),
(107, 'about_page', 'WIDE ASSORTMENT TEST', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the standard dummy text.', NULL, '', 6, 1, '2026-09-27 08:17:28', '2026-09-27 08:25:02'),
(108, 'brand_products', NULL, 'comfort-foam', NULL, 'tested', 1, 1, '2026-09-28 21:48:12', '2026-09-28 21:48:12'),
(109, 'brand_products', NULL, 'mattress', NULL, 'aerolatex-soft-latex-layer-mattress', 1, 1, '2026-09-28 21:48:12', '2026-09-28 21:48:12'),
(110, 'brand_products', NULL, 'mattress', NULL, 'test1', 2, 1, '2026-09-28 21:48:12', '2026-09-28 21:48:12'),
(111, 'brand_products', NULL, 'mattress', NULL, 'try', 3, 1, '2026-09-28 21:48:12', '2026-09-28 21:48:12'),
(112, 'brand_products', NULL, 'aram', NULL, 'test-aram-pillow', 1, 1, '2026-09-28 21:48:12', '2026-09-28 21:48:12'),
(113, 'brand_products', NULL, 'sleep-time', NULL, 'test-sleep-time-duvet', 1, 1, '2026-09-28 21:48:12', '2026-09-28 21:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_slides`
--

INSERT INTO `hero_slides` (`id`, `title`, `image`, `link`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Comfort Foam Mattress Aram One', 'images/af-slider-new-04.webp', NULL, 1, 1, '2026-09-20 01:45:49', '2026-09-20 01:45:49'),
(2, 'Comfort Foam Mattress Aram Two', 'images/af-slider-new-06.webp', NULL, 2, 1, '2026-09-20 01:45:49', '2026-09-20 01:45:49'),
(3, 'Mattress Aram Three', 'images/af-slider-new-02.webp', NULL, 3, 1, '2026-09-20 01:45:49', '2026-09-20 01:45:49'),
(4, 'Sleeptime', 'images/af-slider-new-03.webp', NULL, 4, 1, '2026-09-20 01:45:49', '2026-09-20 01:45:49'),
(5, 'Aram', 'images/af-slider-new-01.webp', NULL, 5, 1, '2026-09-20 01:45:49', '2026-09-20 01:45:49'),
(6, 'Foam', 'images/af-slider-new-05.webp', NULL, 6, 1, '2026-09-20 01:45:49', '2026-09-20 01:45:49');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu` varchar(255) NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `menu`, `product_id`, `title`, `image`, `link`, `price`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(35, 'mattress', 17, 'Aerolatex Soft Latex Layer Mattress', 'images/aerolatex-thumbnail-687b8d5da8408_500x500.webp', 'product/aerolatex-soft-latex-layer-mattress', 21000.00, 1, 1, NULL, '2026-09-27 00:23:50'),
(36, 'mattress', 46, 'test1', 'storage/uploads/20260927_062515_ee334517.png', 'product/test1', 89.00, 2, 1, '2026-09-27 00:25:15', '2026-09-27 00:25:15'),
(37, 'foam', 47, 'tested', 'storage/uploads/20260927_062619_d249f710.png', 'product/tested', 6700.00, 1, 1, '2026-09-27 00:26:19', '2026-09-27 00:26:19'),
(38, 'mattress', 48, 'try', 'storage/uploads/20260927_062714_e726b8e2.png', 'product/try', 7800.00, 3, 1, '2026-09-27 00:27:14', '2026-09-27 00:27:14'),
(39, 'contact', NULL, 'CONTACT', NULL, 'pages/contact-us.html', NULL, 1, 1, '2026-09-27 08:29:24', '2026-09-27 08:29:24'),
(40, 'foam', NULL, 'jlkahala', 'storage/uploads/20260928_124134_975f2208.png', NULL, NULL, 2, 1, '2026-09-28 06:41:34', '2026-09-28 06:41:34'),
(41, 'foam', 51, 'Aerolatex Soft Latex Layer Mattress', 'storage/uploads/20260928_124310_03b80313.png', 'product/aerolatex-soft-latex-layer-mattre1ss', 4999.68, 3, 1, '2026-09-28 06:43:10', '2026-09-28 06:43:10'),
(42, 'pillow', 49, 'Test Aram Pillow', NULL, 'product/test-aram-pillow', 0.00, 1, 1, '2026-09-28 07:21:20', '2026-09-28 07:21:20'),
(43, 'duvet', 50, 'Test Sleep Time Duvet', NULL, 'product/test-sleep-time-duvet', 0.00, 1, 1, '2026-09-28 07:21:31', '2026-09-28 07:21:31');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_09_17_000000_create_users_table', 1),
(2, '2026_09_17_000001_create_categories_table', 1),
(3, '2026_09_17_000002_create_products_table', 1),
(4, '2026_09_17_000003_create_orders_tables', 1),
(5, '2026_09_17_000004_create_cart_items_table', 1),
(6, '2026_09_17_000005_add_user_id_to_orders_table', 1),
(7, '2026_09_17_033321_create_sessions_table', 1),
(8, '2026_09_17_100000_add_is_admin_to_users_table', 1),
(9, '2026_09_17_110000_add_phone_and_address_to_users_table', 1),
(10, '2026_09_20_100000_create_hero_slides_table', 2),
(11, '2026_09_20_100001_create_menu_items_table', 2),
(12, '2026_09_20_110000_create_site_settings_table', 2),
(13, '2026_09_20_110001_create_content_items_table', 2),
(14, '2026_09_23_000001_add_payment_method_to_orders_table', 3),
(15, '2026_09_24_000001_add_details_to_products_table', 3),
(16, '2026_09_24_061645_add_is_active_to_categories_table', 4),
(17, '2026_09_24_071355_add_parent_id_and_sort_order_to_categories_table', 4),
(18, '2026_09_24_075718_add_image_to_categories_table', 4),
(19, '2026_09_24_154621_create_brands_table', 4),
(20, '2026_09_24_164400_add_brand_id_to_products_table', 4),
(21, '2026_09_25_024750_add_feature_flags_to_products_table', 4),
(22, '2026_09_25_025058_add_feature_flags_to_products_table', 4),
(23, '2026_09_25_152914_add_navbar_name_to_categories_table', 4),
(24, '2026_09_28_101323_add_variant_fields_to_products_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) NOT NULL DEFAULT 'Cash on Delivery',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `variant_color` varchar(255) DEFAULT NULL,
  `variant_image` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sizes` varchar(255) DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `use_to` text DEFAULT NULL,
  `is_popular` tinyint(1) NOT NULL DEFAULT 0,
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `variant_group_id`, `variant_color`, `variant_image`, `category_id`, `brand_id`, `name`, `slug`, `price`, `stock`, `image`, `description`, `is_active`, `created_at`, `updated_at`, `sizes`, `benefits`, `use_to`, `is_popular`, `is_new_arrival`) VALUES
(17, NULL, NULL, NULL, 2, NULL, 'Aerolatex Soft Latex Layer Mattress', 'aerolatex-soft-latex-layer-mattress', 21000.00, 6, 'images/aerolatex-thumbnail-687b8d5da8408_500x500.webp', 'Aerolatex Soft Latex Layer Mattress by CMFT.', 1, '2026-09-17 04:54:39', '2026-09-27 00:23:50', NULL, NULL, NULL, 0, 0),
(46, NULL, NULL, NULL, 2, NULL, 'test1', 'test1', 89.00, 10, 'storage/uploads/20260927_062515_ee334517.png', NULL, 1, '2026-09-27 00:25:15', '2026-09-27 00:25:15', NULL, NULL, NULL, 0, 0),
(47, NULL, NULL, NULL, 1, NULL, 'tested', 'tested', 6700.00, 10, 'storage/uploads/20260927_062619_d249f710.png', NULL, 1, '2026-09-27 00:26:19', '2026-09-27 00:26:19', NULL, NULL, NULL, 0, 0),
(48, NULL, NULL, NULL, 2, NULL, 'try', 'try', 7800.00, 10, 'storage/uploads/20260927_062714_e726b8e2.png', NULL, 1, '2026-09-27 00:27:14', '2026-09-27 00:27:14', NULL, NULL, NULL, 0, 0),
(49, NULL, NULL, NULL, 3, NULL, 'Test Aram Pillow', 'test-aram-pillow', 0.00, 0, NULL, NULL, 1, '2026-09-27 13:08:53', '2026-09-27 13:08:53', NULL, NULL, NULL, 0, 0),
(50, NULL, NULL, NULL, 4, NULL, 'Test Sleep Time Duvet', 'test-sleep-time-duvet', 0.00, 0, NULL, NULL, 1, '2026-09-27 13:09:02', '2026-09-27 13:09:02', NULL, NULL, NULL, 0, 0),
(51, 17, 'Blue', NULL, NULL, NULL, 'Aerolatex Soft Latex Layer Mattress', 'aerolatex-soft-latex-layer-mattre1ss', 4999.68, 10, 'storage/uploads/20260928_114413_7040759e.png', NULL, 1, '2026-09-28 05:44:13', '2026-09-28 05:44:13', NULL, NULL, NULL, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'logo', 'images/logo.jpg', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(2, 'phone', '+8801613615646', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(3, 'phone_display', '+88 01613615646', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(4, 'whatsapp', '+8801613615646', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(5, 'footer_call_text', 'Got Question? Call us 08:30 AM - 06:00 PM', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(6, 'footer_about_title', 'ABOUT', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(7, 'footer_service_title', 'CUSTOMER SERVICE', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(8, 'footer_help_title', 'HELP', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(9, 'footer_touch_title', 'KEEP IN TOUCH', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(10, 'social_comfort_title', 'Comfort:', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(11, 'social_sleeptime_title', 'Sleeptime:', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(12, 'copyright_name', 'Comfort BD', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(13, 'copyright_suffix', '. All Rights Reserved', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(14, 'float_facebook', '#', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(15, 'home_categories_heading', 'EXPLORE CATEGORIES', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(16, 'home_features_heading', 'FEATURES & FACILITIES', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(17, 'home_popular_heading', 'EXPLORE OUR POPULAR PRODUCTS', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(18, 'home_all_heading', 'EXPLORE ALL PRODUCTS', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(19, 'home_all_banner', 'images/all-product-img-6.webp', '2026-09-20 06:28:12', '2026-09-20 06:28:12'),
(21, 'home_videos_heading', 'PRODUCT PROMOTIONAL VIDEO\'S', '2026-09-20 06:28:12', '2026-09-20 06:28:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'Zihan Hossain', 'zihanhossain13@gmail.com', '01927699316', NULL, NULL, '$2y$12$.JE/KWjx0dhLC7JZkhrIyes8.ZKOlWWqafjjGIgzjlRM8FWXlies2', 1, NULL, '2026-09-17 13:17:45', '2026-09-23 02:21:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cart_items_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `content_items`
--
ALTER TABLE `content_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `content_items_list_index` (`list`);

--
-- Indexes for table `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_menu_index` (`menu`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`),
  ADD KEY `products_variant_group_id_index` (`variant_group_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `content_items`
--
ALTER TABLE `content_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
