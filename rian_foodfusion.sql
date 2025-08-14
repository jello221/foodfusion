-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2025 at 11:36 PM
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
-- Database: `rian_foodfusion`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `recipe_id`, `user_id`, `comment_text`, `created_at`) VALUES
(22, 83, 15, 'a most delicious, and simple Greek recipe!', '2025-01-27 21:02:03');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `user_id`, `name`, `email`, `number`, `message`) VALUES
(14, 13, 'Rian ', 'rian@gmail.com', '12345678910', 'Hello! Please put me on your mailing list for curated recipes. I hope to receive them soon!');

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `recipe_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`recipe_id`, `user_id`, `title`, `description`, `photo_path`, `created_at`) VALUES
(83, 15, 'Fasolada', '### Fasolada: The Heartwarming Greek Bean Soup 🫘✨  \\r\\n\\r\\nFasolada, often called the \\\"national dish of Greece,\\\" is a simple yet soul-satisfying bean soup that embodies the essence of Greek cuisine: wholesome, hearty, and packed with flavor. Rooted in history and tradition, this dish is not just food—it’s a comforting hug in a bowl, perfect for cool evenings and family meals.\\r\\n\\r\\n---\\r\\n\\r\\n#### The Star Ingredients  \\r\\nThe magic of fasolada lies in its humble ingredients, which come together to create a dish bursting with flavor and nutrition:  \\r\\n- **White Beans (Fasolia):** The base of the soup, these creamy beans are rich in protein and fiber.  \\r\\n- **Olive Oil:** A cornerstone of Greek cooking, olive oil adds richness and depth to the dish.  \\r\\n- **Tomatoes:** Fresh or canned, they lend the soup its tangy and slightly sweet flavor.  \\r\\n- **Vegetables:** Carrots, celery, and onions provide texture, sweetness, and balance.  \\r\\n- **Herbs and Spices:** Bay leaves, parsley, and a touch of oregano bring aromatic, earthy notes.  \\r\\n- **Lemon Juice:** A squeeze of lemon before serving adds a refreshing zing.  \\r\\n\\r\\n---\\r\\n\\r\\n#### How Fasolada Is Made  \\r\\nThe preparation of fasolada is as comforting as eating it:  \\r\\n1. **Soaking the Beans:** Dried beans are soaked overnight to soften and cook evenly.  \\r\\n2. **Sautéing the Vegetables:** Onions, carrots, and celery are sautéed in olive oil until tender, creating the soup\\\'s aromatic base.  \\r\\n3. **Simmering:** The beans are simmered with tomatoes, herbs, and water or stock, allowing the flavors to meld together beautifully.  \\r\\n4. **Finishing Touch:** A generous drizzle of olive oil and fresh herbs brings everything together.\\r\\n\\r\\n---\\r\\n\\r\\n#### Why Fasolada Is Special  \\r\\nFasolada is more than just a meal—it’s a symbol of Greek culture and tradition. The simplicity of the dish reflects the Mediterranean way of life: focusing on fresh, local ingredients and celebrating the act of sharing food with loved ones. It’s also a nutritional powerhouse, offering plenty of plant-based protein and fiber, making it a favorite among vegetarians and health-conscious eaters.\\r\\n\\r\\n---\\r\\n\\r\\n#### Serving Suggestions  \\r\\nFasolada is best enjoyed with a side of crusty bread to soak up the rich broth. Pair it with a plate of olives, pickled vegetables, or a slice of feta cheese for an authentic Greek dining experience. A glass of red wine or a refreshing Greek salad complements the dish perfectly.\\r\\n\\r\\n---\\r\\n\\r\\n#### A Dish Steeped in History  \\r\\nFasolada has ancient roots, believed to date back to Classical Greece when it was offered to the gods during festivals. Over centuries, it has become a staple in Greek households, symbolizing resilience, simplicity, and a deep connection to the land.\\r\\n\\r\\n---\\r\\n\\r\\n**Warm, nourishing, and deeply satisfying, fasolada is more than just a soup—it’s a bowl of Greek hospitality and tradition. Whether you’re looking for comfort on a chilly day or a taste of the Mediterranean, fasolada will transport you to the sun-drenched shores of Greece.** 🌿🍲', 'uploads/fasolada_upload.jpg', '2025-01-27 21:01:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'user',
  `failed_attempts` int(11) DEFAULT 0,
  `lockout_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`, `failed_attempts`, `lockout_time`) VALUES
(15, 'Fabian Cruze', 'fabian@gmail.com', '202cb962ac59075b964b07152d234b70', 'user', 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`recipe_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
