-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 14 2026 г., 18:10
-- Версия сервера: 5.7.29-log
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `my-site`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `label`, `value`) VALUES
(1, 'Email команды', 'team@example.test'),
(2, 'Адрес', 'Учебный корпус, кабинет 205');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `sport` enum('Футбол','Волейбол','Шахматы') COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `created_at`, `sport`) VALUES
(1, 'Финал турнира по шахматам', 'Студенты колледжа соревновались в быстром турнире. Победил Иван Петров из группы 201.', '2026-10-14 05:00:00', 'Шахматы'),
(2, 'Матч по волейболу с соседним колледжем', 'Наша команда одержала победу со счётом 3:1. MVP матча — Анна Сидорова.', '2026-10-13 10:30:00', 'Волейбол'),
(3, 'Школьный футбольный чемпионат', 'Стартовал осенний чемпионат. Первая игра состоится в субботу на стадионе колледжа.', '2026-10-12 07:00:00', 'Футбол'),
(4, 'Тренировка по шахматам перед турниром', 'Команда готовилась к финалу. Тренер провёл разбор партий и тактических комбинаций.', '2026-10-11 04:00:00', 'Шахматы'),
(5, 'Открытый урок по волейболу', 'Студенты первого курса познакомились с правилами игры и базовыми приёмами.', '2026-10-10 09:00:00', 'Волейбол'),
(6, 'Футбольный матч против техникума в г. Уфа', 'Товарищеская встреча закончилась вничью 2:2. Голы забили Дмитрий и Алексей в БГАУ', '2026-10-09 11:00:00', 'Футбол'),
(7, 'Шахматный клуб ищет новых участников', 'Приглашаем всех желающих на занятия по вторникам и четвергам. Опыт не требуется.', '2026-10-08 06:00:00', 'Шахматы'),
(8, 'Волейбольная секция: набор открыт', 'Тренировки проходят в спортивном зале. Необходима спортивная форма и сменная обувь.', '2026-10-07 08:00:00', 'Волейбол'),
(9, 'Футбольная команда готовится к сезону', 'Новый тренер провёл первую тренировку. План на сезон — войти в тройку лучших.', '2026-10-06 05:00:00', 'Футбол'),
(10, 'Турнир \"Осенняя пешка\"', 'Ежегодное соревнование по быстрым шахматам. Призовой фонд — книги и грамоты.', '2026-10-05 07:00:00', 'Шахматы'),
(11, 'Волейбол: итоги недели', 'Три победы и одно поражение. Команда занимает второе место в лиге.', '2026-10-05 07:00:00', 'Волейбол'),
(12, 'Финал Кубка колледжа по футболу', 'Матч закончился со счётом 2:1... Подробный отчёт в разделе \"Итоги сезона\" и в группе <b>Футбол колледжа</b>.', '2026-10-04 04:00:00', 'Футбол');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Анна', 'anna@example.test', '$2y$10$E4g18drLEbW5zE74QUPCiecT7wneBsFd3UVk7pDAAxUFbFs13d5ye', 'user', '2026-12-14 14:40:47'),
(3, 'Редактор', 'editor@example.test', '$2y$10$nRc4l/x71qjlhg3KlWOGhOOaRG57DSlgzpuZ7YHnXURJylC7K1QhK', 'admin', '2026-12-14 14:42:25'),
(5, 'Читатель', 'reader@example.test', '$2y$10$Ax302gGlmwodFnzPiGhJke8ZNA70bAUwLLAWj6cMMYjmlsVmo/wG.', 'user', '2026-12-14 14:58:42');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
