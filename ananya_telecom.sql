-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2026 at 10:15 PM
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
-- Database: `ananya_telecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_settings`
--

CREATE TABLE `about_settings` (
  `id` int(11) NOT NULL,
  `hero_title` varchar(255) DEFAULT 'Building Khusrupur''s',
  `hero_highlight` varchar(255) DEFAULT 'Tech Hub.',
  `hero_desc` text DEFAULT NULL,
  `story_image` varchar(255) DEFAULT 'https://images.unsplash.com/photo-1556656793-08538906a9f8?auto=format&fit=crop&q=80&w=1000',
  `story_badge` varchar(100) DEFAULT 'Est. 2012',
  `story_title` varchar(255) DEFAULT 'A Vision for',
  `story_highlight` varchar(255) DEFAULT 'Better Tech.',
  `story_p1` text DEFAULT NULL,
  `story_p2` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_settings`
--

INSERT INTO `about_settings` (`id`, `hero_title`, `hero_highlight`, `hero_desc`, `story_image`, `story_badge`, `story_title`, `story_highlight`, `story_p1`, `story_p2`) VALUES
(1, 'Building Khusrupur\\\'s', 'Tech Hub.', 'Since 2012, Ananya Telecom has been more than just a mobile store. We are a destination for technology enthusiasts and everyday users alike.', 'https://images.unsplash.com/photo-1556656793-08538906a9f8?auto=format&fit=crop&q=80&w=1000', 'Est. 2012', 'A Vision for', 'Better Tech.', 'Before Ananya Telecom, buying a premium smartphone meant traveling to the big city. We changed that. We brought the latest flagships, the authentic accessories, and the brand-level showroom experience right to the heart of Khusrupur.', 'Our philosophy is simple: Treat every customer like family, offer only 100% genuine products, and provide after-sales support that big online retailers simply cannot match.');

-- --------------------------------------------------------

--
-- Table structure for table `about_stats`
--

CREATE TABLE `about_stats` (
  `id` int(11) NOT NULL,
  `stat_value` varchar(50) NOT NULL,
  `stat_label` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_stats`
--

INSERT INTO `about_stats` (`id`, `stat_value`, `stat_label`, `sort_order`) VALUES
(1, '12+', 'Years Legacy', 1),
(2, '50k', 'Happy Clients', 2),
(3, '10+', 'Global Brands', 3),
(4, '100%', 'Original Stock', 4);

-- --------------------------------------------------------

--
-- Table structure for table `about_values`
--

CREATE TABLE `about_values` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon_type` enum('genuine','expert','support') DEFAULT 'genuine',
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_values`
--

INSERT INTO `about_values` (`id`, `title`, `description`, `icon_type`, `sort_order`) VALUES
(1, '100% Genuine', 'We only source directly from authorized distributors. Every box is sealed, and every IMEI is official.', 'genuine', 1),
(2, 'Expert Guidance', 'Not sure which phone to buy? Our trained staff understands your needs and suggests the best device.', 'expert', 2),
(3, 'Lifetime Support', 'From free data migration on day one to software troubleshooting years later, we are always here.', 'support', 3);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `hover_color` varchar(50) DEFAULT 'text-blue-500',
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `image_url`, `hover_color`, `sort_order`, `status`) VALUES
(1, 'Apple', 'apple', NULL, 'text-slate-900', 1, 'active'),
(2, 'Samsung', 'samsung', NULL, 'text-blue-600', 2, 'active'),
(3, 'Realme', 'realme', NULL, 'text-yellow-500', 3, 'active'),
(4, 'Xiaomi', 'xiaomi', 'xiaomi-1774204311.webp', 'text-orange-500', 4, 'active'),
(5, 'Vivo', 'vivo', NULL, 'text-blue-500', 5, 'active'),
(6, 'Oppo', 'oppo', NULL, 'text-green-500', 6, 'active'),
(7, 'Nothing', 'nothing', NULL, 'text-red-500', 7, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `brand_category_relation`
--

CREATE TABLE `brand_category_relation` (
  `brand_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brand_category_relation`
--

INSERT INTO `brand_category_relation` (`brand_id`, `category_id`) VALUES
(1, 1),
(1, 7),
(2, 2),
(2, 7),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 1),
(7, 2);

-- --------------------------------------------------------

--
-- Table structure for table `callback_requests`
--

CREATE TABLE `callback_requests` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','contacted','closed') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `callback_requests`
--

INSERT INTO `callback_requests` (`id`, `full_name`, `phone`, `message`, `status`, `created_at`) VALUES
(1, 'sunilnath', '966396576', 'hii', 'new', '2026-03-22 11:41:30'),
(2, 'sunil nath', '9664396576', 'hiii', 'new', '2026-03-22 17:30:43'),
(3, 'sunil nath', '9664396576', 'hiii', 'contacted', '2026-03-22 17:30:57'),
(4, 'test', '9664396576', 'test21', 'closed', '2026-03-22 21:01:22');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `icon_svg` text DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image_url`, `icon_svg`, `sort_order`, `status`) VALUES
(1, 'Apple iPhones', 'apple-iphones', 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z\"></path></svg>', 1, 'active'),
(2, 'Samsung Smartphones', 'samsung-smartphones', 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z\"></path></svg>', 2, 'active'),
(3, 'Realme Phones', 'realme-phones', 'https://images.unsplash.com/photo-1598327105666-5b89351cb31b?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z\"></path></svg>', 3, 'active'),
(4, 'Xiaomi Phones', 'xiaomi-phones', 'https://images.unsplash.com/photo-1542496658-e3267524ce9a?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z\"></path></svg>', 4, 'active'),
(5, 'Vivo Phones', 'vivo-phones', 'https://images.unsplash.com/photo-1599950753725-ea5d8aba0d29?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z\"></path></svg>', 5, 'active'),
(6, 'Oppo Phones', 'oppo-phones', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z\"></path></svg>', 6, 'active'),
(7, 'Mobile Accessories', 'mobile-accessories', 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z\"></path></svg>', 7, 'active'),
(8, 'Chargers', 'chargers', 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13 10V3L4 14h7v7l9-11h-7z\"></path></svg>', 8, 'active'),
(9, 'Earphones', 'earphones', 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 19V6a3 3 0 013-3v0a3 3 0 013 3v13M9 19c-1.105 0-2-.895-2-2V9c0-1.105.895-2 2-2h0m6 12c1.105 0 2-.895 2-2V9c0-1.105-.895-2-2-2h0\"></path></svg>', 9, 'active'),
(10, 'Mobile Covers', 'mobile-covers', 'https://images.unsplash.com/photo-1603313011101-320f26a4f6f6?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z\"></path></svg>', 10, 'active'),
(11, 'Tempered Glass', 'tempered-glass', 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?auto=format&fit=crop&q=80&w=800', '<svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z\"></path></svg>', 11, 'active'),
(12, 'Apple-Iphone', 'appleiphone', 'appleiphone-1774203651.webp', '', 0, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `footer_groups`
--

CREATE TABLE `footer_groups` (
  `id` int(11) NOT NULL,
  `group_name` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_groups`
--

INSERT INTO `footer_groups` (`id`, `group_name`, `sort_order`) VALUES
(1, 'Quick Links', 1),
(2, 'Customer Service', 2);

-- --------------------------------------------------------

--
-- Table structure for table `footer_links`
--

CREATE TABLE `footer_links` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_links`
--

INSERT INTO `footer_links` (`id`, `group_id`, `title`, `url`, `sort_order`) VALUES
(1, 1, 'Home', '/', 1),
(2, 1, 'Shop', '/shop', 2),
(3, 1, 'About Us', '/about', 3),
(4, 1, 'Contact Us', '/contact', 4),
(5, 2, 'My Account', '/account', 1),
(6, 2, 'Track Order', '/track', 2),
(7, 2, 'Privacy Policy', '/privacy', 3),
(8, 2, 'Terms & Conditions', '/terms', 4),
(9, 2, 'Return Policy', '/returns', 5);

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `title`, `image_url`, `category`, `sort_order`, `created_at`) VALUES
(1, 'Premium Store Experience', 'https://images.unsplash.com/photo-1556656793-08538906a9f8?auto=format&fit=crop&q=80&w=800', 'store', 1, '2026-03-22 17:24:35'),
(2, 'iPhone 15 Series Launch', 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=800', 'phones', 2, '2026-03-22 17:24:35'),
(3, 'Happy Unboxing Moments', 'https://images.unsplash.com/photo-1556740749-887f6717d7e4?auto=format&fit=crop&q=80&w=800', 'customers', 3, '2026-03-22 17:24:35'),
(4, 'Samsung S24 Ultra Display', 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=800', 'phones', 4, '2026-03-22 17:24:35'),
(5, 'Diwali Mega Sale Setup', 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&q=80&w=800', 'events', 5, '2026-03-22 17:24:35'),
(6, 'Premium Accessories Wall', 'https://images.unsplash.com/photo-1541560052-5e137f229371?auto=format&fit=crop&q=80&w=800', 'store', 6, '2026-03-22 17:24:35'),
(7, 'Data Transfer & Setup', 'https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&q=80&w=800', 'customers', 7, '2026-03-22 17:24:35'),
(8, 'Exclusive Nothing (2) Demo', 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&q=80&w=800', 'phones', 8, '2026-03-22 17:24:35'),
(9, 'Brand Meetup 2025', 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&q=80&w=800', 'events', 9, '2026-03-22 17:24:35');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_settings`
--

CREATE TABLE `gallery_settings` (
  `id` int(11) NOT NULL,
  `hero_title` varchar(255) DEFAULT 'Our',
  `hero_highlight` varchar(255) DEFAULT 'Moments.',
  `hero_desc` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_settings`
--

INSERT INTO `gallery_settings` (`id`, `hero_title`, `hero_highlight`, `hero_desc`) VALUES
(1, 'Our', 'Moments.', 'Explore our state-of-the-art showroom, our happy customers, and the latest premium devices we deliver every day.');

-- --------------------------------------------------------

--
-- Table structure for table `home_features`
--

CREATE TABLE `home_features` (
  `id` int(11) NOT NULL,
  `number_text` varchar(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `color_theme` varchar(20) NOT NULL DEFAULT 'blue',
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_features`
--

INSERT INTO `home_features` (`id`, `number_text`, `title`, `description`, `color_theme`, `sort_order`) VALUES
(1, '01', 'Authentic Products', '100% genuine devices with official brand warranty.', 'blue', 1),
(2, '02', 'Best Prices', 'Competitive pricing and exclusive offers on top brands.', 'emerald', 2),
(3, '03', 'Fast Delivery', 'Quick and secure shipping to your doorstep.', 'indigo', 3),
(4, '04', 'Expert Support', 'Dedicated customer service to help you choose right.', 'pink', 4),
(5, '05', 'Warranty Coverage', 'Full manufacturer warranty on all smartphones.', 'amber', 5),
(6, '06', 'Easy Returns', 'Hassle-free return policy for defective items.', 'purple', 6);

-- --------------------------------------------------------

--
-- Table structure for table `home_settings`
--

CREATE TABLE `home_settings` (
  `id` int(11) NOT NULL,
  `hero_badge` varchar(100) DEFAULT NULL,
  `hero_title_1` varchar(100) DEFAULT NULL,
  `hero_title_highlight` varchar(100) DEFAULT NULL,
  `hero_desc` text DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `testimonial_quote` text DEFAULT NULL,
  `testimonial_initials` varchar(10) DEFAULT NULL,
  `testimonial_name` varchar(100) DEFAULT NULL,
  `testimonial_role` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_settings`
--

INSERT INTO `home_settings` (`id`, `hero_badge`, `hero_title_1`, `hero_title_highlight`, `hero_desc`, `hero_image`, `testimonial_quote`, `testimonial_initials`, `testimonial_name`, `testimonial_role`) VALUES
(1, 'New Arrivals 2026', 'Ananya Telecom', 'Premium Mobiles.', 'Discover the latest smartphones, smartwatches, and premium accessories at unbeatable prices. Upgrade your tech lifestyle today.', 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800', 'Excellent service! Bought an iPhone 15 and got the best price in the market. The staff was very helpful in transferring my data.', 'RS', 'Rahul Sharma', 'Verified Buyer');

-- --------------------------------------------------------

--
-- Table structure for table `mega_menu_links`
--

CREATE TABLE `mega_menu_links` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `badge_text` varchar(50) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mega_menu_links`
--

INSERT INTO `mega_menu_links` (`id`, `title`, `url`, `badge_text`, `sort_order`) VALUES
(1, 'Apple', '/categories?cat=apple-iphones', 'Popular', 1),
(2, 'Samsung', '/categories?cat=samsung-smartphones', '', 2),
(3, 'Realme', '/categories?cat=realme-phones', 'Budget', 3),
(4, 'Xiaomi', '/categories?cat=xiaomi-phones', '', 4),
(5, 'Vivo', '/categories?cat=vivo-phones', '', 5),
(6, 'Oppo', '/categories?cat=oppo-phones', '', 6);

-- --------------------------------------------------------

--
-- Table structure for table `mega_menu_products`
--

CREATE TABLE `mega_menu_products` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `subtitle` varchar(100) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `product_url` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mega_menu_products`
--

INSERT INTO `mega_menu_products` (`id`, `title`, `subtitle`, `image_url`, `product_url`, `sort_order`) VALUES
(1, 'iPhone 16 Pro', '₹55,000', 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=400', '/product/iphone-16-pro', 1),
(2, 'Nothing Phone', '₹35,000', 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&q=80&w=400', '/product/nothing-phone', 2),
(3, 'Vivo U20', '₹10,000', 'https://images.unsplash.com/photo-1599950753725-ea5d8aba0d29?auto=format&fit=crop&q=80&w=400', '/product/vivo-u20', 3);

-- --------------------------------------------------------

--
-- Table structure for table `nav_links`
--

CREATE TABLE `nav_links` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `has_mega_menu` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nav_links`
--

INSERT INTO `nav_links` (`id`, `title`, `url`, `has_mega_menu`, `sort_order`) VALUES
(1, 'Home', '/', 0, 1),
(2, 'Shop', '/shop', 1, 2),
(3, 'About', '/about', 0, 3),
(4, 'Gallery', '/gallery', 0, 4),
(5, 'Contact', '/contact', 0, 5),
(6, 'Privacy', '/privacy', 0, 6);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscriptions`
--

CREATE TABLE `newsletter_subscriptions` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscriptions`
--

INSERT INTO `newsletter_subscriptions` (`id`, `email`, `subscribed_at`) VALUES
(1, 'sunilnath327@gmail.com', '2026-03-21 15:13:26'),
(3, 'test21@gmail.com', '2026-03-22 21:01:35');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Confirmed','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `payment_method` varchar(50) DEFAULT 'Cash on Delivery',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `address_id`, `total_amount`, `status`, `payment_method`, `created_at`) VALUES
(1, 2, 2, 35000.00, 'Pending', 'Cash on Delivery', '2026-03-21 17:20:50'),
(2, 2, 2, 35000.00, 'Pending', 'Cash on Delivery', '2026-03-21 17:23:07'),
(3, 2, 2, 70000.00, 'Pending', 'Cash on Delivery', '2026-03-21 17:36:55'),
(4, 2, 2, 1699.00, 'Pending', 'Cash on Delivery', '2026-03-21 17:37:57'),
(5, 2, 2, 35000.00, 'Pending', 'Cash on Delivery', '2026-03-21 17:44:52'),
(6, 2, 2, 55000.00, 'Shipped', 'Cash on Delivery', '2026-03-22 12:14:57'),
(7, 2, 2, 15291.00, 'Pending', 'Cash on Delivery', '2026-03-22 19:25:58'),
(8, 2, 2, 55999.00, 'Pending', 'Cash on Delivery', '2026-03-22 19:26:58'),
(9, 2, 2, 440000.00, 'Pending', 'Cash on Delivery', '2026-03-22 19:55:23'),
(10, 2, 2, 27396.00, 'Pending', 'Cash on Delivery', '2026-03-22 19:56:02'),
(11, 2, 3, 330000.00, 'Confirmed', 'Cash on Delivery', '2026-03-22 21:05:01');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_info` text DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `variant_info`, `quantity`, `price`) VALUES
(1, 1, 2, 'Black - 128GB', 1, 35000.00),
(2, 2, 2, 'Black - 128GB', 1, 35000.00),
(3, 3, 1, 'Blaze Blue - 4GB RAM', 7, 10000.00),
(4, 4, 4, 'White', 1, 1699.00),
(5, 5, 2, 'Black - 128GB', 1, 35000.00),
(6, 6, 3, 'Black Titanium - 128GB', 1, 55000.00),
(7, 7, 4, 'White', 9, 1699.00),
(8, 8, 3, 'Black Titanium - 128GB', 1, 55000.00),
(9, 8, 7, 'Sonic Blue', 1, 999.00),
(10, 9, 3, 'Black Titanium - 128GB', 8, 55000.00),
(11, 10, 4, 'White', 2, 1699.00),
(12, 10, 5, 'Graphite', 2, 11999.00),
(13, 11, 3, 'Black Titanium - 128GB', 6, 55000.00);

-- --------------------------------------------------------

--
-- Table structure for table `privacy_policy`
--

CREATE TABLE `privacy_policy` (
  `id` int(11) NOT NULL,
  `section_order` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `privacy_policy`
--

INSERT INTO `privacy_policy` (`id`, `section_order`, `title`, `content`, `last_updated`) VALUES
(1, 1, 'Introduction', 'Welcome to Ananya Telecom. We are committed to protecting your personal information and your right to privacy. If you have any questions or concerns about our policy, or our practices with regards to your personal information, please contact us at <a href=\"mailto:telecomananaya@gmail.com\" class=\"text-blue-600 font-bold hover:underline\">telecomananaya@gmail.com</a>.', '2026-03-22 11:34:29'),
(2, 2, 'Information We Collect', 'We collect personal information that you provide to us such as name, address, contact information, passwords and security data, and payment information. We collect this when you register on the website, place an order, or participate in activities on the site.<ul class=\"list-disc pl-6 mt-4 space-y-2 font-medium\"><li>Name and Contact Data (Email, Phone, Address)</li><li>Credentials (Passwords, security hints)</li><li>Payment Data (Payment instrument number like credit card)</li></ul>', '2026-03-22 11:34:29'),
(3, 3, 'How We Use Your Info', 'We use personal information collected via our Services for a variety of business purposes described below:<div class=\"grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6\"><div class=\"bg-slate-50 p-5 rounded-2xl border border-slate-100\"><p class=\"text-slate-900 font-black text-xs uppercase tracking-widest mb-2\">Order Fulfillment</p><p class=\"text-xs\">To manage your orders, payments, returns, and exchanges.</p></div><div class=\"bg-slate-50 p-5 rounded-2xl border border-slate-100\"><p class=\"text-slate-900 font-black text-xs uppercase tracking-widest mb-2\">Communication</p><p class=\"text-xs\">To send you administrative information, marketing and promotional communications.</p></div></div>', '2026-03-22 11:34:29'),
(4, 4, 'Data Security', 'We aim to protect your personal information through a system of organizational and technical security measures. However, please also remember that we cannot guarantee that the internet itself is 100% secure.', '2026-03-22 11:34:29');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `long_description` longtext DEFAULT NULL,
  `regular_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `badge_text` varchar(50) DEFAULT NULL,
  `badge_color` varchar(50) DEFAULT 'bg-slate-900',
  `rating` decimal(3,1) DEFAULT 4.5,
  `reviews_count` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `short_description`, `long_description`, `regular_price`, `sale_price`, `badge_text`, `badge_color`, `rating`, `reviews_count`, `is_featured`, `status`, `created_at`) VALUES
(1, 5, 5, 'Vivo U20', 'vivo-u20', 'This is test listing for vivo u 20 mobile', '<h2>🌟 Vivo U20: Unstoppable Power!</h2><p>Vivo U20 ek bohot hi pyara aur powerful smartphone hai jo aapki daily needs ko perfectly handle karega.</p><h3>✨ Key Highlights:</h3><ul><li>Badi 5000mAh Battery jo poora din chale</li><li>AI Triple Camera for stunning photos</li><li>Halo FullView Display for immersive viewing</li></ul><blockquote>\"Budget me premium feel dene wala best smartphone!\"</blockquote>', 12000.00, 10000.00, 'Top Seller', 'bg-blue-600', 4.5, 120, 1, 'active', '2026-03-21 15:09:05'),
(2, 2, 7, 'Nothing Phone', 'nothing-phone', 'Nothing - The new age of smartphones', '<h2>🛸 Nothing Phone: The Future is Here!</h2><p>Nothing Phone apne unique transparent design aur <strong>Glyph Interface</strong> ke sath sabse alag dikhta hai.</p><h3>✨ Key Highlights:</h3><ul><li>Unique Glyph Interface LED lights</li><li>Clean aur smooth Nothing OS experience</li><li>Dual 50MP Cameras for crisp shots</li></ul><blockquote>\"Design jo sabka dhyan kheeche!\"</blockquote', 40000.00, 35000.00, 'Trending', 'bg-slate-900', 4.8, 85, 1, 'active', '2026-03-21 15:09:05'),
(3, 1, 1, 'iPhone 16 Pro', 'iphone-16-pro', 'Apple iPhone 16 Pro', '<h2>🍎 iPhone 16 Pro: The Ultimate Vibe!</h2>\\r\\n\\r\\n<p>iPhone 16 Pro sirf ek phone nahi, ek <strong>Masterpiece</strong> hai. Is baar Apple ne power aur style ka perfect balance banaya hai.</p>\\r\\n\\r\\n<h3>✨ Top Pro Features:</h3>\\r\\n\\r\\n<ul>\\r\\n<li><strong>Titanium Design:</strong> Aerospace-grade Titanium jo hai super strong aur bohot hi lightweight. Haath mein lete hi premium feel aayegi! 💎</li>\\r\\n\\r\\n<li><strong>A18 Pro Chip:</strong> Duniya ki sabse fast chip. Gaming ho ya multitasking, ye rukta nahi, bas daudta hai! 🚀</li>\\r\\n\\r\\n<li><strong>48MP Pro Camera:</strong> Ab har click hogi professional. Iska detail aur low-light performance ekdam Next-Level hai. 📸</li>\\r\\n</ul>\\r\\n\\r\\n<h3>🌈 Kyun hai ye Sabse Alag?</h3>\\r\\n\\r\\n<p>Sleek design, behtareen battery life, aur Apple ki pakki security. Ye phone aapke style statement ko naya mod dega. 🔋💖</p>\\r\\n\\r\\n<blockquote>\\\"Lajawab performance aur luxury ka naya naam—iPhone 16 Pro.\\\" 👑</blockquote>\\r\\n\\r\\n<p><strong>Verdict:</strong> Agar best experience chahiye, toh ye <em>Ultimate Pro</em> aapke liye hi bana hai! 🍎✨</p>', 60000.00, 55000.00, 'New Arrival', 'bg-emerald-600', 4.9, 340, 1, 'active', '2026-03-21 15:09:05'),
(4, 8, 1, 'Apple 20W USB-C Adapter', 'apple-20w-usb-c-adapter', 'Fast, efficient charging for your Apple devices.', '<h2>⚡ Apple 20W USB-C Power Adapter</h2><p>Original Apple 20W USB-C Power Adapter aapko fast aur efficient charging ki suvidha deta hai, chahe aap ghar par ho, office me ho ya safar me.</p><h3>✨ Key Highlights:</h3><ul><li>20W Super Fast Charging</li><li>Compact aur Portable Design</li><li>USB-C Compatibility</li><li>100% Genuine Apple Accessory</li></ul><blockquote>\"Apne iPhone ki battery ko safe rakhne ke liye humesha original charger use karein!\"</blockquote><p>Perfect for iPhone 12, 13, 14, 15 & 16 series.</p>', 1900.00, 1699.00, 'Best Seller', 'bg-slate-900', 4.9, 1240, 1, 'active', '2026-03-21 15:49:06'),
(5, 9, 2, 'Samsung Galaxy Buds2 Pro', 'samsung-galaxy-buds2-pro', 'Ultimate Hi-Fi sound in your ear.', '<h2>🎵 Samsung Galaxy Buds2 Pro</h2><p>Experience the ultimate audio quality with Samsung Galaxy Buds2 Pro. Isme <strong>Active Noise Cancellation (ANC)</strong> aur 24-bit Hi-Fi audio ka support hai.</p><h3>✨ Key Highlights:</h3><ul><li>24-bit Hi-Fi audio quality</li><li>Intelligent Active Noise Canceling</li><li>Comfortable aur secure fit</li><li>IPX7 Water Resistance</li></ul><blockquote>\"Music experience jo aapko doosri duniya me le jaye!\"</blockquote><p>Samsung ecosystem ke sath perfect seamless connectivity.</p>', 15999.00, 11999.00, 'Top Rated', 'bg-blue-600', 4.8, 850, 1, 'active', '2026-03-21 15:49:06'),
(6, 9, 7, 'Nothing Ear (2)', 'nothing-ear-2', 'Ultra light, mighty sound.', '<h2>🎧 Nothing Ear (2) Wireless Earbuds</h2><p>Apne unique transparent design aur powerful sound ke sath, Nothing Ear (2) market me sabse alag hain. Personalised sound profile ke sath music ka asli maza lein.</p><h3>✨ Key Highlights:</h3><ul><li>Iconic Transparent Design</li><li>Personalised Sound Profile</li><li>Next-level Active Noise Cancellation</li><li>Dual Connection Support</li></ul><blockquote>\\\"Design aisa jo sab dekhte reh jayein!\\\"</blockquote><p>Lightweight design - har earbud ka wajan sirf 4.5g hai.</p>', 9999.00, 8499.00, 'Trending', 'bg-red-500', 4.7, 430, 0, 'active', '2026-03-21 15:49:06'),
(7, 7, 4, 'Xiaomi 10000mAh Power Bank 3i', 'xiaomi-10000mah-power-bank-3i', '18W Fast Charge, Dual Input port.', '<h2>🔋 Xiaomi 10000mAh Power Bank 3i</h2><p>Kahin bhi, kabhi bhi apne phone ko charge karein Xiaomi ke powerful aur stylish 10000mAh Power Bank ke sath. Ye multiple devices ko ek sath charge kar sakta hai.</p><h3>✨ Key Highlights:</h3><ul><li>10000mAh High Capacity</li><li>18W Fast Charging Support</li><li>Dual USB Output</li><li>12-Layer Advanced Circuit Protection</li></ul><blockquote>\"Aapke har safar ka sabse zaroori sathi!\"</blockquote><p>Slim aur pocket-friendly design jo carry karne me asaan hai.</p>', 1299.00, 999.00, 'Value Buy', 'bg-orange-500', 4.5, 2100, 0, 'active', '2026-03-21 15:49:06'),
(8, 10, 1, 'Premium MagSafe Silicone Case', 'apple-magsafe-silicone-case', 'Silky, soft-touch finish. Fits perfectly.', '<h2>🛡️ Premium MagSafe Silicone Case</h2><p>Aapke mehnge iPhone ki safety ke liye Premium Silicone Case with MagSafe. Iska silky, soft-touch finish aapke haatho me bohot premium feel deta hai.</p><h3>✨ Key Highlights:</h3><ul><li>Built-in magnets for MagSafe alignment</li><li>Soft microfiber lining inside</li><li>Shockproof drop protection</li><li>Premium silky soft-touch finish</li></ul><blockquote>\"Style aur Protection ka perfect combination!\"</blockquote><p>Multiple premium colors me available hai.</p>', 4900.00, 2499.00, 'Must Have', 'bg-slate-900', 4.8, 620, 0, 'active', '2026-03-21 15:49:06');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `is_primary`, `sort_order`) VALUES
(1, 1, 'https://images.unsplash.com/photo-1599950753725-ea5d8aba0d29?auto=format&fit=crop&q=80&w=600', 1, 1),
(2, 2, 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&q=80&w=600', 1, 1),
(3, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(4, 1, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800', 0, 2),
(5, 1, 'https://images.unsplash.com/photo-1601784551446-20c9e07cdbf1?auto=format&fit=crop&q=80&w=800', 0, 3),
(6, 2, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=800', 0, 2),
(7, 2, 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&q=80&w=800', 0, 3),
(8, 3, 'https://images.unsplash.com/photo-1632661674596-df8be070a5c5?auto=format&fit=crop&q=80&w=800', 0, 2),
(9, 3, 'https://images.unsplash.com/photo-1591337676887-a4b7f05eb153?auto=format&fit=crop&q=80&w=800', 0, 3),
(10, 3, 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800', 0, 4),
(11, 1, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800', 0, 2),
(12, 1, 'https://images.unsplash.com/photo-1601784551446-20c9e07cdbf1?auto=format&fit=crop&q=80&w=800', 0, 3),
(13, 2, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=800', 0, 2),
(14, 2, 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&q=80&w=800', 0, 3),
(15, 3, 'https://images.unsplash.com/photo-1632661674596-df8be070a5c5?auto=format&fit=crop&q=80&w=800', 0, 2),
(16, 3, 'https://images.unsplash.com/photo-1591337676887-a4b7f05eb153?auto=format&fit=crop&q=80&w=800', 0, 3),
(17, 3, 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800', 0, 4),
(18, 1, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800', 0, 2),
(19, 1, 'https://images.unsplash.com/photo-1601784551446-20c9e07cdbf1?auto=format&fit=crop&q=80&w=800', 0, 3),
(20, 2, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=800', 0, 2),
(21, 2, 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&q=80&w=800', 0, 3),
(22, 3, 'https://images.unsplash.com/photo-1632661674596-df8be070a5c5?auto=format&fit=crop&q=80&w=800', 0, 2),
(23, 3, 'https://images.unsplash.com/photo-1591337676887-a4b7f05eb153?auto=format&fit=crop&q=80&w=800', 0, 3),
(24, 3, 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800', 0, 4),
(25, 4, 'https://images.unsplash.com/photo-1620247659551-7f3299c82c61?auto=format&fit=crop&q=80&w=800', 1, 1),
(26, 4, 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&q=80&w=800', 0, 2),
(27, 5, 'https://images.unsplash.com/photo-1606220838315-056192d5e927?auto=format&fit=crop&q=80&w=800', 1, 1),
(28, 5, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&q=80&w=800', 0, 2),
(29, 6, 'https://images.unsplash.com/photo-1649180735398-9eb0e527d498?auto=format&fit=crop&q=80&w=800', 0, 1),
(30, 6, 'https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?auto=format&fit=crop&q=80&w=800', 0, 2),
(31, 7, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&q=80&w=800', 1, 1),
(32, 7, 'https://images.unsplash.com/photo-1619489656773-677bd134e10b?auto=format&fit=crop&q=80&w=800', 0, 2),
(33, 8, 'https://images.unsplash.com/photo-1603313011101-320f26a4f6f6?auto=format&fit=crop&q=80&w=800', 1, 1),
(34, 8, 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?auto=format&fit=crop&q=80&w=800', 0, 2),
(35, 1, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=800', 0, 2),
(36, 1, 'https://images.unsplash.com/photo-1601784551446-20c9e07cdbf1?auto=format&fit=crop&q=80&w=800', 0, 3),
(37, 2, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&q=80&w=800', 0, 2),
(38, 2, 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&q=80&w=800', 0, 3),
(39, 3, 'https://images.unsplash.com/photo-1632661674596-df8be070a5c5?auto=format&fit=crop&q=80&w=800', 0, 2),
(40, 3, 'https://images.unsplash.com/photo-1591337676887-a4b7f05eb153?auto=format&fit=crop&q=80&w=800', 0, 3),
(41, 3, 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&q=80&w=800', 0, 4),
(42, 4, 'https://images.unsplash.com/photo-1620247659551-7f3299c82c61?auto=format&fit=crop&q=80&w=800', 1, 1),
(43, 5, 'https://images.unsplash.com/photo-1606220838315-056192d5e927?auto=format&fit=crop&q=80&w=800', 1, 1),
(44, 6, 'https://images.unsplash.com/photo-1649180735398-9eb0e527d498?auto=format&fit=crop&q=80&w=800', 0, 1),
(45, 7, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&q=80&w=800', 1, 1),
(46, 8, 'https://images.unsplash.com/photo-1603313011101-320f26a4f6f6?auto=format&fit=crop&q=80&w=800', 1, 1),
(47, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(48, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(49, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(50, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(51, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(52, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(53, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(54, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(55, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(56, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 0, 1),
(57, 3, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?auto=format&fit=crop&q=80&w=600', 1, 1),
(58, 6, 'https://images.unsplash.com/photo-1649180735398-9eb0e527d498?auto=format&fit=crop&q=80&w=800', 0, 1),
(59, 6, 'https://images.unsplash.com/photo-1649180735398-9eb0e527d498?auto=format&fit=crop&q=80&w=800', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_specifications`
--

CREATE TABLE `product_specifications` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `spec_key` varchar(100) NOT NULL,
  `spec_value` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_specifications`
--

INSERT INTO `product_specifications` (`id`, `product_id`, `spec_key`, `spec_value`, `sort_order`) VALUES
(43, 4, 'Power Output', '20W', 1),
(44, 4, 'Port Type', 'USB Type-C', 2),
(45, 4, 'Compatibility', 'iPhone, iPad, AirPods', 3),
(46, 4, 'Color', 'White', 4),
(47, 5, 'Audio', '24-bit Hi-Fi Audio', 1),
(48, 5, 'Noise Cancellation', 'Intelligent ANC', 2),
(49, 5, 'Battery Life', 'Up to 18 hours (with case)', 3),
(50, 5, 'Water Resistance', 'IPX7 rating', 4),
(51, 5, 'Bluetooth', 'v5.3', 5),
(56, 7, 'Capacity', '10000mAh', 1),
(57, 7, 'Output', 'Max 18W Fast Charging', 2),
(58, 7, 'Ports', 'Dual USB-A output, USB-C & Micro-USB input', 3),
(59, 7, 'Protection', '12-layer advanced circuit protection', 4),
(60, 8, 'Material', 'Liquid Silicone with Microfiber lining', 1),
(61, 8, 'MagSafe Support', 'Yes, Built-in magnetic ring', 2),
(62, 8, 'Protection', 'Drop and Scratch Resistant', 3),
(63, 8, 'Fit', 'Exact fit with raised bezels for camera', 4),
(64, 1, 'Processor', 'Qualcomm Snapdragon 675', 1),
(65, 1, 'Display', '6.53-inch FHD+', 2),
(66, 1, 'Battery', '5000 mAh', 3),
(67, 2, 'Processor', 'Snapdragon 778G+ 5G', 1),
(68, 2, 'Display', '6.55-inch OLED 120Hz', 2),
(69, 2, 'Battery', '4500 mAh', 3),
(103, 3, 'Processor', 'A18 Pro Bionic chip', 1),
(104, 3, 'Display', '6.1-inch Super Retina XDR', 2),
(105, 3, 'Build', 'Titanium', 3),
(110, 6, 'Driver', '11.6 mm custom driver', 1),
(111, 6, 'Noise Cancellation', 'Personalised ANC up to 40 dB', 2),
(112, 6, 'Battery Life', 'Up to 36 hours (with case)', 3),
(113, 6, 'Water Resistance', 'IP54 (Buds) / IP55 (Case)', 4);

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_type` varchar(50) NOT NULL,
  `variant_name` varchar(100) NOT NULL,
  `variant_value` varchar(100) NOT NULL,
  `price_adjustment` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `variant_type`, `variant_name`, `variant_value`, `price_adjustment`) VALUES
(8, 1, 'color', 'Racing Black', '#1a1a1a', 0.00),
(9, 1, 'color', 'Blaze Blue', '#1d4ed8', 0.00),
(10, 1, 'ram', '4GB RAM', '4GB', 0.00),
(11, 1, 'ram', '6GB RAM', '6GB', 1500.00),
(12, 2, 'color', 'White', '#f8fafc', 0.00),
(13, 2, 'color', 'Black', '#0f172a', 0.00),
(14, 2, 'storage', '128GB', '128GB', 0.00),
(15, 2, 'storage', '256GB', '256GB', 4000.00),
(22, 4, 'color', 'White', '#ffffff', 0.00),
(23, 5, 'color', 'Graphite', '#272729', 0.00),
(24, 5, 'color', 'White', '#fdfdfd', 0.00),
(25, 5, 'color', 'Bora Purple', '#b39cd0', 0.00),
(28, 7, 'color', 'Midnight Black', '#1e293b', 0.00),
(29, 7, 'color', 'Sonic Blue', '#2563eb', 0.00),
(30, 8, 'color', 'Midnight', '#1e293b', 0.00),
(31, 8, 'color', 'Chalk Pink', '#fbcfe8', 0.00),
(32, 8, 'color', 'Abyss Blue', '#1e3a8a', 0.00),
(93, 3, 'color', 'Natural Titanium', '#B1B3B4', 0.00),
(94, 3, 'color', 'Black Titanium', '#414242', 0.00),
(95, 3, 'color', 'White Titanium', '#f3f4f6', 0.00),
(96, 3, 'storage', '128GB', '128GB', 0.00),
(97, 3, 'storage', '256GB', '256GB', 10000.00),
(98, 3, 'storage', '512GB', '512GB', 30000.00),
(101, 6, 'color', 'White', '#ffffff', 0.00),
(102, 6, 'color', 'Black', '#ff0000', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('address', 'Ananya Telecom Store, Main Market Area, City Center'),
('contact_email', 'telecomananaya@gmail.com'),
('contact_phone', '+91 77799 99458'),
('footer_copyright', '© 2026 Ananya Telecom. All rights reserved.'),
('footer_desc', 'Your trusted destination for premium smartphones, accessories, and expert tech support. We bring the latest technology right to your hands.'),
('footer_slogan', 'Khusrupur\\\'s Best Mobile Shop'),
('meta_description', 'Discover the latest smartphones, smartwatches, and premium accessories at unbeatable prices. Upgrade your tech lifestyle today.'),
('site_title', 'Ananya Telecom - Premium Mobile Store'),
('theme_color', '#24eb45');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon_svg` text NOT NULL,
  `hover_bg_color` varchar(50) NOT NULL DEFAULT '#2563eb',
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `platform`, `url`, `icon_svg`, `hover_bg_color`, `sort_order`) VALUES
(1, 'Facebook', '#', '<svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z\"/></svg>', '#1877f2', 1),
(2, 'Instagram', 'https://wa.me/917779999458', '<svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.20 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z\"/></svg>', '#e4405f', 2),
(3, 'WhatsApp', 'https://wa.me/917779999458', '<svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z\"/></svg>', '#25d366', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `alt_phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `alt_phone`, `profile_image`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Ananya', 'admin@gmail.com', '7779999458', '', '', '$2y$10$INqIf.pGpr79aCLo3KYqlOP.bOQJ3fRk6gDg2a79E9o2WNW4d6mWu', 'admin', '2026-03-21 15:59:27'),
(2, 'sunil nath', 'sunilnath327@gmail.com', '9664396576', '9352039844', 'sunil-nath-8fcb327e.webp', '$2y$10$KNqACgAKBAQW2vO/eTBDFub2jODhn1Qniwp7tpX84zaCB84D/2AC.', 'customer', '2026-03-21 16:15:50');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address_type` enum('Home','Office','Other') DEFAULT 'Home',
  `contact_name` varchar(100) NOT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `landmark` varchar(100) DEFAULT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `address_type`, `contact_name`, `contact_phone`, `address_line1`, `address_line2`, `landmark`, `city`, `state`, `pincode`, `is_default`, `created_at`) VALUES
(1, 1, 'Office', 'Admin Ananya', '7779999458', 'Ananya Telecom Main Store', 'Station Road, Main Market', NULL, 'Khusrupur', 'Bihar', '803202', 1, '2026-03-21 15:59:27'),
(2, 2, 'Home', 'sunil nath', '9664396576', 'Shanti nagar -2 , Mansarover', 'gurajar ki thadi', 'near by metro mass hospital', 'jaipur', 'rajsthan', '302018', 1, '2026-03-21 16:15:50'),
(3, 2, 'Office', 'sunil nath', '9664396576', 'shanti nagar , maansarover', 'Office', 'Near by landscape park', 'jaipur', 'Rajasthan', '302018', 0, '2026-03-21 16:24:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_settings`
--
ALTER TABLE `about_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_stats`
--
ALTER TABLE `about_stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_values`
--
ALTER TABLE `about_values`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `brand_category_relation`
--
ALTER TABLE `brand_category_relation`
  ADD PRIMARY KEY (`brand_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `callback_requests`
--
ALTER TABLE `callback_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `footer_groups`
--
ALTER TABLE `footer_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_links`
--
ALTER TABLE `footer_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_id` (`group_id`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_settings`
--
ALTER TABLE `gallery_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_features`
--
ALTER TABLE `home_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_settings`
--
ALTER TABLE `home_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mega_menu_links`
--
ALTER TABLE `mega_menu_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mega_menu_products`
--
ALTER TABLE `mega_menu_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nav_links`
--
ALTER TABLE `nav_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `privacy_policy`
--
ALTER TABLE `privacy_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_settings`
--
ALTER TABLE `about_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `about_stats`
--
ALTER TABLE `about_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `about_values`
--
ALTER TABLE `about_values`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `callback_requests`
--
ALTER TABLE `callback_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `footer_groups`
--
ALTER TABLE `footer_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `footer_links`
--
ALTER TABLE `footer_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `gallery_settings`
--
ALTER TABLE `gallery_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_features`
--
ALTER TABLE `home_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `home_settings`
--
ALTER TABLE `home_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mega_menu_links`
--
ALTER TABLE `mega_menu_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mega_menu_products`
--
ALTER TABLE `mega_menu_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `nav_links`
--
ALTER TABLE `nav_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `privacy_policy`
--
ALTER TABLE `privacy_policy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `product_specifications`
--
ALTER TABLE `product_specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brand_category_relation`
--
ALTER TABLE `brand_category_relation`
  ADD CONSTRAINT `fk_bcr_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bcr_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `footer_links`
--
ALTER TABLE `footer_links`
  ADD CONSTRAINT `fk_footer_group` FOREIGN KEY (`group_id`) REFERENCES `footer_groups` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `user_addresses` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD CONSTRAINT `fk_specs_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `fk_user_address` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
