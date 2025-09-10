-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-09-2025 a las 03:14:13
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
-- Base de datos: `evaluacion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno`
--

CREATE TABLE `alumno` (
  `ID_Alumno` int(11) NOT NULL,
  `No_Control` int(11) NOT NULL,
  `Nombre_Alumno` text NOT NULL,
  `AP_Alumno` text NOT NULL,
  `Grupo_Alumno` text NOT NULL,
  `Carrera_Alumno` text NOT NULL,
  `Semestre_Alumno` text NOT NULL,
  `Correo` text NOT NULL,
  `Contrasena` text NOT NULL,
  `Nombre_Tutor` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumno`
--

INSERT INTO `alumno` (`ID_Alumno`, `No_Control`, `Nombre_Alumno`, `AP_Alumno`, `Grupo_Alumno`, `Carrera_Alumno`, `Semestre_Alumno`, `Correo`, `Contrasena`, `Nombre_Tutor`) VALUES
(4, 2888888, 'Jose', 'Meza', 'A', 'ISC', '5to', '2888888@itstacambaro.edu.mx', 'RO&yp1%C', 'Abel'),
(5, 456788, 'Abel', 'Alba', 'A', 'ISC', '5to', '456788@itstacambaro.edu.mx', '^#Gtr1IS', 'Abel');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignar`
--

CREATE TABLE `asignar` (
  `ID_Asignar` int(11) NOT NULL,
  `ID_Tutor` int(11) NOT NULL,
  `Nombre_tutor` text NOT NULL,
  `Materia` text NOT NULL,
  `Semestre` text NOT NULL,
  `Carrera` text NOT NULL,
  `Grupo` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignar`
--

INSERT INTO `asignar` (`ID_Asignar`, `ID_Tutor`, `Nombre_tutor`, `Materia`, `Semestre`, `Carrera`, `Grupo`) VALUES
(1, 1, 'Abel', 'Tutorias 5', '5to', 'ISC', 'A');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_evaluacion`
--

CREATE TABLE `configuracion_evaluacion` (
  `Id_Configuracion` int(11) NOT NULL DEFAULT 1,
  `evaluacion_disponible` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion_evaluacion`
--

INSERT INTO `configuracion_evaluacion` (`Id_Configuracion`, `evaluacion_disponible`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recordatorios`
--

CREATE TABLE `recordatorios` (
  `ID_Recordatorios` int(11) NOT NULL,
  `No_Control` text NOT NULL,
  `Fecha_Envio` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas`
--

CREATE TABLE `respuestas` (
  `ID_Evaluacion` int(11) NOT NULL,
  `Respuesta1` int(1) NOT NULL,
  `Respuesta2` int(1) NOT NULL,
  `Respuesta3` int(1) NOT NULL,
  `Respuesta4` int(1) NOT NULL,
  `Comentarios` text NOT NULL,
  `ID_Tutor` int(11) NOT NULL,
  `No_Control` int(11) NOT NULL,
  `Carrera` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tutor`
--

CREATE TABLE `tutor` (
  `ID_Tutor` int(11) NOT NULL,
  `Nombre` text NOT NULL,
  `Carrera` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tutor`
--

INSERT INTO `tutor` (`ID_Tutor`, `Nombre`, `Carrera`) VALUES
(1, 'Abel', 'ISC');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_Usuario` int(11) NOT NULL,
  `Nombre_Usuario` char(50) NOT NULL,
  `Correo_Usuario` varchar(80) NOT NULL,
  `Contrasena_Usuario` varchar(8) NOT NULL,
  `Rol` varchar(20) NOT NULL,
  `identificador` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`ID_Usuario`, `Nombre_Usuario`, `Correo_Usuario`, `Contrasena_Usuario`, `Rol`, `identificador`) VALUES
(1, 'Abel', 'abel@itstacambaro.edu.mx', '12345678', 'SuperAdmin', 'abel'),
(2, 'No', 'Noe@itstacambaro.edu.mx', '12345678', 'Admin', 'Noe');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`ID_Alumno`);

--
-- Indices de la tabla `asignar`
--
ALTER TABLE `asignar`
  ADD PRIMARY KEY (`ID_Asignar`);

--
-- Indices de la tabla `configuracion_evaluacion`
--
ALTER TABLE `configuracion_evaluacion`
  ADD PRIMARY KEY (`Id_Configuracion`);

--
-- Indices de la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  ADD PRIMARY KEY (`ID_Recordatorios`);

--
-- Indices de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  ADD PRIMARY KEY (`ID_Evaluacion`);

--
-- Indices de la tabla `tutor`
--
ALTER TABLE `tutor`
  ADD PRIMARY KEY (`ID_Tutor`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID_Usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumno`
--
ALTER TABLE `alumno`
  MODIFY `ID_Alumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `asignar`
--
ALTER TABLE `asignar`
  MODIFY `ID_Asignar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  MODIFY `ID_Recordatorios` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  MODIFY `ID_Evaluacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tutor`
--
ALTER TABLE `tutor`
  MODIFY `ID_Tutor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID_Usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
