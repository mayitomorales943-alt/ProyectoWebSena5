-- Script SQL - API de Autenticación SENA
-- Base de datos: educational_db

CREATE DATABASE IF NOT EXISTS `educational_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `educational_db`;

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100)  NOT NULL,
  `email`      VARCHAR(150)  NOT NULL UNIQUE,
  `password`   VARCHAR(255)  NOT NULL,
  `created_at` TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos de prueba (contraseña: 123456)
INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Administrador', 'admin@plataforma.com',    '$2y$10$vapBdZUfKI7Ioo39.yVLmecYWbykrIeRRe6b6SShkm8g1h/hYB7nu'),
(2, 'Aprendiz SENA', 'aprendiz@sena.edu.co',    '$2y$10$vapBdZUfKI7Ioo39.yVLmecYWbykrIeRRe6b6SShkm8g1h/hYB7nu')
ON DUPLICATE KEY UPDATE `id`=`id`;
