-- Ejecuta esto en phpMyAdmin o tu gestor de MySQL
CREATE DATABASE IF NOT EXISTS `cleanest-distribuidora`;
USE `cleanest-distribuidora`;

CREATE TABLE IF NOT EXISTS `mensajes_contacto` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `asunto` VARCHAR(200) NOT NULL,
  `mensaje` TEXT NOT NULL,
  `newsletter` TINYINT(1) DEFAULT 0,
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT
);