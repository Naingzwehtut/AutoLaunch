-- AutoLaunch database: schema and demo data.
-- Fresh install: create a database (for example `ecommerce`), then import this file.
-- Upgrading an existing database instead? Run database/migrations/001_car_details_and_messages.sql.
--
-- Demo accounts (passwords are bcrypt-hashed below). Change or delete them before going live.
--   admin@autolaunch.test   AdminDemo#2026   (admin)
--   driver@autolaunch.test  DriverDemo#2026  (customer)

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `customer` (
  `customer_id` int NOT NULL AUTO_INCREMENT,
  `customer_fname` varchar(50) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `customer_pwd` varchar(100) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `customer_address` text NOT NULL,
  `customer_role` varchar(50) NOT NULL DEFAULT 'normal',
  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `customer_email` (`customer_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_catag` varchar(100) NOT NULL,
  `product_title` varchar(255) NOT NULL,
  `product_price` int NOT NULL,
  `product_desc` text NOT NULL,
  `product_date` varchar(50) NOT NULL,
  `product_img` text NOT NULL,
  `product_left` int NOT NULL DEFAULT 1,
  `product_author` varchar(100) NOT NULL DEFAULT '',
  `category_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `discounted_price` double(10,2) DEFAULT NULL,
  `image_1` varchar(255) NOT NULL DEFAULT '',
  `image_2` varchar(255) DEFAULT NULL,
  `brand_name` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `year` int DEFAULT NULL,
  `mileage` int DEFAULT NULL,
  `fuel_type` varchar(30) DEFAULT NULL,
  `transmission` varchar(30) DEFAULT NULL,
  `body_type` varchar(30) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` binary(1) DEFAULT '1',
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) NOT NULL,
  `product_price` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `user_id` int NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `settings` (
  `website_name` varchar(60) NOT NULL,
  `website_logo` varchar(255) NOT NULL,
  `website_footer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

INSERT INTO `settings` (`website_name`, `website_logo`, `website_footer`) VALUES
('AutoLaunch', 'logo.png', 'Quality new and pre-owned cars, inspected and ready to drive.');

INSERT INTO `customer` (`customer_id`, `customer_fname`, `customer_email`, `customer_pwd`, `customer_phone`, `customer_address`, `customer_role`) VALUES
(1, 'AutoLaunch Admin', 'admin@autolaunch.test', '$2y$10$b.Ecgr6WpC2m7HRLsDUpEuJqE4EIA9AX./4uHexHI6VGy3ZEulsUO', '0800000000', 'Pathum Thani, Thailand', 'admin'),
(2, 'Demo Driver', 'driver@autolaunch.test', '$2y$10$M6fV4iR1ACvNHdfE.6rRxeYGqJ8GHoNuQ8cw1oLVCJFb0jsfzftJO', '0811111111', 'Bangkok, Thailand', 'normal');

INSERT INTO `products` (`product_id`, `product_catag`, `product_title`, `product_price`, `product_desc`, `product_date`, `product_img`, `product_left`, `product_author`, `discounted_price`, `image_1`, `brand_name`, `model`, `year`, `mileage`, `fuel_type`, `transmission`, `body_type`, `color`, `status`) VALUES
(1, 'bmw', 'BMW 520i M Sport', 61900, 'The new-generation 5 Series pairs a quiet, roomy cabin with a curved display and the full suite of driver assistance. M Sport styling, adaptive LED lights and a 2.0-litre turbo that is smooth around town and relaxed on the motorway.', '26,11,2026', '679590d620abf0.53663427.jpg', 3, 'Admin', 64500, '679590d620abf0.53663427.jpg', 'BMW', '5 Series', 2024, 0, 'Petrol', 'Automatic', 'Sedan', 'Phytonic Blue', 1),
(2, 'bmw', 'BMW 320i Sport', 44900, 'The benchmark sports sedan: precise steering, a balanced chassis and an efficient turbo engine. One owner, full BMW service history and the remainder of the manufacturer warranty.', '26,11,2026', '67959b859cfd36.09056938.jpg', 4, 'Admin', NULL, '67959b859cfd36.09056938.jpg', 'BMW', '3 Series', 2023, 12500, 'Petrol', 'Automatic', 'Sedan', 'Mineral White', 1),
(3, 'bmw', 'BMW M3 Competition', 89500, '510 hp twin-turbo straight-six, M xDrive and carbon bucket seats. A track-capable car you can still use every day.', '26,11,2026', 'bmwm3.jpg', 1, 'Admin', 94000, 'bmwm3.jpg', 'BMW', 'M3', 2023, 6800, 'Petrol', 'Automatic', 'Sedan', 'Alpine White', 1),
(4, 'bmw', 'BMW X3 xDrive30e', 52400, 'A plug-in hybrid X3 with around 50 km of electric range for daily commuting and all-wheel drive for the weekend. Panoramic roof and heated seats.', '26,11,2026', 'bmwx3.png', 2, 'Admin', NULL, 'bmwx3.png', 'BMW', 'X3', 2023, 9800, 'Hybrid', 'Automatic', 'SUV', 'Skyscraper Grey', 1),
(5, 'bmw', 'BMW X5 xDrive40i', 78900, 'The X5 combines a commanding driving position with genuine luxury. Air suspension, a 3.0-litre straight-six and room for the whole family.', '26,11,2026', 'bmwx5.jpg', 2, 'Admin', 82000, 'bmwx5.jpg', 'BMW', 'X5', 2024, 0, 'Petrol', 'Automatic', 'SUV', 'Mineral White', 1),
(6, 'bmw', 'BMW X7 xDrive40i', 96500, 'BMW''s flagship seven-seat SUV with executive-class comfort in all three rows, sky lounge panoramic roof and Bowers & Wilkins sound.', '26,11,2026', 'bmwx7.jpeg', 1, 'Admin', NULL, 'bmwx7.jpeg', 'BMW', 'X7', 2024, 0, 'Petrol', 'Automatic', 'SUV', 'Brooklyn Grey', 1),
(7, 'bmw', 'BMW Z4 sDrive30i', 48900, 'A two-seat roadster with a 10-second electric soft top. Rear-wheel drive and a free-revving turbo four make every drive feel like an occasion.', '26,11,2026', 'z4.jpeg', 1, 'Admin', 51500, 'z4.jpeg', 'BMW', 'Z4', 2022, 15200, 'Petrol', 'Automatic', 'Convertible', 'Alpine White', 1),
(8, 'mercedes', 'Mercedes-Benz A 200 AMG Line', 38900, 'Compact luxury with the MBUX widescreen cockpit and natural voice control. AMG Line body styling and sports seats.', '26,11,2026', '679795f5c08f04.26627218.jpg', 3, 'Admin', NULL, '679795f5c08f04.26627218.jpg', 'Mercedes-Benz', 'A-Class', 2023, 8400, 'Petrol', 'Automatic', 'Hatchback', 'Iridium Silver', 1),
(9, 'mercedes', 'Mercedes-Benz C 220 d Avantgarde', 49900, 'Refined, frugal and beautifully finished. The C 220 d returns excellent economy on long trips and comes with ambient lighting and a 12.3-inch driver display.', '26,11,2026', '6797966d6b4f48.02659518.jpg', 2, 'Admin', 52900, '6797966d6b4f48.02659518.jpg', 'Mercedes-Benz', 'C-Class', 2023, 11300, 'Diesel', 'Automatic', 'Sedan', 'Obsidian Black', 1),
(10, 'mercedes', 'Mercedes-Benz C 350 e AMG Dynamic', 58900, 'A plug-in hybrid C-Class with over 100 km of electric range, AMG styling and fast DC charging.', '26,11,2026', '6797989656f521.53868253.jpg', 2, 'Admin', NULL, '6797989656f521.53868253.jpg', 'Mercedes-Benz', 'C-Class', 2024, 0, 'Hybrid', 'Automatic', 'Sedan', 'Polar White', 1),
(11, 'mercedes', 'Mercedes-Benz EQE 350 4MATIC SUV', 84900, 'An all-electric luxury SUV with dual motors, rear-axle steering and a whisper-quiet cabin. Up to 540 km of range.', '26,11,2026', '679798fc3428b5.67572754.jpg', 1, 'Admin', 89900, '679798fc3428b5.67572754.jpg', 'Mercedes-Benz', 'EQE SUV', 2024, 0, 'Electric', 'Automatic', 'SUV', 'Emerald Green', 1),
(12, 'mercedes', 'Mercedes-Benz GLC 350 e 4MATIC', 69900, 'The best-selling Mercedes SUV as a plug-in hybrid: electric for the school run, petrol for the road trip, 4MATIC all year round.', '26,11,2026', '679799395fe9a3.69434280.jpg', 2, 'Admin', NULL, '679799395fe9a3.69434280.jpg', 'Mercedes-Benz', 'GLC', 2024, 0, 'Hybrid', 'Automatic', 'SUV', 'Graphite Grey', 1),
(13, 'mercedes', 'Mercedes-Benz EQE 300', 67500, 'A long-range electric executive sedan with a slippery, quiet body and the Hyperscreen-ready MBUX interior.', '26,11,2026', '67979968af9f01.73000604.jpg', 1, 'Admin', 72000, '67979968af9f01.73000604.jpg', 'Mercedes-Benz', 'EQE', 2023, 7200, 'Electric', 'Automatic', 'Sedan', 'Alpine Grey', 1),
(14, 'mercedes', 'Mercedes-Benz CLE 300 4MATIC Coupe', 64900, 'Long, low and elegant. The CLE Coupe blends grand-touring comfort with 4MATIC grip and a beautifully crafted cabin.', '26,11,2026', '6797999fb39d20.66955239.jpg', 1, 'Admin', NULL, '6797999fb39d20.66955239.jpg', 'Mercedes-Benz', 'CLE Coupe', 2024, 0, 'Petrol', 'Automatic', 'Coupe', 'Obsidian Black', 1),
(15, 'toyota', 'Toyota Yaris 1.2 Sport', 18900, 'Easy to park, cheap to run and great fun in town. Toyota Safety Sense, Apple CarPlay and Android Auto as standard.', '26,11,2026', '67959897b164c2.97391743.jpg', 5, 'Admin', NULL, '67959897b164c2.97391743.jpg', 'Toyota', 'Yaris', 2023, 9100, 'Petrol', 'Automatic', 'Hatchback', 'Orange Metallic', 1),
(16, 'toyota', 'Toyota Urban Cruiser', 24900, 'A compact SUV with a high seating position, generous boot and a long list of standard safety equipment.', '26,11,2026', 'photo_10_2025-01-26_04-15-09.jpg', 3, 'Admin', NULL, 'photo_10_2025-01-26_04-15-09.jpg', 'Toyota', 'Urban Cruiser', 2024, 0, 'Petrol', 'Automatic', 'SUV', 'Pearl White', 1),
(17, 'toyota', 'Toyota Yaris Cross Hybrid', 27900, 'Self-charging hybrid efficiency in a small SUV body. Smooth in traffic and very light on fuel.', '26,11,2026', 'photo_11_2025-01-26_04-15-09.jpg', 4, 'Admin', 29500, 'photo_11_2025-01-26_04-15-09.jpg', 'Toyota', 'Yaris Cross', 2023, 7600, 'Hybrid', 'Automatic', 'SUV', 'Deep Blue', 1),
(18, 'toyota', 'Toyota Hilux Revo Prerunner', 36500, 'The legendary Hilux: tough, reliable and ready for work or adventure. 2.8 diesel with a 3.5-tonne towing capacity.', '26,11,2026', 'photo_12_2025-01-26_04-15-09.jpg', 3, 'Admin', NULL, 'photo_12_2025-01-26_04-15-09.jpg', 'Toyota', 'Hilux', 2023, 14800, 'Diesel', 'Automatic', 'Pickup', 'Silver Metallic', 1),
(19, 'toyota', 'Toyota Compact Cruiser EV', 39900, 'A boxy, characterful electric off-roader inspired by the classic Land Cruiser. Limited availability.', '26,11,2026', 'photo_1_2025-01-26_04-15-09.jpg', 1, 'Admin', NULL, 'photo_1_2025-01-26_04-15-09.jpg', 'Toyota', 'Compact Cruiser EV', 2025, 0, 'Electric', 'Automatic', 'SUV', 'Sky Blue', 1),
(20, 'toyota', 'Toyota Fortuner 2.8 Legender', 45900, 'Seven seats, proper four-wheel drive and a rugged ladder-frame chassis built to go anywhere.', '26,11,2026', 'photo_4_2025-01-26_04-15-09.jpg', 2, 'Admin', 47900, 'photo_4_2025-01-26_04-15-09.jpg', 'Toyota', 'Fortuner', 2023, 10200, 'Diesel', 'Automatic', 'SUV', 'Pearl White', 1),
(21, 'toyota', 'Toyota Corolla 1.8 Hybrid', 21900, 'A dependable, efficient sedan with a comfortable ride. Full service history and two keys.', '26,11,2026', 'photo_5_2025-01-26_04-15-09.jpg', 2, 'Admin', NULL, 'photo_5_2025-01-26_04-15-09.jpg', 'Toyota', 'Corolla', 2021, 38400, 'Hybrid', 'Automatic', 'Sedan', 'Celestite Grey', 1),
(22, 'toyota', 'Toyota Yaris Ativ', 19900, 'A roomy compact sedan with a big boot, low running costs and Toyota''s reputation for reliability.', '26,11,2026', 'photo_7_2025-01-26_04-15-09.jpg', 4, 'Admin', NULL, 'photo_7_2025-01-26_04-15-09.jpg', 'Toyota', 'Yaris Ativ', 2024, 0, 'Petrol', 'Automatic', 'Sedan', 'Red Mica', 1),
(23, 'toyota', 'Toyota Camry 2.5 Hybrid', 22500, 'Spacious and supremely comfortable, with a hybrid drivetrain that has proven itself over hundreds of thousands of kilometres.', '26,11,2026', 'photo_8_2025-01-26_04-15-09.jpg', 1, 'Admin', 24500, 'photo_8_2025-01-26_04-15-09.jpg', 'Toyota', 'Camry', 2018, 64200, 'Hybrid', 'Automatic', 'Sedan', 'Silver Metallic', 1),
(24, 'toyota', 'Toyota CrossOver EV Concept', 42900, 'A striking electric crossover with sharp styling and a fast-charging battery. Pre-orders open.', '26,11,2026', 'photo_9_2025-01-26_04-15-09.jpg', 1, 'Admin', NULL, 'photo_9_2025-01-26_04-15-09.jpg', 'Toyota', 'C-HR+', 2025, 0, 'Electric', 'Automatic', 'SUV', 'Emotional Red', 1),
(25, 'honda', 'Honda Civic 1.5 Turbo RS', 29900, 'Sharp to drive and well equipped. The Civic RS adds sports seats, a Bose sound system and LED headlights.', '26,11,2026', '679787045888e6.98218240.jpg', 3, 'Admin', NULL, '679787045888e6.98218240.jpg', 'Honda', 'Civic', 2023, 8800, 'Petrol', 'Automatic', 'Sedan', 'Rallye Red', 1),
(26, 'honda', 'Honda e:N1 Electric', 36900, 'Honda''s compact electric SUV: around 400 km of range, a 15.1-inch touchscreen and a quiet, comfortable ride.', '26,11,2026', '67979162f20694.40081832.jpg', 2, 'Admin', 38900, '67979162f20694.40081832.jpg', 'Honda', 'e:N1', 2024, 0, 'Electric', 'Automatic', 'SUV', 'Platinum White', 1),
(27, 'honda', 'Honda City 1.0 Turbo SV', 17900, 'A practical, efficient sedan with more rear legroom than many larger cars. Ideal first new car.', '26,11,2026', '679791bc23bfd2.11491270.jpg', 5, 'Admin', NULL, '679791bc23bfd2.11491270.jpg', 'Honda', 'City', 2023, 5400, 'Petrol', 'Automatic', 'Sedan', 'Meteoroid Blue', 1),
(28, 'honda', 'Honda Civic Type R', 54900, 'The record-setting front-wheel-drive hot hatch. 329 hp, a six-speed manual and adaptive dampers.', '26,11,2026', '679792305ce560.00030266.jpg', 1, 'Admin', NULL, '679792305ce560.00030266.jpg', 'Honda', 'Civic Type R', 2024, 0, 'Petrol', 'Manual', 'Hatchback', 'Championship White', 1),
(29, 'honda', 'Honda Accord e:HEV', 41900, 'A smooth, efficient hybrid sedan with a spacious, premium cabin and Honda Sensing safety suite.', '26,11,2026', '679792725f9639.38300938.jpg', 2, 'Admin', 43900, '679792725f9639.38300938.jpg', 'Honda', 'Accord', 2024, 0, 'Hybrid', 'Automatic', 'Sedan', 'Crystal Black', 1),
(30, 'honda', 'Honda CR-V e:HEV AWD', 45900, 'The family SUV done right: huge cabin, frugal hybrid power and all-wheel drive.', '26,11,2026', '679792aa8b26f9.41405714.jpg', 3, 'Admin', NULL, '679792aa8b26f9.41405714.jpg', 'Honda', 'CR-V', 2024, 0, 'Hybrid', 'Automatic', 'SUV', 'Canyon River Blue', 1),
(31, 'honda', 'Honda WR-V RS', 21900, 'A compact SUV with a tough look, high ground clearance and a big boot for its size.', '26,11,2026', '679792dc397ca7.86753415.jpg', 4, 'Admin', NULL, '679792dc397ca7.86753415.jpg', 'Honda', 'WR-V', 2024, 0, 'Petrol', 'Automatic', 'SUV', 'Ignite Red', 1),
(32, 'honda', 'Honda BR-V Prestige', 23900, 'A seven-seat crossover MPV with flexible seating and Honda Sensing as standard.', '26,11,2026', '6797930ea8a616.60546875.jpg', 2, 'Admin', 24900, '6797930ea8a616.60546875.jpg', 'Honda', 'BR-V', 2023, 9700, 'Petrol', 'Automatic', 'MPV', 'Lunar Silver', 1),
(33, 'honda', 'Honda Odyssey Sport', 47900, 'Eight seats, sliding doors and a smooth V6. The most comfortable way to move a big family.', '26,11,2026', '6797934d343be5.62066303.jpg', 1, 'Admin', NULL, '6797934d343be5.62066303.jpg', 'Honda', 'Odyssey', 2023, 12100, 'Petrol', 'Automatic', 'MPV', 'Modern Steel', 1),
(34, 'suzuki', 'Suzuki Jimny 1.5 AllGrip Pro', 27900, 'Tiny, tough and full of character. Ladder chassis, low-range transfer box and real off-road ability.', '26,11,2026', '67979383a54ac2.85725012.jpg', 2, 'Admin', NULL, '67979383a54ac2.85725012.jpg', 'Suzuki', 'Jimny', 2023, 6400, 'Petrol', 'Manual', 'SUV', 'Jungle Green', 1),
(35, 'suzuki', 'Suzuki Swift 1.2 GLX', 16900, 'Light, nimble and economical. The new Swift is one of the most fun small cars on sale.', '26,11,2026', '679793b4f378e6.78974002.jpg', 5, 'Admin', NULL, '679793b4f378e6.78974002.jpg', 'Suzuki', 'Swift', 2024, 0, 'Petrol', 'Manual', 'Hatchback', 'Burning Red', 1),
(36, 'suzuki', 'Suzuki XL7 Alpha', 20900, 'A seven-seat crossover with SUV styling and MPV practicality.', '26,11,2026', '679793e42b5d89.51445436.jpg', 3, 'Admin', 21900, '679793e42b5d89.51445436.jpg', 'Suzuki', 'XL7', 2023, 11800, 'Petrol', 'Automatic', 'MPV', 'Rugged Khaki', 1),
(37, 'suzuki', 'Suzuki Celerio GL', 11900, 'Affordable, efficient and easy to drive. A great city car.', '26,11,2026', '6797943d6c2210.30983247.jpg', 6, 'Admin', NULL, '6797943d6c2210.30983247.jpg', 'Suzuki', 'Celerio', 2023, 7300, 'Petrol', 'Manual', 'Hatchback', 'Pure White', 1),
(38, 'suzuki', 'Suzuki Ertiga Hybrid', 19900, 'Seven seats and mild-hybrid efficiency at a very sensible price.', '26,11,2026', '6797947a071f60.11850964.jpg', 4, 'Admin', NULL, '6797947a071f60.11850964.jpg', 'Suzuki', 'Ertiga', 2024, 0, 'Hybrid', 'Automatic', 'MPV', 'Auburn Red', 1),
(39, 'suzuki', 'Suzuki Vitara 1.4 Boosterjet AllGrip', 26900, 'A compact SUV with a punchy turbo engine and capable AllGrip four-wheel drive.', '26,11,2026', '679794b035b0a4.28790981.jpg', 2, 'Admin', NULL, '679794b035b0a4.28790981.jpg', 'Suzuki', 'Vitara', 2023, 10100, 'Hybrid', 'Automatic', 'SUV', 'Cool White', 1),
(40, 'suzuki', 'Suzuki Fronx 1.0 Turbo', 20500, 'A stylish coupe-SUV with a lively turbo engine and a well-equipped cabin.', '26,11,2026', '679794f952e797.09954471.jpg', 3, 'Admin', 21500, '679794f952e797.09954471.jpg', 'Suzuki', 'Fronx', 2024, 0, 'Petrol', 'Automatic', 'SUV', 'Celestial Blue', 1),
(41, 'suzuki', 'Suzuki Dzire ZXi', 14900, 'A compact sedan with a big boot and excellent fuel economy.', '26,11,2026', '679795514989e5.38662973.jpg', 5, 'Admin', NULL, '679795514989e5.38662973.jpg', 'Suzuki', 'Dzire', 2024, 0, 'Petrol', 'Manual', 'Sedan', 'Nexa Blue', 1);
