-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Май 05 2026 г., 03:46
-- Версия сервера: 10.8.4-MariaDB
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `dem`
--

-- --------------------------------------------------------

--
-- Структура таблицы `applications`
--

CREATE TABLE `applications` (
  `id` int(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `course_name` varchar(255) CHARACTER SET utf32 NOT NULL,
  `start_date` date NOT NULL,
  `payment_method` varchar(255) CHARACTER SET utf32 NOT NULL,
  `status` varchar(255) CHARACTER SET utf32 DEFAULT 'Новая',
  `review` text CHARACTER SET utf32 DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `applications`
--

INSERT INTO `applications` (`id`, `user_id`, `course_name`, `start_date`, `payment_method`, `status`, `review`) VALUES
(16, 23, 'цйвайыв', '2026-05-15', 'По карте', 'Обучение окончено', 'qdqwdqsds'),
(17, 23, 'pkqdkwqopdqwd', '2026-05-01', 'По карте', 'Обучение окончено', 'efewfwfdwf'),
(18, 23, 'fwefdqd', '2026-05-22', 'По карте', 'Обучение окончено', 'wyuwdfwdfsgh'),
(19, 24, 'fqtgqdqsdq', '2026-05-22', 'Наличными', 'Обучение окончено', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(255) CHARACTER SET utf32 NOT NULL,
  `password` varchar(255) CHARACTER SET utf32 NOT NULL,
  `fio` varchar(255) CHARACTER SET utf32 NOT NULL,
  `phone` varchar(255) CHARACTER SET utf32 NOT NULL,
  `email` varchar(255) CHARACTER SET utf32 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `fio`, `phone`, `email`) VALUES
(22, 'Admin', 'wywdfwdf', 'hedfkwjfkl', 'wywdfwdf', 'qtgwqywqsdfqwsd'),
(23, 'Max', '123', 'Фомин Максим Викторович', '79061077346', 'fominmax23@gmail.com'),
(24, 'Admin', 'qrfqtqsqds', 'qqsdqsd', 'qsdqtqwd', 'qdqwdfqwd');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`,`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
