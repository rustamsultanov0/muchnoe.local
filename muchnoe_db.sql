-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.4:3306
-- Время создания: Дек 24 2026 г., 17:45
-- Версия сервера: 8.4.8
-- Версия PHP: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `muchnoe_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `access_rights`
--

CREATE TABLE `access_rights` (
  `ID_Access_rights` int NOT NULL,
  `Name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `access_rights`
--

INSERT INTO `access_rights` (`ID_Access_rights`, `Name`) VALUES
(1, 'ADMIN'),
(2, 'USER');

-- --------------------------------------------------------

--
-- Структура таблицы `category`
--

CREATE TABLE `category` (
  `ID_Category` int NOT NULL,
  `Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `category`
--

INSERT INTO `category` (`ID_Category`, `Name`) VALUES
(1, 'Хлеб'),
(2, 'Выпечка'),
(3, 'Десерты');

-- --------------------------------------------------------

--
-- Структура таблицы `feedback`
--

CREATE TABLE `feedback` (
  `ID_Feedback` int NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Message` text NOT NULL,
  `Created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `feedback`
--

INSERT INTO `feedback` (`ID_Feedback`, `Phone`, `Name`, `Message`, `Created_at`) VALUES
(1, '+79991234567', 'Анна', 'Подскажите, есть ли доставка на утро?', '2026-12-15 23:12:35'),
(2, '+79997654321', 'Иван', 'Очень вкусный хлеб на закваске!', '2026-12-15 23:12:35'),
(6, '+799999999999', 'abc', 'ВКУСНО', '2026-12-17 19:36:30');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `ID_Order` int NOT NULL,
  `ID_Users` int NOT NULL,
  `ID_Personal` int NOT NULL,
  `ID_Shopping_cart` int NOT NULL,
  `Overriden_address` varchar(255) DEFAULT NULL,
  `Order_status` varchar(100) DEFAULT NULL,
  `Order_date` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`ID_Order`, `ID_Users`, `ID_Personal`, `ID_Shopping_cart`, `Overriden_address`, `Order_status`, `Order_date`) VALUES
(11, 4, 1, 12, 'Г. Москва, ул. Ленина, 5', 'Новый', '2026-12-18 19:43:17'),
(12, 4, 1, 13, 'Г. Москва, ул. Ленина, 9', 'Новый', '2026-12-18 19:57:04'),
(13, 6, 1, 41, 'Г. Москва, ул. Ленина, 3', 'Новый', '2026-12-18 23:38:02'),
(14, 6, 1, 42, 'Адрес 1', 'Новый', '2026-12-18 23:48:12'),
(15, 5, 1, 47, 'Г. Москва, ул. Ленина, 51', 'Новый', '2026-12-24 15:21:42'),
(16, 6, 1, 49, 'Г. Москва, ул. Ленина, 9', 'Новый', '2026-12-24 15:57:40');

-- --------------------------------------------------------

--
-- Структура таблицы `personal`
--

CREATE TABLE `personal` (
  `ID_Personal` int NOT NULL,
  `ID_Position` int NOT NULL,
  `Full_name` varchar(255) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Birth_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `personal`
--

INSERT INTO `personal` (`ID_Personal`, `ID_Position`, `Full_name`, `Address`, `Phone`, `Birth_date`) VALUES
(1, 1, 'Белов Глеб Арсеньевич', '119590, Москва, ул. Улофа Пальме, 57', '+74952715924', '1988-06-14'),
(2, 1, 'Филиппов Матвей Савельевич', '123103, Москва, ул. Паршина, 7', '+74958255225', '1992-09-12'),
(3, 2, 'Зайцев Владислав Аркадьевич', '123103, Москва, ул. Паршина, 7', '+74952253225', '1991-02-03');

-- --------------------------------------------------------

--
-- Структура таблицы `positions`
--

CREATE TABLE `positions` (
  `ID_Position` int NOT NULL,
  `Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `positions`
--

INSERT INTO `positions` (`ID_Position`, `Name`) VALUES
(1, 'Курьер'),
(2, 'Администратор'),
(3, 'Пекарь');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `ID_Product` int NOT NULL,
  `ID_Category` int NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` text,
  `Price` decimal(10,2) NOT NULL,
  `Weight` int DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`ID_Product`, `ID_Category`, `Name`, `Description`, `Price`, `Weight`, `Image`) VALUES
(1, 2, 'Булочка с корицей', 'Свежая сдобная булочка с корицей и сахарной глазурью.', 210.00, 180, 'img/bun.jpg'),
(2, 1, 'Багет традиционный', 'Хрустящий французский багет из пшеничной муки.', 190.00, 250, 'img/baguette.jpg'),
(3, 3, 'Шоколадное пирожное', 'Пирожное с темным шоколадом и сливочным кремом.', 310.00, 150, 'img/cake.jpg'),
(4, 1, 'Хлеб на закваске', 'Ремесленный хлеб на натуральной закваске.', 320.00, 500, 'img/bread.jpg'),
(5, 2, 'Круассан', 'Слоеный круассан с маслом.', 180.00, 120, 'img/croissant.jpg'),
(6, 3, 'Тарталетка с ягодами', 'Песочная тарталетка со свежими ягодами.', 290.00, 200, 'img/tart.jpg'),
(10, 3, 'Торт Наполеон', 'Описание Торт Наполеон', 536.00, 130, 'img/products/6b24047e51284_napoleon.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `shopping_cart`
--

CREATE TABLE `shopping_cart` (
  `ID_Shopping_cart` int NOT NULL,
  `ID_Users` int NOT NULL,
  `ID_Product` int NOT NULL,
  `Count` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `shopping_cart`
--

INSERT INTO `shopping_cart` (`ID_Shopping_cart`, `ID_Users`, `ID_Product`, `Count`) VALUES
(12, 4, 10, 1),
(13, 4, 2, 2),
(14, 4, 4, 1),
(15, 4, 1, 1),
(16, 4, 5, 1),
(17, 4, 3, 1),
(18, 4, 6, 1),
(19, 4, 10, 2),
(41, 6, 6, 2),
(42, 6, 4, 1),
(43, 6, 5, 1),
(45, 6, 3, 10),
(46, 6, 6, 8),
(47, 5, 10, 3),
(48, 5, 2, 6),
(49, 6, 10, 1),
(50, 6, 5, 3),
(51, 6, 2, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `subscribers`
--

CREATE TABLE `subscribers` (
  `ID_Subscriber` int NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `subscribers`
--

INSERT INTO `subscribers` (`ID_Subscriber`, `Email`, `Created_at`) VALUES
(1, 'client1@example.com', '2026-12-15 23:12:35'),
(2, 'client2@example.com', '2026-12-15 23:12:35'),
(3, 'moipas68@gmail.com', '2026-12-17 18:38:44');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `ID_Users` int NOT NULL,
  `ID_Access_rights` int NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`ID_Users`, `ID_Access_rights`, `Phone`, `Password`) VALUES
(3, 2, '+799999999999', '$2y$12$yymaHEKCryOxX9cgjhns8ODONJWD8E2KN4RmKfVF2mufL8onNFQi2'),
(4, 2, '+7123123', '$2y$12$dM8iqqXcYqRY0040b/b9p.RGjehkdWNnNemsPczFoawdPbcd6ymPu'),
(5, 2, '+7901523573', '$2y$12$jmp2efPfeM8WrnU81xnGOOMd5d26UnqW0fc8Ogkhvz9FyxQasmNsq'),
(6, 1, '+79990000001', '$2y$12$TIGD6JyryIPdQNZBKI5lhes5fue1NY5FjutiZOsXttOt4yZY4clGW');

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `v_orders_personal`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `v_orders_personal` (
`Courier` varchar(255)
,`ID_Order` int
,`Order_date` datetime
,`Order_status` varchar(100)
,`Overriden_address` varchar(255)
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `v_products_categories`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `v_products_categories` (
`Category` varchar(100)
,`Description` text
,`ID_Product` int
,`Name` varchar(255)
,`Price` decimal(10,2)
,`Weight` int
);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `access_rights`
--
ALTER TABLE `access_rights`
  ADD PRIMARY KEY (`ID_Access_rights`);

--
-- Индексы таблицы `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`ID_Category`);

--
-- Индексы таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`ID_Feedback`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ID_Order`),
  ADD KEY `fk_order_users` (`ID_Users`),
  ADD KEY `fk_order_personal` (`ID_Personal`),
  ADD KEY `fk_order_cart` (`ID_Shopping_cart`);

--
-- Индексы таблицы `personal`
--
ALTER TABLE `personal`
  ADD PRIMARY KEY (`ID_Personal`),
  ADD KEY `fk_personal_position` (`ID_Position`);

--
-- Индексы таблицы `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`ID_Position`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`ID_Product`),
  ADD KEY `fk_products_category` (`ID_Category`);

--
-- Индексы таблицы `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD PRIMARY KEY (`ID_Shopping_cart`),
  ADD KEY `fk_cart_users` (`ID_Users`),
  ADD KEY `fk_cart_product` (`ID_Product`);

--
-- Индексы таблицы `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`ID_Subscriber`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID_Users`),
  ADD UNIQUE KEY `Phone` (`Phone`),
  ADD KEY `fk_users_rights` (`ID_Access_rights`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `access_rights`
--
ALTER TABLE `access_rights`
  MODIFY `ID_Access_rights` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `category`
--
ALTER TABLE `category`
  MODIFY `ID_Category` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `feedback`
--
ALTER TABLE `feedback`
  MODIFY `ID_Feedback` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `ID_Order` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `personal`
--
ALTER TABLE `personal`
  MODIFY `ID_Personal` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `positions`
--
ALTER TABLE `positions`
  MODIFY `ID_Position` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `ID_Product` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `shopping_cart`
--
ALTER TABLE `shopping_cart`
  MODIFY `ID_Shopping_cart` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT для таблицы `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `ID_Subscriber` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `ID_Users` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- --------------------------------------------------------

--
-- Структура для представления `v_orders_personal`
--
DROP TABLE IF EXISTS `v_orders_personal`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `v_orders_personal`  AS SELECT `o`.`ID_Order` AS `ID_Order`, `o`.`Order_status` AS `Order_status`, `o`.`Order_date` AS `Order_date`, `p`.`Full_name` AS `Courier`, `o`.`Overriden_address` AS `Overriden_address` FROM (`orders` `o` join `personal` `p` on((`o`.`ID_Personal` = `p`.`ID_Personal`))) ;

-- --------------------------------------------------------

--
-- Структура для представления `v_products_categories`
--
DROP TABLE IF EXISTS `v_products_categories`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `v_products_categories`  AS SELECT `p`.`ID_Product` AS `ID_Product`, `c`.`Name` AS `Category`, `p`.`Name` AS `Name`, `p`.`Description` AS `Description`, `p`.`Price` AS `Price`, `p`.`Weight` AS `Weight` FROM (`products` `p` join `category` `c` on((`p`.`ID_Category` = `c`.`ID_Category`))) ;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_cart` FOREIGN KEY (`ID_Shopping_cart`) REFERENCES `shopping_cart` (`ID_Shopping_cart`),
  ADD CONSTRAINT `fk_order_personal` FOREIGN KEY (`ID_Personal`) REFERENCES `personal` (`ID_Personal`),
  ADD CONSTRAINT `fk_order_users` FOREIGN KEY (`ID_Users`) REFERENCES `users` (`ID_Users`);

--
-- Ограничения внешнего ключа таблицы `personal`
--
ALTER TABLE `personal`
  ADD CONSTRAINT `fk_personal_position` FOREIGN KEY (`ID_Position`) REFERENCES `positions` (`ID_Position`);

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`ID_Category`) REFERENCES `category` (`ID_Category`);

--
-- Ограничения внешнего ключа таблицы `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`ID_Product`) REFERENCES `products` (`ID_Product`),
  ADD CONSTRAINT `fk_cart_users` FOREIGN KEY (`ID_Users`) REFERENCES `users` (`ID_Users`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_rights` FOREIGN KEY (`ID_Access_rights`) REFERENCES `access_rights` (`ID_Access_rights`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
