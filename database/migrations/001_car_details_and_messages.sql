-- Upgrade an existing AutoLaunch database for the redesigned site.
-- Run once, for example in phpMyAdmin: select your database (e.g. `ecommerce`), open the SQL tab, paste and run.
-- Back up the database first.

-- Extra car details shown on the listing and detail pages. All optional.
ALTER TABLE `products`
  ADD COLUMN `mileage` int DEFAULT NULL,
  ADD COLUMN `fuel_type` varchar(30) DEFAULT NULL,
  ADD COLUMN `transmission` varchar(30) DEFAULT NULL,
  ADD COLUMN `body_type` varchar(30) DEFAULT NULL,
  ADD COLUMN `color` varchar(50) DEFAULT NULL;

-- Messages from the contact form and "Book a test drive" buttons.
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `product_id` int DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Uploaded file names are longer now (car_<random>.jpg).
ALTER TABLE `products` MODIFY `image_1` varchar(255) NOT NULL DEFAULT '';
ALTER TABLE `settings` MODIFY `website_logo` varchar(255) NOT NULL;
