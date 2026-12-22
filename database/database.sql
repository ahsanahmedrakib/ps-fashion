-- PS Fashion Avenue BD - MySQL dump
-- Import with: mysql -u root -p your_database < database.sql
-- Seeded admin login: admin@psfashionavenue.com / Admin@12345 (change after first login)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text,
  `cover_image` varchar(255) DEFAULT NULL,
  `cover_image_2` varchar(255) DEFAULT NULL,
  `show_in_nav` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `overview` text,
  `children` json DEFAULT NULL,
  `highlights` json DEFAULT NULL,
  `specs` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `team_members`;
CREATE TABLE `team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
('1', 'Super Admin', 'admin@psfashionavenue.com', NULL, '$2y$12$ndhf6D1wEeoGDyABm..d7.thqOoTogZL/OSIDRr5Rz7QvtQDeUKRy', NULL, '2026-12-15 15:03:48', '2026-12-15 15:03:48', 'superadmin');

INSERT INTO `products` (`id`, `name`, `slug`, `summary`, `cover_image`, `cover_image_2`, `show_in_nav`, `is_active`, `sort_order`, `overview`, `children`, `highlights`, `specs`, `created_at`, `updated_at`) VALUES
('11', 'Knit Garments', 'knit-garments', 'All kinds of T-shirts, polo shirts, tank tops, under garments and more.', 'images/products/knit-garments/knitwear.jpg', 'images/categories/knit-garments.png', '1', '1', '0', 'Knitwear is where our sourcing story began, and it remains one of our deepest categories. We work with jersey and fleece specialists whose machines, finishing and quality systems are built for soft, everyday product.\n\nFrom a simple tee to a heavyweight hoodie, we develop hand-feel, fit and colour together - then protect that standard through inline checks and final inspection.', '[\"T-Shirts\",\"Polo Shirts\",\"Tank Tops\",\"Under Garments\"]', '[\"Single & double jersey\",\"Fleece & terry\",\"Custom prints & embroidery\"]', '[{\"label\":\"Typical MOQ\",\"value\":\"1,000 pcs per style \\/ colour\"},{\"label\":\"Sampling\",\"value\":\"7-10 days\"},{\"label\":\"Bulk lead time\",\"value\":\"45-60 days\"},{\"label\":\"Fabric focus\",\"value\":\"Single jersey, interlock, fleece, terry\"}]', '2026-12-21 15:45:45', '2026-12-21 18:20:37'),
('12', 'Woven Garments', 'woven-garments', 'All kinds of woven shirts, pants, jackets, blazer coats and more.', 'images/products/woven-garments/woven.jpg', 'images/categories/woven-garments.png', '1', '1', '1', 'Wovenwear rewards precision. We match each programme to factories with the right stitching, pressing and finishing capability for the intended price point and volume.\n\nOur team follows fit, shrinkage and colour consistency closely from first sample through to final shipment, so the range stays true to your specification.', '[\"Woven Shirts\",\"Pants\",\"Jackets\",\"Blazer Coats\"]', '[\"Cotton & blends\",\"Yarn-dyed options\",\"Full size ranges\"]', '[{\"label\":\"Typical MOQ\",\"value\":\"1,500 pcs per style \\/ colour\"},{\"label\":\"Sampling\",\"value\":\"10-14 days\"},{\"label\":\"Bulk lead time\",\"value\":\"60-75 days\"},{\"label\":\"Fabric focus\",\"value\":\"Poplin, twill, voile, linen blends\"}]', '2026-12-21 15:45:45', '2026-12-21 18:20:37'),
('13', 'Sweater', 'sweater', 'All kinds of sweaters, pullovers and cardigans in 3gg, 5gg, 7gg and 12gg.', 'images/sustainability/cotton.jpg', 'images/categories/sweater.png', '1', '1', '2', 'Sweaters are developed with flat-knit and fully fashioned specialists who understand gauge, hand-feel and the small details that make a knit feel premium.\n\nWe guide yarn selection, stitch development and colour approval, then manage the longer production cycle with a clear sampling and delivery plan.', '[\"Sweaters\",\"Pullovers\",\"Cardigans\"]', '[\"Fine & chunky gauge\",\"Blended yarns\",\"Hand-feel development\"]', '[{\"label\":\"Typical MOQ\",\"value\":\"500 pcs per style \\/ colour\"},{\"label\":\"Sampling\",\"value\":\"10-14 days\"},{\"label\":\"Bulk lead time\",\"value\":\"50-70 days\"},{\"label\":\"Yarn focus\",\"value\":\"Cotton, wool, acrylic and blends\"}]', '2026-12-21 15:45:45', '2026-12-21 18:20:37'),
('14', 'Home Textile', 'home-textile', 'All kinds of bed sheets, towels, kitchen wear, curtains and more.', 'images/products/home-textile/towels-grey.jpeg', 'images/categories/home-textile.png', '1', '1', '3', 'Home textiles demand a different kind of discipline: large repeat runs, tight shade control and a finish that feels consistent across every piece.\n\nWe apply the same sourcing and quality framework as apparel, working with mills and home-textile specialists on bedding, towels and living textiles.', '[\"Bed Sheets\",\"Towels\",\"Kitchen Wear\",\"Curtains\"]', '[\"Percale & sateen\",\"Terry & woven\",\"Custom packaging\"]', '[{\"label\":\"Typical MOQ\",\"value\":\"2,000 pcs per style \\/ colour\"},{\"label\":\"Sampling\",\"value\":\"10-14 days\"},{\"label\":\"Bulk lead time\",\"value\":\"45-65 days\"},{\"label\":\"Fabric focus\",\"value\":\"Percale, sateen, terry, woven\"}]', '2026-12-21 15:45:45', '2026-12-21 18:20:37'),
('15', 'Denim', 'denim', 'All kinds of denim pants, shirts, shorts, jumpsuits and jackets.', 'images/products/denim/denim.jpg', 'images/categories/denim.png', '1', '1', '4', 'Denim is technical, wash-driven and unforgiving on fit. We work with laundries and sewing lines that can reproduce the look you approve, order after order.\n\nOur team manages fit blocks, wash panels, shrinkage and finishing checks so the collection holds its character in bulk.', '[\"Denim Pants\",\"Denim Shirts\",\"Shorts\",\"Jumpsuits\",\"Denim Jackets\"]', '[\"Rigid & stretch denim\",\"Consistent washes\",\"Laser & eco finishing\"]', '[{\"label\":\"Typical MOQ\",\"value\":\"1,200 pcs per style \\/ colour\"},{\"label\":\"Sampling\",\"value\":\"10-14 days\"},{\"label\":\"Bulk lead time\",\"value\":\"50-70 days\"},{\"label\":\"Fabric focus\",\"value\":\"Rigid, stretch, selvedge and blends\"}]', '2026-12-21 15:45:45', '2026-12-21 18:20:37'),
('16', 'Accessories', 'accessories', 'All kinds of caps, socks, gloves, belts, ties, handkerchiefs and more.', 'images/products/accessories/accessories.jpg', 'images/categories/accessories.png', '1', '1', '5', 'Accessories complete the collection and carry your branding in everyday use. We develop headwear, bags, belts and private-label trims with specialist suppliers.\n\nSmall though they are, these products get the same attention to materials, hardware, labelling and inspection as a full garment programme.', '[\"Caps\",\"Socks\",\"Gloves\",\"Belts\",\"Ties\",\"Handkerchiefs\"]', '[\"Headwear & caps\",\"Bags & belts\",\"Private-label ready\"]', '[{\"label\":\"Typical MOQ\",\"value\":\"2,000 pcs per style \\/ colour\"},{\"label\":\"Sampling\",\"value\":\"7-10 days\"},{\"label\":\"Bulk lead time\",\"value\":\"30-50 days\"},{\"label\":\"Material focus\",\"value\":\"Cotton twill, canvas, leather, recycled polyester\"}]', '2026-12-21 15:45:46', '2026-12-21 18:20:37');

INSERT INTO `product_images` (`id`, `product_id`, `path`, `sort_order`, `created_at`, `updated_at`) VALUES
('3', '11', 'images/products/knit-garments/polo-shirt-navy.png', '0', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('4', '11', 'images/products/knit-garments/tank-top-mint.png', '1', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('5', '11', 'images/products/knit-garments/polo-shirt-knit-beige.png', '2', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('6', '11', 'images/products/knit-garments/polo-shirt-striped.png', '3', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('7', '11', 'images/products/knit-garments/sweatshirt-half-zip.png', '4', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('8', '11', 'images/products/knit-garments/thermal-wear-set.jpeg', '5', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('9', '11', 'images/products/knit-garments/sports-set-camo.png', '6', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('10', '11', 'images/products/knit-garments/sweat-pant-beige.png', '7', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('11', '11', 'images/products/knit-garments/track-pant-black.png', '8', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('12', '11', 'images/products/knit-garments/hoodie-grey.png', '9', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('13', '11', 'images/products/knit-garments/t-shirt-raglan-women.jpeg', '10', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('14', '11', 'images/products/knit-garments/tank-top-green-women.png', '11', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('15', '11', 'images/products/knit-garments/leotard-ballet.png', '12', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('16', '11', 'images/products/knit-garments/polo-shirt-kids-yellow.jpeg', '13', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('17', '11', 'images/products/knit-garments/tracksuit-kids-teal.jpeg', '14', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('18', '11', 'images/products/knit-garments/costume-kids-hero.png', '15', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('19', '11', 'images/products/knit-garments/onesie-fleece-baby.jpeg', '16', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('20', '11', 'images/products/knit-garments/jumpsuit-kids-leopard.png', '17', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('21', '11', 'images/products/knit-garments/hoodie-kids-minicar.png', '18', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('22', '11', 'images/products/knit-garments/hoodie-kids-purple.png', '19', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('23', '11', 'images/products/knit-garments/romper-kids-floral.png', '20', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('24', '11', 'images/products/knit-garments/skirt-set-kids-pink.png', '21', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('25', '12', 'images/products/woven-garments/shirt-floral.png', '0', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('26', '12', 'images/products/woven-garments/suit-mens-grey.png', '1', '2026-12-21 16:06:01', '2026-12-21 18:07:33'),
('27', '12', 'images/products/woven-garments/shirt-mens-blue.png', '2', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('28', '12', 'images/products/woven-garments/trench-coat-mens.png', '3', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('29', '12', 'images/products/woven-garments/suit-mens-navy.jpeg', '4', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('30', '12', 'images/products/woven-garments/vest-mens-padded.png', '5', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('31', '12', 'images/products/woven-garments/college-jacket.png', '6', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('32', '12', 'images/products/woven-garments/jacket-padded-black.png', '7', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('33', '12', 'images/products/woven-garments/chinos-mens.png', '8', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('34', '12', 'images/products/woven-garments/blouse-light-blue.png', '9', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('35', '12', 'images/products/woven-garments/top-off-shoulder-floral.png', '10', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('36', '12', 'images/products/woven-garments/dress-orange.png', '11', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('37', '12', 'images/products/woven-garments/dress-maxi-floral.png', '12', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('38', '12', 'images/products/woven-garments/blazer-plaid-women.png', '13', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('39', '12', 'images/products/woven-garments/jacket-puffer-white.png', '14', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('40', '12', 'images/products/woven-garments/dress-slip-black.png', '15', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('41', '12', 'images/products/woven-garments/kids-outfit-plaid.png', '16', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('42', '12', 'images/products/woven-garments/shirt-kids-tropical.jpeg', '17', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('43', '12', 'images/products/woven-garments/dress-kids-strawberry.jpeg', '18', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('44', '12', 'images/products/woven-garments/dress-kids-plaid.jpeg', '19', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('45', '12', 'images/products/woven-garments/uniform-fire-fighting.jpeg', '20', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('46', '12', 'images/products/woven-garments/uniform-construction.jpeg', '21', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('47', '12', 'images/products/woven-garments/uniform-medical-team.png', '22', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('48', '12', 'images/products/woven-garments/uniform-lab-coat.jpeg', '23', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('49', '12', 'images/products/woven-garments/uniform-cleanroom.jpeg', '24', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('50', '12', 'images/products/woven-garments/uniform-work-suit-navy.jpeg', '25', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('51', '12', 'images/products/woven-garments/uniform-work-suit-hi-vis.jpeg', '26', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('52', '15', 'images/products/denim/jeans-blue.png', '0', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('53', '15', 'images/products/denim/denim-jacket-women.png', '1', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('54', '15', 'images/products/denim/denim-jacket-casual.jpeg', '2', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('55', '15', 'images/products/denim/overalls-kids-denim.jpeg', '3', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('56', '15', 'images/products/denim/jeans-kids-patched.png', '4', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('57', '13', 'images/products/sweater/cardigan-blue-clouds.png', '0', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('58', '13', 'images/products/sweater/sweater-mens-striped.png', '1', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('59', '13', 'images/products/sweater/sweater-cable-beige.png', '2', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('60', '13', 'images/products/sweater/cardigan-patchwork.png', '3', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('61', '13', 'images/products/sweater/sweater-women-red.png', '4', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('62', '13', 'images/products/sweater/sweater-cable-grey.png', '5', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('63', '13', 'images/products/sweater/cardigan-red.png', '6', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('64', '13', 'images/products/sweater/cardigan-kids-lavender.jpeg', '7', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('65', '14', 'images/products/home-textile/towel-striped-blue.png', '0', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('66', '14', 'images/products/home-textile/sofa-cover.jpeg', '1', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('67', '14', 'images/products/home-textile/curtains-sheer.jpeg', '2', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('68', '14', 'images/products/home-textile/cushion-striped.png', '3', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('69', '14', 'images/products/home-textile/table-setting.jpeg', '4', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('70', '14', 'images/products/home-textile/towels-grey.jpeg', '5', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('71', '14', 'images/products/home-textile/tablecloth-floral.jpeg', '6', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('72', '14', 'images/products/home-textile/curtains-thick.jpeg', '7', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('73', '16', 'images/products/accessories/socks-argyle.png', '0', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('74', '16', 'images/products/accessories/socks-assorted.jpeg', '1', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('75', '16', 'images/products/accessories/ties-set.png', '2', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('76', '16', 'images/products/accessories/handbag-purple.png', '3', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('77', '16', 'images/products/accessories/socks-argyle-grey.png', '4', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('78', '16', 'images/products/accessories/belt-pink.png', '5', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('79', '16', 'images/products/accessories/aprons.jpeg', '6', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('80', '16', 'images/products/accessories/gloves-knit.jpeg', '7', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('81', '16', 'images/products/accessories/pot-holders.jpeg', '8', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('82', '16', 'images/products/accessories/scarf-floral.jpeg', '9', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('83', '16', 'images/products/accessories/bows-pink.jpeg', '10', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('84', '16', 'images/products/accessories/cap-baseball.jpeg', '11', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('85', '16', 'images/products/accessories/ties-assorted.jpeg', '12', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('86', '16', 'images/products/accessories/earmuffs-pink.jpeg', '13', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('87', '16', 'images/products/accessories/leather-document-holder.png', '14', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('88', '16', 'images/products/accessories/jute-shoe.jpeg', '15', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('89', '16', 'images/products/accessories/woolen-caps.jpeg', '16', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('90', '16', 'images/products/accessories/leather-duffel-bag.png', '17', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('91', '16', 'images/products/accessories/suspenders.png', '18', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('92', '16', 'images/products/accessories/jute-backpack.png', '19', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('93', '16', 'images/products/accessories/leather-pouch.png', '20', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('94', '16', 'images/products/accessories/knee-guard.jpeg', '21', '2026-12-21 16:06:01', '2026-12-21 18:07:34'),
('95', '16', 'images/products/accessories/leg-warmers.jpeg', '22', '2026-12-21 16:06:01', '2026-12-21 18:07:34');

INSERT INTO `services` (`id`, `title`, `description`, `cover_image`, `sort_order`, `created_at`, `updated_at`) VALUES
('7', 'Product Design & Development', 'We provide comprehensive design and development services, including creative design, tech pack creation, precise pattern development, and sample production.', 'images/capabilities/design.jpg', '0', '2026-12-21 15:45:44', '2026-12-21 15:45:44'),
('8', 'Manufacturer Sourcing', 'Through strategic partnerships with esteemed and eco-certified garment manufacturers, we deliver premium apparel at highly competitive prices.', 'images/capabilities/sourcing.jpg', '1', '2026-12-21 15:45:44', '2026-12-21 15:45:44'),
('9', 'Supplier Selection', 'Our extensive network enables us to identify reliable and reputable suppliers for sourcing yarn, fabric, trims, and accessories.', 'images/capabilities/showroom.jpg', '2', '2026-12-21 15:45:44', '2026-12-21 15:45:44'),
('10', 'Price Negotiation', 'Leveraging our expertise in negotiating favorable terms, optimizing costs, and securing special freight rates, we secure the best deals for our clients.', 'images/office/office-2.jpeg', '3', '2026-12-21 15:45:44', '2026-12-21 15:45:44'),
('11', 'Quality Assurance', 'Our dedicated quality control experts conduct rigorous inspections at every stage to ensure that all garments meet our clients\' specifications & quality standards.', 'images/factory-gallery/fabric-inspection.jpeg', '4', '2026-12-21 15:45:44', '2026-12-21 18:20:37'),
('12', 'Logistics Support', 'Manage the complete supply chain, from order placement to delivery, including loading supervision, logistics, customs clearance, and shipping documentation.', 'images/capabilities/development.jpg', '5', '2026-12-21 15:45:44', '2026-12-21 15:45:44'),
('13', 'Compliance Management', 'We ensure compliance with child labor, discrimination, working hours, fair wages, health and safety, environmental regulations, and other standards across all units.', 'images/office/office-22.jpeg', '6', '2026-12-21 15:45:44', '2026-12-21 15:45:44'),
('14', 'Status Reporting', 'Based on multi-stage inspections, status reports are regularly sent to buyers via email to keep them informed.', 'images/office/office-1.jpeg', '7', '2026-12-21 15:45:44', '2026-12-21 15:45:44');

INSERT INTO `team_members` (`id`, `name`, `designation`, `description`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
('1', 'Nondita Saha', 'Chairman', 'Guides the group with a long-term view, making sure every decision protects the trust clients and partners place in us.', 'images/team/nondita-saha-chairman.jpeg', '0', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('2', 'Anup Saha', 'Chief Executive Officer', 'Sets the standard for how the buying house works - close to clients, honest about capability and accountable for every commitment.', 'images/team/anup-saha-ceo.png', '1', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('3', 'Md Ataur Rahman Mostak', 'Director', 'Builds and manages the vendor network, matching the right factory and capacity to every programme we take on.', 'images/team/md-ataur-rahman-mostak-director.png', '2', '2026-12-15 15:03:50', '2026-12-15 15:03:50'),
('4', 'Md Rafiqul Islam', 'Executive Director', 'Leads the merchandising teams that own your order day to day, from costing and placement through to shipment.', 'images/team/md-rafiqul-islam-ed.jpeg', '3', '2026-12-15 15:03:50', '2026-12-15 15:03:50');

SET FOREIGN_KEY_CHECKS = 1;
