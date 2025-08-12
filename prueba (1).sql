-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-10-2023 a las 16:51:55
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `prueba`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tip_user`
--

CREATE TABLE `tip_user` (
  `id_tip_user` int(3) NOT NULL,
  `tip_user` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tip_user`
--

INSERT INTO `tip_user` (`id_tip_user`, `tip_user`) VALUES
(1, 'Administrador'),
(2, 'Usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tirrger_passw`
--

CREATE TABLE `tirrger_passw` (
  `id` int(11) NOT NULL,
  `ced` int(11) NOT NULL,
  `user` varchar(11) NOT NULL,
  `pass_update` varchar(15) NOT NULL,
  `date_update` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tirrger_passw`
--

INSERT INTO `tirrger_passw` (`id`, `ced`, `user`, `pass_update`, `date_update`) VALUES
(1, 8787, 'Luz', '677', '2023-06-14'),
(2, 8787, 'Luz', '5678', '2023-06-14'),
(26, 8787, 'Luz', '1234', '2023-07-17'),
(27, 80, 'adsi', '123', '2023-08-07'),
(28, 56, 'er', '123', '2023-08-07'),
(29, 80, 'adsi', '6789', '2023-08-07'),
(30, 66665556, 'cesar', '12345678', '2023-08-08'),
(31, 80, 'ADSO12', '6789', '2023-08-22'),
(32, 56, 'er', '909098', '2023-08-22'),
(33, 32, 'ass', 'as', '2023-08-23'),
(34, 56, '12345', '909098', '2023-08-23'),
(35, 40326150, 'sofiac', '$2y$10$ojgxfQXs', '2023-08-28'),
(36, 80, 'ADSO', '6789', '2023-08-28'),
(37, 32, 'CESAR', '123456', '2023-08-28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `cedula` int(11) NOT NULL,
  `nombres` varchar(50) NOT NULL,
  `user` varchar(10) NOT NULL,
  `password` varchar(500) NOT NULL,
  `id_tip_user` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`cedula`, `nombres`, `user`, `password`, `id_tip_user`) VALUES
(80, 'ADSO 2558036', 'ADSO', '$2y$10$LcM0.oDULE8pQHbLKj56kOsXPf2S25pMosLyeXxLCKdRfk550R/H6', 1),
(32, 'CESART', 'CESAR', '$2y$10$3P8kFKe5msY1FdwCiELujeWiAYe.GONAbsY8jM8H8ZZIT7O6VLhrC', 1),
(78789, 'carlos', 'carlosu', '$2y$10$squGK4N9fwpMjzqqRk/rleNrGknXuauGOJSRuuJhgrhaIYRYjfiZi', 2),
(40326150, 'sofia', 'sofiac', '$2y$10$ojgxfQXsVScQJg363Tca7OVTelVK9HnDgHDULjLkd/.DXqu2SnbNK', 1);

--
-- Disparadores `user`
--
DELIMITER $$
CREATE TRIGGER `trig_upd_pass` BEFORE UPDATE ON `user` FOR EACH ROW INSERT INTO tirrger_passw (ced, user, pass_update, date_update) VALUES (OLD.cedula, OLD.user, OLD.password, NOW())
$$
DELIMITER ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tip_user`
--
ALTER TABLE `tip_user`
  ADD PRIMARY KEY (`id_tip_user`);

--
-- Indices de la tabla `tirrger_passw`
--
ALTER TABLE `tirrger_passw`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tip_user`
--
ALTER TABLE `tip_user`
  MODIFY `id_tip_user` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `tirrger_passw`
--
ALTER TABLE `tirrger_passw`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
