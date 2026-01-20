-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-06-2024 a las 12:35:06
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `freestyle`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `base`
--

CREATE TABLE `base` (
  `id_base` bigint(20) NOT NULL,
  `url` varchar(100) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `base`
--

INSERT INTO `base` (`id_base`, `url`, `nombre`) VALUES
(1, '../bases/01. Dj Nasty - Mentiras', 'Dj Nasty - Mentiras'),
(2, '../bases/02. Dj Nasty - Andalucia', 'Dj Nasty - Andalucia'),
(3, '../bases/03. Dj Nasty - Confianza', 'Dj Nasty - Confianza'),
(4, '../bases/04. Dj Nasty - Loop one', 'Dj Nasty - Loop one'),
(5, '../bases/05. Dj Nasty - Negocios sucios', 'Dj Nasty - Negocios sucios'),
(6, '../bases/06. Dj Nasty - Sin censura', 'Dj Nasty - Sin censura'),
(7, '../bases/07. Dj Nasty - Cenizas', 'Dj Nasty - Cenizas'),
(8, '../bases/08. Dj Nasty - Loop two', 'Dj Nasty - Loop two'),
(9, '../bases/09. Dj Nasty - Coincidencias', 'Dj Nasty - Coincidencias'),
(10, '../bases/10. Dj Nasty - En las calles', 'Dj Nasty - En las calles'),
(11, '../bases/11. Dj Nasty - Abrazame', 'Dj Nasty - Abrazame'),
(12, '../bases/12. Dj Nasty - Loop three', 'Dj Nasty - Loop three'),
(13, '../bases/13. Dj Nasty - Me quieren callar', 'Dj Nasty - Me quieren callar'),
(14, '../bases/14. Dj Nasty - N.y.', 'Dj Nasty - N.y.'),
(15, '../bases/15. Dj Nasty - Olvidando', 'Dj Nasty - Olvidando');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `concurso`
--

CREATE TABLE `concurso` (
  `id_concurso` bigint(20) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `id_creador` bigint(20) NOT NULL,
  `id_gana` bigint(20) DEFAULT NULL,
  `id_temporada` bigint(20) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `concurso`
--

INSERT INTO `concurso` (`id_concurso`, `nombre`, `id_creador`, `id_gana`, `id_temporada`, `fecha_inicio`, `fecha_fin`) VALUES
(34, 'Concurso de Rap 1', 0, 11, 1, '2024-04-16', '2024-07-12'),
(35, 'Concurso de Freestyle 2', 0, 11, 1, '2024-04-16', '2024-06-13'),
(36, 'Batalla de Gallos 3', 0, 11, 1, '2024-04-16', '2024-09-12'),
(37, 'Batalla de Gallos 4', 0, 11, 1, '2024-04-23', '2024-07-10'),
(38, 'Clasificacion Liga de Freestyle', 0, NULL, 1, '2024-04-23', '2024-06-11'),
(39, 'Batalla de Rap 2023', 0, 12, 2, '2023-11-01', '2023-12-01'),
(42, 'Concurso de Verano 2024', 0, NULL, 1, '2024-06-07', '2024-08-31'),
(43, 'Previas a la nacional España 2024', 0, NULL, 1, '2024-06-07', '2024-06-21'),
(44, 'Final Nacional Freestyle App', 0, 16, 2, '2023-06-01', '2023-06-23'),
(45, 'Clasificación para la Nacional 2023', 0, 17, 2, '2023-02-09', '2023-06-15'),
(47, 'Concurso final', 0, NULL, 1, '2024-06-07', '2024-06-30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `participacion`
--

CREATE TABLE `participacion` (
  `id_participacion` bigint(20) NOT NULL,
  `fecha` date NOT NULL,
  `puntuacion` bigint(20) NOT NULL,
  `id_video` bigint(20) DEFAULT NULL,
  `id_concurso` bigint(20) NOT NULL,
  `id_usuario` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `participacion`
--

INSERT INTO `participacion` (`id_participacion`, `fecha`, `puntuacion`, `id_video`, `id_concurso`, `id_usuario`) VALUES
(25, '2024-04-20', 103, 2, 35, 16),
(30, '2024-06-06', 11, 13, 34, 19),
(33, '2023-04-12', 152, 13, 45, 17),
(34, '2023-04-12', 163, 14, 45, 11),
(35, '2024-06-07', 12, 16, 36, 20),
(36, '2024-06-07', 4, 17, 36, 21),
(37, '2024-06-07', 0, 18, 37, 21),
(38, '2024-06-07', 3, 19, 35, 21),
(39, '2023-06-14', 150, 20, 44, 19),
(45, '2023-12-13', 102, 27, 39, 19),
(46, '2024-06-07', 4, 28, 38, 22),
(47, '2024-06-07', 0, 29, 37, 19);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `temporada`
--

CREATE TABLE `temporada` (
  `id_temporada` bigint(20) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `nombre` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `temporada`
--

INSERT INTO `temporada` (`id_temporada`, `fecha_inicio`, `fecha_fin`, `nombre`) VALUES
(1, '2024-01-01', '2024-12-31', 'Temporada 2024'),
(2, '2023-01-01', '2023-12-31', 'Temporada 2023');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` bigint(20) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(500) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `pass` varchar(32) NOT NULL,
  `foto` varchar(50) NOT NULL,
  `tipo` set('R','F','A') DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `descripcion`, `usuario`, `pass`, `foto`, `tipo`, `fecha_registro`) VALUES
(0, 'Admin', 'Administrador de la aplicación con acceso total.', 'admin', 'admin123', 'admin.jpg', 'A', '2024-05-06 16:07:36'),
(11, 'Juan Pérez', 'Apasionado del freestyle desde hace años.', 'juanperez', '12345678', '6660848c637e4.jpg', 'F', '2024-05-14 18:07:36'),
(12, 'Ana Martínez', 'Freestyler profesional con múltiples victorias en torneos.', 'anamartinez', 'clave456', 'ana.jpg', 'F', '2024-05-12 19:07:36'),
(13, 'Carlos Rodríguez', 'Moderador de la comunidad de freestylers.', 'carlosr', 'password789', 'carlos.jpg', 'R', '2024-05-06 16:07:36'),
(14, 'Elena Gómez', 'Fanática del rap y seguidora activa de los concursos de freestyle.', 'elenag', 'miclave', 'elena.jpg', 'R', '2024-05-31 20:48:36'),
(16, 'María García', 'Apasionada del freestyle y la música urbana.', 'mariag', 'contraseña123', 'maria.jpg', 'F', '2024-05-30 16:07:36'),
(17, 'Pedro López', 'Freestyler con experiencia en competiciones de rap.', 'pedrol', 'clave456', 'pedro.jpg', 'F', '2024-05-06 16:07:36'),
(19, 'David', 'Quiero aprender a ser freestylers', 'Daviddsk', 'f4d3s2a1', '6660d85a17f55.jpg', 'F', '2023-01-04 22:27:54'),
(20, 'Albertoraper', 'Quiero ser el mejor del mundo', 'Albertoraper', '12345678', '666266d148db7.jpg', 'F', '2024-06-06 22:07:57'),
(21, 'LuisaFrees', 'Me gusta improvisar', 'Luisalibre98', 'contra123', '66627ea88e179.jpg', 'F', '2024-06-07 03:29:44'),
(22, 'Juanjo Perez', 'Quiero ser Freestyler!', 'Juanjete99', '123456789', '6662aa8539ea0.jpg', 'F', '2024-06-07 06:36:53'),
(23, 'Chari Vargas', 'Me gusta poner buena nota !', 'Ponmeun9!', '1234', '6662d70b25fe2.jpg', 'R', '2024-06-07 09:35:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `video`
--

CREATE TABLE `video` (
  `id_video` bigint(20) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `fecha` date NOT NULL,
  `url` varchar(200) NOT NULL,
  `id_usuario` bigint(20) DEFAULT NULL,
  `concurso` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `video`
--

INSERT INTO `video` (`id_video`, `titulo`, `fecha`, `url`, `id_usuario`, `concurso`) VALUES
(2, 'Ronda Final - Freestyle Contest 2024', '2024-04-01', 'https://youtu.be/PXsoRASs0eE?si=7FKtLkOX9wg7mEOP', 17, 38),
(7, 'Freestyle para la batalla de gallos 3', '2024-06-05', 'https://youtu.be/BWYKANBGfFU?si=1ajbjEbqIPIEoQwg', 11, 36),
(10, 'Improvisada para la batalla de gallos 4', '2024-06-05', 'https://youtu.be/HXBJba4UI2Q?si=sE3NTTV7ZBBv7IjH', 11, 37),
(11, 'Video para el concurso de freestyle 2', '2024-06-05', 'https://youtu.be/apEkrJQc0_U?si=TuIEq5OgBDn3dej6', 11, 35),
(12, 'Video de David para Batalla de Gallos 3', '2024-06-05', 'https://youtu.be/_m6gbA221uM?si=KRax970rivLjRCEw', 19, 36),
(13, 'Participio en Concurso de Rap 1', '2024-06-06', 'https://youtu.be/w_6vo32y_tk?si=FwIbcbGnKBTgOJx9', 19, 34),
(14, 'A ver que tal sale en la liga de freestyle...', '2024-06-06', 'https://youtu.be/N93ysnIfj9c?si=RE2b_oT65volxbYl', 19, 38),
(15, 'Video para la liga de freestyle 2023', '2023-04-12', 'https://youtu.be/c2JeCORNviU?si=fr9aT4qGeWFbENRl', 19, 0),
(16, 'Mi mejor freestyle para Batalla de Gallos 3', '2024-06-07', 'https://www.youtube.com/watch?v=6xFdVq-CGy8', 20, 36),
(17, 'Mi canción para Batalla de gallos 3º edición', '2024-06-07', 'https://www.youtube.com/watch?v=fink2bsQct0', 21, 36),
(18, 'Frees para batalla de Gallos 4. Deseadme suerte!', '2024-06-07', 'https://www.youtube.com/watch?v=fG158X6HJXk', 21, 37),
(19, 'Temilla para Concurso de FReestyle 2. Espero que os guste!', '2024-06-07', 'https://www.youtube.com/watch?v=hwRRofOqkic', 21, 35),
(20, 'Me jor freestyle para Final nacional', '2024-06-12', 'https://www.youtube.com/watch?v=ygGNDXjOy-E', 19, 44),
(21, 'Frees para la 3º!', '2024-06-07', 'https://www.youtube.com/watch?v=2H-yVs49M1w', 22, 36),
(22, 'Video de Juanjete para Concurso de Rap 1', '2024-06-07', 'https://www.youtube.com/watch?v=q8fGZ9v1HNE', 22, 34),
(27, 'A ver si gano de una vez la batalla de rap !', '2023-11-16', 'https://www.youtube.com/watch?v=uW0kUPonX-g', 19, 39),
(28, 'qwdqwdqwwfqqwfqwf', '2024-06-07', 'https://www.youtube.com/watch?v=f0qunJ1WhMY', 22, 38),
(29, 'A ver si gano!', '2024-06-07', 'https://www.youtube.com/watch?v=JL4Eh-LTEBA', 19, 37);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vota`
--

CREATE TABLE `vota` (
  `id_video` bigint(20) NOT NULL,
  `id_usuario` bigint(20) NOT NULL,
  `puntuacion` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vota`
--

INSERT INTO `vota` (`id_video`, `id_usuario`, `puntuacion`) VALUES
(2, 14, 1),
(2, 19, 2),
(13, 12, 4),
(13, 14, 3),
(16, 19, 4),
(13, 0, 4),
(16, 0, 4),
(16, 11, 3),
(17, 0, 4),
(19, 0, 3),
(28, 0, 4),
(16, 23, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `base`
--
ALTER TABLE `base`
  ADD PRIMARY KEY (`id_base`);

--
-- Indices de la tabla `concurso`
--
ALTER TABLE `concurso`
  ADD PRIMARY KEY (`id_concurso`),
  ADD KEY `fk_con_temp` (`id_temporada`),
  ADD KEY `fk_con_user` (`id_creador`),
  ADD KEY `fk_con_parti` (`id_gana`);

--
-- Indices de la tabla `participacion`
--
ALTER TABLE `participacion`
  ADD PRIMARY KEY (`id_participacion`),
  ADD KEY `fk_parti_video` (`id_video`),
  ADD KEY `fk_parti_concu` (`id_concurso`),
  ADD KEY `fk_parti_user` (`id_usuario`);

--
-- Indices de la tabla `temporada`
--
ALTER TABLE `temporada`
  ADD PRIMARY KEY (`id_temporada`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id_video`),
  ADD KEY `fk_videoi_usuario` (`id_usuario`);

--
-- Indices de la tabla `vota`
--
ALTER TABLE `vota`
  ADD KEY `fk_vota_video` (`id_video`),
  ADD KEY `fk_vota_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `base`
--
ALTER TABLE `base`
  MODIFY `id_base` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `concurso`
--
ALTER TABLE `concurso`
  MODIFY `id_concurso` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de la tabla `participacion`
--
ALTER TABLE `participacion`
  MODIFY `id_participacion` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de la tabla `temporada`
--
ALTER TABLE `temporada`
  MODIFY `id_temporada` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `video`
--
ALTER TABLE `video`
  MODIFY `id_video` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `concurso`
--
ALTER TABLE `concurso`
  ADD CONSTRAINT `fk_con_parti` FOREIGN KEY (`id_gana`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `fk_con_temp` FOREIGN KEY (`id_temporada`) REFERENCES `temporada` (`id_temporada`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_con_user` FOREIGN KEY (`id_creador`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `participacion`
--
ALTER TABLE `participacion`
  ADD CONSTRAINT `fk_parti_concu` FOREIGN KEY (`id_concurso`) REFERENCES `concurso` (`id_concurso`),
  ADD CONSTRAINT `fk_parti_user` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `fk_parti_video` FOREIGN KEY (`id_video`) REFERENCES `video` (`id_video`);

--
-- Filtros para la tabla `video`
--
ALTER TABLE `video`
  ADD CONSTRAINT `fk_video_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `vota`
--
ALTER TABLE `vota`
  ADD CONSTRAINT `fk_vota_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `fk_vota_video` FOREIGN KEY (`id_video`) REFERENCES `video` (`id_video`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
