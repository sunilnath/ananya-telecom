-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 25, 2026 at 01:08 PM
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
(1, 'Building Khusrupur\\\\\\\'s', 'Tech Hub.', 'Since 2012, Ananya Telecom has been more than just a mobile store. We are a destination for technology enthusiasts and everyday users alike.', 'story-1774437943.webp', 'Est. 2012', 'A Vision for', 'Better Tech.', 'Before Ananya Telecom, buying a premium smartphone meant traveling to the big city. We changed that. We brought the latest flagships, the authentic accessories, and the brand-level showroom experience right to the heart of Khusrupur.', 'Our philosophy is simple: Treat every customer like family, offer only 100% genuine products, and provide after-sales support that big online retailers simply cannot match.');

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
(8, 'Samsung', 'samsung', 'samsung-1774330304.webp', 'text-blue-500', 0, 'active'),
(9, 'Apple', 'apple', 'apple-1774435468.webp', 'text-blue-500', 0, 'active');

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
(8, 14),
(9, 14);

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
(14, 'Mobiles', 'mobiles', 'mobiles-1774330255.webp', '', 0, 'active');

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
(10, 'Shop', 'gallery-1774438172.webp', 'store', 1, '2026-03-25 11:29:32');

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
(1, 'New Arrivals 2026', 'Ananya Telecom', 'Premium Mobiles.', 'Discover the latest smartphones, smartwatches, and premium accessories at unbeatable prices. Upgrade your tech lifestyle today.', 'hero-1774438716.webp', 'Excellent service! Bought an iPhone 15 and got the best price in the market. The staff was very helpful in transferring my data.', 'RS', 'Rahul Sharma', 'Verified Buyer');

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
(1, 'iPhone 16 Pro', '₹55,000', 'featured-1774438946.webp', '/product/iphone-16-pro', 1),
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
(12, 4, 5, 98699.00, 'Pending', 'Cash on Delivery', '2026-03-25 10:35:52'),
(13, 4, 5, 53699.00, 'Pending', 'Cash on Delivery', '2026-03-25 10:41:05'),
(14, 4, 5, 159999.00, 'Pending', 'Cash on Delivery', '2026-03-25 11:53:24');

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
(14, 12, 9, 'Amber Yellow - 512GB/12GB', 1, 98699.00),
(15, 13, 9, 'Onyx Black - 512GB/12GB', 1, 53699.00),
(16, 14, 10, 'Black - 512GB/12GB', 1, 159999.00);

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
(9, 14, 8, 'Samsung Galaxy S24 Snapdragon 5G (Onyx Black, 256 GB) (8 GB RAM)', 'samsung-galaxy-s24-snapdragon-5g-onyx-black-256-gb-8-gb-ram', 'Samsung Galaxy S24 5G (8GB/256GB):A compact, premium flagship powered by the Snapdragon 8 Gen 3, featuring a stunning 120Hz AMOLED display and a pro-grade 50MP AI camera.', 'Samsung Galaxy S24 5G (Snapdragon Edition) – Amber Yellow\\r\\n<p>\\r\\nElevate your mobile experience with the <strong>Samsung Galaxy S24 5G</strong>, a compact powerhouse that refuses to compromise on performance. Featuring the elite <strong>Snapdragon 8 Gen 3 for Galaxy</strong> processor, this smartphone is engineered for lightning-fast multitasking, high-end gaming, and intelligent AI-driven efficiency. Wrapped in a stunning Amber Yellow finish, it combines a premium aesthetic with industry-leading durability.\\r\\n</p>\\r\\n\\r\\nKey Technical Specifications:\\r\\n<ul>\\r\\n<li><strong>Display:</strong> 15.64 cm (6.2 inch) Full HD+ Dynamic AMOLED 2X with a 120Hz adaptive refresh rate for ultra-smooth visuals even under direct sunlight.</li>\\r\\n<li><strong>Performance:</strong> Powered by the Snapdragon 8 Gen 3 Mobile Platform, paired with 8GB RAM for flagship-level speed.</li>\\r\\n<li><strong>Storage:</strong> 256GB internal memory, providing ample space for high-resolution photos, 4K videos, and heavy applications.</li>\\r\\n<li><strong>Pro-Grade Camera System:</strong>\\r\\n<ul>\\r\\n<li>50MP Main Sensor for crystal-clear detail.</li>\\r\\n<li>12MP Ultra-Wide & Telephoto lenses for versatile photography.</li>\\r\\n<li>12MP Front Camera for high-quality selfies and video calls.</li>\\r\\n</ul>\\r\\n</li>\\r\\n<li><strong>Battery & Charging:</strong> 4000mAh battery optimized for up to 40 hours of talk time, supported by USB-C fast charging.</li>\\r\\n<li><strong>Durability:</strong> IP68 water and dust resistance, ensuring the device survives splashes and environmental exposure.</li>\\r\\n<li><strong>Operating System:</strong> Ships with Android 15, offering the latest security patches and an intuitive user interface.</li>\\r\\n</ul>\\r\\n\\r\\nWhy Choose the Galaxy S24?\\r\\n<p>\\r\\nThe Galaxy S24 stands out as the ultimate <strong>compact flagship</strong>. While most powerful phones are bulky, the S24 fits perfectly in one hand while delivering the same raw power as its larger siblings. With <strong>Galaxy AI</strong> integration, you can enjoy smarter photo editing, real-time translation, and an optimized battery that learns your usage patterns to last all day.\\r\\n</p>\\r\\n\\r\\n<blockquote>\\r\\n<strong>Box Contents:</strong> Handset, Type-C to Type-C USB Cable, SIM Eject Tool, Protective Case, Quick Start Guide, and Warranty Card.\\r\\n</blockquote>', 79990.00, 48699.00, 'New Launch', 'bg-indigo-500', 4.5, 0, 1, 'active', '2026-03-24 12:00:11'),
(10, 14, 9, 'I-Phone 18 Pro Max', 'iphone-18-pro-max', 'iPhone 18 Pro Max. Featuring a stunning edge-to-edge display, ultra-fast performance, and an advanced triple-camera system', '<div class=\\\"product-description\\\">\\r\\n  <h2>iPhone 18 Pro Max – Redefining Innovation</h2>\\r\\n  <p>\\r\\n    Discover the next generation of smartphone technology with the iPhone 18 Pro Max. Designed for those who demand the very best, it combines cutting-edge performance, a stunning display, and a powerful camera system into one premium device.\\r\\n  </p>\\r\\n\\r\\n  <h3>Stunning Display</h3>\\r\\n  <p>\\r\\n    Enjoy an immersive viewing experience with a large, edge-to-edge Super Retina display that delivers vibrant colors, deep blacks, and incredible brightness. Perfect for streaming, gaming, and everyday use.\\r\\n  </p>\\r\\n\\r\\n  <h3>Unmatched Performance</h3>\\r\\n  <p>\\r\\n    Powered by the latest-generation chip, the iPhone 18 Pro Max ensures lightning-fast performance, smooth multitasking, and efficient power usage. Whether you are gaming or working, it keeps up with everything you do.\\r\\n  </p>\\r\\n\\r\\n  <h3>Advanced Camera System</h3>\\r\\n  <p>\\r\\n    Capture professional-quality photos and videos with the advanced triple-camera system. Enhanced low-light performance, improved zoom capabilities, and intelligent AI features make every shot stunning.\\r\\n  </p>\\r\\n\\r\\n  <h3>All-Day Battery Life</h3>\\r\\n  <p>\\r\\n    Stay connected longer with an optimized battery that easily lasts throughout your day. Fast charging and wireless charging support ensure you are always powered up when needed.\\r\\n  </p>\\r\\n\\r\\n  <h3>Premium Design</h3>\\r\\n  <p>\\r\\n    Crafted with high-quality materials, the iPhone 18 Pro Max offers a sleek, durable, and elegant design. It feels as good as it looks, making it the perfect blend of style and strength.\\r\\n  </p>\\r\\n\\r\\n  <h3>Latest iOS Experience</h3>\\r\\n  <p>\\r\\n    Enjoy the newest iOS features, enhanced privacy controls, and seamless integration with the Apple ecosystem for a smarter and more secure user experience.\\r\\n  </p>\\r\\n\\r\\n  <ul>\\r\\n    <li>Large Super Retina display</li>\\r\\n    <li>Next-gen high-performance processor</li>\\r\\n    <li>Pro-level triple camera system</li>\\r\\n    <li>Long-lasting battery with fast charging</li>\\r\\n    <li>Premium build and modern design</li>\\r\\n  </ul>\\r\\n</div>', 160000.00, 159999.00, 'New Launch', 'bg-teal-500', 4.5, 0, 1, 'active', '2026-03-25 10:52:56');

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
(88, 10, 'iphone-18-pro-max-1774435976-0.webp', 1, 1),
(89, 10, 'iphone-18-pro-max-1774435976-1.webp', 0, 2),
(90, 9, 'samsung-galaxy-s24-snapdragon-5g-onyx-black-256-gb-8-gb-ram-1774353611.webp', 0, 1),
(91, 9, 'samsung-galaxy-s24-snapdragon-5g-onyx-black-256-gb-8-gb-ram-1774433330-1.webp', 1, 2);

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
(172, 10, 'Ram ', '12GB', 1),
(173, 10, 'Rom', '512GB', 2),
(174, 10, 'Processor', 'Bionic 90', 3),
(175, 9, 'Ram', '8 Gb', 1),
(176, 9, 'Rom', '256 Gb', 2),
(177, 9, 'CPU Model', 'Snapdragon 8 Gen3', 3),
(178, 9, 'CPU Speed', '3.39 GHz', 4);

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
(157, 10, 'color', 'Bhagva', '#f5b67a', 0.00),
(158, 10, 'color', 'Black', '#000000', 0.00),
(159, 10, 'storage', '512GB/12GB', '512GB/12GB', 0.00),
(160, 10, 'storage', '1TB/24GB', '1TB/24GB', 5000.00),
(161, 9, 'color', 'Onyx Black', '#000000', 0.00),
(162, 9, 'color', 'Amber Yellow', '#c2a800', 0.00),
(163, 9, 'storage', '256GB/8GB', '256GB/8GB', 0.00),
(164, 9, 'storage', '512GB/12GB', '512GB/12GB', 5000.00);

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
(1, 'Facebook', 'https://wa.me/917779999458', '<svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 24 24\"><path d=\"M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z\"/></svg>', '#1877f2', 1),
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
(3, 'Sunil Nath', 'admin@gmail.com', '9664396576', '', '', '$2y$10$IvtE/d8mltegG.s0wN4BauRedImIzUPhXaNR0xXh1uLArBQncMNGm', 'admin', '2026-03-23 12:17:33'),
(4, 'Sunil Nath', 'sunilnath327@gmail.com', '96643965766', '', '', '$2y$10$vOk2zJ90jFR3euUyPpmW0ef.He.GQxccsX5uhXnFLbOxsdF/pu91W', 'customer', '2026-03-25 10:31:18');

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
(5, 4, 'Home', 'Sunil Nath', '9664396576', 'shanti nagar 2nd', '', '', 'Jaipur', 'Rajsthan', '302-18', 1, '2026-03-25 10:33:45');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `callback_requests`
--
ALTER TABLE `callback_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `privacy_policy`
--
ALTER TABLE `privacy_policy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `product_specifications`
--
ALTER TABLE `product_specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
