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

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text,
  `cover_image` varchar(255) DEFAULT NULL,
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

DROP TABLE IF EXISTS `product_images`;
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

INSERT INTO `products` (`id`, `name`, `slug`, `summary`, `cover_image`, `show_in_nav`, `is_active`, `sort_order`, `overview`, `children`, `highlights`, `specs`, `created_at`, `updated_at`) VALUES
('1', 'Knitwear', 'knitwear', 'Soft, breathable jersey and fleece programmes for retail and promotional lines - made to feel as good as they look.', 'images/products/knitwear.jpg', '1', '1', '0', 'Knitwear is where our sourcing story began, and it remains one of our deepest categories. We work with jersey and fleece specialists whose machines, finishing and quality systems are built for soft, everyday product.

From a simple tee to a heavyweight hoodie, we develop hand-feel, fit and colour together - then protect that standard through inline checks and final inspection.', '["T-Shirts","Polos","Hoodies","Sweatshirts"]', '["Single & double jersey","Fleece & terry","Custom prints & embroidery"]', '[{"label":"Typical MOQ","value":"1,000 pcs per style \\/ colour"},{"label":"Sampling","value":"7-10 days"},{"label":"Bulk lead time","value":"45-60 days"},{"label":"Fabric focus","value":"Single jersey, interlock, fleece, terry"}]', '2026-12-15 15:03:48', '2026-12-15 15:03:48'),
('2', 'Wovenwear', 'wovenwear', 'Crisp woven shirting, blouses and trousers with dependable construction and consistent colour at scale.', 'images/products/woven.jpg', '1', '1', '1', 'Wovenwear rewards precision. We match each programme to factories with the right stitching, pressing and finishing capability for the intended price point and volume.

Our team follows fit, shrinkage and colour consistency closely from first sample through to final shipment, so the range stays true to your specification.', '["Shirts","Blouses","Trousers","Shorts"]', '["Cotton & blends","Yarn-dyed options","Full size ranges"]', '[{"label":"Typical MOQ","value":"1,500 pcs per style \\/ colour"},{"label":"Sampling","value":"10-14 days"},{"label":"Bulk lead time","value":"60-75 days"},{"label":"Fabric focus","value":"Poplin, twill, voile, linen blends"}]', '2026-12-15 15:03:48', '2026-12-15 15:03:48'),
('3', 'Sweater', 'sweater', 'Flat-knit and fully fashioned sweaters in fine gauge through to chunky yarns, developed with your hand-feel in mind.', 'images/sustainability/cotton.jpg', '1', '1', '2', 'Sweaters are developed with flat-knit and fully fashioned specialists who understand gauge, hand-feel and the small details that make a knit feel premium.

We guide yarn selection, stitch development and colour approval, then manage the longer production cycle with a clear sampling and delivery plan.', '["Pullovers","Cardigans","Cable Knit","Vests"]', '["Fine & chunky gauge","Blended yarns","Hand-feel development"]', '[{"label":"Typical MOQ","value":"500 pcs per style \\/ colour"},{"label":"Sampling","value":"10-14 days"},{"label":"Bulk lead time","value":"50-70 days"},{"label":"Yarn focus","value":"Cotton, wool, acrylic and blends"}]', '2026-12-15 15:03:48', '2026-12-15 15:03:48'),
('4', 'Home Textile', 'home-textile', 'Bed linen, towels and living textiles sourced with the same attention to hand-feel, colour and durability as apparel.', 'images/capabilities/production.jpg', '1', '1', '3', 'Home textiles demand a different kind of discipline: large repeat runs, tight shade control and a finish that feels consistent across every piece.

We apply the same sourcing and quality framework as apparel, working with mills and home-textile specialists on bedding, towels and living textiles.', '["Bed Linen","Towels","Cushions","Throws"]', '["Percale & sateen","Terry & woven","Custom packaging"]', '[{"label":"Typical MOQ","value":"2,000 pcs per style \\/ colour"},{"label":"Sampling","value":"10-14 days"},{"label":"Bulk lead time","value":"45-65 days"},{"label":"Fabric focus","value":"Percale, sateen, terry, woven"}]', '2026-12-15 15:03:48', '2026-12-15 15:03:48'),
('5', 'Leather Goods & Footwear', 'leather-footwear', 'Leather accessories and footwear developed with specialist tanneries and workshops across the region.', 'images/products/outerwear.jpg', '1', '1', '4', 'Leather goods and footwear require specialist partners. We work with tanneries and workshops that can combine craft, consistency and responsible material sourcing.

Our role is to coordinate development, hardware and trims, sampling rounds and inspection so the finished product reflects your brand, not just the factory default.', '["Bags","Belts","Wallets","Footwear"]', '["Responsible leather","Hardware & trims","Sampling support"]', '[{"label":"Typical MOQ","value":"500 pcs per style \\/ colour"},{"label":"Sampling","value":"14-21 days"},{"label":"Bulk lead time","value":"60-80 days"},{"label":"Material focus","value":"Cowhide, sheep leather, PU alternatives"}]', '2026-12-15 15:03:48', '2026-12-15 15:03:48'),
('6', 'Denim & Bottoms', 'denim', 'Classic denim reimagined with modern fits, dependable washes and quality that holds up wear after wear.', 'images/products/denim.jpg', '0', '1', '5', 'Denim is technical, wash-driven and unforgiving on fit. We work with laundries and sewing lines that can reproduce the look you approve, order after order.

Our team manages fit blocks, wash panels, shrinkage and finishing checks so the collection holds its character in bulk.', '["Jeans","Denim Jackets","Shorts","Skirts"]', '["Rigid & stretch denim","Consistent washes","Laser & eco finishing"]', '[{"label":"Typical MOQ","value":"1,200 pcs per style \\/ colour"},{"label":"Sampling","value":"10-14 days"},{"label":"Bulk lead time","value":"50-70 days"},{"label":"Fabric focus","value":"Rigid, stretch, selvedge and blends"}]', '2026-12-15 15:03:48', '2026-12-15 15:03:48'),
('7', 'Activewear & Performance', 'activewear', 'Performance garments engineered for movement, moisture management and comfort in every session.', 'images/products/activewear.jpg', '0', '1', '6', 'Performance product lives or dies on fabric and construction. We source technical knits, elastics and trims that perform through movement and repeated wash.

Fit sessions, flatlock and seam checks, and lab testing are built into the development plan from the first sample.', '["Leggings","Tops","Shorts","Sets"]', '["Stretch knits","Moisture-wicking","Flatlock seams"]', '[{"label":"Typical MOQ","value":"1,000 pcs per style \\/ colour"},{"label":"Sampling","value":"7-10 days"},{"label":"Bulk lead time","value":"45-60 days"},{"label":"Fabric focus","value":"Performance knits, recycled poly, spandex blends"}]', '2026-12-15 15:03:48', '2026-12-15 15:03:48'),
('8', 'Kidswear', 'kidswear', 'Playful, durable and skin-friendly kidswear built for comfort through every adventure.', 'images/products/kidswear.jpg', '0', '1', '7', 'Kidswear needs softness, safety and durability in equal measure. We prioritise skin-friendly fabrics, secure trims and colour-fast dyes.

Every programme is developed with age-appropriate fit and generous wash testing, because children are the toughest quality inspectors of all.', '["Boys","Girls","Baby","School"]', '["Soft-touch fabrics","Safe trims","Colour-fast dyes"]', '[{"label":"Typical MOQ","value":"1,200 pcs per style \\/ colour"},{"label":"Sampling","value":"7-12 days"},{"label":"Bulk lead time","value":"45-65 days"},{"label":"Fabric focus","value":"Organic cotton, jersey, fleece, poplin"}]', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('9', 'Workwear & Uniforms', 'workwear', 'Hard-wearing workwear and uniforms that keep teams comfortable, visible and safe through long shifts.', 'images/products/workwear.jpg', '0', '1', '8', 'Workwear has to survive real conditions. We source durable fabrics, reinforced construction and practical detailing for industrial, medical, hospitality and corporate use.

Branding, size curves and repeat-order consistency are planned into the programme from the start.', '["Industrial","Medical","Hospitality","Corporate"]', '["Reinforced seams","Durable twill","Custom branding"]', '[{"label":"Typical MOQ","value":"1,000 pcs per style \\/ colour"},{"label":"Sampling","value":"10-14 days"},{"label":"Bulk lead time","value":"50-70 days"},{"label":"Fabric focus","value":"Twill, canvas, ripstop, high-vis blends"}]', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('10', 'Accessories & Trims', 'accessories', 'The finishing touches that complete a collection - headwear, bags, belts and private-label trims.', 'images/products/accessories.jpg', '0', '1', '9', 'Accessories complete the collection and carry your branding in everyday use. We develop headwear, bags, belts and private-label trims with specialist suppliers.

Small though they are, these products get the same attention to materials, hardware, labelling and inspection as a full garment programme.', '["Caps","Bags","Belts","Labels"]', '["Headwear & caps","Bags & belts","Private-label ready"]', '[{"label":"Typical MOQ","value":"2,000 pcs per style \\/ colour"},{"label":"Sampling","value":"7-10 days"},{"label":"Bulk lead time","value":"30-50 days"},{"label":"Material focus","value":"Cotton twill, canvas, leather, recycled polyester"}]', '2026-12-15 15:03:49', '2026-12-15 15:03:49');

INSERT INTO `services` (`id`, `title`, `description`, `cover_image`, `sort_order`, `created_at`, `updated_at`) VALUES
('1', 'Apparel Sourcing', 'We identify, evaluate and manage the right manufacturing partners across Bangladesh for knitwear, woven, sweater and beyond.', 'images/capabilities/sourcing.jpg', '0', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('2', 'Design & Trend Studio', 'Seasonal trend research, mood boards, technical sketches and graphics that give your range a clear point of view.', 'images/capabilities/design.jpg', '1', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('3', 'Product Development', 'Tech packs, fabric sourcing, fit sessions and rapid sampling - refined until the product feels exactly right.', 'images/capabilities/development.jpg', '2', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('4', 'Quality Assurance', 'Independent inspections, lab testing and AQL-driven reporting that protect your brand at every production stage.', 'images/capabilities/production.jpg', '3', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('5', 'Merchandising & Follow-up', 'Costing, order placement, T&A tracking and daily follow-up with the factory - handled by one accountable team.', 'images/office/office-2.jpeg', '4', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('6', 'Logistics & Documentation', 'Packing, inspection, shipping documents and delivery coordination to your door, anywhere in the world.', 'images/capabilities/showroom.jpg', '5', '2026-12-15 15:03:49', '2026-12-15 15:03:49');

INSERT INTO `team_members` (`id`, `name`, `designation`, `description`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
('1', 'Nondita Saha', 'Chairman', 'Guides the group with a long-term view, making sure every decision protects the trust clients and partners place in us.', 'images/team/nondita-saha-chairman.jpeg', '0', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('2', 'Anup Saha', 'Chief Executive Officer', 'Sets the standard for how the buying house works - close to clients, honest about capability and accountable for every commitment.', 'images/team/anup-saha-ceo.png', '1', '2026-12-15 15:03:49', '2026-12-15 15:03:49'),
('3', 'Md Ataur Rahman Mostak', 'Director', 'Builds and manages the vendor network, matching the right factory and capacity to every programme we take on.', 'images/team/md-ataur-rahman-mostak-director.png', '2', '2026-12-15 15:03:50', '2026-12-15 15:03:50'),
('4', 'Md Rafiqul Islam', 'Executive Director', 'Leads the merchandising teams that own your order day to day, from costing and placement through to shipment.', 'images/team/md-rafiqul-islam-ed.jpeg', '3', '2026-12-15 15:03:50', '2026-12-15 15:03:50');

SET FOREIGN_KEY_CHECKS = 1;
