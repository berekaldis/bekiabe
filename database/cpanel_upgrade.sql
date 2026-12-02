-- Bekiabe Trading PLC — cPanel phpMyAdmin Upgrade Script
-- Safe, idempotent upgrade for database: bekiabkd_main
-- Does NOT overwrite existing users or passwords.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'user';
SET @has_rt := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'remember_token');
SET @sql_rt := IF(@has_rt = 0, 'ALTER TABLE `users` ADD COLUMN `remember_token` VARCHAR(100) NULL AFTER `is_active`', 'SELECT 1');
PREPARE stmt_rt FROM @sql_rt; EXECUTE stmt_rt; DEALLOCATE PREPARE stmt_rt;
SET @has_sq := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'stock_quantity');
SET @sql_sq := IF(@has_sq = 0, 'ALTER TABLE `products` ADD COLUMN `stock_quantity` INT NOT NULL DEFAULT 0 AFTER `image`', 'SELECT 1');
PREPARE stmt_sq FROM @sql_sq; EXECUTE stmt_sq; DEALLOCATE PREPARE stmt_sq;

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `company_structure` (
  `id` int NOT NULL AUTO_INCREMENT,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` int NOT NULL,
  `parent_id` int DEFAULT NULL,
  `reports_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_type` enum('hotel','restaurant','cafe','bakery','manufacturer') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_status` enum('pending','paid','partial') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `delivery_address` text COLLATE utf8mb4_unicode_ci,
  `delivery_date` date DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventory_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `quantity_change` int NOT NULL,
  `previous_quantity` int NOT NULL,
  `new_quantity` int NOT NULL,
  `reason` enum('sale','restock','adjustment','damage') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'content',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_visits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `session_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'desktop',
  `referrer_host` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visit_date` date NOT NULL,
  `visited_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `site_visits_path_index` (`path`),
  KEY `site_visits_session_hash_index` (`session_hash`),
  KEY `site_visits_visit_date_index` (`visit_date`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permission` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL,
  `permission_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permission_role_id_permission_id_unique` (`role_id`,`permission_id`),
  KEY `role_permission_permission_id_foreign` (`permission_id`)
) ENGINE=MyISAM AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_permission` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `permission_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_permission_user_id_permission_id_unique` (`user_id`,`permission_id`),
  KEY `user_permission_permission_id_foreign` (`permission_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

UPDATE `company_info` SET `logo` = 'images/brand/bekiabe-logo.png' WHERE `id` >= 1;

UPDATE `products` SET `image` = 'images/products/wheat-flour.jpg' WHERE `name` = 'Premium Wheat Flour' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Premium Wheat Flour', 'High-quality wheat flour ideal for breads, pastries, and all baking needs', 'Flour', 45, 'kg', 'images/products/wheat-flour.jpg', 5000, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Premium Wheat Flour');
UPDATE `products` SET `image` = 'images/products/fine-sugar.jpg' WHERE `name` = 'Fine Sugar' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Fine Sugar', 'Pure white granulated sugar for all food processing needs', 'Sweeteners', 55, 'kg', 'images/products/fine-sugar.jpg', 3000, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Fine Sugar');
UPDATE `products` SET `image` = 'images/products/cooking-oil.jpg' WHERE `name` = 'Cooking Oil' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Cooking Oil', 'Pure vegetable cooking oil for deep frying and food preparation', 'Oils', 120, 'liter', 'images/products/cooking-oil.jpg', 2000, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Cooking Oil');
UPDATE `products` SET `image` = 'images/products/dairy-butter.jpg' WHERE `name` = 'Butter' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Butter', 'Premium quality butter for baking and cooking', 'Dairy', 250, 'kg', 'images/products/dairy-butter.jpg', 1000, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Butter');
UPDATE `products` SET `image` = 'images/products/instant-yeast.jpg' WHERE `name` = 'Yeast' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Yeast', 'Instant dry yeast for professional baking', 'Baking Ingredients', 180, 'kg', 'images/products/instant-yeast.jpg', 500, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Yeast');
UPDATE `products` SET `image` = 'images/products/vanilla-powder-mix.jpg' WHERE `name` = 'Vanilla Essence' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Vanilla Essence', 'Natural vanilla extract for flavoring', 'Flavors', 350, 'liter', 'images/products/vanilla-powder-mix.jpg', 200, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Vanilla Essence');
UPDATE `products` SET `image` = 'images/products/baking-powder.jpg' WHERE `name` = 'Baking Powder' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Baking Powder', 'Double-acting baking powder for consistent results', 'Baking Ingredients', 95, 'kg', 'images/products/baking-powder.jpg', 800, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Baking Powder');
UPDATE `products` SET `image` = 'images/products/cocoa-powder.jpg' WHERE `name` = 'Cocoa Powder' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Cocoa Powder', 'Rich dark cocoa powder for chocolates and desserts', 'Baking Ingredients', 420, 'kg', 'images/products/cocoa-powder.jpg', 300, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Cocoa Powder');
UPDATE `products` SET `image` = 'images/products/vegetable-shortening.jpg' WHERE `name` = 'Margarine' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Margarine', 'Vegetable margarine for baking and spreading', 'Fats', 180, 'kg', 'images/products/vegetable-shortening.jpg', 1500, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Margarine');
UPDATE `products` SET `image` = 'images/products/food-coloring.jpg' WHERE `name` = 'Food Coloring' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Food Coloring', 'Professional liquid food coloring for cakes and pastries', 'Food Colors', 85, 'bottle', 'images/products/food-coloring.jpg', 500, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Food Coloring');
UPDATE `products` SET `image` = 'images/products/msg-foodcom.jpg' WHERE `name` = 'Monosodium Glutamate (MSG)' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Monosodium Glutamate (MSG)', 'Foodcom food-grade 25kg monosodium glutamate seasoning enhancer for industrial food processing', 'Seasonings', 210, 'kg', 'images/products/msg-foodcom.jpg', 1200, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Monosodium Glutamate (MSG)');
UPDATE `products` SET `image` = 'images/products/chocolate-bars.jpg' WHERE `name` = 'Couverture & Compound Chocolate' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Couverture & Compound Chocolate', 'Premium dark and milk chocolate blocks crafted for pastry glazes, ganache, and molding', 'Chocolate', 480, 'kg', 'images/products/chocolate-bars.jpg', 450, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Couverture & Compound Chocolate');
UPDATE `products` SET `image` = 'images/products/whipped-topping.jpg' WHERE `name` = 'Krem Şanti Whipped Topping' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Krem Şanti Whipped Topping', 'Commercial whipped cream topping mix delivering smooth texture and clean hold for cakes', 'Dairy & Toppings', 290, 'box', 'images/products/whipped-topping.jpg', 600, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Krem Şanti Whipped Topping');
UPDATE `products` SET `image` = 'images/products/fruit-flavour-liquids.jpg' WHERE `name` = 'Fruit Flavour Liquids' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Fruit Flavour Liquids', 'Concentrated pineapple, mango, and orange liquid flavourings for beverages and confectionery', 'Flavors', 390, 'liter', 'images/products/fruit-flavour-liquids.jpg', 350, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Fruit Flavour Liquids');
UPDATE `products` SET `image` = 'images/products/food-flavor-milk.jpg' WHERE `name` = 'Food Flavor (Milk Flavor)' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Food Flavor (Milk Flavor)', 'Concentrated dairy milk food flavoring liquid for biscuits, breads, and confectionery', 'Flavors', 340, 'liter', 'images/products/food-flavor-milk.jpg', 300, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Food Flavor (Milk Flavor)');
UPDATE `products` SET `image` = 'images/products/vegetable-shortening.jpg' WHERE `name` = 'Vegetable Shortening' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Vegetable Shortening', 'Refined commercial vegetable shortening adding richness and tenderness to baked goods', 'Fats', 195, 'kg', 'images/products/vegetable-shortening.jpg', 1100, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Vegetable Shortening');
UPDATE `products` SET `image` = 'images/products/omaar-tuna.jpg' WHERE `name` = 'Omaar Solid Light Meat Tuna' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Omaar Solid Light Meat Tuna', 'High-grade canned solid light meat tuna for hotel kitchens, salads, and catering', 'Pantry & Canned', 165, 'tin', 'images/products/omaar-tuna.jpg', 900, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Omaar Solid Light Meat Tuna');
UPDATE `products` SET `image` = 'images/products/custard-powder.jpg' WHERE `name` = 'Custard Powder' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Custard Powder', 'Smooth instant custard powder for pastry fillings, tarts, and warm desserts', 'Baking Ingredients', 140, 'kg', 'images/products/custard-powder.jpg', 700, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Custard Powder');
UPDATE `products` SET `image` = 'images/products/dessert-syrups.jpg' WHERE `name` = 'Mr. Kool Dessert Syrups' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Mr. Kool Dessert Syrups', 'Chocolate, strawberry, and caramel topping syrups for cafés, ice cream, and pastries', 'Syrups & Sauces', 175, 'bottle', 'images/products/dessert-syrups.jpg', 650, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Mr. Kool Dessert Syrups');
UPDATE `products` SET `image` = 'images/products/lato-milk-powder.jpg' WHERE `name` = 'Lato Milk Full Cream Powder' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Lato Milk Full Cream Powder', 'Spray-dried instant full cream milk powder for bakeries, cafés, and food manufacturing', 'Dairy', 460, 'kg', 'images/products/lato-milk-powder.jpg', 1400, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Lato Milk Full Cream Powder');
UPDATE `products` SET `image` = 'images/products/quaker-white-oats.jpg' WHERE `name` = 'Quaker White Oats' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Quaker White Oats', 'Wholesome rolled white oats for hotel breakfast buffets, bakery granola, and catering', 'Grains & Cereals', 155, 'tin', 'images/products/quaker-white-oats.jpg', 750, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Quaker White Oats');
UPDATE `products` SET `image` = 'images/products/tomato-ketchup.jpg' WHERE `name` = 'Tomato Ketchup (Bulk & Retail)' AND (`image` IS NULL OR `image` = '' OR `image` NOT LIKE 'images/products/%');
INSERT INTO `products` (`name`, `description`, `category`, `price`, `unit`, `image`, `stock_quantity`, `is_active`, `created_at`, `updated_at`) SELECT 'Tomato Ketchup (Bulk & Retail)', 'Rich tomato ketchup available in foodservice and table formats for restaurants and cafés', 'Syrups & Sauces', 130, 'bottle', 'images/products/tomato-ketchup.jpg', 850, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Tomato Ketchup (Bulk & Retail)');

UPDATE `partners` SET `logo` = 'images/partners/zions-pastry.jpg', `description` = 'Crafting memorable cakes and pastries with a touch of love and pure cocoa' WHERE `name` = 'Zions Pastry';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Zions Pastry', 'Crafting memorable cakes and pastries with a touch of love and pure cocoa', 'images/partners/zions-pastry.jpg', 'Addis Ababa, Ethiopia', 'bakery', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Zions Pastry');
UPDATE `partners` SET `logo` = 'images/partners/occasion-pastry.jpg', `description` = 'Celebration cakes, layered pastries, and café hospitality in Addis Ababa' WHERE `name` = 'Occasion Café';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Occasion Café', 'Celebration cakes, layered pastries, and café hospitality in Addis Ababa', 'images/partners/occasion-pastry.jpg', 'Addis Ababa, Ethiopia', 'cafe', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Occasion Café');
UPDATE `partners` SET `logo` = 'images/partners/goldetulip-hotel.svg', `description` = 'Luxury hotel dining kitchens across Addis Ababa' WHERE `name` = 'Goldetulip Hotel';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Goldetulip Hotel', 'Luxury hotel dining kitchens across Addis Ababa', 'images/partners/goldetulip-hotel.svg', 'Addis Ababa, Ethiopia', 'hotel', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Goldetulip Hotel');
UPDATE `partners` SET `logo` = 'images/partners/stayeasy-plus.jpg', `description` = 'Trusted hospitality comfort supported by dependable breakfast and kitchen supply' WHERE `name` = 'Stay Easy Hotel';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Stay Easy Hotel', 'Trusted hospitality comfort supported by dependable breakfast and kitchen supply', 'images/partners/stayeasy-plus.jpg', 'Addis Ababa, Ethiopia', 'hotel', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Stay Easy Hotel');
UPDATE `partners` SET `logo` = 'images/partners/milk-and-honey.jpg', `description` = 'Warm café favorite known for milk-based drinks, sweets, and fresh counter bakes' WHERE `name` = 'Milk and Honey Cafe';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Milk and Honey Cafe', 'Warm café favorite known for milk-based drinks, sweets, and fresh counter bakes', 'images/partners/milk-and-honey.jpg', 'Addis Ababa, Ethiopia', 'cafe', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Milk and Honey Cafe');
UPDATE `partners` SET `logo` = 'images/partners/sami-cafe.svg', `description` = 'Welcoming café serving fresh pastries and specialty beverages' WHERE `name` = 'Sami Cafe';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Sami Cafe', 'Welcoming café serving fresh pastries and specialty beverages', 'images/partners/sami-cafe.svg', 'Addis Ababa, Ethiopia', 'cafe', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Sami Cafe');
UPDATE `partners` SET `logo` = 'images/partners/caravan-cafe.svg', `description` = 'Modern specialty coffeehouse and pastry kitchen' WHERE `name` = 'Caravan Cafe';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Caravan Cafe', 'Modern specialty coffeehouse and pastry kitchen', 'images/partners/caravan-cafe.svg', 'Addis Ababa, Ethiopia', 'cafe', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Caravan Cafe');
UPDATE `partners` SET `logo` = 'images/partners/taem-bakery.svg', `description` = 'Neighborhood artisanal bakery producing fresh daily breads and rolls' WHERE `name` = 'Taem Bakery';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Taem Bakery', 'Neighborhood artisanal bakery producing fresh daily breads and rolls', 'images/partners/taem-bakery.svg', 'Addis Ababa, Ethiopia', 'bakery', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Taem Bakery');
UPDATE `partners` SET `logo` = 'images/partners/kaldis-coffee.jpg', `description` = 'Ethiopia\'s signature coffeehouse group relying on fine dairy, cocoa, and pastry ingredients' WHERE `name` = 'Kaldi\'s Coffee';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Kaldi\'s Coffee', 'Ethiopia\'s signature coffeehouse group relying on fine dairy, cocoa, and pastry ingredients', 'images/partners/kaldis-coffee.jpg', 'Addis Ababa, Ethiopia', 'cafe', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Kaldi\'s Coffee');
UPDATE `partners` SET `logo` = 'images/partners/haile-grand.jpg', `description` = 'Landmark hospitality destination sourcing culinary oils, dairy, and bakery staples' WHERE `name` = 'Haile Grand Addis Ababa';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Haile Grand Addis Ababa', 'Landmark hospitality destination sourcing culinary oils, dairy, and bakery staples', 'images/partners/haile-grand.jpg', 'Addis Ababa, Ethiopia', 'hotel', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Haile Grand Addis Ababa');
UPDATE `partners` SET `logo` = 'images/partners/addis-catering.jpg', `description` = 'Large-scale culinary & airline catering kitchens trusted for consistent bulk food supply' WHERE `name` = 'Addis International Catering';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Addis International Catering', 'Large-scale culinary & airline catering kitchens trusted for consistent bulk food supply', 'images/partners/addis-catering.jpg', 'Addis Ababa, Ethiopia', 'restaurant', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Addis International Catering');
UPDATE `partners` SET `logo` = 'images/partners/tabor-bakery.jpg', `description` = 'High-volume bakery and cake kitchen crafting daily breads, sponges, and pastries' WHERE `name` = 'Tabor Bakery & Cake';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Tabor Bakery & Cake', 'High-volume bakery and cake kitchen crafting daily breads, sponges, and pastries', 'images/partners/tabor-bakery.jpg', 'Addis Ababa, Ethiopia', 'bakery', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Tabor Bakery & Cake');
UPDATE `partners` SET `logo` = 'images/partners/hi-soul.jpg', `description` = 'Artisan viennoiserie & croissant house baking with selected pastry butter and flours' WHERE `name` = 'Hi Soul Bakery & Croissant';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Hi Soul Bakery & Croissant', 'Artisan viennoiserie & croissant house baking with selected pastry butter and flours', 'images/partners/hi-soul.jpg', 'Addis Ababa, Ethiopia', 'bakery', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Hi Soul Bakery & Croissant');
UPDATE `partners` SET `logo` = 'images/partners/feresula-cafe.jpg', `description` = 'Modern neighborhood café & dining kitchen serving fresh daily plates and coffee' WHERE `name` = 'Feresula Café & Restaurant';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Feresula Café & Restaurant', 'Modern neighborhood café & dining kitchen serving fresh daily plates and coffee', 'images/partners/feresula-cafe.jpg', 'Addis Ababa, Ethiopia', 'cafe', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Feresula Café & Restaurant');
UPDATE `partners` SET `logo` = 'images/partners/chanoly-noodle.jpg', `description` = 'Fast-casual culinary kitchens serving hot noodle dishes with essential seasonings and oils' WHERE `name` = 'Chanoly Noodle';
INSERT INTO `partners` (`name`, `description`, `logo`, `address`, `type`, `website`, `is_active`, `created_at`, `updated_at`) SELECT 'Chanoly Noodle', 'Fast-casual culinary kitchens serving hot noodle dishes with essential seasonings and oils', 'images/partners/chanoly-noodle.jpg', 'Addis Ababa, Ethiopia', 'restaurant', NULL, 1, NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `partners` WHERE `name` = 'Chanoly Noodle');

INSERT INTO `roles` (`id`, `name`, `display_name`, `description`, `is_system`, `created_at`, `updated_at`) VALUES (1, 'admin', 'Administrator', 'Unrestricted master administrative control across all catalog, operations, SEO, users, roles, and system settings.', 1, NOW(), NOW()) ON DUPLICATE KEY UPDATE `display_name` = VALUES(`display_name`), `description` = VALUES(`description`), `is_system` = VALUES(`is_system`);
INSERT INTO `roles` (`id`, `name`, `display_name`, `description`, `is_system`, `created_at`, `updated_at`) VALUES (2, 'manager', 'Manager', 'Operational authority to manage products, wholesale orders, partners, customer inquiries, public content, and SEO.', 1, NOW(), NOW()) ON DUPLICATE KEY UPDATE `display_name` = VALUES(`display_name`), `description` = VALUES(`description`), `is_system` = VALUES(`is_system`);
INSERT INTO `roles` (`id`, `name`, `display_name`, `description`, `is_system`, `created_at`, `updated_at`) VALUES (3, 'user', 'Standard User', 'Day-to-day staff access to check overview, browse products, record wholesale orders, and follow up on customer inquiries.', 1, NOW(), NOW()) ON DUPLICATE KEY UPDATE `display_name` = VALUES(`display_name`), `description` = VALUES(`description`), `is_system` = VALUES(`is_system`);

INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (1, 'dashboard.overview', 'View Admin Overview', 'Dashboard & Overview', 'Access the ICT-Portal welcome and brand overview page.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (2, 'dashboard.analytics', 'View Operations Analytics', 'Dashboard & Overview', 'View live KPIs, revenue, inventory watchlist, and breakdowns.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (3, 'products.view', 'View Products Catalog', 'Catalog & Inventory', 'Browse wholesale products, pricing, and stock quantities.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (4, 'products.create', 'Create New Products', 'Catalog & Inventory', 'Add new food ingredients and initial warehouse stock.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (5, 'products.edit', 'Edit Products & Pricing', 'Catalog & Inventory', 'Update product pricing, descriptions, stock, and photos.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (6, 'products.delete', 'Delete Products', 'Catalog & Inventory', 'Remove products permanently from the wholesale catalog.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (7, 'services.manage', 'Manage Commercial Services', 'Catalog & Inventory', 'Create, edit, toggle, and remove company service lines.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (8, 'orders.view', 'View Wholesale Orders', 'Wholesale Orders', 'Inspect customer B2B orders, line items, and totals.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (9, 'orders.create', 'Record Wholesale Orders', 'Wholesale Orders', 'Create orders and deduct product stock automatically.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (10, 'orders.update_status', 'Update Order & Payment Status', 'Wholesale Orders', 'Advance fulfillment stages and record payment status.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (11, 'inquiries.view', 'View Customer Inquiries', 'Partners & Inquiries', 'Read incoming quote requests and public messages.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (12, 'inquiries.update', 'Update Inquiry Status', 'Partners & Inquiries', 'Move inquiries between pending, processing, and completed.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (13, 'inquiries.delete', 'Delete Inquiries', 'Partners & Inquiries', 'Remove closed or spam inquiry submissions.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (14, 'partners.view', 'View Partners Directory', 'Partners & Inquiries', 'View hospitality, bakery, and café partners list.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (15, 'partners.manage', 'Manage Partners & Logos', 'Partners & Inquiries', 'Create, update, toggle visibility, and upload partner logos.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (16, 'content.manage', 'Edit Public Site Content & Slides', 'Public Site & SEO', 'Edit hero copy, slideshow photos, sections, and footer credits.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (17, 'seo.manage', 'Manage SEO & Search Metadata', 'Public Site & SEO', 'Configure SEO titles, meta descriptions, robots, and OG images.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (18, 'settings.company', 'Edit Company Profile & Org Chart', 'Public Site & SEO', 'Update company identity, contact desk info, and hierarchy.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (19, 'users.view', 'View System Users', 'Access Control', 'Browse user accounts, departments, and status.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (20, 'users.create', 'Create New Users', 'Access Control', 'Provision staff, manager, or admin portal accounts.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (21, 'users.edit', 'Edit Users, Roles & Reset Passwords', 'Access Control', 'Modify user details, assign roles/permissions, and reset passwords.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (22, 'users.delete', 'Delete Users', 'Access Control', 'Delete non-self user accounts from the system.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (23, 'roles.view', 'View Roles Registry', 'Access Control', 'Inspect configured roles and attached permission counts.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (24, 'roles.manage', 'Create & Edit Role Permissions', 'Access Control', 'Create custom roles and adjust permission matrices.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (25, 'permissions.view', 'View System Permissions Registry', 'Access Control', 'Inspect all defined granular permissions across modules.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);
INSERT INTO `permissions` (`id`, `name`, `label`, `category`, `description`, `created_at`, `updated_at`) VALUES (26, 'analytics.google', 'View & Configure Google Analytics', 'Dashboard & Overview', 'Configure GA4 Measurement ID, GTM tag, and inspect live site traffic.', NOW(), NOW()) ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `category` = VALUES(`category`), `description` = VALUES(`description`);

INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 1);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 2);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 3);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 4);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 5);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 6);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 7);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 8);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 9);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 10);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 11);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 12);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 13);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 14);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 15);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 16);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 17);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 18);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 19);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 20);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 21);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 22);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 23);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 24);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 25);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (1, 26);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 1);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 2);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 3);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 4);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 5);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 7);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 8);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 9);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 10);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 11);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 12);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 14);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 15);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 16);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 17);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 18);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 19);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 23);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 25);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (2, 26);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 1);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 2);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 3);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 8);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 9);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 11);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 12);
INSERT IGNORE INTO `role_permission` (`role_id`, `permission_id`) VALUES (3, 14);

INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_headline', 'Premium Food Ingredients for Ethiopian Industry', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_subtitle', 'Standing beside Ethiopia’s bakers, hotel chefs, café owners, and food makers—delivering honest, consistent ingredients every morning.', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_primary_cta', 'Explore Our Ingredients', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_secondary_cta', 'Speak With Our Team', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_slide_1', 'images/hero/hero-slide-1.jpg', 'media', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_slide_2', 'images/hero/hero-slide-2.jpg', 'media', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_slide_3', 'images/hero/hero-slide-3.jpg', 'media', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_slide_1_caption', 'Baked Fresh Across Ethiopia', 'media', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_slide_2_caption', 'Selected Cocoa, Oils & Dairy', 'media', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('hero_slide_3_caption', 'Delivered Fresh From Addis Ababa', 'media', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_products_kicker', 'From Our Shelves', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_products_title', 'Everyday Kitchen Favorites', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_products_subtitle', 'Handpicked essentials trusted by pastry chefs and commercial kitchens across Addis Ababa.', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_services_kicker', 'How We Work With You', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_services_title', 'More Than Delivery—A Steady Hand', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_partners_kicker', 'Our Community', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_partners_title', 'Kitchens & Hotels We Proudly Serve', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_cta_title', 'Planning Your Next Bake or Kitchen Order?', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_cta_body', 'Tell us what your team uses each week. Our local Addis Ababa desk will prepare clear wholesale pricing and sample options for you.', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('home_cta_button', 'Start a Conversation', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('footer_credit', 'Developed By F12 ICT Solution', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('footer_credit_url', '', 'content', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_title_suffix', 'Bekiabe Trading PLC — Wholesale Food Ingredients Ethiopia', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_meta_description', 'Bekiabe Trading PLC supplies premium wholesale food ingredients, bakery powders, cocoa, dairy, oils, and flavor extracts in Addis Ababa, Ethiopia. Peaceful Progress, Trusted Quality.', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_meta_keywords', 'Bekiabe Trading PLC, food ingredients Ethiopia, wholesale bakery ingredients Addis Ababa, cocoa powder Ethiopia, dairy butter wholesale Ethiopia, food flavors Ethiopia', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_robots', 'index, follow', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_og_image', 'images/hero/hero-slide-1.jpg', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_google_verification', '', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_ga_enabled', '1', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_ga_measurement_id', '', 'seo', NOW(), NOW());
INSERT IGNORE INTO `site_settings` (`key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('seo_gtm_id', '', 'seo', NOW(), NOW());

INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '0001_01_01_000000_create_users_table', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '0001_01_01_000000_create_users_table');
INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '0001_01_01_000001_create_cache_table', 2 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '0001_01_01_000001_create_cache_table');
INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '0001_01_01_000002_create_jobs_table', 3 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '0001_01_01_000002_create_jobs_table');
INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '2026_06_04_000001_create_bekiabe_tables', 3 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_06_04_000001_create_bekiabe_tables');
INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '2026_06_04_000002_add_remember_token_to_users_table', 4 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_06_04_000002_add_remember_token_to_users_table');
INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '2026_06_04_000003_create_site_settings_table', 5 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_06_04_000003_create_site_settings_table');
INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '2026_06_04_000004_create_rbac_tables', 6 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_06_04_000004_create_rbac_tables');
INSERT IGNORE INTO `migrations` (`migration`, `batch`) SELECT '2026_06_04_000005_create_site_visits_table', 7 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_06_04_000005_create_site_visits_table');

SET FOREIGN_KEY_CHECKS=1;
