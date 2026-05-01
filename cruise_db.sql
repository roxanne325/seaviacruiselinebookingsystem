-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2026 at 02:41 PM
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
-- Database: `cruise_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Refunded','Cancelled') DEFAULT 'Pending',
  `paymongo_checkout_id` varchar(255) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_name`, `customer_email`, `total_amount`, `payment_status`, `paymongo_checkout_id`, `booking_date`) VALUES
(1, 'test', 'guest@example.com', 0.00, 'Refunded', 'PM-REF-3595', '2026-04-14 13:30:48'),
(2, 'Roxanne Mae Gabayan', 'roxannemaegabayan50@gmail.com', 488775.29, 'Paid', 'MANUAL-9927', '2026-04-14 13:41:40'),
(3, 'Roxanne Mae Gabayan', 'roxannemaegabayan50@gmail.com', 456499.97, 'Paid', 'MANUAL-2166', '2026-04-15 10:45:00'),
(4, 'Roxanne Mae Gabayan', 'roxannemaegabayan50@gmail.com', 456499.97, 'Paid', 'MANUAL-3677', '2026-04-15 10:51:05'),
(5, 'Roxanne Mae Gabayan', 'roxannemaegabayan50@gmail.com', 575122.25, 'Paid', 'MANUAL-8291', '2026-04-19 10:23:45'),
(6, 'Roxanne Mae Gabayan', 'roxannemaegabayan50@gmail.com', 747816.17, 'Paid', 'MANUAL-5660', '2026-04-19 10:38:03'),
(7, 'Roxanne Mae Gabayan', 'roxannemaegabayan50@gmail.com', 111112.13, 'Paid', 'MANUAL-8980', '2026-04-19 10:53:22'),
(8, 'Roxanne Mae Gabayan', 'roxannemaegabayan50@gmail.com', 285046.50, 'Paid', 'MANUAL-4923', '2026-04-22 13:45:04'),
(9, 'Valued Guest', 'guest@example.com', 95015.50, 'Paid', 'MANUAL-5128', '2026-04-29 08:40:01'),
(10, 'Valued Guest', 'guest@example.com', 0.00, 'Paid', 'MANUAL-2314', '2026-04-29 08:41:22'),
(11, 'Valued Guest', 'guest@example.com', 95015.50, 'Paid', 'MANUAL-4956', '2026-04-29 08:54:07'),
(12, 'Valued Guest', 'guest@example.com', 237538.75, 'Paid', 'MANUAL-5208', '2026-04-30 10:40:00'),
(13, 'Guest', '', 237538.75, 'Paid', 'MANUAL-1786', '2026-05-01 09:14:02'),
(14, 'Valued Guest', 'guest@example.com', 237538.75, 'Paid', 'MANUAL-1577', '2026-05-01 09:18:00'),
(15, 'Valued Guest', 'guest@example.com', 237538.75, 'Paid', 'MANUAL-7789', '2026-05-01 09:22:12'),
(16, 'Valued Guest', 'guest@example.com', 237538.75, 'Paid', 'MANUAL-3826', '2026-05-01 09:32:22'),
(17, 'Valued Guest', 'guest@example.com', 237538.75, 'Paid', 'MANUAL-5244', '2026-05-01 09:41:41');

-- --------------------------------------------------------

--
-- Table structure for table `cruise_inclusions`
--

CREATE TABLE `cruise_inclusions` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `items` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cruise_inclusions`
--

INSERT INTO `cruise_inclusions` (`id`, `title`, `description`, `items`, `image_path`) VALUES
(1, 'Gourmet Dining', 'Savor diverse flavors at our themed restaurants with world-class service.', 'Full breakfast, lunch, and dinner\n24-hour room service\nCasual poolside snacks\nSoft drinks, tea, and coffee', 'diningg.jpg'),
(2, 'Full Entertainment', 'From Broadway-caliber shows to late-night deck parties under the stars.', 'Live musical performances\nMovie screenings at sea\nNightclubs and lounges\nThemed deck celebrations', 'entertainment2.jpg'),
(3, 'Staterooms & Suites', 'Your sanctuary at sea, designed for relaxation and ultimate comfort.', 'Twice-daily housekeeping\nPremium bath amenities\nIn-room entertainment\nSpacious family layouts', 'room2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `cruise_info`
--

CREATE TABLE `cruise_info` (
  `id` int(11) NOT NULL,
  `cruise_name` varchar(255) DEFAULT NULL,
  `travel_dates` varchar(100) DEFAULT NULL,
  `ship_name` varchar(100) DEFAULT NULL,
  `price_usd` decimal(10,2) DEFAULT NULL,
  `price_php` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cruise_info`
--

INSERT INTO `cruise_info` (`id`, `cruise_name`, `travel_dates`, `ship_name`, `price_usd`, `price_php`) VALUES
(1, '7-Night Bahamian Cruise from Galveston', 'June 12 - 19, 2026', 'Seavia Adventure', 599.00, 35866.02);

-- --------------------------------------------------------

--
-- Table structure for table `cruise_itinerary`
--

CREATE TABLE `cruise_itinerary` (
  `id` int(11) NOT NULL,
  `day_number` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `time_info` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `activities` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cruise_itinerary`
--

INSERT INTO `cruise_itinerary` (`id`, `day_number`, `location`, `time_info`, `description`, `activities`, `image_path`) VALUES
(1, '1', 'Galveston, Texas', 'Aboard: 4:00 PM', 'A Gulf Coast departure port on its own island, historic Galveston welcomes all with its southern charm and sunny beaches.', 'Zip line, swim or take in animal exhibits at Moody Gardens.\nEnjoy amusement park fun at Galveston Island Historic Pleasure Pier.\nShop and sightsee in the delightful downtown district.', 'galveston_port.jpg'),
(2, '2-3', 'Day at Sea', 'Aboard the Seavia Adventure', 'A seemingly endless array of one-of-a-kind offerings to inspire and delight awaits you throughout the ship.', 'Watch a Broadway-quality musical and splash in sparkling pools.\nSavor upscale restaurants, buffets, and poolside snacks.\nFind one-of-a-kind fun in unique venues designed for all ages.', 'disney_magic_sea.jpg'),
(3, '4', 'Nassau, Bahamas', 'Ashore: 10:00 AM | Aboard: 6:30 PM', 'Former pirate territory, this island capital dazzles with its colonial charm and tropical beaches.', 'Swim with dolphins at Atlantis, Paradise Island.\nView coral reefs and exotic fish from a semi-submarine.\nAscend the Queen\'s Staircase to Fort Fincastle.', 'nassau_bahamas.jpg'),
(4, '5', 'Seavia Castaway Cay', 'Ashore: 8:00 AM | Aboard: 4:45 PM', 'Reserved for Disney Cruise Line Guests, this private island paradise is home to white-sand beaches and recreation.', 'Enjoy snorkeling, hiking, kayaking, and more.\nKids can ride 2 winding waterslides at Pelican Plunge.\nAdults can sip on cocktails and enjoy massages at Serenity Bay.', 'castaway_cay.jpg'),
(5, '6-7', 'Day at Sea', 'Aboard the Seavia Adventure', 'Experience the final days of your voyage with world-class entertainment and relaxation.', 'Final Broadway-style shows and deck parties.\nLast-minute duty-free shopping and spa treatments.\nFarewell dinner celebrations.', 'sea_view.jpg'),
(6, '8', 'Galveston, Texas', 'Disembark: 8:30 AM', 'Your journey concludes as we return to Galveston. We hope to see you again soon on Seavia Cruise Line PH!', 'Breakfast onboard before disembarkation.\nFinal stroll through the ship\'s atrium.', 'galveston_return.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `cruise_schedules`
--

CREATE TABLE `cruise_schedules` (
  `id` int(11) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `departure_date` date NOT NULL,
  `nights` int(11) NOT NULL,
  `ship_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `departure_port` varchar(100) DEFAULT 'Miami, FL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cruise_schedules`
--

INSERT INTO `cruise_schedules` (`id`, `destination`, `departure_date`, `nights`, `ship_name`, `price`, `departure_port`) VALUES
(1, 'Bahamas', '2026-06-12', 7, 'Seavia Adventure', 599.00, 'Miami, FL'),
(2, 'Bahamas', '2026-07-05', 7, 'Seavia Destiny', 649.00, 'Miami, FL'),
(3, 'Bahamas', '2026-08-18', 7, 'Seavia Adventure', 579.00, 'Miami, FL'),
(4, 'Bahamas', '2026-09-22', 7, 'Seavia Destiny', 549.00, 'Miami, FL');

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `name`, `description`, `image`) VALUES
(3, 'The Bahamas ', 'Tropical breezes and turquoise waters await in Nassau and Seavia\'s private island paradise.  ', 'default.jpg'),
(4, 'Caribbean', 'Sail to exotic islands filled with sun-drenched beaches and vibrant cultures.', 'default.jpg'),
(5, 'Europe', 'Explore the history and majesty of the Mediterranean, Northern Europe, and the Greek Isles.', 'default.jpg'),
(6, 'Alaska', 'Witness breathtaking glaciers, majestic whales, and the rugged beauty of the Great Land.', 'default.jpg'),
(7, 'Bermuda', 'Pink-sand beaches and world-class golf courses await in this charming Atlantic retreat.', 'default.jpg'),
(8, 'Mexico', 'Experience the spirit of the Mexican Riviera with colorful ports and exciting adventures.', 'default.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `dining`
--

CREATE TABLE `dining` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `ships` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT 'dining1.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dining`
--

INSERT INTO `dining` (`id`, `title`, `category`, `ships`, `image_path`) VALUES
(1, '1923', 'Dining', ' Seavia Adventure, Seavia Destiny', 'dining1.jpg'),
(2, 'Seavia Royal Tea with Royalty', 'Character Experiences, Dining', 'Seavia Adventure, Seavia Destiny', 'dining2.jpg'),
(3, 'Animator\'s Table', 'Character Experiences, Dining, Live Shows', 'Seavia Adventure', 'dining3.jpg'),
(4, 'Northern Lights: A Frozen Dining Adventure', 'Character Experiences, Dining, Live Shows', 'Seavia Adventure', 'dining4.jpg'),
(5, 'L\'Orizon by Chef Arnaud', 'Dining', 'Seavia Wish, Seavia Treasure, Seavia Destiny', 'dining5.jpg'),
(6, 'Tropical Garden Bar', 'Dining', 'Seavia Adventure', 'dining6.jpg'),
(7, 'Starlight Poolside Grill', 'Casual Dining', 'Seavia Adventure, Seavia Destiny', 'dining7.jpg'),
(8, 'Ocean Prime Steakhouse', 'Fine Dining', 'Seavia Destiny, Seavia Adventure', 'dining8.jpg'),
(9, 'The Marina Bistro', 'Dining, Quick Service', 'Seavia Adventure', 'dining9.jpg'),
(10, 'Palo Steakhouse', 'Adult-Exclusive Dining', 'Seavia Adventure, Seavia Destiny', 'dining10.jpg'),
(11, 'The Captain\'s Table', 'Dining, Live Shows', 'Seavia Destiny', 'dining11.jpg'),
(12, 'The Velvet Jazz Lounge', 'Dining, Live Music', 'Seavia Adventure, Seavia Destiny', 'dining12.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `entertainment`
--

CREATE TABLE `entertainment` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `category` text DEFAULT NULL,
  `ships` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entertainment`
--

INSERT INTO `entertainment` (`id`, `title`, `category`, `ships`, `image_path`) VALUES
(1, 'Animator’s Table', 'Character Experiences, Dining, Live Shows & Entertainment', 'Seavia Adventure', 'ent1.jpg'),
(2, 'Arendelle: A Frozen Dining Adventure', 'Character Experiences, Dining, Live Shows & Entertainment', 'Seavia Destiny', 'ent2.jpg'),
(3, 'Avengers Assemble!', 'Live Shows & Entertainment', 'Seavia Adventure', 'ent3.jpg'),
(4, 'Baymax Cinemas', 'Live Shows & Entertainment', 'Seavia Adventure', 'ent4.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pools`
--

CREATE TABLE `pools` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `ships` varchar(255) NOT NULL,
  `image_url` varchar(255) DEFAULT 'default_pool.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pools`
--

INSERT INTO `pools` (`id`, `name`, `category`, `ships`, `image_url`) VALUES
(1, 'AquaMouse', 'Pools, Sports & Recreation', 'Seavia Adventure, Seavia Destiny', 'aquamouse.jpg'),
(2, 'Infinity Bar', 'Nightclubs & Lounges, Pools', 'Seavia Adventure', 'infinity_bar.jpg'),
(3, 'Infinity Pool', 'Pools, Sports & Recreation', 'Seavia Adventure', 'infinity_pool.jpg'),
(4, 'Wayfinder Bar', 'Nightclubs & Lounges, Pools', 'Seavia Adventure', 'wayfinder.jpg'),
(5, 'AquaDuck', 'Pools, Sports & Recreation', 'Seavia Adventure, Seavia Destiny', 'aquaduck.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ships`
--

CREATE TABLE `ships` (
  `id` int(11) NOT NULL,
  `ship_name` varchar(100) NOT NULL,
  `ship_class` varchar(50) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT 'ship_default.jpg',
  `current_passengers` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ships`
--

INSERT INTO `ships` (`id`, `ship_name`, `ship_class`, `capacity`, `description`, `image_url`, `current_passengers`) VALUES
(1, 'Seavia Adventure', 'Flagship', 2500, 'Featuring the largest infinity pool in the region.', 'ship_adventure.jpg', 89),
(2, 'Seavia Destiny', 'Horizon Elite', 1800, 'Designed for intimate luxury and fine dining.', 'ship_destiny.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `staterooms`
--

CREATE TABLE `staterooms` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` enum('Inside','Oceanview','Verandah','Concierge') NOT NULL,
  `description` text NOT NULL,
  `sleeps` varchar(50) NOT NULL,
  `size` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) NOT NULL,
  `details_link` varchar(255) DEFAULT '#'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staterooms`
--

INSERT INTO `staterooms` (`id`, `name`, `category`, `description`, `sleeps`, `size`, `price`, `image`, `details_link`) VALUES
(1, 'Concierge', 'Concierge', 'Our most luxurious accommodations, featuring expanded amenities and a dedicated team of experts.', '5 to 7', '306 - 1,781', 723172.00, 'concierge.jpg', '#'),
(2, 'Verandah', 'Verandah', 'Breathe in the fresh sea air from your private balcony with floor-to-ceiling windows.', '3 to 5', '246 - 299', 365230.00, 'verandah.jpg', '#'),
(3, 'Oceanview', 'Oceanview', 'Enjoy spectacular views through one or two porthole windows. Perfect blend of light and comfort.', '3 to 5', '204 - 241', 217694.00, 'oceanview.jpg', '#'),
(4, 'Inside', 'Inside', 'Our most economical option, designed to maximize space and functionality with nautical decor.', '5', '', 190031.00, 'inside.jpg', '#');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `mobile`, `password`, `role`) VALUES
(1, 'System Admin', 'admin@seavia.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'admin', 'admin@seavia.admin', '09054404258', '$2y$10$Z.6w2R1URPbs33nClF9uZ.pnHTBntLE.p3XJPxF5XLLu9JEllAsSG', 'admin'),
(3, 'user', 'roxannemaegabayan50@gmail.com', '09266646609', '$2y$10$J/aYdyG4uFGaKPFr4SirT.A7Jaa10IDqInQLwhqIZHe1uuWgzg5d2', 'user'),
(4, 'test', 'test@gmail.com', '09090909090', '$2y$10$OaWPfFFY0UUeMCXv7Fm6Qei1wZQnMYnmWYEzgtDF6dw0QAP4QO1.2', 'user'),
(6, 'test2', 'test2@gmail.com', '09054404258', '$2y$10$VpyV8vvG7iYdEsf8iE78Fuaiw8HrWQoYqd1kFsukjGilPOz89hwFu', 'user'),
(9, 'xanne', 'xanne@gmail.com', '09898098709', '$2y$10$WXKGYyeC5pvUM5nBI/lBMerdq0KU.H5XE6ubA6P5H1WLaM9S9VpQy', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cruise_inclusions`
--
ALTER TABLE `cruise_inclusions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cruise_info`
--
ALTER TABLE `cruise_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cruise_itinerary`
--
ALTER TABLE `cruise_itinerary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cruise_schedules`
--
ALTER TABLE `cruise_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dining`
--
ALTER TABLE `dining`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `entertainment`
--
ALTER TABLE `entertainment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pools`
--
ALTER TABLE `pools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ships`
--
ALTER TABLE `ships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staterooms`
--
ALTER TABLE `staterooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `cruise_inclusions`
--
ALTER TABLE `cruise_inclusions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cruise_info`
--
ALTER TABLE `cruise_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cruise_itinerary`
--
ALTER TABLE `cruise_itinerary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cruise_schedules`
--
ALTER TABLE `cruise_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `dining`
--
ALTER TABLE `dining`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `entertainment`
--
ALTER TABLE `entertainment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pools`
--
ALTER TABLE `pools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ships`
--
ALTER TABLE `ships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staterooms`
--
ALTER TABLE `staterooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
