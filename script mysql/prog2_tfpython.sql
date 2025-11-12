-- phpMyAdmin SQL Dump
-- version 4.6.6deb5ubuntu0.5
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 12-11-2025 a las 12:40:40
-- Versión del servidor: 5.7.42-0ubuntu0.18.04.1
-- Versión de PHP: 7.2.24-0ubuntu0.18.04.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `prog2_tfpython`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `id_equipo` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `integrantes` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `equipos`
--

INSERT INTO `equipos` (`id_equipo`, `nombre`, `integrantes`) VALUES
(4, '14-Sistemuladores', 'Luna Almonacid Ignacio Nahuel, Campillay Sanchez Mateos, Paez Villegas Tomas'),
(8, '11-DreamTeam', 'Soreire Jose Lautaro, Olivera Fabricio, Andrada Fausto'),
(9, '8-JustSudoIt', 'Suayter Cesar, Vazquez Maria, Nieto Jeremias'),
(10, '6-CodeGirls', ''),
(11, 'BITS', ''),
(12, '5-INGOD', ''),
(13, '7 - POO PATROL', ''),
(14, '19 - SMART-CHEF', ''),
(15, '18-JAVA', ''),
(16, '9-NVATeam', 'Romero, Arias,De la Fuente, Luna'),
(17, '15-ProGoat', 'Delgdo, Leo, Gianello, Diaz'),
(18, '2-Sin Nombre', 'Reynoso, Peralta'),
(19, '16-.zip', 'Dlepiane, Chumbita, Calderon, Siciliano'),
(20, '-', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones`
--

CREATE TABLE `evaluaciones` (
  `id_evaluacion` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `nombre_equipo` varchar(100) NOT NULL,
  `id_evaluador` int(11) NOT NULL,
  `nombre_evaluador` varchar(100) NOT NULL,
  `fecha_eval` datetime DEFAULT CURRENT_TIMESTAMP,
  `problema_valor` tinyint(4) DEFAULT NULL,
  `integracion_contenidos` tinyint(4) DEFAULT NULL,
  `funcionalidad` tinyint(4) DEFAULT NULL,
  `demostracion` tinyint(4) DEFAULT NULL,
  `trabajo_equipo` tinyint(4) DEFAULT NULL,
  `documentacion` tinyint(4) DEFAULT NULL,
  `respuestas_jurado` tinyint(4) DEFAULT NULL,
  `puntaje_total` decimal(5,2) NOT NULL DEFAULT '0.00',
  `puntaje_texto` varchar(20) NOT NULL DEFAULT '0/100',
  `observaciones` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `evaluaciones`
--

INSERT INTO `evaluaciones` (`id_evaluacion`, `id_equipo`, `nombre_equipo`, `id_evaluador`, `nombre_evaluador`, `fecha_eval`, `problema_valor`, `integracion_contenidos`, `funcionalidad`, `demostracion`, `trabajo_equipo`, `documentacion`, `respuestas_jurado`, `puntaje_total`, `puntaje_texto`, `observaciones`) VALUES
(7, 4, '14-Sistemuladores', 2, 'Marcelo Roldán', '2025-11-04 14:38:27', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(8, 4, '14-Sistemuladores', 1, 'Gustavo Saavedra', '2025-11-04 14:40:34', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(9, 9, '8-JustSudoIt', 1, 'Gustavo Saavedra', '2025-11-04 15:22:14', 7, 20, 18, 15, 10, 3, NULL, '73.00', '73/100', ''),
(10, 8, '11-DreamTeam', 1, 'Gustavo Saavedra', '2025-11-04 15:39:57', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(11, 10, '6-CodeGirls', 1, 'Gustavo Saavedra', '2025-11-04 15:57:17', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(12, 11, 'BITS', 3, 'Cristian Bazán', '2025-11-05 12:44:43', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(13, 11, 'BITS', 1, 'Gustavo Saavedra', '2025-11-05 12:48:50', 7, 20, 25, 15, 10, 5, NULL, '82.00', '82/100', ''),
(14, 12, '5-INGOD', 3, 'Cristian Bazán', '2025-11-05 13:07:25', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(15, 12, '5-INGOD', 1, 'Gustavo Saavedra', '2025-11-05 13:07:31', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(16, 13, '7 - POO PATROL', 1, 'Gustavo Saavedra', '2025-11-05 13:23:57', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(17, 13, '7 - POO PATROL', 3, 'Cristian Bazán', '2025-11-05 13:30:58', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(18, 14, '19 - SMART-CHEF', 3, 'Cristian Bazán', '2025-11-05 13:51:11', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(19, 14, '19 - SMART-CHEF', 1, 'Gustavo Saavedra', '2025-11-05 13:51:16', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(20, 14, '19 - SMART-CHEF', 1, 'Gustavo Saavedra', '2025-11-05 13:51:16', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(21, 14, '19 - SMART-CHEF', 1, 'Gustavo Saavedra', '2025-11-05 13:51:17', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(22, 15, '18-JAVA', 3, 'Cristian Bazán', '2025-11-05 14:22:17', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(23, 15, '18-JAVA', 1, 'Gustavo Saavedra', '2025-11-05 14:23:18', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(24, 16, '9-NVATeam', 1, 'Gustavo Saavedra', '2025-11-11 14:25:19', 10, 20, 10, 10, 7, 5, NULL, '62.00', '62/100', ''),
(25, 16, '9-NVATeam', 2, 'Marcelo Roldán', '2025-11-11 14:25:33', 10, 20, 18, 0, 10, 5, NULL, '63.00', '63/100', ''),
(26, 17, '15-ProGoat', 1, 'Gustavo Saavedra', '2025-11-11 14:48:50', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(27, 17, '15-ProGoat', 2, 'Marcelo Roldán', '2025-11-11 14:49:03', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', '100 puntos'),
(28, 18, '2-Sin Nombre', 2, 'Marcelo Roldán', '2025-11-11 15:08:10', 4, 10, 18, 0, 7, 3, NULL, '42.00', '42/100', ''),
(29, 18, '2-Sin Nombre', 1, 'Gustavo Saavedra', '2025-11-11 15:08:30', 7, 10, 10, 10, 4, 2, NULL, '43.00', '43/100', ''),
(30, 19, '16-.zip', 2, 'Marcelo Roldán', '2025-11-11 15:35:58', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', ''),
(31, 19, '16-.zip', 1, 'Gustavo Saavedra', '2025-11-11 15:38:22', 10, 20, 25, 20, 10, 5, NULL, '90.00', '90/100', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluadores`
--

CREATE TABLE `evaluadores` (
  `id_evaluador` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `evaluadores`
--

INSERT INTO `evaluadores` (`id_evaluador`, `nombre`) VALUES
(1, 'Gustavo Saavedra'),
(2, 'Marcelo Roldán'),
(3, 'Cristian Bazán');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`id_equipo`);

--
-- Indices de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD PRIMARY KEY (`id_evaluacion`),
  ADD KEY `id_equipo` (`id_equipo`),
  ADD KEY `id_evaluador` (`id_evaluador`);

--
-- Indices de la tabla `evaluadores`
--
ALTER TABLE `evaluadores`
  ADD PRIMARY KEY (`id_evaluador`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `equipos`
--
ALTER TABLE `equipos`
  MODIFY `id_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
--
-- AUTO_INCREMENT de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  MODIFY `id_evaluacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
--
-- AUTO_INCREMENT de la tabla `evaluadores`
--
ALTER TABLE `evaluadores`
  MODIFY `id_evaluador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD CONSTRAINT `evaluaciones_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id_equipo`),
  ADD CONSTRAINT `evaluaciones_ibfk_2` FOREIGN KEY (`id_evaluador`) REFERENCES `evaluadores` (`id_evaluador`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
