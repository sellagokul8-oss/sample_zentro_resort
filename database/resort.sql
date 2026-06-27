CREATE DATABASE IF NOT EXISTS `zentro_resort`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `zentro_resort`;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------- ADMINS ----------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('superadmin','manager','staff') NOT NULL DEFAULT 'manager',
  `avatar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_admin_email` (`email`)
) ENGINE=InnoDB;

-- ---------- USERS ----------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE,
  `password` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `country` VARCHAR(80) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `google_id` VARCHAR(120) DEFAULT NULL,
  `provider` ENUM('local','google') NOT NULL DEFAULT 'local',
  `loyalty_points` INT NOT NULL DEFAULT 0,
  `referral_code` VARCHAR(20) DEFAULT NULL UNIQUE,
  `referred_by` INT DEFAULT NULL,
  `reset_token` VARCHAR(120) DEFAULT NULL,
  `reset_expires` DATETIME DEFAULT NULL,
  `status` ENUM('active','blocked') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_user_email` (`email`),
  INDEX `idx_user_google` (`google_id`),
  FOREIGN KEY (`referred_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- ROOM CATEGORIES ----------
DROP TABLE IF EXISTS `room_categories`;
CREATE TABLE `room_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL UNIQUE,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- ROOMS ----------
DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(180) NOT NULL UNIQUE,
  `short_desc` VARCHAR(255) DEFAULT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `discount_price` DECIMAL(10,2) DEFAULT NULL,
  `capacity_adults` INT NOT NULL DEFAULT 2,
  `capacity_children` INT NOT NULL DEFAULT 1,
  `bed_type` VARCHAR(80) DEFAULT 'King',
  `size_sqft` INT DEFAULT 400,
  `amenities` TEXT,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `total_rooms` INT NOT NULL DEFAULT 5,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_room_slug` (`slug`),
  FOREIGN KEY (`category_id`) REFERENCES `room_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- ROOM IMAGES ----------
DROP TABLE IF EXISTS `room_images`;
CREATE TABLE `room_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `room_id` INT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `sort_order` INT DEFAULT 0,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- BOOKINGS ----------
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_code` VARCHAR(20) NOT NULL UNIQUE,
  `user_id` INT DEFAULT NULL,
  `room_id` INT NOT NULL,
  `guest_name` VARCHAR(160) NOT NULL,
  `guest_email` VARCHAR(160) NOT NULL,
  `guest_phone` VARCHAR(30) NOT NULL,
  `check_in` DATE NOT NULL,
  `check_out` DATE NOT NULL,
  `adults` INT NOT NULL DEFAULT 1,
  `children` INT NOT NULL DEFAULT 0,
  `nights` INT NOT NULL DEFAULT 1,
  `room_price` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `tax` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `discount` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `coupon_code` VARCHAR(40) DEFAULT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `special_request` TEXT,
  `payment_method` ENUM('razorpay','stripe','paypal','cash') NOT NULL DEFAULT 'cash',
  `payment_status` ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `booking_status` ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_booking_code` (`booking_code`),
  INDEX `idx_booking_dates` (`check_in`,`check_out`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- PAYMENTS ----------
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT NOT NULL,
  `transaction_id` VARCHAR(160) DEFAULT NULL,
  `gateway` ENUM('razorpay','stripe','paypal','cash') NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `currency` VARCHAR(8) NOT NULL DEFAULT 'INR',
  `status` ENUM('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
  `gateway_response` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- REVIEWS ----------
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `room_id` INT DEFAULT NULL,
  `name` VARCHAR(160) NOT NULL,
  `rating` TINYINT NOT NULL DEFAULT 5,
  `title` VARCHAR(200) DEFAULT NULL,
  `comment` TEXT NOT NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- GALLERY ----------
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(160) DEFAULT NULL,
  `category` ENUM('rooms','pool','restaurant','spa','nature','wedding','events') NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `featured` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_gallery_cat` (`category`)
) ENGINE=InnoDB;

-- ---------- OFFERS ----------
DROP TABLE IF EXISTS `offers`;
CREATE TABLE `offers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(200) NOT NULL UNIQUE,
  `description` TEXT,
  `image` VARCHAR(255) DEFAULT NULL,
  `coupon_code` VARCHAR(40) DEFAULT NULL,
  `discount_type` ENUM('percent','flat') NOT NULL DEFAULT 'percent',
  `discount_value` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `min_amount` DECIMAL(10,2) DEFAULT 0,
  `valid_from` DATE DEFAULT NULL,
  `valid_to` DATE DEFAULT NULL,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- ACTIVITIES ----------
DROP TABLE IF EXISTS `activities`;
CREATE TABLE `activities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `icon` VARCHAR(80) DEFAULT 'fa-leaf',
  `description` TEXT,
  `image` VARCHAR(255) DEFAULT NULL,
  `price` DECIMAL(10,2) DEFAULT 0,
  `status` ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- ---------- RESTAURANTS / MENUS ----------
DROP TABLE IF EXISTS `restaurants`;
CREATE TABLE `restaurants` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `cuisine` VARCHAR(80) DEFAULT NULL,
  `meal_type` ENUM('breakfast','lunch','dinner','buffet','dessert') NOT NULL DEFAULT 'lunch',
  `description` TEXT,
  `image` VARCHAR(255) DEFAULT NULL,
  `price` DECIMAL(10,2) DEFAULT 0,
  `status` ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- ---------- SPA SERVICES ----------
DROP TABLE IF EXISTS `spa_services`;
CREATE TABLE `spa_services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `icon` VARCHAR(80) DEFAULT 'fa-spa',
  `description` TEXT,
  `image` VARCHAR(255) DEFAULT NULL,
  `duration_min` INT DEFAULT 60,
  `price` DECIMAL(10,2) DEFAULT 0,
  `status` ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- ---------- NEWSLETTER ----------
DROP TABLE IF EXISTS `newsletter`;
CREATE TABLE `newsletter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(180) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- CONTACT MESSAGES ----------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `email` VARCHAR(180) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(200) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- WISHLIST ----------
DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `room_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_user_room` (`user_id`,`room_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- SETTINGS ----------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `key_name` VARCHAR(120) NOT NULL UNIQUE,
  `value` TEXT
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- SAMPLE DATA
-- =====================================================

-- Default admin (password: Admin@123)
INSERT INTO `admins` (`name`,`email`,`password`,`role`) VALUES
('Zentro Admin','admin@zentroresort.com','$2y$10$wH1pQp1Y4r0sQfH7uVbE4eXxJ2qO9rN8K4kBxXqYJoH9aZxKqQ5T2','superadmin');

-- Sample users (password: User@123)
INSERT INTO `users` (`name`,`email`,`password`,`phone`,`country`,`referral_code`) VALUES
('Aarav Sharma','aarav@example.com','$2y$10$wH1pQp1Y4r0sQfH7uVbE4eXxJ2qO9rN8K4kBxXqYJoH9aZxKqQ5T2','+919876543210','India','ZEN-AARAV1'),
('Sophia Lee','sophia@example.com','$2y$10$wH1pQp1Y4r0sQfH7uVbE4eXxJ2qO9rN8K4kBxXqYJoH9aZxKqQ5T2','+14155550199','USA','ZEN-SOPHIA1');

-- Room categories
INSERT INTO `room_categories` (`name`,`slug`,`description`) VALUES
('Rooms','rooms','Elegant rooms with modern luxury'),
('Suites','suites','Spacious suites with premium comforts'),
('Villas','villas','Private villas with exclusive amenities');

-- Rooms
INSERT INTO `rooms` (`category_id`,`name`,`slug`,`short_desc`,`description`,`price`,`discount_price`,`capacity_adults`,`capacity_children`,`bed_type`,`size_sqft`,`amenities`,`featured_image`,`total_rooms`) VALUES
(1,'Deluxe Room','deluxe-room','Modern comfort with garden view','A refined retreat with garden views, king bed and rainshower.',6500.00,5999.00,2,1,'King',420,'Wi-Fi,AC,LED TV,Mini Bar,Rainshower,Safe','assets/images/rooms/deluxe.jpg',6),
(1,'Premium Room','premium-room','Premium interiors with city view','Sophisticated interiors with curated furniture and city skyline.',8500.00,7999.00,2,1,'King',480,'Wi-Fi,AC,LED TV,Mini Bar,Bathtub,Lounge','assets/images/rooms/premium.jpg',5),
(1,'Executive Room','executive-room','Executive lounge access','Designed for the modern traveler with workspace and lounge.',10500.00,9499.00,2,1,'King',520,'Wi-Fi,AC,Workstation,Lounge Access,Espresso Machine','assets/images/rooms/executive.jpg',4),
(2,'Family Suite','family-suite','Two-bedroom family retreat','Two interconnected bedrooms with shared living space.',14500.00,12999.00,4,2,'King + Twin',850,'Wi-Fi,AC,Living Room,Kitchenette,2 Bathrooms','assets/images/rooms/family.jpg',3),
(3,'Ocean View Villa','ocean-view-villa','Panoramic ocean horizons','Floor-to-ceiling windows opening to the Arabian Sea.',22500.00,19999.00,2,2,'King',1100,'Private Deck,Plunge Pool,Butler,Outdoor Shower','assets/images/rooms/ocean-villa.jpg',3),
(3,'Private Pool Villa','private-pool-villa','Your own infinity pool','Sun-drenched villa with private infinity pool and pavilion.',28500.00,25999.00,2,2,'King',1400,'Infinity Pool,Garden,Butler,Outdoor Dining','assets/images/rooms/pool-villa.jpg',2),
(2,'Presidential Suite','presidential-suite','The pinnacle of indulgence','Top-floor flagship suite with panoramic views and chef on call.',45000.00,39999.00,4,2,'King + King',2200,'Private Elevator,Chef,Jacuzzi,Lounge,Library','assets/images/rooms/presidential.jpg',1);

-- Activities
INSERT INTO `activities` (`name`,`icon`,`description`,`image`,`price`) VALUES
('Swimming','fa-person-swimming','Infinity pool with horizon view','assets/images/activities/swimming.jpg',0),
('Boating','fa-sailboat','Sunset boat rides with refreshments','assets/images/activities/boating.jpg',1500),
('Cycling','fa-bicycle','Guided cycling along nature trails','assets/images/activities/cycling.jpg',500),
('Campfire','fa-fire','Evening campfire with live music','assets/images/activities/campfire.jpg',900),
('Nature Walk','fa-tree','Guided birdwatching & nature walks','assets/images/activities/nature-walk.jpg',0),
('Horse Riding','fa-horse','Equestrian sessions for all levels','assets/images/activities/horse.jpg',2000),
('Indoor Games','fa-chess','Pool, foosball, board games lounge','assets/images/activities/indoor.jpg',0),
('Outdoor Games','fa-volleyball','Beach volleyball, badminton, tennis','assets/images/activities/outdoor.jpg',0),
('Kids Zone','fa-child','Supervised play area with crafts','assets/images/activities/kids.jpg',0),
('BBQ Night','fa-drumstick-bite','Themed BBQ dinner by the pool','assets/images/activities/bbq.jpg',1800);

-- Spa services
INSERT INTO `spa_services` (`name`,`icon`,`description`,`image`,`duration_min`,`price`) VALUES
('Ayurvedic Massage','fa-leaf','Traditional Kerala Ayurvedic therapy','assets/images/spa/ayurvedic.jpg',90,4500),
('Aroma Therapy','fa-spa','Essential oil aroma massage','assets/images/spa/aroma.jpg',60,3500),
('Steam Bath','fa-hot-tub-person','Detoxifying herbal steam','assets/images/spa/steam.jpg',30,1500),
('Hot Stone Massage','fa-fire-flame-curved','Volcanic stones for deep relaxation','assets/images/spa/hotstone.jpg',75,5500),
('Jacuzzi','fa-bath','Private jacuzzi session','assets/images/spa/jacuzzi.jpg',45,2500),
('Yoga','fa-person-praying','Sunrise yoga by the pool','assets/images/spa/yoga.jpg',60,1200),
('Meditation','fa-om','Guided mindful meditation','assets/images/spa/meditation.jpg',45,1000);

-- Restaurant menu
INSERT INTO `restaurants` (`name`,`cuisine`,`meal_type`,`description`,`image`,`price`) VALUES
('Continental Breakfast','Continental','breakfast','Fresh juices, pastries, eggs your way','assets/images/restaurant/breakfast.jpg',850),
('South Indian Thali','South Indian','lunch','Authentic banana-leaf thali experience','assets/images/restaurant/south-indian.jpg',650),
('North Indian Buffet','North Indian','buffet','Live tandoor & curry bar','assets/images/restaurant/north-indian.jpg',1200),
('Sichuan Wok','Chinese','dinner','Wok-tossed Chinese specialties','assets/images/restaurant/chinese.jpg',950),
('Italian Pasta Bar','Italian','dinner','Hand-rolled pastas & wood-fired pizza','assets/images/restaurant/italian.jpg',1100),
('Seafood Grill','Seafood','dinner','Fresh catch grilled to perfection','assets/images/restaurant/seafood.jpg',1800),
('Chef Special — Tasting Menu','Modern Indian','dinner','7-course chef curated tasting','assets/images/restaurant/chef.jpg',2800),
('Patisserie Desserts','French','dessert','Hand-crafted French desserts','assets/images/restaurant/dessert.jpg',450);

-- Offers
INSERT INTO `offers` (`title`,`slug`,`description`,`image`,`coupon_code`,`discount_type`,`discount_value`,`min_amount`,`valid_from`,`valid_to`) VALUES
('Weekend Package','weekend-package','Special pricing for Fri-Sun stays','assets/images/offers/weekend.jpg','WEEKEND15','percent',15.00,5000,'2025-01-01','2026-12-31'),
('Family Package','family-package','Kids stay & dine free','assets/images/offers/family.jpg','FAMILY20','percent',20.00,10000,'2025-01-01','2026-12-31'),
('Corporate Package','corporate-package','Corporate retreats & conferences','assets/images/offers/corporate.jpg','CORP10','percent',10.00,15000,'2025-01-01','2026-12-31'),
('Honeymoon Package','honeymoon-package','Romantic 3N inclusive package','assets/images/offers/honeymoon.jpg','LOVE25','percent',25.00,12000,'2025-01-01','2026-12-31'),
('Festival Offer','festival-offer','Festive season escape','assets/images/offers/festival.jpg','FEST500','flat',500.00,3000,'2025-10-01','2026-01-15'),
('Seasonal Discount','seasonal-discount','Off-peak savings','assets/images/offers/seasonal.jpg','SEASON10','percent',10.00,4000,'2025-01-01','2026-12-31');

-- Gallery
INSERT INTO `gallery` (`title`,`category`,`image`,`featured`) VALUES
('Deluxe interior','rooms','assets/images/gallery/g1.jpg',1),
('Infinity pool','pool','assets/images/gallery/g2.jpg',1),
('Chef plating','restaurant','assets/images/gallery/g3.jpg',1),
('Spa pavilion','spa','assets/images/gallery/g4.jpg',1),
('Backwater sunset','nature','assets/images/gallery/g5.jpg',1),
('Wedding mandap','wedding','assets/images/gallery/g6.jpg',0),
('Live music night','events','assets/images/gallery/g7.jpg',0),
('Villa terrace','rooms','assets/images/gallery/g8.jpg',0);

-- Reviews
INSERT INTO `reviews` (`user_id`,`room_id`,`name`,`rating`,`title`,`comment`,`status`) VALUES
(1,1,'Aarav Sharma',5,'Exceptional stay','From check-in to check-out, the experience was flawless.','approved'),
(2,5,'Sophia Lee',5,'A dream villa','The ocean villa was beyond words. Will come back!','approved'),
(NULL,3,'Rohan Mehta',4,'Great executive room','Loved the lounge access and breakfast spread.','approved');

-- Settings
INSERT INTO `settings` (`key_name`,`value`) VALUES
('site_name','ZENTRO RESORT'),
('site_tagline','A Sanctuary of Modern Luxury'),
('contact_email','reservations@zentroresort.com'),
('contact_phone','+91 98765 43210'),
('whatsapp','+919876543210'),
('address','Coastal Highway, Marari Beach, Kerala, India 688549'),
('currency','INR'),
('tax_percent','12'),
('google_maps_embed','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3927.85!2d76.30!3d9.60!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1');

