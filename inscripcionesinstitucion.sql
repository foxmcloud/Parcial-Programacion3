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

CREATE DATABASE IF NOT EXISTS inscripcionesinstitucion CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;
USE inscripcionesinstitucion;
SET NAMES utf8mb4;



--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `ID` int(11) PRIMARY KEY,
  `NOMBRE` varchar(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO roles values 
    (1,'Alumno'), (2, 'Docente'), (3,'Administrador');


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_USUARIO` int(11) AUTO_INCREMENT PRIMARY KEY NOT NULL,
  `USUARIO` varchar(50) NOT NULL UNIQUE,
  `PASSWORD_HASH` varchar(150) NOT NULL,
  `TIPO_USUARIO` int(11) NOT NULL,
   FOREIGN KEY (`TIPO_USUARIO`) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

SET @hash = '$2y$10$LEhZE48rvdHdIUO8Frwb2OVcYVXyBgLpEXO6FmcYeEckJhH8s2kea';
INSERT INTO usuarios (ID_USUARIO,USUARIO,PASSWORD_HASH,TIPO_USUARIO)
VALUES (101,'ana@gmail.com',@hash,1),
(102,'leo@gmail.com',@hash,1),
(103,'sol@gmail.com',@hash,1),
(104,'luz@gmail.com',@hash,1),
(105,'eva@gmail.com',@hash,1),
(201,'admin1@gmail.com',@hash,3),
(202,'admin2@gmail.com',@hash,3),
(203,'docente@gmail.com',@hash,2);




--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `ID_INSCRIPCION` int(11) PRIMARY KEY NOT NULL,
  `NOMBRES` varchar(80) NOT NULL,
  `APELLIDOS` varchar(80) NOT NULL,
  `DOMICILIO` varchar(80) NOT NULL,
  `DNI` varchar(20) NOT NULL,
  `FECHA_NAC` datetime NOT NULL,
  `CARRERA` varchar(80) NOT NULL,
  `ID_USUARIO_FK` int(11) NOT NULL,
  `CREATED_AT` datetime NOT NULL,
  `UPDATED_AT` datetime DEFAULT NULL,
  `ESTADO` int(11) NOT NULL DEFAULT 0,
  `REVISION` varchar(10) NULL,
  `VERSION_FILA` INT UNSIGNED NOT NULL DEFAULT 1,
  `CORREGIDA` TINYINT NOT NULL DEFAULT 0 CHECK (CORREGIDA IN (0,1)),
  INDEX ix_panel (ESTADO, REVISION, CREATED_AT),
  INDEX ix_carrera (CARRERA),
  FOREIGN KEY (ID_USUARIO_FK) REFERENCES USUARIOS(ID_USUARIO),
  CHECK(
    (`ESTADO`=0 AND `REVISION` IS NULL) OR 
    (`ESTADO`=1 AND `REVISION` IS NOT NULL AND `REVISION` IN ('Pendiente', 'Observada', 'Aprobada', 'Rechazada'))
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes`
--

CREATE TABLE `comprobantes` (
  `ID_COMPROBANTE` int(11) PRIMARY KEY NOT NULL,
  `NOMBRE` varchar(50) NOT NULL,
  `RUTA` varchar(200) NOT NULL,
  `ID_INSCRIPCION_FK` int(11) NOT NULL UNIQUE,
  FOREIGN KEY (`ID_INSCRIPCION_FK`) REFERENCES inscripciones(ID_INSCRIPCION)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `ID_DOCUMENTO` int(11) PRIMARY KEY NOT NULL,
  `NOMBRE` varchar(80) NOT NULL,
  `RUTA` varchar(200) NOT NULL,
  `ID_INSCRIPCION_FK` int(11) NOT NULL,
  `TIPO` ENUM('dni', 'titulo') NOT NULL,
  UNIQUE (ID_INSCRIPCION_FK, TIPO), 
  FOREIGN KEY (`ID_INSCRIPCION_FK`) REFERENCES INSCRIPCIONES(ID_INSCRIPCION)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO inscripciones
(ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,
CARRERA,ID_USUARIO_FK,CREATED_AT,ESTADO,REVISION)
VALUES
(301,'Ana','Rain','Obligado 403','3975949','2000-01-01',
'Mantenimiento',101,'2026-12-12 12:00:00',1,'Pendiente'),
(302,'Leo','Flores','Perito Moreno 945','39894039','2000-06-24',
'Desarrollo de Software',102,'2026-12-10 19:30:00',1,'Pendiente'),
(303,'Sol','Troncoso','Prefectura Naval 870','39948574','2000-03-08',
'Mantenimiento',103,'2026-12-15 14:00:00',1,'Pendiente'),
(304,'Luz','Rejas','Aeroposta Argentina 545','40564738','2000-09-10',
'Desarrollo de Software',104,'2026-12-16 14:00:00',1,'Pendiente');




--
-- Estructura de tabla para la tabla `Historial`
--

CREATE TABLE `historial` (
  `ID_HISTORIAL` int(11) AUTO_INCREMENT PRIMARY KEY,
  `INSCRIPCION_FK` INT NOT NULL,
  `ANTERIOR` VARCHAR(10) NOT NULL,
  `NUEVO` VARCHAR(10) NOT NULL,
  `FECHA` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ADMIN` INT NOT NULL,
  `MOTIVO` VARCHAR(500) NOT NULL DEFAULT '',
  INDEX (INSCRIPCION_FK, FECHA, ID_HISTORIAL),
  FOREIGN KEY (`INSCRIPCION_FK`) REFERENCES INSCRIPCIONES(ID_INSCRIPCION),
  FOREIGN KEY (`ADMIN`) REFERENCES USUARIOS(ID_USUARIO)
  
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `ID` INT AUTO_INCREMENT PRIMARY KEY,
  `USUARIO` INT NOT NULL,
  `INSCRIPCION` INT NOT NULL,
  `FECHA` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `MENSAJE` VARCHAR(600) NOT NULL,
  `ESTADO` VARCHAR(10) NOT NULL,
  `LEIDA` TINYINT NOT NULL DEFAULT 0 CHECK (LEIDA IN (0,1)),
  INDEX (`USUARIO`, `FECHA`, `ID`),
  FOREIGN KEY (`USUARIO`) REFERENCES usuarios(`ID_USUARIO`),
  FOREIGN KEY (`INSCRIPCION`) REFERENCES inscripciones(`ID_INSCRIPCION`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
