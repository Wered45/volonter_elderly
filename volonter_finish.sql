-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июл 02 2026 г., 13:31
-- Версия сервера: 10.1.48-MariaDB
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `volonter_finish`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id_categor` int(11) NOT NULL,
  `name_categor` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `opic` varchar(70) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id_categor`, `name_categor`, `opic`, `img`) VALUES
(1, 'Доставка продуктов', 'Привезем по списку, покажем чеки, соблюдаем пожелания по заменам.', 'bi-basket'),
(2, 'Доставка лекарств', 'Привезем лекарство по списку или по фото.', 'bi-bag-plus-fill'),
(3, 'Сопровождение к врачу', 'В поликлинику, МФЦ, на прогулку — бережно и с заботой.', 'bi-hospital'),
(4, 'Уборка квартиры', 'Поддержим чистоту, вынесем мусор, протрем пыль и вымоем пол.', 'bi-house-exclamation'),
(5, 'Мелкий ремонт', '', ''),
(6, 'Прогулки и общение', '', ''),
(7, 'Помощь с животными', '', ''),
(11, 'Помощь с документами', NULL, NULL),
(13, 'Оплата ЖКХ/квитанций', NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `elderly`
--

CREATE TABLE `elderly` (
  `id_elderly` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `age` int(11) NOT NULL,
  `relative_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `elderly`
--

INSERT INTO `elderly` (`id_elderly`, `id_user`, `age`, `relative_phone`) VALUES
(3, 8, 79, '8(454)324-15-74'),
(5, 12, 90, '8(521)864-45-96'),
(7, 18, 80, '8(521)864-34-74'),
(8, 21, 78, '8(965)455-80-51'),
(9, 22, 80, '8(915)862-58-91');

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `id_mes` int(11) NOT NULL,
  `id_request` int(11) NOT NULL,
  `id_from_user` int(11) NOT NULL,
  `id_to_user` int(11) NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_read` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`id_mes`, `id_request`, `id_from_user`, `id_to_user`, `message`, `created_at`, `is_read`) VALUES
(18, 3, 13, 13, 'Добрый день вам какую уборку надо сделать?', '2026-05-24 07:45:38', 1),
(19, 3, 8, 8, 'Мне нужно что-бы сделали влажную уборку', '2026-05-24 07:46:35', 1),
(20, 3, 13, 13, 'Хорошо', '2026-05-24 07:47:08', 1),
(21, 26, 8, 8, 'Добрый день мне нужно документры отнесть в сабес', '2026-05-25 00:24:50', 1),
(22, 26, 13, 13, 'Добрый день хорошо', '2026-05-25 00:26:03', 1),
(23, 30, 12, 12, 'Добрый день мне нужно чтобы отвезли барсика в кленику', '2026-05-25 09:06:06', 1),
(24, 43, 13, 13, 'Добрый день я вам нужно ещё что-то или все покупать по списку?', '2026-05-25 09:10:46', 1),
(25, 43, 12, 12, 'Добрый день нет не надо', '2026-05-25 09:11:43', 1),
(26, 43, 13, 13, 'Хорошо', '2026-05-25 09:12:08', 1),
(32, 30, 6, 6, 'Добрый день ', '2026-06-09 09:21:01', 1),
(33, 30, 6, 6, 'Хорошо', '2026-06-09 09:21:23', 1),
(34, 30, 6, 6, 'Добрый день ', '2026-06-09 09:25:12', 1),
(35, 30, 6, 6, 'srbbsbs', '2026-06-09 09:25:25', 1),
(36, 30, 6, 6, 'asfasf', '2026-06-09 09:26:01', 1),
(37, 45, 11, 11, 'Добрый день мне нужно собой брать предметы для уборки или вы выдадите', '2026-06-10 09:29:24', 1),
(38, 45, 18, 18, 'Я вам все выдам', '2026-06-10 09:30:01', 1),
(39, 45, 11, 11, 'Хорошо', '2026-06-10 09:30:26', 1),
(40, 46, 22, 22, 'Добрый день! Есть вопросы?', '2026-06-13 07:45:01', 1),
(41, 46, 13, 13, 'Нету вопросов', '2026-06-13 07:45:36', 1),
(42, 46, 22, 22, 'Хорошо', '2026-06-13 07:45:43', 1),
(43, 47, 22, 22, 'Добрый день!', '2026-06-13 07:50:53', 1),
(44, 47, 20, 20, 'Нужно что-то еще купить?', '2026-06-13 07:51:05', 1),
(45, 47, 22, 22, 'Нет', '2026-06-13 07:51:23', 1),
(46, 46, 22, 22, 'Добрый вечер', '2026-06-15 12:28:12', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `notifications`
--

CREATE TABLE `notifications` (
  `id_notificat` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `notifications`
--

INSERT INTO `notifications` (`id_notificat`, `id_user`, `title`, `message`, `is_read`, `created_at`) VALUES
(10, 8, 'Изменение статуса', 'Заявка №25 (Уборка квартиры) перешла в статус «Выполняется»', 1, '2026-05-04 05:10:21'),
(11, 8, 'Заявка выполнена', 'Заявка №25 (Уборка квартиры) выполнена. Пожалуйста, оставьте отзыв.', 1, '2026-05-04 05:10:30'),
(12, 8, 'Изменение статуса', 'Заявка №31 (Уборка квартиры) перешла в статус «Отмена»', 1, '2026-05-04 05:48:29'),
(13, 8, 'Волонтёр назначен', 'Ульянко Михаил Сергеевич(Уборка квартиры) назначен на вашу заявку №31', 1, '2026-05-06 05:35:00'),
(22, 11, 'Волонтёр назначен', 'Вы были назначен на заявку №31 (Сопровождение к врачу)', 1, '2026-05-06 05:52:20'),
(24, 11, 'Волонтёр назначен', 'Вы были назначен на заявку №32 (Прогулки и общение)', 0, '2026-05-06 21:25:10'),
(34, 8, 'Изменение статуса', 'Заявка №10 (Помощь с животными) перешла в статус «Отмена»', 1, '2026-05-09 07:29:28'),
(37, 11, 'Волонтёр назначен', 'Вы были назначен на заявку №38 (Доставка лекарств)', 0, '2026-05-09 07:49:10'),
(44, 16, 'Отмена в верификации', 'Причина отказа: Вы не правельно заполнели паспортные данные', 1, '2026-05-14 07:16:35'),
(49, 13, 'Волонтёр назначен', 'Вы были назначен на заявку №41 (Сопровождение к врачу)', 1, '2026-06-18 07:37:40'),
(55, 8, 'Изменение статуса', 'Заявка №31 (Сопровождение к врачу) перешла в статус «Принято в работу»', 1, '2026-05-20 07:31:22'),
(56, 8, 'Изменение статуса', 'Заявка №31 (Сопровождение к врачу) перешла в статус «Выполняется»', 0, '2026-05-20 07:31:23'),
(57, 8, 'Изменение статуса', 'Заявка №3 (Уборка квартиры) перешла в статус «Принято в работу»', 0, '2026-05-24 07:39:17'),
(58, 8, 'Изменение статуса', 'Заявка №3 (Уборка квартиры) перешла в статус «Выполняется»', 0, '2026-05-24 07:47:11'),
(59, 9, 'Новая заявка', '№43 пришла (Доставка продуктов)', 0, '2026-06-23 09:09:03'),
(61, 13, 'Волонтёр назначен', 'Вы были назначен на заявку №43 (Доставка продуктов)', 0, '2026-05-25 09:09:37'),
(64, 16, 'Отмена в верификации', 'Причина отказа: Вы не правельно заполнели паспортные данные', 0, '2026-06-08 04:30:59'),
(65, 8, 'Изменение статуса', 'Заявка №26 (Помощь с документами) перешла в статус «Принято в работу»', 0, '2026-06-09 09:36:54'),
(66, 8, 'Изменение статуса', 'Заявка №26 (Помощь с документами) перешла в статус «Выполняется»', 0, '2026-06-09 09:36:55'),
(68, 18, 'Волонтёр назначен', 'Павел Сергеевич Картонов(Уборка квартиры) назначен на вашу заявку №45', 0, '2026-06-10 09:27:10'),
(69, 11, 'Волонтёр назначен', 'Вы были назначен на заявку №45 (Уборка квартиры)', 0, '2026-06-10 09:27:10'),
(70, 18, 'Изменение статуса', 'Заявка №45 (Уборка квартиры) перешла в статус «Принято в работу»', 0, '2026-06-10 09:30:29'),
(71, 18, 'Изменение статуса', 'Заявка №45 (Уборка квартиры) перешла в статус «Выполняется»', 0, '2026-06-10 09:30:48'),
(73, 12, 'Изменение статуса', 'Заявка №30 (Помощь с животными) перешла в статус «Выполняется»', 0, '2026-06-11 04:26:10'),
(74, 12, 'Волонтёр назначен', 'Василия Ольга Александровна(Доставка продуктов) назначен на вашу заявку №44', 0, '2026-06-12 07:19:27'),
(75, 6, 'Волонтёр назначен', 'Вы были назначен на заявку №44 (Доставка продуктов)', 0, '2026-06-12 07:19:27'),
(76, 9, 'Новая заявка', '№46 пришла (Доставка продуктов)', 0, '2026-06-13 07:32:37'),
(77, 9, 'Новая заявка', '№47 пришла (Доставка лекарств)', 0, '2026-06-13 07:35:49'),
(78, 22, 'Волонтёр назначен', 'Морковин Евгений Александрович(Доставка продуктов) назначен на вашу заявку №46', 1, '2026-06-13 07:44:40'),
(80, 22, 'Изменение статуса', 'Заявка №46 (Доставка продуктов) перешла в статус «Принято в работу»', 1, '2026-06-13 07:45:44'),
(81, 22, 'Изменение статуса', 'Заявка №46 (Доставка продуктов) перешла в статус «Выполняется»', 1, '2026-06-13 07:45:47'),
(82, 22, 'Волонтёр назначен', 'Морковин Евгений Александрович(Доставка лекарств) назначен на вашу заявку №47', 1, '2026-06-13 07:50:23'),
(83, 20, 'Волонтёр назначен', 'Вы были назначен на заявку №47 (Доставка лекарств)', 0, '2026-06-13 07:50:23'),
(84, 22, 'Изменение статуса', 'Заявка №47 (Доставка лекарств) перешла в статус «Принято в работу»', 1, '2026-06-13 07:51:35'),
(85, 22, 'Изменение статуса', 'Заявка №47 (Доставка лекарств) перешла в статус «Выполняется»', 1, '2026-06-13 07:51:36'),
(86, 22, 'Волонтёр назначен', 'Морковин Евгений Александрович(Доставка продуктов) назначен на вашу заявку №46', 0, '2026-06-15 12:25:59'),
(87, 11, 'Волонтёр назначен', 'Вы были назначен на заявку №46 (Доставка продуктов)', 0, '2026-06-15 12:25:59'),
(88, 8, 'Изменение статуса', 'Заявка №26 (Помощь с документами) перешла в статус «Принято в работу»', 0, '2026-06-24 07:32:09'),
(89, 8, 'Изменение статуса', 'Заявка №26 (Помощь с документами) перешла в статус «Выполняется»', 0, '2026-06-24 07:32:10'),
(90, 8, 'Изменение статуса', 'Заявка №26 (Помощь с документами) перешла в статус «Принято в работу»', 0, '2026-07-02 07:35:47'),
(91, 8, 'Изменение статуса', 'Заявка №26 (Помощь с документами) перешла в статус «Выполняется»', 0, '2026-07-02 07:35:48');

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id_reques` int(11) NOT NULL,
  `id_elderly` int(11) NOT NULL,
  `id_volunteer` int(11) DEFAULT NULL,
  `id_categor` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `preferred_time` datetime NOT NULL,
  `contact_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photos` text COLLATE utf8mb4_unicode_ci,
  `photos_itog` text COLLATE utf8mb4_unicode_ci,
  `entrance` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `floor` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intercom` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `report_text` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ожидает назначения',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `reason_cancellation` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `completed_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id_reques`, `id_elderly`, `id_volunteer`, `id_categor`, `description`, `address`, `preferred_time`, `contact_phone`, `photos`, `photos_itog`, `entrance`, `floor`, `intercom`, `report_text`, `status`, `created_at`, `reason_cancellation`, `id_user`, `completed_date`) VALUES
(3, 3, 3, 4, 'Хочу что-бы мою квартиру убрали', 'Садовая 23', '2026-06-09 16:27:00', '8(241)351-34-42', '', '/uploads/6a2d0cea2adc2.jpeg', 'Садовая', '3', '234', 'Провел влажную уборку и вынесь весь мусор', 'Выполнено', '2026-06-11 10:20:02', '', NULL, '2026-06-13 10:55:22'),
(8, 3, 1, 5, 'Надо покрасить стену', 'Садовая 23', '2026-06-19 20:24:00', '8(241)351-34-42', '', '', 'Садовая', '', '', NULL, 'Ожидает назначения', '2026-06-21 08:25:58', '', NULL, NULL),
(10, 3, NULL, 7, 'Нужно отвести барсика к ветеренару', 'Комсомольская 11', '2026-04-23 13:50:00', '8(241)351-34-42', '', '', '', '', '', NULL, 'Отменена', '2026-04-21 08:45:45', 'Волонтер заболел', NULL, NULL),
(11, 3, 1, 4, 'Нужно прибраться в квартире', 'Садовая 23', '2026-04-22 09:19:00', '8(241)351-34-42', '', '/uploads/6a2d0b2feda0e.jpg', '', '', '', 'Убрал комнату', 'Выполнено', '2026-06-10 21:19:53', '', NULL, '2026-06-13 10:47:59'),
(21, 5, 2, 2, 'Нужно принести лекарство по исписку, а список будет на фото', 'г. Ростов-на-Дону ул. Ленина, д. 142, кв. 2', '2026-04-27 16:29:00', '8(241)351-34-42', '/uploads/1777210167_banner.jpeg', '', '144', '56', '25', 'Доставил все лекарства по списку', 'Выполнено', '2026-06-06 04:29:27', '', NULL, '2026-06-08 15:47:55'),
(22, 5, 3, 1, 'Нужно привести продукты: яйцо и молоко с белым хлебом', 'г. Ростов-на-Дону ул. Главная, д. 142, кв. 4', '2026-04-28 16:31:00', '8(641)631-54-77', '', NULL, '255', '4', '36', 'Привез продукты по списку и отдал пожелому', 'Выполнено', '2026-04-26 04:31:19', '', NULL, '2026-04-23 22:16:56'),
(25, 3, 2, 3, 'Нужно отвести мистера Михаила к стомотологу на прочедуру удаления передних зубов', 'г. Ростов-на-Дону ул. Главная, д. 142, кв. 4', '2026-05-02 12:30:00', '8(486)452-54-14', NULL, NULL, '45', '6', '255', 'Отвел мистера Михаила к зубному и после процедуры отвел домой', 'Выполнено', '2026-05-01 03:19:34', '', NULL, '2026-05-24 00:00:00'),
(26, 3, 3, 11, 'Нужно что-бы волонтер заполнил документы', 'г. Ростов-на-Дону ул. Пушкина, д. 142, кв. 4', '2026-05-03 15:00:00', '8(753)961-45-14', NULL, NULL, '45', '8', '35', NULL, 'Выполняется', '2026-06-07 03:44:57', '', NULL, '2026-06-09 18:48:04'),
(30, 5, 1, 7, 'Нужно что-бы пушка отвезли в клинику', 'г. Ростов-на-Дону ул. Пушкина, д. 142, кв. 4', '2026-05-04 16:30:00', '8(753)961-45-14', '', NULL, '45', '8', '156', NULL, 'Принято в работу', '2026-05-03 04:24:56', '', NULL, NULL),
(31, 3, 2, 3, 'Нужно отвести мистера Василия к врачу в 2 часа', 'Комсомольская 11', '2026-05-05 17:16:00', '8(965)455-80-51', '', '/uploads/6a2fb31fbbdd9.jpg', '45', '27', '277', 'Отвел к врачу мистера Михаила', 'Выполнено', '2026-06-14 04:24:56', '', NULL, '2026-06-15 11:09:03'),
(37, 5, 3, 4, 'Нужно что-бы помыли окна и вынесли мусор', 'г. Ростов-на-Дону ул. Пушкина, д. 142, кв. 4', '2026-05-08 17:47:00', '8(753)961-45-14', '', NULL, '45', '15', '373', 'Убрал комнату и вынесь весь мусор', 'Выполнено', '2026-05-07 08:47:32', NULL, NULL, '2026-05-31 00:00:00'),
(38, 5, 2, 2, 'Нужно что-бы привезли лекарство по списку. Список будет на фото.', 'г. Ростов-на-Дону ул. Пушкина, д. 142, кв. 4', '2026-05-10 13:50:00', '8(241)351-34-42', '/uploads/1778334484_kurs.jpeg', NULL, '45', '25', '373', 'Доставил все лекарство', 'Выполнено', '2026-05-09 07:48:04', NULL, NULL, '2026-04-29 22:15:15'),
(41, 5, 3, 3, 'Нужно отвести Ольгу к врачу', 'г. Ростов-на-Дону ул. Главная, д. 142, кв. 4', '2026-05-16 16:30:00', '8(521)864-45-96', '', NULL, '45', '25', '144', NULL, 'Выполнено', '2026-05-14 07:30:22', NULL, NULL, NULL),
(43, 5, 3, 1, 'Нужно что-бы привезли продукты', 'г. Ростов-на-Дону ул. Леннина, д. 142, кв. 4', '2026-05-27 15:00:00', '8(753)961-45-14', '/uploads/1779721743_foto3.png', NULL, '45', '25', '524', 'Привез продукты к пожелому человеку', 'Выполнено', '2026-05-25 09:09:03', NULL, NULL, '2026-05-26 15:45:52'),
(44, 5, NULL, 1, 'Нужно привести молоко', 'г. Ростов-на-Дону ул. Ленина, д. 142, кв. 2', '2026-06-24 11:50:07', '8(241)351-34-42', NULL, NULL, '12', '242', '42', NULL, 'Ожидает назначения', '2026-06-24 02:35:35', NULL, NULL, NULL),
(45, 7, 2, 4, 'Нужно сделать влажную уборку', 'г. Ростов-на-Дону, ул. Пушкина, д. 751, кв. 74', '2026-06-11 15:21:00', '8(241)351-34-42', '/uploads/1781105176_тренажеры.jpg', NULL, '65', '8', '456', 'Провел влажную уборку и вынесь весь мусор', 'Выполнено', '2026-06-10 09:26:16', NULL, NULL, '2026-06-10 18:31:53'),
(46, 9, 2, 1, 'Нужно доставить продукты по списку', 'г. Ростов-на-Дону, ул. Пушкина, д. 134, кв. 34', '2026-06-13 20:00:00', '8(915)862-58-91', '/uploads/1781357557_930c8d9341f3089e2930041e20524151.jpg', NULL, '1', '11', '344', NULL, 'Волонтёр назначен', '2026-06-13 07:32:37', NULL, NULL, '2026-06-13 16:46:23'),
(47, 9, NULL, 2, 'Нужно доставить лекарства по адресу', 'г. Ростов-на-Дону, ул. Пушкина, д. 134, кв. 34', '2026-06-25 16:35:00', '8(915)862-58-91', '', NULL, '4', '14', '22', NULL, 'Ожидает назначения', '2026-06-13 07:35:49', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id_reviews` int(11) NOT NULL,
  `id_requst` int(11) NOT NULL,
  `id_user_from` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id_reviews`, `id_requst`, `id_user_from`, `rating`, `comment`, `created_at`) VALUES
(1, 3, 8, 4, 'Все понравилось все пришло хорошо', '2026-04-10 05:19:32'),
(5, 11, 8, 4, 'Все окуратно убрано и все сделано на совесть', '2026-04-25 04:47:09'),
(6, 21, 12, 5, 'Лекарство пришли вовремя и все по списку', '2026-04-29 02:32:26'),
(8, 25, 8, 4, 'Все понравилось все хорошо', '2026-05-06 05:12:06'),
(9, 38, 12, 5, 'Все понравилось все пришло хорошо', '2026-05-09 07:51:48'),
(10, 41, 12, 4, 'Все круто все хорошо', '2026-05-14 07:40:42'),
(11, 45, 18, 4, 'Все окуратно убрано хороший волонтер', '2026-06-10 09:33:23'),
(12, 46, 22, 5, 'Отлично, исполнитель все быстро сделал!', '2026-06-13 07:46:48'),
(13, 47, 22, 4, 'Отлично', '2026-06-13 07:52:09');

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `id_role` int(11) NOT NULL,
  `name_role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `role`
--

INSERT INTO `role` (`id_role`, `name_role`) VALUES
(1, 'Пожилой человек'),
(2, 'Волонтер'),
(3, 'Координатор'),
(4, 'Администратор'),
(5, 'Руководитель');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adres` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `full_name`, `phone`, `email`, `adres`, `login`, `password`, `id_role`) VALUES
(6, 'Василий Михаил Серггевич', '8(241)351-34-42', 'michelle23uly@mail.ru', 'г. Краснодар ул. Гидростой', 'misha124t2', '$2y$10$zQKHwSgT5ho0ntesw6Pkn.t5NguBN.yCm1WxM/vipUJD2vnBADaM.', 2),
(8, 'Ульянко Михаил Сергеевич', '8(241)351-34-24', 'michelle23uly@mail.ru', 'г. Краснодар ул. Комсомольская', 'misha12', '$2y$10$HWQezrigIFiretGRLaG4z.EjFq.ZrhtkCZ.Ds0f8o0qaaFC89cL6q', 1),
(9, 'Василий Алексей Ефриморич', '8(452)664-26-26', 'michelle23uly@mail.ru', 'г. Краснодар ул. Комсомольская', 'cordinato31', '$2y$10$bZOggqYG7PprPkAstCI4de.//6QVThWksirPZ.NYC.Cb/Iju9XDwG', 3),
(11, 'Иван Иванов Сергеевич', '8(421)421-34-24', 'ivanod23gsa@mail.ru', 'г. Краснодар ул. Комсомольская', 'ivanov24', '$2y$10$wS3j6Mu03G2v9ocDNgonc.WM..U1XKkJVM6gPJAj76pYAeQdfXLnm', 2),
(12, 'Василия Ольга Александровна', '8(641)631-54-78', 'olyga41@mail.ru', 'г. Ростов-на-Дону, ул. Пушкина, д. 10, кв. 41', 'olyga41', '$2y$10$dWp5oLFaOjtysjVpIFdJHO1zHnR6FLwgV5LgcaTptpgu8ni3s8LHK', 1),
(13, 'Ефимов Михаил Серггевич', '8(551)242-14-59', 'michelle23@mail.ru', 'г. Ростов-на-Дону, ул. Ленина, д. 10', 'misha23', '$2y$10$Gh675m3OzRXL63NNvppEQuIplMtKpdeAIRcSsMX3x2XhxsCZZF1Ii', 2),
(14, 'Песоцкий Александр Сергеевич', '8(954)861-44-75', 'admin@admin.ru', 'г. Ростов-на-Дону, ул. Центральная', 'admin341', '$2y$10$0PTwR3KJ9fiT51WSiVeyS.RWI5f0fmnbAL5C4jM76GpuT9iDBzHnG', 4),
(16, 'Исаков Иванов Сергеевич', '8(965)455-80-51', 'michelle23uly@mail.ru', 'Краснодар', 'qqqqqqqqqqqqqqqqqqqqqq', '$2y$10$K6L6mbC4UXMa4AwSHojwI.cgAIVkBr8x5Er6pJaNxpgWMDEoSqjs.', 2),
(17, 'Исаков Петров Сергеевич', '8(954)861-44-75', 'director123@mail.ru', '', 'director123', '$2y$10$wS3j6Mu03G2v9ocDNgonc.WM..U1XKkJVM6gPJAj76pYAeQdfXLnm', 5),
(18, 'Павел Сергеевич Картонов', '8(864)561-45-24', 'pavel756irw@mail.ru', 'г. Ростов-на-Дону, ул. Пушкина, д. 751, кв. 74', 'pavel43', '$2y$10$jpyDxbtyAgE7r5PbrpWx2OxilesyrXl8mDFOdOc4KDbjrJskgsgk.', 1),
(20, 'Иван Меншинков Сергеевич', '8(451)745-12-98', 'mavulse52@mail.ru', 'г. Ростов-на-Дону, ул. Центральная', 'mavulse52', '$2y$10$m8/S5Zckfg52nfwygNfy.e6n.Mrtj4AebrZUNJJvuz0Y7tEfwoM3W', 2),
(21, 'Иванов Мартин Петров', '8(451)745-12-98', 'martin52@mail.ru', 'г. Ростов-на-Дону, ул. Ленина, д. 10', 'martin52', '$2y$10$00AXKIHdURuRO1v71F87ieqNZcf7UOPVVnnQ1/LNYhJyF1nStjbJW', 1),
(22, 'Морковин Евгений Александрович', '8(915)862-58-91', 'admin@yemorkovin.ru', 'г. Ростов-на-Дону, ул. Пушкина, д. 134, кв. 34', 'morkowin', '$2y$10$yvNG6vMNblMHI1K3MlSMz.pglKAsehun03oftT98SW.Ap2GrbXwp6', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `volunteer`
--

CREATE TABLE `volunteer` (
  `id_volunteer` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `date_birth` date NOT NULL,
  `skills` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_district` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `availability` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_vudan` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` text COLLATE utf8mb4_unicode_ci,
  `status_verif` enum('новый','подтверждена','отклонена') COLLATE utf8mb4_unicode_ci NOT NULL,
  `verif_volonter` text COLLATE utf8mb4_unicode_ci,
  `status_vol` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `volunteer`
--

INSERT INTO `volunteer` (`id_volunteer`, `id_user`, `date_birth`, `skills`, `work_district`, `availability`, `passport_data`, `passport_vudan`, `avatar`, `status_verif`, `verif_volonter`, `status_vol`) VALUES
(1, 6, '2026-04-07', 'доставка продуктов, уборка', 'Железнодорожный', 'ВТ-Ср 10:00 - 17:00', 'vBnMnDKeehZyBY11Dc5oQYi6qwzPX9i83aKDQGTnEWk=', 'ГУ МВД РОССИИ РОСТОВ-НА-ДОНУ', '/uploads/avatars/avatar_1777975023_1777975023.png', 'подтверждена', '', 0),
(2, 11, '2005-10-23', 'доставка продуктов, оплаты квитанции', 'Кировский', 'ВТ-Ср 10:00 - 17:30', 'z53ysSrJGRI3bXhA/JQ9Q3TfRU6Bn95o4d3i587UcC8=', 'ГУ МВД РОССИИ РОСТОВ-НА-ДОНУ', '/uploads/avatars/avatar_1782062648_1782062648.png', 'подтверждена', '', 0),
(3, 13, '2005-04-20', 'доставка продуктов', 'Ленинский', 'Вт-Чт 13:00 - 20:00', 'hno+N6Fe4J/TwWrtRHlSnwwplUyFgf4vUxWX6tkr3yo=', 'ГУ МВД РОССИИ РОСТОВ-НА-ДОНУ', '/uploads/avatars/avatar_1778766138_1778766138.jpg', 'подтверждена', '', 0),
(4, 16, '1999-04-29', 'доставка продуктов', 'Центральная', 'ВТ-Ср 10:00 - 17:00', 'YsGLUjBK67wtAvjDEADV60BV9p50qXlotAR1bkp/9Ks=', 'ГУ МВД РОССИИ РОСТОВ-НА-ДОНУ', NULL, 'новый', NULL, 1),
(6, 20, '2003-11-13', 'доставка', 'Центральная', 'ВТ-Ср 10:00 - 17:00', 'asA/CiuUnjmpWt0YhkXFJwXtPJDeVfI9OizkqmGDrW8=', 'ГУ МВД РОССИИ РОСТОВ-НА-ДОНУ', NULL, 'новый', NULL, 0);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_categor`);

--
-- Индексы таблицы `elderly`
--
ALTER TABLE `elderly`
  ADD PRIMARY KEY (`id_elderly`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_mes`),
  ADD KEY `id_request` (`id_request`),
  ADD KEY `id_from_user` (`id_from_user`),
  ADD KEY `id_to_user` (`id_to_user`);

--
-- Индексы таблицы `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id_notificat`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id_reques`),
  ADD KEY `id_categor` (`id_categor`),
  ADD KEY `id_elderly` (`id_elderly`),
  ADD KEY `requests_ibfk_2` (`id_volunteer`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id_reviews`),
  ADD KEY `id_user_from` (`id_user_from`),
  ADD KEY `id_requst` (`id_requst`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_role` (`id_role`);

--
-- Индексы таблицы `volunteer`
--
ALTER TABLE `volunteer`
  ADD PRIMARY KEY (`id_volunteer`),
  ADD KEY `id_user` (`id_user`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id_categor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `elderly`
--
ALTER TABLE `elderly`
  MODIFY `id_elderly` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `id_mes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT для таблицы `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id_notificat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id_reques` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id_reviews` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT для таблицы `volunteer`
--
ALTER TABLE `volunteer`
  MODIFY `id_volunteer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `elderly`
--
ALTER TABLE `elderly`
  ADD CONSTRAINT `elderly_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ограничения внешнего ключа таблицы `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`id_categor`) REFERENCES `categories` (`id_categor`),
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`id_volunteer`) REFERENCES `volunteer` (`id_volunteer`) ON UPDATE SET NULL,
  ADD CONSTRAINT `requests_ibfk_3` FOREIGN KEY (`id_elderly`) REFERENCES `elderly` (`id_elderly`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`);

--
-- Ограничения внешнего ключа таблицы `volunteer`
--
ALTER TABLE `volunteer`
  ADD CONSTRAINT `volunteer_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
