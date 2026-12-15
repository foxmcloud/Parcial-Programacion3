-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-11-2025 a las 03:43:35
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
-- Base de datos: `inscripcionesinstitucion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes`
--

CREATE TABLE `comprobantes` (
  `ID_COMPROBANTE` int(11) NOT NULL,
  `NOMBRE` varchar(50) NOT NULL,
  `RUTA` varchar(200) NOT NULL,
  `ID_INSCRIPCION_FK` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comprobantes`
--

INSERT INTO `comprobantes` (`ID_COMPROBANTE`, `NOMBRE`, `RUTA`, `ID_INSCRIPCION_FK`) VALUES
(7, 'COMPROBANTE_1.pdf', 'uploads/comprobantes/COMPROBANTE_1.pdf', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `ID_DOCUMENTO` int(11) NOT NULL,
  `NOMBRE` varchar(80) NOT NULL,
  `RUTA` varchar(200) NOT NULL,
  `ID_INSCRIPCION_FK` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `documentos`
--

INSERT INTO `documentos` (`ID_DOCUMENTO`, `NOMBRE`, `RUTA`, `ID_INSCRIPCION_FK`) VALUES
(18, 'INSCRIPCION_1_Titulo.jpg', 'uploads/1/INSCRIPCION_1_Titulo.jpg', 1),
(19, 'INSCRIPCION_1_DNI.jpg', 'uploads/1/INSCRIPCION_1_DNI.jpg', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `ID_INSCRIPCION` int(11) NOT NULL,
  `NOMBRES` varchar(80) NOT NULL,
  `APELLIDOS` varchar(80) NOT NULL,
  `DOMICILIO` varchar(80) NOT NULL,
  `DNI` varchar(20) NOT NULL,
  `FECHA_NAC` datetime NOT NULL,
  `CARRERA` varchar(80) NOT NULL,
  `ID_USUARIO_FK` int(11) NOT NULL,
  `CREATED_AT` datetime NOT NULL,
  `UPDATED_AT` datetime DEFAULT NULL,
  `ESTADO` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`ID_INSCRIPCION`, `NOMBRES`, `APELLIDOS`, `DOMICILIO`, `DNI`, `FECHA_NAC`, `CARRERA`, `ID_USUARIO_FK`, `CREATED_AT`, `UPDATED_AT`, `ESTADO`) VALUES
(1, 'Gustavo Ezequiel', 'Troncoso Planes', 'Moyano 469', '37909122', '1994-06-27 00:00:00', 'Desarrollo de Software', 1, '2025-11-13 23:42:41', '2025-11-13 23:42:34', 1),
(4, 'Roberto ', 'Diaz', 'Aviador 940', '48390489', '1980-05-15 00:00:00', 'Desarrollo', 6, '2025-11-13 17:58:34', NULL, 1),
(5, 'Gustavo', 'Troncoso Planes', 'Espora 1274', '37909122', '1994-06-27 00:00:00', 'Desarrollo de Software', 8, '2025-11-13 18:30:21', NULL, 1),
(6, 'Gustavo Ezequiel', 'Troncoso Planes', 'Espora 1274', '37909122', '1994-06-27 00:00:00', 'Desarrollo de Software', 9, '2025-11-13 18:34:50', NULL, 1),
(7, 'Gustavo', 'Troncoso Planes', 'Espora 1274', '37909122', '1994-06-27 00:00:00', 'Desarrollos', 10, '2025-11-13 19:02:01', '2025-11-13 18:46:13', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_USUARIO` int(11) NOT NULL,
  `USUARIO` varchar(50) NOT NULL,
  `PASSWORD_HASH` varchar(150) NOT NULL,
  `TIPO_USUARIO` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`ID_USUARIO`, `USUARIO`, `PASSWORD_HASH`, `TIPO_USUARIO`) VALUES
(1, 'gus@gmail.com', '$2y$10$lovYyhL52GUhA9GGvhgKv.2vshtVCBsDb4AtbOxj4TcXnonKPplym', 1),
(2, 'gus2@gmail.com', '$2y$10$aMrSPh5nWhlctROaiF6agO75urEhHTViDHqzHsqSP91Z3PLTtigS.', 2),
(3, 'ro@gmail.com', '$2y$10$ymIYSNWwkaiP8i2NUNW41eayYoI1ds17kB7sMpjB98Yh6T9RYaQtG', 3),
(4, 'rober@gmail.com', '$2y$10$oF8k6j7ELBQoqSmnTLYvUuRhdwAf.Cv/dWpJ90lqmGO37UW5hhdNu', 3),
(5, 'nuevo2@gmail.com', '$2y$10$B0DS7CnFG.Gef6ZK042OYOnZH1legWPs2jnE1ioknRkvHHpP9Z.e2', 1),
(6, 'nuevo3@gmail.com', '$2y$10$WjGDBg.5ZnO6Jyd9Ft2axeHKFNuv7jmvNSPHzw4l5COUnpaz0Geju', 1),
(8, 'nuevo4@gmail.com', '$2y$10$UZ/iDbv8HhzSFhzvYtvBkOcDauCYfsyHUAlZflBKAOim6Ur1gkOgy', 1),
(9, 'gustron@gmail.com', '$2y$10$tDkRYMm4eNZ3PWm3Mq6BxuFAWCg2.VPUfXtpQwdZIweaAeT6N13DC', 1),
(10, 'gusgus@gmail.com', '$2y$10$vcYvTXS.qHBLRtptT6qBuO4OLtUl0Wkcs.t5wC.biujb9yjICp3hu', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD PRIMARY KEY (`ID_COMPROBANTE`),
  ADD KEY `ID_INSCRIPCION_FK` (`ID_INSCRIPCION_FK`) USING BTREE;

--
-- Indices de la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`ID_DOCUMENTO`),
  ADD KEY `ID_INSCRIPCION_FK` (`ID_INSCRIPCION_FK`) USING BTREE;

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`ID_INSCRIPCION`),
  ADD UNIQUE KEY `ID_USUARIO_FK_1` (`ID_USUARIO_FK`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID_USUARIO`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  MODIFY `ID_COMPROBANTE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `documentos`
--
ALTER TABLE `documentos`
  MODIFY `ID_DOCUMENTO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `ID_INSCRIPCION` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID_USUARIO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD CONSTRAINT `comprobantes_ibfk_1` FOREIGN KEY (`ID_INSCRIPCION_FK`) REFERENCES `inscripciones` (`ID_INSCRIPCION`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD CONSTRAINT `documentos_ibfk_1` FOREIGN KEY (`ID_INSCRIPCION_FK`) REFERENCES `inscripciones` (`ID_INSCRIPCION`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `inscripciones_ibfk_1` FOREIGN KEY (`ID_USUARIO_FK`) REFERENCES `usuarios` (`ID_USUARIO`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
