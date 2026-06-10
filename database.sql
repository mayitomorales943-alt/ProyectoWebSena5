-- SQL Database Setup Script for SENA Project
-- Database Name: inventory_db

CREATE DATABASE IF NOT EXISTS `inventory_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `inventory_db`;

-- 1. Create categories Table
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Create products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `stock` INT NOT NULL,
  `category_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. Insert Sample Data for Categories
INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Tecnología', 'Dispositivos electrónicos, computadoras, celulares y accesorios.'),
(2, 'Hogar', 'Electrodomésticos, muebles y artículos de decoración para el hogar.'),
(3, 'Ropa y Calzado', 'Prendas de vestir, calzado y accesorios de moda.')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 4. Insert Sample Data for Products
INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category_id`) VALUES
(1, 'Smartphone Samsung Galaxy S23', 'Teléfono inteligente con 256GB de almacenamiento y cámara de 50MP.', 3499900.00, 15, 1),
(2, 'Licuadora Oster Reversible', 'Licuadora con jarra de vidrio de 1.5 litros y motor de 3 velocidades.', 350000.00, 25, 2),
(3, 'Camiseta Polo Azul', 'Camiseta tipo polo de algodón, talla M para hombre.', 85000.00, 50, 3),
(4, 'Laptop Lenovo ThinkPad L14', 'Computador portátil empresarial con procesador Intel Core i5 y 16GB RAM.', 4200000.00, 8, 1)
ON DUPLICATE KEY UPDATE `id`=`id`;
