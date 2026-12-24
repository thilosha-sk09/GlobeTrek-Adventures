-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 06, 2026 at 05:03 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `globetrek_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `accommodations`
--

DROP TABLE IF EXISTS `accommodations`;
CREATE TABLE IF NOT EXISTS `accommodations` (
  `accommodation_id` int NOT NULL AUTO_INCREMENT,
  `destination_id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `accommodation_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price_per_night` decimal(10,2) NOT NULL,
  `rating` decimal(2,1) DEFAULT '0.0',
  `amenities` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('available','unavailable') COLLATE utf8mb4_unicode_ci DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`accommodation_id`),
  KEY `destination_id` (`destination_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accommodations`
--

INSERT INTO `accommodations` (`accommodation_id`, `destination_id`, `name`, `accommodation_type`, `description`, `price_per_night`, `rating`, `amenities`, `image`, `status`, `created_at`) VALUES
(1, 1, 'Sigiriya Nature Resort', 'Resort', 'A peaceful stay surrounded by the natural beauty of Sigiriya, suitable for travellers exploring the cultural attractions of the area.', 18000.00, 4.5, 'Swimming Pool, Restaurant, Wi-Fi, Parking', 'Sigiriya 2.jpg', 'available', '2026-09-03 17:34:54'),
(2, 2, 'Ella Mountain Hotel', 'Hotel', 'A comfortable accommodation option offering easy access to Ella\'s scenic landscapes and popular attractions.', 16000.00, 4.4, 'Restaurant, Wi-Fi, Breakfast, Parking', 'Ella 2.jpg', 'available', '2026-09-03 17:34:54'),
(3, 3, 'Kandy Heritage Hotel', 'Hotel', 'A convenient stay for travellers visiting Kandy\'s historic attractions, temples and surrounding mountain scenery.', 17500.00, 4.5, 'Restaurant, Wi-Fi, Breakfast, Room Service', 'Kandy 2.jpg', 'available', '2026-09-03 17:34:54'),
(4, 4, 'Hill Country Resort', 'Resort', 'A relaxing accommodation option surrounded by the cool climate and scenic landscapes of Nuwara Eliya.', 20000.00, 4.3, 'Garden, Restaurant, Wi-Fi, Parking', 'Nuwara Eliya 2.jpg', 'available', '2026-09-03 17:34:54'),
(5, 5, 'Galle Fort Hotel', 'Hotel', 'A comfortable stay for travellers exploring the historic attractions and coastal surroundings of Galle.', 19000.00, 4.4, 'Restaurant, Wi-Fi, Breakfast, Parking', 'Galle 2.jpg', 'available', '2026-09-03 17:34:54'),
(6, 6, 'Mirissa Beach Resort', 'Resort', 'A relaxing coastal stay close to the beaches and popular experiences around Mirissa.', 21000.00, 4.6, 'Swimming Pool, Restaurant, Wi-Fi, Beach Access', 'Mirissa 2.jpg', 'available', '2026-09-03 17:34:54'),
(7, 7, 'Yala Safari Lodge', 'Lodge', 'A nature-focused accommodation option for travellers planning wildlife experiences and safari adventures in Yala.', 22000.00, 4.5, 'Restaurant, Wi-Fi, Parking, Garden', 'Yala 2.jpg', 'available', '2026-09-03 17:34:54'),
(8, 8, 'Colombo City Hotel', 'Hotel', 'A convenient city stay for travellers exploring Colombo\'s landmarks, shopping areas and local attractions.', 18500.00, 4.3, 'Restaurant, Wi-Fi, Breakfast, Parking', 'Colombo 2.jpg', 'available', '2026-09-03 17:34:54');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `package_id` int DEFAULT NULL,
  `accommodation_id` int DEFAULT NULL,
  `transport_id` int DEFAULT NULL,
  `travel_date` date NOT NULL,
  `number_of_travellers` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `booking_status` enum('pending','confirmed','cancelled','completed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_status` enum('pending','paid','refunded') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `special_requests` text COLLATE utf8mb4_unicode_ci,
  `booked_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `user_id` (`user_id`),
  KEY `package_id` (`package_id`),
  KEY `fk_booking_transport` (`transport_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `package_id`, `accommodation_id`, `transport_id`, `travel_date`, `number_of_travellers`, `total_amount`, `booking_status`, `payment_status`, `special_requests`, `booked_at`) VALUES
(2, 4, 3, NULL, NULL, '2026-10-15', 5, 140000.00, 'pending', 'paid', '', '2026-09-20 11:10:17'),
(3, 1, 6, NULL, NULL, '2026-10-07', 4, 132000.00, 'pending', 'pending', '', '2026-09-26 04:55:57'),
(4, 1, NULL, 6, NULL, '2026-10-08', 4, 84000.00, 'completed', 'pending', 'We prefer a room with a nice view.', '2026-09-26 05:05:10'),
(5, 4, 4, NULL, NULL, '2026-09-30', 6, 270000.00, 'pending', 'pending', '', '2026-09-26 08:52:26'),
(6, 1, 4, NULL, NULL, '2026-10-30', 4, 180000.00, 'confirmed', 'paid', 'No special requirements.', '2026-09-27 16:47:04'),
(7, 4, NULL, 2, NULL, '2026-10-15', 2, 32000.00, 'pending', 'pending', '', '2026-10-05 18:50:36');

-- --------------------------------------------------------

--
-- Table structure for table `customised_trips`
--

DROP TABLE IF EXISTS `customised_trips`;
CREATE TABLE IF NOT EXISTS `customised_trips` (
  `custom_trip_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `package_id` int DEFAULT NULL,
  `destination_id` int NOT NULL,
  `accommodation_id` int DEFAULT NULL,
  `transport_id` int DEFAULT NULL,
  `travel_date` date NOT NULL,
  `duration_days` int NOT NULL,
  `number_of_travellers` int NOT NULL,
  `selected_activities` text COLLATE utf8mb4_unicode_ci,
  `estimated_cost` decimal(10,2) DEFAULT '0.00',
  `status` enum('draft','ready','booked') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`custom_trip_id`),
  KEY `user_id` (`user_id`),
  KEY `package_id` (`package_id`),
  KEY `destination_id` (`destination_id`),
  KEY `accommodation_id` (`accommodation_id`),
  KEY `transport_id` (`transport_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customized_trips`
--

DROP TABLE IF EXISTS `customized_trips`;
CREATE TABLE IF NOT EXISTS `customized_trips` (
  `custom_trip_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `destination_id` int DEFAULT NULL,
  `accommodation_id` int DEFAULT NULL,
  `transport_id` int DEFAULT NULL,
  `duration_days` int NOT NULL,
  `activities` text COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `trip_status` enum('draft','submitted','confirmed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`custom_trip_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customized_trips`
--

INSERT INTO `customized_trips` (`custom_trip_id`, `user_id`, `destination_id`, `accommodation_id`, `transport_id`, `duration_days`, `activities`, `total_amount`, `trip_status`, `created_at`) VALUES
(4, 2, 8, 8, 2, 2, '0', 72000.00, 'submitted', '2026-09-18 17:55:55'),
(5, 4, 4, 4, 2, 2, '0', 79000.00, 'submitted', '2026-09-20 11:11:15');

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

DROP TABLE IF EXISTS `destinations`;
CREATE TABLE IF NOT EXISTS `destinations` (
  `destination_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`destination_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`destination_id`, `name`, `location`, `description`, `image`, `created_at`) VALUES
(1, 'Sigiriya', 'Central Province', 'Explore the iconic Sigiriya Rock Fortress and experience one of Sri Lanka\'s most remarkable historical attractions.', 'Sigiriya.jpg', '2026-08-26 17:00:23'),
(2, 'Ella', 'Uva Province', 'Discover misty mountains, scenic train journeys, waterfalls and unforgettable views in the beautiful town of Ella.', 'Ella.jpg', '2026-08-26 17:00:23'),
(3, 'Kandy', 'Central Province', 'Experience Sri Lanka\'s cultural heart with historic temples, beautiful landscapes and the famous Temple of the Sacred Tooth Relic.', 'Kandy.jpg', '2026-08-26 17:00:23'),
(4, 'Nuwara Eliya', 'Central Province', 'Enjoy cool mountain weather, lush tea plantations, waterfalls and the charming atmosphere of Sri Lanka\'s hill country.', 'Nuwara Eliya.jpg', '2026-08-26 17:00:23'),
(5, 'Galle', 'Southern Province', 'Explore the historic Galle Fort, colonial architecture, coastal views and the relaxed atmosphere of Sri Lanka\'s southern coast.', 'Galle.jpg', '2026-08-26 17:00:23'),
(6, 'Mirissa', 'Southern Province', 'Relax on golden beaches, enjoy beautiful sunsets and discover one of Sri Lanka\'s most popular coastal destinations.', 'Mirissa.jpg', '2026-08-26 17:00:23'),
(7, 'Yala', 'Southern Province', 'Experience Sri Lanka\'s wildlife through exciting safaris and discover elephants, leopards and diverse natural landscapes.', 'Yala.jpg', '2026-08-26 17:00:23'),
(8, 'Colombo', 'Western Province\r\n', 'Explore Colombo, Sri Lanka\'s vibrant commercial capital, with historic landmarks, cultural attractions, lively streets and unforgettable city experiences.', 'Colombo.jpg', '2026-08-27 05:42:34');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `transaction_reference` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('card','bank_transfer','online_payment') COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_status` enum('pending','successful','failed','refunded') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `transaction_reference` (`transaction_reference`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `transaction_reference`, `amount`, `payment_method`, `payment_status`, `paid_at`, `created_at`) VALUES
(2, 2, 'trip', 140000.00, 'online_payment', 'successful', '2026-09-20 11:13:29', '2026-09-20 11:13:29'),
(3, 6, 'Vacation', 180000.00, 'online_payment', 'successful', '2026-09-27 17:08:22', '2026-09-27 17:08:22');

-- --------------------------------------------------------

--
-- Table structure for table `queries`
--

DROP TABLE IF EXISTS `queries`;
CREATE TABLE IF NOT EXISTS `queries` (
  `query_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `subject` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `response` text COLLATE utf8mb4_unicode_ci,
  `status` enum('open','in_progress','resolved') COLLATE utf8mb4_unicode_ci DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `responded_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`query_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `queries`
--

INSERT INTO `queries` (`query_id`, `user_id`, `subject`, `message`, `response`, `status`, `created_at`, `responded_at`) VALUES
(2, 2, 'i want to plan my trip', 'I would like some help choosing a suitable tour package for my family.', NULL, 'open', '2026-09-20 13:41:54', NULL),
(3, 4, 'Tour package inquiry', 'I would like to know more about your tour packages.', 'Thank you for your inquiry. We will provide more details about our tour packages.', '', '2026-09-27 17:16:31', '2026-09-27 17:53:38');

-- --------------------------------------------------------

--
-- Table structure for table `saved_packages`
--

DROP TABLE IF EXISTS `saved_packages`;
CREATE TABLE IF NOT EXISTS `saved_packages` (
  `saved_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `package_id` int NOT NULL,
  `saved_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`saved_id`),
  UNIQUE KEY `user_id` (`user_id`,`package_id`),
  KEY `package_id` (`package_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tour_packages`
--

DROP TABLE IF EXISTS `tour_packages`;
CREATE TABLE IF NOT EXISTS `tour_packages` (
  `package_id` int NOT NULL AUTO_INCREMENT,
  `destination_id` int NOT NULL,
  `package_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `package_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_days` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `activities` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_travellers` int DEFAULT '10',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`package_id`),
  KEY `destination_id` (`destination_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tour_packages`
--

INSERT INTO `tour_packages` (`package_id`, `destination_id`, `package_name`, `package_type`, `duration_days`, `price`, `description`, `activities`, `image`, `max_travellers`, `status`, `created_at`) VALUES
(1, 1, 'Sigiriya Heritage Escape', 'Cultural', 2, 25000.00, 'Explore the iconic Sigiriya Rock Fortress and enjoy a memorable escape surrounded by beautiful landscapes.', 'Sigiriya Rock, Village Tour, Sunset Experience', 'tour-packages/tour-package-1.jpg', 10, 'active', '2026-08-27 13:44:52'),
(2, 2, 'Ella Mountain Escape', 'Adventure', 3, 35000.00, 'Discover misty mountains, scenic train journeys and breathtaking views in the beautiful hill town of Ella.', 'Scenic Train Ride, Little Adam\'s Peak, Nine Arch Bridge', 'tour-packages/tour-package-2.jpg', 10, 'active', '2026-08-27 13:44:52'),
(3, 3, 'Kandy Cultural Journey', 'Cultural', 2, 28000.00, 'Experience the charm of Kandy with beautiful scenery, relaxing walks and some of Sri Lanka\'s most memorable attractions.', 'Temple of the Tooth, Kandy Lake, Cultural Show', 'tour-packages/tour-package-3.jpg', 10, 'active', '2026-08-27 13:44:52'),
(4, 4, 'Nuwara Eliya Family Escape', 'Family', 3, 45000.00, 'Enjoy a refreshing family getaway with cool weather, scenic landscapes, tea plantations and relaxing outdoor experiences.', 'Tea Factory, Waterfalls, Gregory Lake', 'tour-packages/tour-package-4.jpg', 10, 'active', '2026-08-27 13:44:52'),
(5, 5, 'Galle Coastal Escape', 'Beach', 2, 30000.00, 'Enjoy a relaxing coastal getaway with beautiful seaside views, charming streets and unforgettable moments by the ocean.', 'Galle Fort, Lighthouse, Coastal Tour', 'tour-packages/tour-package-5.jpg', 10, 'active', '2026-08-27 13:44:52'),
(6, 6, 'Mirissa Beach Adventure', 'Beach', 2, 33000.00, 'Relax on golden beaches and enjoy the tropical beauty of Mirissa with exciting experiences along the southern coast.', 'Beach Day, Whale Watching, Sunset', 'tour-packages/tour-package-6.jpg', 10, 'active', '2026-08-27 13:44:52'),
(7, 7, 'Yala Wildlife Safari', 'Wildlife', 3, 40000.00, 'Experience the excitement of a wildlife adventure and discover Sri Lanka\'s incredible natural landscapes and animals.', 'Jeep Safari, Wildlife Photography, Nature Walk', 'tour-packages/tour-package-7.jpg', 8, 'active', '2026-08-27 13:44:52'),
(8, 8, 'Colombo Family Explorer', 'Family', 2, 30000.00, 'Enjoy a fun city getaway with sightseeing, shopping, delicious food and relaxing experiences around Colombo.', 'Independence Square, Gangaramaya Temple, Shopping & City Tour', 'tour-packages/tour-package-8.jpg', 10, 'active', '2026-08-27 13:44:52');

-- --------------------------------------------------------

--
-- Table structure for table `transport`
--

DROP TABLE IF EXISTS `transport`;
CREATE TABLE IF NOT EXISTS `transport` (
  `transport_id` int NOT NULL AUTO_INCREMENT,
  `destination_id` int NOT NULL,
  `service_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transport_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `capacity` int DEFAULT '4',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('available','unavailable') COLLATE utf8mb4_unicode_ci DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`transport_id`),
  KEY `destination_id` (`destination_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transport_services`
--

DROP TABLE IF EXISTS `transport_services`;
CREATE TABLE IF NOT EXISTS `transport_services` (
  `transport_id` int NOT NULL AUTO_INCREMENT,
  `service_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transport_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price_per_day` decimal(10,2) NOT NULL,
  `capacity` int NOT NULL,
  `features` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('available','unavailable') COLLATE utf8mb4_unicode_ci DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`transport_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transport_services`
--

INSERT INTO `transport_services` (`transport_id`, `service_name`, `transport_type`, `description`, `price_per_day`, `capacity`, `features`, `image`, `status`, `created_at`) VALUES
(1, 'Private Car with Driver', 'Car', 'Comfortable private transportation with an experienced driver for sightseeing and transfers.', 12000.00, 3, 'Air Conditioning, Driver, Flexible Stops', 'transport-car.jpg', 'available', '2026-09-13 08:03:26'),
(2, 'Private Van with Driver', 'Van', 'Spacious transportation suitable for families and small groups travelling around Sri Lanka.', 16000.00, 7, 'Air Conditioning, Driver, Luggage Space', 'transport-van.jpg', 'available', '2026-09-13 08:03:26'),
(3, 'Luxury SUV', 'SUV', 'A premium and comfortable option for travellers looking for extra space and comfort.', 20000.00, 4, 'Air Conditioning, Driver, Premium Comfort', 'transport-suv.jpg', 'available', '2026-09-13 08:03:26'),
(4, 'Airport Transfer', 'Airport Transfer', 'Convenient private airport transfers between Bandaranaike International Airport and your destination.', 8000.00, 3, 'Airport Pickup, Driver, Luggage Space', 'transport-airport.jpg', 'available', '2026-09-13 08:03:26'),
(5, 'Mini Coach', 'Coach', 'A practical transport option for larger groups travelling together across Sri Lanka.', 25000.00, 15, 'Air Conditioning, Driver, Large Capacity', 'transport-coach.jpg', 'available', '2026-09-13 08:03:26'),
(6, 'Luxury Coach', 'Coach', 'Comfortable group transportation for larger tours and organised travel experiences.', 35000.00, 25, 'Air Conditioning, Driver, Reclining Seats', 'transport-luxury-coach.jpg', 'unavailable', '2026-09-13 08:03:26');

-- --------------------------------------------------------

--
-- Table structure for table `travel_guides`
--

DROP TABLE IF EXISTS `travel_guides`;
CREATE TABLE IF NOT EXISTS `travel_guides` (
  `guide_id` int NOT NULL AUTO_INCREMENT,
  `destination_id` int DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_date` date DEFAULT NULL,
  `status` enum('published','draft') COLLATE utf8mb4_unicode_ci DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`guide_id`),
  KEY `destination_id` (`destination_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `travel_guides`
--

INSERT INTO `travel_guides` (`guide_id`, `destination_id`, `title`, `category`, `content`, `image`, `author`, `published_date`, `status`, `created_at`) VALUES
(1, 1, 'Best Time to Visit Sri Lanka', 'Travel Tips', 'Sri Lanka can be visited throughout the year. The best time depends on the region and activities you plan to enjoy.', 'travel-guide-1.jpg', 'GlobeTrek Team', '2026-09-13', 'published', '2026-09-13 14:11:09'),
(2, 2, 'Sri Lankan Food You Should Try', 'Food', 'Rice and curry, hoppers, kottu roti, string hoppers and fresh tropical fruits are some of the foods travellers can enjoy.', 'travel-guide-2.jpg', 'GlobeTrek Team', '2026-09-13', 'published', '2026-09-13 14:11:09'),
(3, 3, 'What to Pack for Sri Lanka', 'Travel Tips', 'Light clothing, comfortable walking shoes, sunscreen, sunglasses and a reusable water bottle are useful for most trips.', 'travel-guide-3.jpg', 'GlobeTrek Team', '2026-09-13', 'published', '2026-09-13 14:11:09'),
(4, 4, 'Sri Lanka Cultural Etiquette', 'Culture', 'Dress respectfully when visiting religious places, remove footwear where required and be considerate when photographing people or religious sites.', 'travel-guide-4.jpg', 'GlobeTrek Team', '2026-09-13', 'published', '2026-09-13 14:11:09'),
(5, 5, 'Getting Around Sri Lanka', 'Transport', 'Travellers can use private vehicles, trains, buses and taxis. Private transportation can be convenient when visiting several destinations.', 'travel-guide-5.jpg', 'GlobeTrek Team', '2026-09-13', 'published', '2026-09-13 14:11:09'),
(6, 6, 'Essential Travel Tips', 'Travel Tips', 'Keep important documents secure, carry some local currency, stay hydrated and allow enough travel time between destinations.', 'travel-guide-6.jpg', 'GlobeTrek Team', '2026-09-13', 'published', '2026-09-13 14:11:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('customer','staff','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `role`, `phone`, `created_at`) VALUES
(1, 'Customer01', 'customer1@gt.com', '$2y$10$HC8GqvBuSq1OOwO7EbuI/.PnMkAhBIa4QW9htz11ooh0sHZ7vu23a', 'customer', '0770245001', '2026-09-15 17:06:46'),
(2, 'Staff01', 'staff@gt.com', '$2y$10$fzrlZoZ1BUKDKormIfy7pOEfdvzxugDO61RkcRGtNe6NduSHe27t.', 'staff', '0770424202', '2026-09-15 17:09:51'),
(3, 'Admin', 'admin@gt.com', '$2y$10$tN6QyVFwwVuKu2pMa6cSVOJ/XAt54jSZpbbhNmWgUyeJrTFElyJvm', 'admin', '0775780003', '2026-09-15 17:15:21'),
(4, 'Customer02', 'customer2@gt.com', '$2y$10$pBnSQVtseMNlpI2xb6LKO.Yhm9/ELV3JmgusWsE4btVgjkPtmOSMe', 'customer', '0777758589', '2026-09-20 11:08:59'),
(5, 'Customer3', 'customer3@gt.com', '$2y$10$K0WKQb5E6sbjFDL1COo6n..4XUG60dXYdevuFHUGc.UXQdMwHNq7y', 'customer', '0747772891', '2026-09-26 04:45:04'),
(6, 'thilo', 'thilo2@gt.com', '$2y$10$A7/x5h67qM3JnN/P2sFup.BphLhT3t4ArPcWUltgiWzsyIFu7X/1W', 'customer', '0777798546', '2026-10-05 17:52:00');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- GlobeTrek Adventures Database
  
