-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-11-2025 a las 23:26:45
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
-- Base de datos: `sistema_usuarios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_color`
--

CREATE TABLE `servicios_color` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `precio` varchar(50) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios_color`
--

INSERT INTO `servicios_color` (`id`, `titulo`, `precio`, `imagen`, `descripcion`) VALUES
(1, 'Raíces o baño de luz', '46k', './img/servicios/color/RaicesOBañosDeLuz_rubia.jpeg', 'El retoque de raíces se enfoca en mantener la uniformidad del color corrigiendo el crecimiento natural, el baño de luz actúa como un tratamiento de renovación que potencia el brillo y frescura del cabello.'),
(2, 'Raices con baño de luz', '50k', './img/servicios/color/RaicesOBañosDeLuz_castañoOsc.jpeg', 'El servicio de raíces con baño de luz lo que hace es cubrir el crecimiento natural del cabello con color para que no se note la diferencia de tono, y al mismo tiempo revitaliza el resto del pelo con un baño de luz que aporta brillo, suavidad y frescura en el color.'),
(3, 'Decoloracion mas color', '126k', './img/servicios/color/DecolorMasColor_RubioCeniza.jpeg', 'Aclara el cabello para preparar una base más clara y luego aplica el tono elegido, logrando colores más intensos, luminosos y personalizados.'),
(4, 'Color completo', '90k 100k 115k', './img/servicios/color/ColorCompleto_rojoInt.jpeg', 'Se aplica un solo tono en todo el cabello para lograr un color uniforme, intenso y duradero, ideal para cubrir canas o cambiar de look completamente.'),
(5, 'Decoloracion mas color', '126k', './img/servicios/color/DecolorMasColor_RubioCeniza.jpeg', 'Aclara el cabello para preparar una base más clara y luego aplica el tono elegido, logrando colores más intensos, luminosos y personalizados.'),
(6, 'Balajage', '120k 160k', './img/servicios/color/Balayage_castañoClaro.jpeg', 'Técnica que aclara de medios a puntas en forma degradada, creando un efecto natural y luminoso, con fácil mantenimiento y acabado moderno.'),
(7, 'Mechas y/o iluminacion', '100k 140k', './img/servicios/color/DecolorMasColor_RubioCeniza.jpeg', 'Aclara mechones en distintas zonas del cabello para dar brillo, contraste y luz al rostro, adaptándose a estilos sutiles o más marcados.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_tratamientos`
--

CREATE TABLE `servicios_tratamientos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `precio` varchar(50) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios_tratamientos`
--

INSERT INTO `servicios_tratamientos` (`id`, `titulo`, `precio`, `imagen`, `descripcion`, `created_at`) VALUES
(1, 'Alisado', '60k 70k 80k', './img/servicios/tratamientos/Alisado.jpeg', 'Tratamiento que controla el frizz y deja el cabello liso, suave y con un acabado brillante de larga duración.', '2025-11-06 22:24:19'),
(2, 'Queratina', '50k', './img/servicios/tratamientos/Queratina_CastañoOsc.jpeg', 'Repara y fortalece la fibra capilar, reduciendo el frizz y aportando un liso natural con más elasticidad.', '2025-11-06 22:24:19'),
(3, 'Nutricion plex', '45k', './img/servicios/tratamientos/NutricionPlex.jpeg', 'Fórmula intensiva que protege y regenera el cabello desde el interior, devolviéndole fuerza y resistencia.', '2025-11-06 22:24:19'),
(4, 'Vitamin shock', '40k', './img/servicios/tratamientos/VitaminShock.jpeg', 'Tratamiento revitalizante que nutre profundamente, aportando brillo, suavidad y vitalidad inmediata.', '2025-11-06 22:24:19'),
(5, 'Nutri sola', '30k', './img/servicios/tratamientos/NutriSola.jpeg', 'Hidratación ligera que recupera la suavidad y el movimiento del cabello en una sesión rápida y efectiva.', '2025-11-06 22:24:19'),
(6, 'Brushing/plancha/ondas más lavado', '25k', './img/servicios/tratamientos/Brushing-Planchas-OndasMasLavado.jpeg', 'Servicio de estilizado que define la forma del cabello, logrando un acabado pulido o con ondas naturales.', '2025-11-06 22:24:19'),
(7, 'Peinado de fiesta', '48k', './img/servicios/tratamientos/PeinadoDeFiesta_recogidoConOndasMarc.jpeg', 'Propuesta personalizada para eventos, con peinados sofisticados y duraderos que realzan tu estilo.', '2025-11-06 22:24:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_uñas`
--

CREATE TABLE `servicios_uñas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `precio` varchar(50) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios_uñas`
--

INSERT INTO `servicios_uñas` (`id`, `titulo`, `precio`, `imagen`, `descripcion`, `created_at`) VALUES
(1, 'Capping', '25k', './img/servicios/uñas/Caaping_blancas.jpeg', 'Consiste en aplicar una capa protectora de acrílico o gel sobre la uña natural para fortalecerla, alargar su duración y protegerla de quiebres. Es ideal para quienes quieren mantener sus uñas naturales pero más resistentes.', '2025-11-06 22:26:09'),
(2, 'Semipermanente', '23k', './img/servicios/uñas/Semipermanente_azul.jpeg', 'Es un esmalte en gel que se aplica como un esmalte tradicional pero se seca con lámpara UV/LED. Dura más que el esmalte normal (2 a 3 semanas) sin descascararse y con brillo intenso.', '2025-11-06 22:26:09'),
(3, 'Soft gel', '30k', './img/servicios/uñas/SoftGel_francesitasDeg.jpeg', 'Incorpora extensiones suaves y flexibles que se adhieren con gel especial, logrando uñas más largas y ligeras de manera rápida y menos invasiva. Estas opciones combinan estética y cuidado, adaptándose a distintos estilos y necesidades.', '2025-11-06 22:26:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('administrador','empleado') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `email`, `password`, `rol`) VALUES
(1, 'admin@empresa.com', '$2y$10$IIjOFfVc78HIE5Xen6YmJufnIoN8Rqm1txTjskA12NGKe8rvP6olm', 'administrador'),
(2, 'empleado@empresa.com', '$2y$10$IDfhDlRivQoXhDWIEFOHDuSA9klXsesleRHLnyDLYe.0XKIuDsYcG', 'empleado');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `servicios_color`
--
ALTER TABLE `servicios_color`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios_tratamientos`
--
ALTER TABLE `servicios_tratamientos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios_uñas`
--
ALTER TABLE `servicios_uñas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `servicios_color`
--
ALTER TABLE `servicios_color`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `servicios_tratamientos`
--
ALTER TABLE `servicios_tratamientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `servicios_uñas`
--
ALTER TABLE `servicios_uñas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
