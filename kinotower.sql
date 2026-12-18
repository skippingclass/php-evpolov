-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.4:3306
-- Время создания: Дек 04 2026 г., 08:49
-- Версия сервера: 8.4.8
-- Версия PHP: 8.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `kinotower`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `parent_id` int DEFAULT NULL,
  `deleted_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `parent_id`, `deleted_at`) VALUES
(1, 'Боевик', NULL, '2026-09-30');

-- --------------------------------------------------------

--
-- Структура таблицы `categories_films`
--

CREATE TABLE `categories_films` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `film_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `categories_films`
--

INSERT INTO `categories_films` (`id`, `category_id`, `film_id`) VALUES
(1, 1, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `countries`
--

CREATE TABLE `countries` (
  `id` smallint NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `countries`
--

INSERT INTO `countries` (`id`, `name`) VALUES
(1, 'Russia'),
(2, 'Russia');

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_categories`
--

CREATE TABLE `evpolov_categories` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `parent_id` int DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_categories`
--

INSERT INTO `evpolov_categories` (`id`, `name`, `parent_id`, `deleted_at`) VALUES
(1, 'Фантастика', NULL, NULL),
(2, 'Драма', NULL, NULL),
(3, 'Комедия', NULL, NULL),
(4, 'Киберпанк', 1, NULL),
(5, 'Ситком', 3, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_categories_films`
--

CREATE TABLE `evpolov_categories_films` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `film_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_categories_films`
--

INSERT INTO `evpolov_categories_films` (`id`, `category_id`, `film_id`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 2, 3),
(4, 3, 4),
(5, 3, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_countries`
--

CREATE TABLE `evpolov_countries` (
  `id` smallint NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_countries`
--

INSERT INTO `evpolov_countries` (`id`, `name`) VALUES
(1, 'США'),
(2, 'Казахстан'),
(3, 'Россия'),
(4, 'Великобритания'),
(5, 'Франция');

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_films`
--

CREATE TABLE `evpolov_films` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `country_id` smallint NOT NULL,
  `duration` smallint UNSIGNED NOT NULL,
  `year_of_issue` year NOT NULL,
  `age` tinyint UNSIGNED NOT NULL,
  `link_img` varchar(255) DEFAULT NULL,
  `link_kinopoisk` varchar(255) DEFAULT NULL,
  `link_video` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_films`
--

INSERT INTO `evpolov_films` (`id`, `name`, `country_id`, `duration`, `year_of_issue`, `age`, `link_img`, `link_kinopoisk`, `link_video`, `created_at`, `deleted_at`) VALUES
(1, 'Интерстеллар', 1, 169, '2014', 16, 'https://example.com', 'https://kinopoisk.ru', 'https://example.com', '2026-12-04 08:48:06', NULL),
(2, 'Рэкетир', 2, 80, '2007', 18, 'https://example.com', 'https://kinopoisk.ru', 'https://example.com', '2026-12-04 08:48:06', NULL),
(3, 'Брат', 3, 100, '1997', 18, 'https://example.com', 'https://kinopoisk.ru', 'https://example.com', '2026-12-04 08:48:06', NULL),
(4, 'Джентльмены', 4, 113, '2019', 18, 'https://example.com', 'https://kinopoisk.ru', 'https://example.com', '2026-12-04 08:48:06', NULL),
(5, '1+1', 5, 112, '2011', 16, 'https://example.com', 'https://kinopoisk.ru', 'https://example.com', '2026-12-04 08:48:06', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_genders`
--

CREATE TABLE `evpolov_genders` (
  `id` tinyint NOT NULL,
  `name` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_genders`
--

INSERT INTO `evpolov_genders` (`id`, `name`) VALUES
(1, 'Мужской'),
(2, 'Женский'),
(3, 'Другой'),
(4, 'Не указан'),
(5, 'Скрыт');

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_ratings`
--

CREATE TABLE `evpolov_ratings` (
  `id` int NOT NULL,
  `film_id` int NOT NULL,
  `user_id` int NOT NULL,
  `ball` tinyint UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_ratings`
--

INSERT INTO `evpolov_ratings` (`id`, `film_id`, `user_id`, `ball`, `created_at`) VALUES
(1, 1, 1, 10, '2026-12-04 08:48:06'),
(2, 2, 2, 9, '2026-12-04 08:48:06'),
(3, 3, 3, 9, '2026-12-04 08:48:06'),
(4, 4, 4, 8, '2026-12-04 08:48:06'),
(5, 5, 5, 10, '2026-12-04 08:48:06');

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_reviews`
--

CREATE TABLE `evpolov_reviews` (
  `id` int NOT NULL,
  `film_id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_approved` tinyint NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_reviews`
--

INSERT INTO `evpolov_reviews` (`id`, `film_id`, `user_id`, `message`, `created_at`, `is_approved`, `deleted_at`) VALUES
(1, 1, 1, 'Потрясающий фильм о космосе и времени!', '2026-12-04 08:48:06', 1, NULL),
(2, 2, 2, 'Классика отечественного кино, отличный сюжет.', '2026-12-04 08:48:06', 1, NULL),
(3, 3, 3, 'Атмосферное кино с сильным саундтреком.', '2026-12-04 08:48:06', 1, NULL),
(4, 4, 4, 'Очень стильный и динамичный фильм Гая Ричи.', '2026-12-04 08:48:06', 0, NULL),
(5, 5, 5, 'Добрый и вдохновляющий фильм на все времена.', '2026-12-04 08:48:06', 1, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `evpolov_users`
--

CREATE TABLE `evpolov_users` (
  `id` int NOT NULL,
  `fio` varchar(150) NOT NULL,
  `birthday` date DEFAULT NULL,
  `gender_id` tinyint NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `evpolov_users`
--

INSERT INTO `evpolov_users` (`id`, `fio`, `birthday`, `gender_id`, `email`, `password`, `created_at`, `deleted_at`) VALUES
(1, 'Евполов Алексей Сергеевич', '1995-05-12', 1, 'evpolov@example.com', 'hash_pass_1', '2026-12-04 08:48:06', NULL),
(2, 'Петрова Анна Сергеевна', '1998-08-23', 2, 'petrova@example.com', 'hash_pass_2', '2026-12-04 08:48:06', NULL),
(3, 'Сидоров Алексей Петрович', '1990-01-15', 1, 'sidorov@example.com', 'hash_pass_3', '2026-12-04 08:48:06', NULL),
(4, 'Смирнова Елена Викторовна', '2001-11-04', 2, 'smirnova@example.com', 'hash_pass_4', '2026-12-04 08:48:06', NULL),
(5, 'Козлов Дмитрий Андреевич', '1987-03-30', 1, 'kozlov@example.com', 'hash_pass_5', '2026-12-04 08:48:06', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `films`
--

CREATE TABLE `films` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `country_id` smallint NOT NULL,
  `duration` smallint NOT NULL,
  `year_of_issue` year NOT NULL,
  `age` tinyint UNSIGNED NOT NULL,
  `link_img` varchar(255) DEFAULT NULL,
  `link_kinopoisk` varchar(255) DEFAULT NULL,
  `link_video` varchar(255) NOT NULL,
  `created_at` date NOT NULL,
  `deleted_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `films`
--

INSERT INTO `films` (`id`, `name`, `country_id`, `duration`, `year_of_issue`, `age`, `link_img`, `link_kinopoisk`, `link_video`, `created_at`, `deleted_at`) VALUES
(1, 'Груз 200', 1, 100, '2001', 25, 'ВФУЫВ', 'ФВФЫФВ', 'ФВФЫ', '2026-09-17', '2026-09-30'),
(2, 'Merry Chrismas', 1, 2, '2000', 15, NULL, NULL, '', '2026-10-13', '2026-10-09'),
(3, 'Halloween', 2, 2, '2016', 16, NULL, NULL, '', '2026-10-08', '2026-10-11');

-- --------------------------------------------------------

--
-- Структура таблицы `genders`
--

CREATE TABLE `genders` (
  `id` tinyint NOT NULL,
  `name` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `genders`
--

INSERT INTO `genders` (`id`, `name`) VALUES
(1, 'Male');

-- --------------------------------------------------------

--
-- Структура таблицы `ratings`
--

CREATE TABLE `ratings` (
  `id` int NOT NULL,
  `film_id` int NOT NULL,
  `user_id` int NOT NULL,
  `ball` tinyint UNSIGNED NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `ratings`
--

INSERT INTO `ratings` (`id`, `film_id`, `user_id`, `ball`, `created_at`) VALUES
(1, 1, 3, 1, '2026-09-17');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `film_id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text NOT NULL,
  `created_at` date NOT NULL,
  `is_approved` tinyint NOT NULL DEFAULT '0',
  `deleted_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `film_id`, `user_id`, `message`, `created_at`, `is_approved`, `deleted_at`) VALUES
(1, 1, 3, 'Фильм бомба ваще', '2026-09-17', 0, '2026-09-30');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `fio` varchar(150) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` date NOT NULL,
  `deleted_at` date DEFAULT NULL,
  `gender_id` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `fio`, `birthday`, `email`, `password`, `created_at`, `deleted_at`, `gender_id`) VALUES
(3, 'Munaitpas Zhiger ', '2017-09-15', 'munajtpasziger@gmail.com', '123123', '2026-09-17', '2026-09-30', 1),
(4, 'Ivanov', '2026-10-12', 'ol/mail.com', '', '2026-10-14', '2026-10-04', 1),
(5, 'Simonov', '2026-10-12', 'mm.mail.com', '', '2026-10-12', '2026-10-02', 1);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Индексы таблицы `categories_films`
--
ALTER TABLE `categories_films`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `film_id` (`film_id`);

--
-- Индексы таблицы `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `evpolov_categories`
--
ALTER TABLE `evpolov_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evpolov_categories_parent` (`parent_id`);

--
-- Индексы таблицы `evpolov_categories_films`
--
ALTER TABLE `evpolov_categories_films`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evpolov_cf_category` (`category_id`),
  ADD KEY `fk_evpolov_cf_film` (`film_id`);

--
-- Индексы таблицы `evpolov_countries`
--
ALTER TABLE `evpolov_countries`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `evpolov_films`
--
ALTER TABLE `evpolov_films`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evpolov_films_country` (`country_id`);

--
-- Индексы таблицы `evpolov_genders`
--
ALTER TABLE `evpolov_genders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `evpolov_ratings`
--
ALTER TABLE `evpolov_ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evpolov_ratings_film` (`film_id`),
  ADD KEY `fk_evpolov_ratings_user` (`user_id`);

--
-- Индексы таблицы `evpolov_reviews`
--
ALTER TABLE `evpolov_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evpolov_reviews_film` (`film_id`),
  ADD KEY `fk_evpolov_reviews_user` (`user_id`);

--
-- Индексы таблицы `evpolov_users`
--
ALTER TABLE `evpolov_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evpolov_users_gender` (`gender_id`);

--
-- Индексы таблицы `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`id`),
  ADD KEY `country_id` (`country_id`);

--
-- Индексы таблицы `genders`
--
ALTER TABLE `genders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `film_id` (`film_id`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `film_id` (`film_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gender_id` (`gender_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `categories_films`
--
ALTER TABLE `categories_films`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `countries`
--
ALTER TABLE `countries`
  MODIFY `id` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `evpolov_categories`
--
ALTER TABLE `evpolov_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `evpolov_categories_films`
--
ALTER TABLE `evpolov_categories_films`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `evpolov_countries`
--
ALTER TABLE `evpolov_countries`
  MODIFY `id` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `evpolov_films`
--
ALTER TABLE `evpolov_films`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `evpolov_genders`
--
ALTER TABLE `evpolov_genders`
  MODIFY `id` tinyint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `evpolov_ratings`
--
ALTER TABLE `evpolov_ratings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `evpolov_reviews`
--
ALTER TABLE `evpolov_reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `evpolov_users`
--
ALTER TABLE `evpolov_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `films`
--
ALTER TABLE `films`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `genders`
--
ALTER TABLE `genders`
  MODIFY `id` tinyint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `categories_films`
--
ALTER TABLE `categories_films`
  ADD CONSTRAINT `categories_films_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `categories_films_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `evpolov_categories`
--
ALTER TABLE `evpolov_categories`
  ADD CONSTRAINT `fk_evpolov_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `evpolov_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `evpolov_categories_films`
--
ALTER TABLE `evpolov_categories_films`
  ADD CONSTRAINT `fk_evpolov_cf_category` FOREIGN KEY (`category_id`) REFERENCES `evpolov_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_evpolov_cf_film` FOREIGN KEY (`film_id`) REFERENCES `evpolov_films` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `evpolov_films`
--
ALTER TABLE `evpolov_films`
  ADD CONSTRAINT `fk_evpolov_films_country` FOREIGN KEY (`country_id`) REFERENCES `evpolov_countries` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `evpolov_ratings`
--
ALTER TABLE `evpolov_ratings`
  ADD CONSTRAINT `fk_evpolov_ratings_film` FOREIGN KEY (`film_id`) REFERENCES `evpolov_films` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_evpolov_ratings_user` FOREIGN KEY (`user_id`) REFERENCES `evpolov_users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `evpolov_reviews`
--
ALTER TABLE `evpolov_reviews`
  ADD CONSTRAINT `fk_evpolov_reviews_film` FOREIGN KEY (`film_id`) REFERENCES `evpolov_films` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_evpolov_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `evpolov_users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `evpolov_users`
--
ALTER TABLE `evpolov_users`
  ADD CONSTRAINT `fk_evpolov_users_gender` FOREIGN KEY (`gender_id`) REFERENCES `evpolov_genders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `films`
--
ALTER TABLE `films`
  ADD CONSTRAINT `films_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`gender_id`) REFERENCES `genders` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
