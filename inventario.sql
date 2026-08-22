CREATE DATABASE IF NOT EXISTS `santuario_mascotas`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `santuario_mascotas`;

CREATE TABLE IF NOT EXISTS `inventario` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_mascota` varchar(100) NOT NULL,
  `costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `porc_venta` decimal(5,2) NOT NULL DEFAULT 0.00,
  `precio_venta` decimal(10,2) NOT NULL DEFAULT 0.00,
  `Imagen` varchar(255) NOT NULL DEFAULT '',
  `Fecha` date DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
