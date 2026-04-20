
CREATE TABLE IF NOT EXISTS `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_new` tinyint(1) DEFAULT 0,
  `rating` float DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `books` (`id`, `title`, `author`, `image`, `description`, `is_new`, `rating`) VALUES
(1, '1984', 'Джордж Оруэлл', '12818862', 'Антиутопия о тотальном контроле.', 0, 4.9),
(2, 'Чистый код', 'Роберт Мартин', '10515152', 'Руководство по написанию кода.', 0, 4.8),
(3, 'Мастер и Маргарита', 'Михаил Булгаков', '8225266', 'Мистический роман.', 0, 5),
(4, 'Краткая история времени', 'Стивен Хокинг', '12882570', 'О Вселенной простым языком.', 0, 4.7),
(5, 'Алхимик', 'Пауло Коэльо', '8271380', 'Философская притча.', 0, 4.5),
(6, 'Властелин колец', 'Дж. Р. Р. Толкин', '10521270', 'Эпическое фэнтези.', 0, 4.9),
(7, 'Идеальный программист', 'Роберт Мартин', '10515152', 'Профессионализм в разработке.', 0, 4.6),
(8, 'Маленький принц', 'Антуан де Сент-Экзюпери', '8225612', 'Сказка для взрослых и детей.', 0, 4.9),
(9, 'Гарри Поттер', 'Дж. К. Роулинг', '10521500', 'История о мальчике-волшебнике.', 0, 4.8),
(10, 'Преступление и наказание', 'Федор Достоевский', '8225227', 'Психологический триллер.', 0, 4.7),
(11, 'Богатый папа, бедный папа', 'Роберт Кийосаки', '12884102', 'Основы финансовой грамотности.', 0, 4.4),
(12, 'Sapiens', 'Юваль Ной Харари', '12883015', 'Краткая история человечества.', 0, 4.8),
(13, 'Дюна', 'Фрэнк Герберт', '12818451', 'Великая научно-фантастическая сага.', 0, 4.7),
(14, 'Атлант расправил плечи', 'Айн Рэнд', '12883505', 'Философия объективизма.', 0, 4.3),
(15, 'Великий Гэтсби', 'Фрэнсис Скотт Фицджеральд', '8225316', 'История эпохи джаза.', 0, 4.6);

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `review_text` text NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `reviews` (`id`, `user_id`, `book_id`, `review_text`, `rating`, `status`, `created_at`) VALUES
(1, 2, 4, 'asdadada', 5, 'rejected', '2026-04-20 14:00:29'),
(2, 3, 1, 'asdad', 5, 'approved', '2026-04-20 14:09:24');

CREATE TABLE IF NOT EXISTS `subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `subscriptions` (`id`, `email`, `created_at`) VALUES
(1, 'kotikzaika67@gmail.com', '2026-04-19 13:03:04');

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `email`, `username`, `password`, `created_at`) VALUES
(2, 'kotikzaika67@gmail.com', 'viktor', 'viktor123', '2026-04-20 12:28:37'),
(3, 'admin@libra.ru', 'admin', 'adminadmin123', '2026-04-20 13:55:52');

ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;
