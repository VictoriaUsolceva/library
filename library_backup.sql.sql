-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Дек 08 2026 г., 16:28
-- Версия сервера: 8.4.11-11
-- Версия PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `cg826640_library`
--

-- --------------------------------------------------------

--
-- Структура таблицы `books`
--

CREATE TABLE IF NOT EXISTS `books` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(17) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `description` text,
  `year` int NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `isbn` (`isbn`),
  KEY `idx_books_title` (`title`),
  KEY `idx_books_author` (`author`),
  KEY `idx_books_genre` (`genre`)
) ;

--
-- Дамп данных таблицы `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `genre`, `description`, `year`, `image`) VALUES
(1, 'Основы реляционных баз данных', 'И. И. Иванов', '978-5-97060-123-4', 'Научная литература', 'Подробное руководство по проектированию реляционных моделей данных и нормализации.', 2024, 'assets/images/book-placeholder.png'),
(2, 'Чистый код', 'Роберт Мартин', '978-5-4461-0222-2', 'Программирование', 'Книга посвящена искусству написания хорошего, читаемого и поддерживаемого кода.', 2023, 'assets/images/book-placeholder.png'),
(3, 'Архитектура корпоративных приложений', 'Мартин Фаулер', '978-5-8459-0555-0', 'Программирование', 'Разбор основных шаблонов проектирования сложных информационных систем.', 2025, 'assets/images/book-placeholder.png'),
(4, 'Введение в алгоритмы', 'Томас Кормен', '978-5-90710-444-4', 'Алгоритмы', 'Фундаментальный труд по анализу, построению и оптимизации базовых алгоритмов.', 2022, 'assets/images/book-placeholder.png'),
(5, 'Совершенный код', 'Стив Макконнелл', '978-5-7502-0111-1', 'Программирование', 'Практическое руководство по конструированию программного обеспечения.', 2024, 'assets/images/book-placeholder.png'),
(6, 'Паттерны объектно-ориентированного проектирования', 'Эрих Гамма', '978-5-4461-1522-2', 'Программирование', 'Классический труд с описанием лучших практик и шаблонов проектирования ООП.', 2021, 'assets/images/book-placeholder.png'),
(7, 'Высоконагруженные приложения', 'Мартин Клеппман', '978-5-4461-1022-3', 'Базы данных', 'Руководство по созданию быстрых, масштабируемых и надежных систем.', 2023, 'assets/images/book-placeholder.png'),
(8, 'Изучаем Python', 'Марк Лутц', '978-5-97060-333-7', 'Программирование', 'Подробный учебник по базовым и продвинутым возможностям языка Python.', 2022, 'assets/images/book-placeholder.png'),
(9, 'Грокаем алгоритмы', 'Адитья Бхаргава', '978-5-4461-0923-4', 'Алгоритмы', 'Иллюстрированное пособие для программистов и тех, кто хочет ими стать.', 2023, 'assets/images/book-placeholder.png'),
(10, 'Рефакторинг', 'Мартин Фаулер', '978-5-8459-1002-1', 'Программирование', 'Улучшение проекта существующего кода без изменения его внешнего поведения.', 2024, 'assets/images/book-placeholder.png'),
(11, 'Предметно-ориентированное проектирование (DDD)', 'Эрик Эванс', '978-5-97060-999-0', 'Архитектура', 'Структурирование сложных программных систем на основе бизнес-моделей.', 2022, 'assets/images/book-placeholder.png'),
(12, 'Криптография и безопасность сетей', 'Уильям Сталлингс', '978-5-8459-1554-0', 'Безопасность', 'Математические и практические основы защиты информации в сетях.', 2023, 'assets/images/book-placeholder.png'),
(13, 'Компьютерные сети', 'Эндрю Таненбаум', '978-5-4461-1181-6', 'Сети', 'Классический учебник по принципам работы локальных и глобальных сетей.', 2021, 'assets/images/book-placeholder.png'),
(14, 'Операционные системы', 'Эндрю Таненбаум', '978-5-4461-1200-4', 'Операционные системы', 'Глубокий анализ архитектуры, процессов и управления памятью в ОС.', 2022, 'assets/images/book-placeholder.png'),
(15, 'Чистая архитектура', 'Роберт Мартин', '978-5-4461-0665-3', 'Программирование', 'Правила структурирования программных систем для гибкости и поддержки.', 2023, 'assets/images/book-placeholder.png'),
(16, 'Кафка: Полное руководство', 'Гвен Шапира', '978-5-97060-888-1', 'Базы данных', 'Организация потоковой передачи данных в реальном времени с помощью Apache Kafka.', 2024, 'assets/images/book-placeholder.png'),
(17, 'Проектирование веб-API', 'Арно Лоре', '978-5-97060-777-2', 'Веб-разработка', 'Практический разбор создания понятных и масштабируемых интерфейсов API.', 2023, 'assets/images/book-placeholder.png'),
(18, 'Docker на практике', 'Шон Кейн', '978-5-94074-999-5', 'DevOps', 'Методы контейнеризации приложений и управление микросервисной архитектурой.', 2022, 'assets/images/book-placeholder.png'),
(19, 'Kubernetes в действии', 'Марко Лукша', '978-5-97060-666-3', 'DevOps', 'Полноценное руководство по автоматизации развертывания и масштабирования.', 2023, 'assets/images/book-placeholder.png'),
(20, 'Непрерывное развертывание', 'Джез Хамбл', '978-5-8459-2001-9', 'DevOps', 'Автоматизация процессов сборки, тестирования и выпуска программного обеспечения.', 2021, 'assets/images/book-placeholder.png'),
(21, 'Искусственный интеллект: современный подход', 'Стюарт Рассел', '978-5-8459-1999-0', 'Научная литература', 'Главная теоретическая база по технологиям ИИ и агенторным системам.', 2024, 'assets/images/book-placeholder.png'),
(22, 'Глубокое обучение', 'Ян Гудфеллоу', '978-5-97060-555-4', 'Научная литература', 'Математические основы и алгоритмы нейронных сетей глубокого обучения.', 2022, 'assets/images/book-placeholder.png'),
(23, 'Тестирование dot com', 'Роман Савин', '978-5-90300-111-2', 'Тестирование', 'Популярное вводное руководство по ручному тестированию для новичков.', 2023, 'assets/images/book-placeholder.png'),
(24, 'Гибкое сознание', 'Кэрол Двек', '978-5-00100-222-3', 'Психология', 'Книга о психологии успеха и о том, как образ мышления влияет на обучение.', 2022, 'assets/images/book-placeholder.png'),
(25, 'Soft Skills для программистов', 'Джон Сонмез', '978-5-4461-0555-1', 'Программирование', 'Руководство по развитию карьеры, личной продуктивности и общения в IT.', 2024, 'assets/images/book-placeholder.png');

-- --------------------------------------------------------

--
-- Структура таблицы `book_copies`
--

CREATE TABLE IF NOT EXISTS `book_copies` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `book_id` bigint NOT NULL,
  `inventory_number` varchar(50) NOT NULL,
  `status` enum('available','borrowed','maintenance') NOT NULL DEFAULT 'available',
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `fk_book_copies_book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `book_copies`
--

INSERT INTO `book_copies` (`id`, `book_id`, `inventory_number`, `status`) VALUES
(1, 1, 'INV-2026-001', 'borrowed'),
(2, 1, 'INV-2026-002', 'borrowed'),
(3, 2, 'INV-2026-003', 'available'),
(4, 3, 'INV-2026-004', 'available'),
(5, 4, 'INV-2026-005', 'maintenance'),
(6, 5, 'INV-2026-006', 'available');

-- --------------------------------------------------------

--
-- Структура таблицы `borrows`
--

CREATE TABLE IF NOT EXISTS `borrows` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `copy_id` bigint NOT NULL,
  `user_id` bigint NOT NULL,
  `borrowed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `due_at` timestamp NOT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_borrows_copy_id` (`copy_id`),
  KEY `fk_borrows_user_id` (`user_id`)
) ;

--
-- Дамп данных таблицы `borrows`
--

INSERT INTO `borrows` (`id`, `copy_id`, `user_id`, `borrowed_at`, `due_at`, `returned_at`) VALUES
(1, 2, 2, '2026-11-01 07:00:00', '2026-11-15 07:00:00', NULL),
(2, 1, 3, '2026-12-08 10:33:21', '2026-12-22 10:33:21', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('librarian','reader') NOT NULL DEFAULT 'reader',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `created_at`) VALUES
(1, 'librarian_ivan', '$2y$10$V.ad.ha6qWBknl4N7xUp2ugVypw3oNxHKrbTlxHMdBhacUhRqJkHq', 'librarian', '2026-12-08 10:26:59'),
(2, 'student_petr', '$2y$10$V.ad.ha6qWBknl4N7xUp2ugVypw3oNxHKrbTlxHMdBhacUhRqJkHq', 'reader', '2026-12-08 10:26:59'),
(3, 'newsdf', '$2y$12$4iBOYsyF5g/jTfgE/BV8Pe2Qb06UgnmzFHvW17zWBNpV8uqnqoyQu', 'reader', '2026-12-08 10:32:23');

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `book_copies`
--
ALTER TABLE `book_copies`
  ADD CONSTRAINT `fk_book_copies_book_id` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `borrows`
--
ALTER TABLE `borrows`
  ADD CONSTRAINT `fk_borrows_copy_id` FOREIGN KEY (`copy_id`) REFERENCES `book_copies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_borrows_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
