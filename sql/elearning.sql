-- =========================================================
-- E-LEARNING PLATFORM - DATABASE SCHEMA
-- Import this file in phpMyAdmin to create the database.
-- =========================================================

CREATE DATABASE IF NOT EXISTS `elearning`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `elearning`;

-- ---------------------------------------------------------
-- Table: users
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `participations`;
DROP TABLE IF EXISTS `formations`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id`   INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `role` ENUM('admin','client') NOT NULL DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin user (used by the "Login as Admin" button)
INSERT INTO `users` (`name`, `role`) VALUES ('admin', 'admin');

-- ---------------------------------------------------------
-- Table: formations
-- ---------------------------------------------------------
CREATE TABLE `formations` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `title`         VARCHAR(200) NOT NULL,
  `description`   TEXT NOT NULL,
  `price`         FLOAT NOT NULL DEFAULT 0,
  `difficulty`    TINYINT NOT NULL DEFAULT 1,
  `certification` VARCHAR(200) DEFAULT NULL,
  `tutor`         VARCHAR(150) DEFAULT NULL,
  `duration`      INT NOT NULL DEFAULT 0,
  `video_path`    VARCHAR(255) DEFAULT NULL,
  `likes`         INT NOT NULL DEFAULT 0,
  `chapters`      TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample formations (no real videos uploaded yet)
INSERT INTO `formations`
(`title`, `description`, `price`, `difficulty`, `certification`, `tutor`, `duration`, `video_path`, `likes`, `chapters`) VALUES
('Modern PHP MVC',          'Learn how to build clean PHP applications using strict MVC patterns and PDO.', 49.99, 2, 'PHP Developer Certificate', 'Sarah Mitchell', 1800, NULL, 12,
  '[{"title":"Introduction","time":0},{"title":"Routing","time":120},{"title":"Models with PDO","time":420},{"title":"Views & Templates","time":900}]'),
('JavaScript Essentials',   'Master the fundamentals of modern JavaScript and the DOM.',                    29.99, 1, 'JS Foundation',            'Alex Carter',     1500, NULL,  8,
  '[{"title":"Variables","time":0},{"title":"Functions","time":180},{"title":"DOM","time":600},{"title":"Async","time":1100}]'),
('Database Design with MySQL','Design relational schemas, write efficient queries and avoid common pitfalls.',59.00, 3, 'MySQL Pro',                'Daniel Owens',    2400, NULL,  5,
  '[{"title":"Schemas","time":0},{"title":"Joins","time":300},{"title":"Indexes","time":900},{"title":"Optimization","time":1700}]');

-- ---------------------------------------------------------
-- Table: participations
-- ---------------------------------------------------------
CREATE TABLE `participations` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`          INT NOT NULL,
  `formation_id`     INT NOT NULL,
  `views`            INT NOT NULL DEFAULT 0,
  `progress_seconds` INT NOT NULL DEFAULT 0,
  `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_user_formation` (`user_id`, `formation_id`),
  CONSTRAINT `fk_part_user`      FOREIGN KEY (`user_id`)      REFERENCES `users`(`id`)      ON DELETE CASCADE,
  CONSTRAINT `fk_part_formation` FOREIGN KEY (`formation_id`) REFERENCES `formations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
