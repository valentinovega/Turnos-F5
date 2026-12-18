-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-12-2026 a las 00:07:09
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyectofinal`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `canchas`
--

CREATE TABLE `canchas` (
  `id_cancha` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `tipo` enum('Cubierta','Al aire libre') NOT NULL,
  `estado` enum('Disponible','Mantenimiento') NOT NULL DEFAULT 'Disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `canchas`
--

INSERT INTO `canchas` (`id_cancha`, `nombre`, `tipo`, `estado`) VALUES
(7, 'Cancha cubierta', 'Cubierta', 'Disponible'),
(8, 'Cancha al aire libre 1', 'Al aire libre', 'Disponible'),
(9, 'Cancha al aire libre 2', 'Al aire libre', 'Disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodos_de_pago`
--

CREATE TABLE `metodos_de_pago` (
  `id_metodo_de_pago` int(11) NOT NULL,
  `tipo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `metodos_de_pago`
--

INSERT INTO `metodos_de_pago` (`id_metodo_de_pago`, `tipo`) VALUES
(7, 'Efectivo'),
(8, 'Transferencia bancaria'),
(9, 'Mercado Pago');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id_reserva` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_turno` int(11) NOT NULL,
  `id_metodo_de_pago` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `estado` enum('Pendiente','Confirmada','Cancelada') NOT NULL DEFAULT 'Pendiente',
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id_reserva`, `id_usuario`, `id_turno`, `id_metodo_de_pago`, `precio`, `estado`, `fecha_creacion`) VALUES
(3, 1, 128, 7, 0.00, 'Cancelada', '2026-12-02 19:56:14'),
(5, 3, 194, 7, 0.00, 'Pendiente', '2026-12-07 10:02:16'),
(6, 3, 195, 9, 0.00, 'Pendiente', '2026-12-07 10:07:32'),
(7, 3, 196, 9, 0.00, 'Pendiente', '2026-12-07 10:15:48'),
(8, 3, 197, 8, 0.00, 'Pendiente', '2026-12-07 10:21:14'),
(9, 3, 198, 9, 0.00, 'Pendiente', '2026-12-07 10:47:16'),
(10, 3, 199, 9, 0.00, 'Pendiente', '2026-12-08 11:25:38'),
(11, 3, 200, 8, 0.00, 'Confirmada', '2026-12-08 11:28:12'),
(12, 4, 201, 8, 0.00, 'Pendiente', '2026-12-11 19:58:27'),
(13, 1, 202, 7, 0.00, 'Confirmada', '2026-12-11 20:02:39'),
(14, 3, 203, 8, 0.00, 'Pendiente', '2026-12-11 20:03:49'),
(15, 5, 204, 8, 0.00, 'Confirmada', '2026-12-11 20:38:39'),
(16, 3, 205, 7, 0.00, 'Pendiente', '2026-12-13 20:57:01'),
(17, 3, 206, 7, 0.00, 'Pendiente', '2026-12-14 18:32:55'),
(18, 2, 207, 8, 0.00, 'Cancelada', '2026-12-17 15:01:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre`) VALUES
(1, 'Administrador'),
(2, 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id_turno` int(11) NOT NULL,
  `id_cancha` int(11) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `fecha` date NOT NULL,
  `precio` decimal(10,2) NOT NULL DEFAULT 30000.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `turnos`
--

INSERT INTO `turnos` (`id_turno`, `id_cancha`, `hora_inicio`, `hora_fin`, `fecha`, `precio`) VALUES
(128, 7, '16:00:00', '17:00:00', '2026-12-03', 30000.00),
(129, 7, '16:00:00', '17:00:00', '2026-12-04', 30000.00),
(130, 8, '16:00:00', '17:00:00', '2026-12-03', 30000.00),
(131, 8, '16:00:00', '17:00:00', '2026-12-04', 30000.00),
(132, 9, '16:00:00', '17:00:00', '2026-12-03', 30000.00),
(133, 9, '16:00:00', '17:00:00', '2026-12-04', 30000.00),
(134, 7, '17:00:00', '18:00:00', '2026-12-03', 30000.00),
(135, 7, '17:00:00', '18:00:00', '2026-12-04', 30000.00),
(136, 8, '17:00:00', '18:00:00', '2026-12-03', 30000.00),
(137, 8, '17:00:00', '18:00:00', '2026-12-04', 30000.00),
(138, 9, '17:00:00', '18:00:00', '2026-12-03', 30000.00),
(139, 9, '17:00:00', '18:00:00', '2026-12-04', 30000.00),
(140, 7, '18:00:00', '19:00:00', '2026-12-03', 30000.00),
(141, 7, '18:00:00', '19:00:00', '2026-12-04', 30000.00),
(142, 8, '18:00:00', '19:00:00', '2026-12-03', 30000.00),
(143, 8, '18:00:00', '19:00:00', '2026-12-04', 30000.00),
(144, 9, '18:00:00', '19:00:00', '2026-12-03', 30000.00),
(145, 9, '18:00:00', '19:00:00', '2026-12-04', 30000.00),
(146, 7, '19:00:00', '20:00:00', '2026-12-03', 30000.00),
(147, 7, '19:00:00', '20:00:00', '2026-12-04', 30000.00),
(148, 8, '19:00:00', '20:00:00', '2026-12-03', 30000.00),
(149, 8, '19:00:00', '20:00:00', '2026-12-04', 30000.00),
(150, 9, '19:00:00', '20:00:00', '2026-12-03', 30000.00),
(151, 9, '19:00:00', '20:00:00', '2026-12-04', 30000.00),
(152, 7, '20:00:00', '21:00:00', '2026-12-03', 30000.00),
(153, 7, '20:00:00', '21:00:00', '2026-12-04', 30000.00),
(154, 8, '20:00:00', '21:00:00', '2026-12-03', 30000.00),
(155, 8, '20:00:00', '21:00:00', '2026-12-04', 30000.00),
(156, 9, '20:00:00', '21:00:00', '2026-12-03', 30000.00),
(157, 9, '20:00:00', '21:00:00', '2026-12-04', 30000.00),
(158, 7, '21:00:00', '22:00:00', '2026-12-03', 30000.00),
(159, 7, '21:00:00', '22:00:00', '2026-12-04', 30000.00),
(160, 8, '21:00:00', '22:00:00', '2026-12-03', 30000.00),
(161, 8, '21:00:00', '22:00:00', '2026-12-04', 30000.00),
(162, 9, '21:00:00', '22:00:00', '2026-12-03', 30000.00),
(163, 9, '21:00:00', '22:00:00', '2026-12-04', 30000.00),
(164, 7, '22:00:00', '23:00:00', '2026-12-03', 30000.00),
(165, 7, '22:00:00', '23:00:00', '2026-12-04', 30000.00),
(166, 8, '22:00:00', '23:00:00', '2026-12-03', 30000.00),
(167, 8, '22:00:00', '23:00:00', '2026-12-04', 30000.00),
(168, 9, '22:00:00', '23:00:00', '2026-12-03', 30000.00),
(169, 9, '22:00:00', '23:00:00', '2026-12-04', 30000.00),
(194, 8, '16:00:00', '17:00:00', '2026-12-07', 30000.00),
(195, 8, '17:00:00', '18:00:00', '2026-12-07', 30000.00),
(196, 8, '18:00:00', '19:00:00', '2026-12-07', 30000.00),
(197, 9, '16:00:00', '17:00:00', '2026-12-07', 30000.00),
(198, 9, '22:00:00', '23:00:00', '2026-12-07', 30000.00),
(199, 8, '16:00:00', '17:00:00', '2026-12-08', 30000.00),
(200, 8, '17:00:00', '18:00:00', '2026-12-08', 30000.00),
(201, 8, '22:00:00', '23:00:00', '2026-12-11', 30000.00),
(202, 7, '21:00:00', '22:00:00', '2026-12-11', 30000.00),
(203, 7, '22:00:00', '23:00:00', '2026-12-11', 30000.00),
(204, 7, '16:00:00', '17:00:00', '2026-12-12', 30000.00),
(205, 7, '21:00:00', '22:00:00', '2026-12-13', 30000.00),
(206, 7, '19:00:00', '20:00:00', '2026-12-14', 30000.00),
(207, 7, '17:00:00', '18:00:00', '2026-12-17', 35000.00),
(208, 7, '16:00:00', '17:00:00', '2026-12-18', 30000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `telefono`, `email`, `password`) VALUES
(1, 2, 'Valentino Vega', '11111111111111', 'tuntunsahur@gmail.com', '$2y$10$Up9MmpId/X4Kns9SNkn.6eu.dxUcflWDYG1Wm9CQ/vNOsGCut/h4.'),
(2, 1, 'Administrador de prueba', '0000000000', 'admin.prueba@tercertiempo.local', '$2y$10$ADyEiVT8ZkImIVbmCvcyqeqnIbAdH2gmvLz2icO1dXcZjFt4SptbK'),
(3, 2, 'Samuel Arballo', '2112111', 'alanmihijo93@gmail.com', '$2y$10$QJJaZkB5ZlbyfHt3Lv02IOz4wtKfSXSUNHqIDdyKmkMQ2poM6JUcC'),
(4, 2, 'Samuel Arballo', '111232211', 'arballo.samuel2@gmai.com', '$2y$10$d8rvNWxfJustvh57vb51M.fpvn.dzk82bjpQKUBAaS9LkKo8rsKA.'),
(5, 2, 'Samuel Arballo', '221231323', 'arballo.samuel2@gmail.com', '$2y$10$Ox6KFt7DbU65RuW0pHQtYumDgF5pZhmMTT3zTtRLEZ0vDUMUU85wi'),
(6, 1, 'Valentino Vega', '1222100454', 'valentinovega919@gmail.com', '$2y$10$FBtNxTPdrmBGYat6cl.Ioesdky2Poy6irm2bGJsQASpqYigNdFb3u');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `canchas`
--
ALTER TABLE `canchas`
  ADD PRIMARY KEY (`id_cancha`);

--
-- Indices de la tabla `metodos_de_pago`
--
ALTER TABLE `metodos_de_pago`
  ADD PRIMARY KEY (`id_metodo_de_pago`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id_reserva`),
  ADD KEY `fk_reservas_usuarios` (`id_usuario`),
  ADD KEY `fk_reservas_turnos` (`id_turno`),
  ADD KEY `id_reserva_metodo` (`id_metodo_de_pago`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id_turno`),
  ADD KEY `fk_turnos_canchas` (`id_cancha`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_usuarios_roles` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `canchas`
--
ALTER TABLE `canchas`
  MODIFY `id_cancha` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `metodos_de_pago`
--
ALTER TABLE `metodos_de_pago`
  MODIFY `id_metodo_de_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id_turno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `fk_reservas_turnos` FOREIGN KEY (`id_turno`) REFERENCES `turnos` (`id_turno`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `id_reserva_metodo` FOREIGN KEY (`id_metodo_de_pago`) REFERENCES `metodos_de_pago` (`id_metodo_de_pago`);

--
-- Filtros para la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD CONSTRAINT `fk_turnos_canchas` FOREIGN KEY (`id_cancha`) REFERENCES `canchas` (`id_cancha`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_roles` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
