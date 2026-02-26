-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3307
-- Время создания: Фев 19 2026 г.
-- Версия сервера: 10.7.5-MariaDB
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `GameZone`
--
CREATE DATABASE IF NOT EXISTS `GameZone` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `GameZone`;

-- --------------------------------------------------------
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('active','passive') NOT NULL,
  `count` int(11) NOT NULL DEFAULT 1,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Структура таблицы `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Структура таблицы `feedback`
--

CREATE TABLE `feedback` (
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_10_17_142501_create_products_table', 1);

-- --------------------------------------------------------
-- Структура таблицы `order`
--

CREATE TABLE `order` (
  `id` int(11) NOT NULL,
  `status` enum('active','clouse') NOT NULL,
  `feedback` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Структура таблицы `order_cart`
--

CREATE TABLE `order_cart` (
  `order_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Структура таблицы `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Структура таблицы `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` int(4) NOT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `in_stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products` (Игры по категориям)
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category`, `year`, `country`, `model`, `in_stock`, `created_at`, `updated_at`) VALUES
-- Экшен игры
(1, 'Cyberpunk 2077: Phantom Liberty', 'Дополнение к культовой игре Cyberpunk 2077 с новым районом Найт-Сити и захватывающим шпионским сюжетом. Полное погружение в мир будущего.', '1999.00', 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Экшен', 2023, 'Польша', 'Expansion', 50, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(2, 'God of War: Ragnarok', 'Продолжение эпической истории Кратоса и Атрея в мире скандинавской мифологии. Битва с богами Асгарда начинается.', '3999.00', 'https://images.unsplash.com/photo-1511512578047-dfb367046420?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Экшен', 2022, 'США', 'Deluxe Edition', 30, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(3, 'Spider-Man 2', 'Продолжение приключений Питера Паркера и Майлза Моралеса. Новые враги, расширенный открытый мир и эпические сражения.', '3699.00', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Экшен', 2023, 'США', 'Standard Edition', 35, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(4, 'Assassins Creed Mirage', 'Возвращение к истокам серии. Станьте мастером-ассасином в Багдаде IX века и раскройте тайны Древнего Аламута.', '2999.00', 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Экшен', 2023, 'Франция', 'Standard Edition', 45, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(5, 'Resident Evil 4 Remake', 'Полный ремейк классического хоррора. Леон Кеннеди отправляется в Испанию для спасения дочери президента.', '2799.00', 'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Экшен', 2023, 'Япония', 'Deluxe Edition', 40, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),

-- RPG игры
(6, 'Baldurs Gate 3', 'Глубокая РПГ в стиле Dungeons & Dragons с нелинейным сюжетом, развитой системой диалогов и тактическими боями.', '2799.00', 'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'RPG', 2023, 'Бельгия', 'Digital Deluxe', 40, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(7, 'Hogwarts Legacy', 'Откройте для себя Хогвартс 1800-х годов. Исследуйте замок, учите заклинания и раскрывайте древние тайны волшебного мира.', '2999.00', 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'RPG', 2023, 'США', 'Standard Edition', 75, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(8, 'Starfield', 'Масштабная космическая РПГ от создателей Skyrim. Исследуйте галактику, стройте корабли и находите новые планеты.', '2999.00', 'https://images.unsplash.com/photo-1446776653964-20c1d3a81b06?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'RPG', 2023, 'США', 'Premium Edition', 45, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(9, 'Final Fantasy XVI', 'Эпическая японская РПГ с захватывающей боевой системой и драматичным сюжетом о войне эйконов.', '3499.00', 'https://images.unsplash.com/photo-1511512578047-dfb367046420?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'RPG', 2023, 'Япония', 'Collector Edition', 25, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(10, 'The Witcher 3: Complete Edition', 'Полное издание легендарной РПГ со всеми дополнениями. Последнее приключение Геральта из Ривии.', '1499.00', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'RPG', 2022, 'Польша', 'Complete Edition', 100, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),

-- Шутеры
(11, 'Call of Duty Modern Warfare III', 'Новая часть популярного шутера с динамичным мультиплеером и захватывающей кампанией.', '3299.00', 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Шутер', 2023, 'США', 'Vault Edition', 60, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(12, 'Counter-Strike 2 Prime', 'Продолжение легендарного тактического шутера. Обновлённая графика и улучшенная механика.', '1999.00', 'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Шутер', 2023, 'США', 'Prime Status', 200, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(13, 'Overwatch 2 Watchpoint Pack', 'Командный шутер от Blizzard с уникальными героями. Pack включает эксклюзивные скины.', '2499.00', 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Шутер', 2023, 'США', 'Watchpoint Pack', 80, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(14, 'Battlefield 2042 Gold', 'Масштабные сражения будущего с динамической погодой и разрушаемостью.', '1999.00', 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Шутер', 2023, 'Швеция', 'Gold Edition', 55, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),

-- Стратегии
(15, 'Age of Empires IV Anniversary', 'Легендарная стратегия в реальном времени. Anniversary издание с дополнительными цивилизациями.', '1999.00', 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Стратегия', 2023, 'Великобритания', 'Anniversary Edition', 70, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(16, 'Civilization VI Platinum', 'Пошаговая стратегия о построении величайшей империи. Platinum включает все DLC.', '1799.00', 'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Стратегия', 2023, 'США', 'Platinum Edition', 65, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(17, 'StarCraft Remastered', 'Классическая стратегия в обновлённой графике. Битва терранов, зергов и протоссов.', '999.00', 'https://images.unsplash.com/photo-1446776653964-20c1d3a81b06?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Стратегия', 2023, 'США', 'Remastered', 90, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(18, 'Total War Warhammer III', 'Эпическая стратегия с элементами RPG. Битва богов Хаоса и Королевств Смертных.', '2999.00', 'https://images.unsplash.com/photo-1511512578047-dfb367046420?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Стратегия', 2023, 'Великобритания', 'Standard Edition', 35, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),

-- Симуляторы
(19, 'Microsoft Flight Simulator Premium', 'Реалистичный авиасимулятор с детализированной картой Земли. Premium Deluxe версия.', '4999.00', 'https://images.unsplash.com/photo-1446776653964-20c1d3a81b06?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Симулятор', 2023, 'США', 'Premium Deluxe', 20, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(20, 'Farming Simulator 23', 'Симулятор фермера с современной техникой. Выращивайте культуры и разводите животных.', '1999.00', 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Симулятор', 2023, 'Германия', 'Standard Edition', 85, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(21, 'The Sims 4 Complete Collection', 'Жизненный симулятор со всеми дополнениями. Создавайте дома и управляйте жизнями симов.', '2499.00', 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Симулятор', 2023, 'США', 'Complete Collection', 95, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(22, 'Euro Truck Simulator 2 Black Sea', 'Симулятор дальнобойщика с новыми маршрутами. Black Sea Edition с Балканами.', '999.00', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Симулятор', 2023, 'Чехия', 'Black Sea Edition', 110, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),

-- Приключения
(23, 'The Legend of Zelda Tears of Kingdom', 'Продолжение Breath of the Wild с новыми механиками и эпическим сюжетом в небе и под землёй.', '4299.00', 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Приключение', 2023, 'Япония', 'Standard Edition', 25, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(24, 'Uncharted Legacy of Thieves', 'Сборник ремастеров Uncharted 4 и Lost Legacy. Приключения Нейтана Дрейка.', '2999.00', 'https://images.unsplash.com/photo-1511512578047-dfb367046420?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Приключение', 2023, 'США', 'Legacy Collection', 40, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(25, 'Sea of Thieves 20th Anniversary', 'Пиратское приключение с кооперативом. Исследуйте океаны и ищите сокровища.', '1499.00', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Приключение', 2023, 'Великобритания', 'Anniversary Edition', 75, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),

-- Спорт
(26, 'EA Sports FC 24 Ultimate', 'Новая футбольная серия от EA. Ultimate Edition с бонусами.', '3999.00', 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Спорт', 2023, 'Канада', 'Ultimate Edition', 100, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(27, 'NBA 2K24 Kobe Bryant Edition', 'Баскетбольный симулятор с легендарным Коби Брайантом на обложке.', '2999.00', 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Спорт', 2023, 'США', 'Kobe Edition', 60, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(28, 'F1 23 Champions Edition', 'Официальная игра чемпионата Формулы-1. Champions Edition с бонусами.', '2799.00', 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Спорт', 2023, 'Великобритания', 'Champions Edition', 50, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),

-- Инди
(29, 'Hollow Knight Silksong', 'Продолжение культового метроидвании. Играйте за Хорнет в новом приключении.', '1499.00', 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Инди', 2024, 'Австралия', 'Standard Edition', 150, '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(30, 'Hades II Early Access', 'Рогалик от Supergiant Games. Сестра Загрея в новом подземном приключении.', '1299.00', 'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Инди', 2024, 'США', 'Early Access', 200, '2026-02-19 10:00:00', '2026-02-19 10:00:00');

-- --------------------------------------------------------
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `updated_at`, `created_at`) VALUES
(1, 'Admin', 'admin@gamezone.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '79962162934', '2026-02-19 10:00:00', '2026-02-19 10:00:00'),
(2, 'Test User', 'test@gamezone.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '89999999999', '2026-02-19 10:00:00', '2026-02-19 10:00:00');

--
-- Индексы сохранённых таблиц
--

ALTER TABLE `cart` ADD PRIMARY KEY (`id`);
ALTER TABLE `failed_jobs` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);
ALTER TABLE `feedback` ADD PRIMARY KEY (`user_id`);
ALTER TABLE `migrations` ADD PRIMARY KEY (`id`);
ALTER TABLE `order` ADD PRIMARY KEY (`id`);
ALTER TABLE `password_resets` ADD KEY `password_resets_email_index` (`email`);
ALTER TABLE `personal_access_tokens` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`), ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);
ALTER TABLE `products` ADD PRIMARY KEY (`id`);
ALTER TABLE `users` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `users_email_unique` (`email`);

ALTER TABLE `cart` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `failed_jobs` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `migrations` MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `order` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `personal_access_tokens` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `products` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `users` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
