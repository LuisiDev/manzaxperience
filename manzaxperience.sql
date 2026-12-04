-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 04-12-2026 a las 01:07:42
-- Versión del servidor: 9.1.0
-- Versión de PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `manzaxperience`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evento`
--

DROP TABLE IF EXISTS `evento`;
CREATE TABLE IF NOT EXISTS `evento` (
  `idEvento` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `tituloEvento` varchar(30) NOT NULL,
  `descCortEvento` varchar(200) NOT NULL,
  `descEvento` varchar(150) NOT NULL,
  `catEvento` int NOT NULL,
  `regEvento` varchar(300) NOT NULL,
  `fhEvento` date NOT NULL,
  `hrEvento` time NOT NULL,
  `ubiEvento` varchar(300) NOT NULL,
  `imgEvento` blob NOT NULL,
  PRIMARY KEY (`idEvento`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE IF NOT EXISTS `usuario` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `tipoUsuario` tinyint NOT NULL,
  `numUsuario` varchar(12) NOT NULL,
  `mailUsuario` varchar(30) NOT NULL,
  `munUsuario` int NOT NULL,
  `estUsuario` int NOT NULL,
  `paisUsuario` int NOT NULL,
  `imgUsuario` blob NOT NULL,
  `userStatus` tinyint NOT NULL,
  `fhCreacion` datetime NOT NULL,
  `fhBaja` datetime NOT NULL,
  `token` varchar(255) NOT NULL,
  `tokenExpiration` datetime NOT NULL,
  PRIMARY KEY (`idUsuario`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
