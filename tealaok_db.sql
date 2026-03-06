SET NAMES utf8mb4;
SET time_zone = '+00:00';

DROP DATABASE IF EXISTS `tealaok_db`;
CREATE DATABASE `tealaok_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `tealaok_db`;

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `admin_id` INT(10) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(50) NOT NULL,
  `password` VARCHAR(260) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admins` (`admin_id`, `username`, `email`, `password`) VALUES
  (1, 'admin', 'admin@gmail.com', 'admin'),
  (3, 'soria', 'soria@gmail.com', 'soria'),
  (5, 'elaine', 'elaine@gmail.com', '12');

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `order_id` INT(20) NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(50) NOT NULL,
  `last_name` VARCHAR(50) NOT NULL,
  `contact_number` INT(50) NOT NULL,
  `address` VARCHAR(100) NOT NULL,
  `ordered_products` VARCHAR(50) NOT NULL,
  `quantity` INT(20) NOT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orders` (`order_id`, `first_name`, `last_name`, `contact_number`, `address`, `ordered_products`, `quantity`) VALUES
  (8, 'Carl Edem', 'Paquibot', 9, 'malabon', 'taro', 1),
  (11, 'sdf', 'asdfsd', 234, 'sdfasd2', 'asdf', 3),
  (12, 'sdfg', 'sdfg', 234, 'sdfg', 'sdf', 3),
  (13, 'earl john', 'manliguez', 23423, 'n/a', 'red', 1);

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `product_id` INT(10) NOT NULL AUTO_INCREMENT,
  `product_name` VARCHAR(20) NOT NULL,
  `product_description` VARCHAR(100) NOT NULL,
  `product_price` INT(10) NOT NULL,
  `product_img` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`product_id`, `product_name`, `product_description`, `product_price`, `product_img`) VALUES
  (11, 'red', 'matcharap', 89, 'matcha.jpeg'),
  (12, 'taro', 'taronginin mo', 45, 'butterfly.jpeg'),
  (13, 'royal', 'royal', 23, 'royal.jpeg'),
  (16, 'Chai', 'Creamy', 89, 'chai.jpeg'),
  (17, 'Red Velvet', 'yummy', 89, 'tiger.jpeg'),
  (18, 'thai', 'thai', 67, 'thai.jpeg');

DROP TABLE IF EXISTS `team`;
CREATE TABLE `team` (
  `team_id` INT(10) NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(20) NOT NULL,
  `last_name` VARCHAR(20) NOT NULL,
  `team_role` VARCHAR(50) NOT NULL,
  `team_img` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`team_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `team` (`team_id`, `first_name`, `last_name`, `team_role`, `team_img`) VALUES
  (1, 'Carl Edem', 'Paquibot', 'Leader', 'carl.jpg'),
  (4, 'Elaine', 'Watimar', 'Member', 'elaine.jpeg'),
  (5, 'Jerico', 'Mondano', 'Member', 'jerico.jpg'),
  (6, 'Maria Gemma ', 'Mondelo', 'Member', 'gemma.jpeg'),
  (7, 'Earl John', 'Manligquez', 'Member', 'earljohn.jpeg'),
  (9, 'Jonnel', 'Tampus', 'Member', 'jonnel.jpg');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(50) NOT NULL,
  `password` VARCHAR(260) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
  (8, 'maeliza', 'eliza@gmail.com', '$2y$10$Wor1XbFVNPsXnQgt/Ctkhubx4ibBrQb7MTdOrIZKq/1VTGGNKGo1y'),
  (20, 'elizaeliza', 'elizaeliza@gmail.com', '$2y$10$ei91i5eQluPN5EreqwGejuZLy/zF2bLuz1zDolMWih.5pDPIkUWZm'),
  (21, 'maria', 'maria@gmail.com', '$2y$10$STZtRgd6lInj9hn.WBEZP.R.CmP0Cxo0HAHldV15hCQc6W2GGftIW'),
  (23, 'meme', 'meme@gmail.com', '$2y$10$k1gwiT4tEwebEcnPY/YK9.xMTnkFGK2o0xyEpvP50TpJg9.3GiTpK'),
  (30, 'nemuel', 'nemuel@gmail.com', '$2y$10$EKxbIt97RrTurGQpKTulmOHYh4hbxXy7wr8PvpzFur0JK/kP3mG0a'),
  (32, 'nemnem', 'nemnem@gmail.com', '$2y$10$SLta2JglAeDkhQ4vfthaHOaqZZmCbUMZc7dqOq/Hr.l40Xd6sS8f6'),
  (33, 'carlcarl@gmail.com', 'carlcarl@gmail.com', '$2y$10$K/bmAtSYyByqn.IpX1YXp.whRCaxSloJKQJPlel3A6xyL2WdAT0oi'),
  (34, 'sdasf', 'asf@sadf', '$2y$10$lf21NugnVMcLb9UC/po0F.mOHhVJo5hU89bSRVoFVCVAHDSUidTV.'),
  (35, 'carl', 'carl@gmail.com', '$2y$10$yBY3YWWSmUppdMFmmwIHcO3i7A3Nh7Jn2Gskt/31LvFkV77Jhou6i'),
  (36, 'jerico123', 'jerico@gmail.com', '$2y$10$qFrCDU89oglTIho/X4/qDOkzqiSqbd1WFdGmJlPJNZZPGNA7cJcs.'),
  (37, 'user', 'user@gmail.com', '$2y$10$N/7iaFVVDo2GL2vnJGMZRuGrawvohgh4l9i0yIFXiIkKgCoUMHW1G'),
  (41, 'gema', 'gemamondelo@gmail.com', '$2y$10$eqKAzABtRcvvxOI/nwM.x.5SFCNq1nr8294AXGJC24FynEbgBJrqO'),
  (42, 'ex', 'ex@gmail.com', '$2y$10$jFdSvu.uzer2uec8IUbUyu2gIEXPqI5RIbaJX.cCL2woYFkJFELAO'),
  (43, 'a', 'a@gmail.com', '$2y$10$Hd5C8TdEiC1uMn1XR2andOow0kxRA6/5BrVsbeeKgiM8s6tglGO1m');
