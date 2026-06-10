-- SQL Database Setup Script for SENA Educational Platform Project
-- Database Name: educational_db

CREATE DATABASE IF NOT EXISTS `educational_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `educational_db`;

-- 1. Create users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Create courses Table
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `duration_hours` INT NOT NULL,
  `instructor` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Insert Sample Data for Users (Password: 123456)
INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Administrador', 'admin@plataforma.com', '$2y$10$vapBdZUfKI7Ioo39.yVLmecYWbykrIeRRe6b6SShkm8g1h/hYB7nu'),
(2, 'Aprendiz SENA', 'aprendiz@sena.edu.co', '$2y$10$vapBdZUfKI7Ioo39.yVLmecYWbykrIeRRe6b6SShkm8g1h/hYB7nu')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 4. Insert Sample Data for Courses
INSERT INTO `courses` (`id`, `title`, `description`, `duration_hours`, `instructor`) VALUES
(1, 'Desarrollo de APIs con PHP', 'Aprende a diseñar y construir APIs REST robustas utilizando PHP nativo, PDO y arquitectura limpia.', 40, 'Instructor SENA'),
(2, 'Fundamentos de Bases de Datos', 'Conceptos clave de modelado relacional, diseño y consultas SQL avanzadas en MySQL.', 30, 'Juan Pérez'),
(3, 'Introducción a Desarrollo Web', 'Maquetación web interactiva con HTML5, CSS3 moderno y lógica con JavaScript básico.', 60, 'María Gómez')
ON DUPLICATE KEY UPDATE `id`=`id`;
