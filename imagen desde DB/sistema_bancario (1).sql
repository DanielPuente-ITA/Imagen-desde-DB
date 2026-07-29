-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-07-2026 a las 02:03:56
-- Versión del servidor: 8.0.45
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_bancario`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int NOT NULL,
  `nombre` varchar(20) COLLATE utf8mb3_unicode_ci NOT NULL,
  `rfc` varchar(15) COLLATE utf8mb3_unicode_ci NOT NULL,
  `correo` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `telefono` varchar(16) COLLATE utf8mb3_unicode_ci NOT NULL,
  `usuario` varchar(16) COLLATE utf8mb3_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `id_cuenta` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `rfc`, `correo`, `telefono`, `usuario`, `password`, `id_cuenta`) VALUES
(1, 'James Hetfield', '6547825', 'gdyugfyqk@hotmail.com', '641956248', 'metallica', '$2y$10$Oqw1aBbM/rXKHbkXejhJFe0XUNB9b/xYurrPYney7g5i184G6WN7u', NULL),
(3, 'Jonathan Davis', '56246052', 'fWYLBLVBLk@hotmail.com', '47256256248', 'kORN', '$2y$10$9FiE7KYSfWC9c046wNBqKe5lJNb6MPCDarYYro3O.H7NLsep4VxB.', 3),
(4, 'Anthony Kiedis', '6725896', 'rhcp@hotmail.com', '646563828', 'Red HCP', '$2y$10$5LJiuVbQx/4dyRNzvp7a0eK9BE8JHXmsISWTOLAK3yxx3/iOAE6h.', 1),
(5, 'Daniel Puente', '6478915', 'danni@hotmial.com', '65472659', 'Daniel', '$2y$10$44BohvOGpfpmqs8PWxGY0eROQws9mdbCqR0okfmFEjC4usHM6gTF.', 1),
(6, 'Isabel Saldivar', '67259569', 'isa@hotmail.com', '7565', 'Isa', '$2y$10$3g3JWNBct.s8ZFAcve53D.q0l6nEB7.vNMnS1.Q9p7xj8TfhokZZS', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas`
--

CREATE TABLE `cuentas` (
  `id_cuenta` int NOT NULL,
  `numero_cuenta` varchar(16) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `saldo` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Volcado de datos para la tabla `cuentas`
--

INSERT INTO `cuentas` (`id_cuenta`, `numero_cuenta`, `saldo`) VALUES
(1, NULL, 1000),
(2, NULL, 2000),
(3, NULL, 5000),
(4, NULL, 5000),
(5, NULL, 1000),
(6, NULL, 7000);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD UNIQUE KEY `rfc` (`rfc`),
  ADD KEY `cliente_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `cuentas`
--
ALTER TABLE `cuentas`
  ADD PRIMARY KEY (`id_cuenta`),
  ADD UNIQUE KEY `numero_cuenta` (`numero_cuenta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `cuentas`
--
ALTER TABLE `cuentas`
  MODIFY `id_cuenta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `cliente_cuenta` FOREIGN KEY (`id_cuenta`) REFERENCES `cuentas` (`id_cuenta`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
