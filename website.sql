-- =============================================================
-- Cempasúchil — esquema y datos de ejemplo
-- =============================================================
-- Este volcado NO contiene datos personales. Los registros de
-- `tbl_equipo` describen únicamente áreas de trabajo, sin nombres
-- ni perfiles de redes sociales de las personas que participaron.
--
-- `tbl_usuarios` se entrega vacío a propósito: el primer usuario
-- administrador se crea desde la línea de comandos con
--
--     php admin/crear-admin.php <usuario> <correo>
--
-- que pide la contraseña de forma interactiva y la guarda hasheada
-- con bcrypt. En el repositorio no se publica ninguna credencial.
--
-- Importación:
--     mysql -u <usuario> -p <base_de_datos> < website.sql
-- =============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- -------------------------------------------------------------
-- Tabla `tbl_configuraciones`
-- -------------------------------------------------------------

CREATE TABLE `tbl_configuraciones` (
  `ID` int(11) NOT NULL,
  `nombreconfiguracion` varchar(255) NOT NULL,
  `valor` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbl_configuraciones` (`ID`, `nombreconfiguracion`, `valor`) VALUES
(1, 'bienvenida', 'Bienvenido a Cempasúchil'),
(3, 'bienvenida_secundaria', 'Diviértete'),
(4, 'botón_principal', 'Leer más'),
(5, 'link_botón_principal', 'compatibilidad'),
(6, 'titulo_servicios', 'PUEDES JUGARLO EN'),
(7, 'descripción_servicios', 'Este videojuego es compatible en'),
(8, 'titulo_portafolio', 'HISTORIA'),
(9, 'descripción_portafolio', 'Conoce más acerca de Cempasúchil'),
(10, 'titulo_about', 'CONOCE LOS PERSONAJES'),
(11, 'descripción_about', 'Descubre quiénes son'),
(12, 'ultima_opción_about', 'Ven a conocernos'),
(13, 'titulo_team', 'EQUIPO'),
(14, 'descripción_team', 'Áreas de trabajo del proyecto'),
(15, 'titulo_contacto', 'CONTACTO'),
(16, 'descripción_contacto', 'Comunícate con nosotros'),
(17, 'link_artstation', ''),
(18, 'link_facebook', ''),
(19, 'link_instagram', '');

-- -------------------------------------------------------------
-- Tabla `tbl_entradas` (personajes)
-- -------------------------------------------------------------

CREATE TABLE `tbl_entradas` (
  `ID` int(11) NOT NULL,
  `fecha` varchar(255) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbl_entradas` (`ID`, `fecha`, `titulo`, `descripcion`, `imagen`) VALUES
(12, '', 'Xóchitl', 'Es una joven azteca de 21 años, aprendiz de la curandera del pueblo. Busca ayudar a los enfermos y heridos. Es alegre y siempre está dispuesta a pelear por quienes ama, sobre todo por Huitzilin.', 'personaje-xochitl.jpg'),
(13, '', 'Huitzilin', 'Pasó de ser un niño huérfano a convertirse en un importante guerrero águila a base de esfuerzo y perseverancia. Su amor por Xóchitl fue lo que lo hizo crecer como persona y querer proteger a su pueblo.', 'personaje-huitzilin.jpg'),
(14, '', 'Tlali', 'Es la curandera del pueblo, la más sabia nahualli y la maestra de Xóchitl. Puede ser agradable y relajada, pero cuando se trata de su trabajo se convierte en una persona más seria y profesional.', 'personaje-tlali.jpg'),
(15, '', 'Mensajero', 'Un misterioso hombre llega con noticias del frente de la guerra. Parece conocer muy bien a Tlali, sin embargo su identidad permanece desconocida hasta que Xóchitl pide su ayuda.', 'personaje-mensajero.jpg');

-- -------------------------------------------------------------
-- Tabla `tbl_equipo`
-- -------------------------------------------------------------
-- Solo áreas de trabajo. No se almacenan nombres, correos ni
-- perfiles personales de las personas que colaboraron.

CREATE TABLE `tbl_equipo` (
  `ID` int(11) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `nombrecompleto` varchar(255) NOT NULL,
  `puesto` varchar(255) NOT NULL,
  `artstation` varchar(255) NOT NULL,
  `facebook` varchar(255) NOT NULL,
  `instagram` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbl_equipo` (`ID`, `imagen`, `nombrecompleto`, `puesto`, `artstation`, `facebook`, `instagram`) VALUES
(5, 'team-placeholder.svg', 'Dirección del proyecto', 'Coordinación general y dirección de arte', '', '', ''),
(6, 'team-placeholder.svg', 'Audio', 'Música y diseño sonoro', '', '', ''),
(7, 'team-placeholder.svg', 'Ilustración', 'Ilustración y arte conceptual', '', '', ''),
(8, 'team-placeholder.svg', 'Diseño de personajes', 'Diseño y desarrollo visual de personajes', '', '', ''),
(9, 'team-placeholder.svg', 'Interfaz', 'Diseño de interfaz y experiencia de usuario', '', '', ''),
(10, 'team-placeholder.svg', 'Desarrollo web', 'Sitio vitrina y panel de administración', '', '', ''),
(13, 'team-placeholder.svg', 'Guion', 'Narrativa, guion y diálogos', '', '', ''),
(14, 'team-placeholder.svg', 'Programación', 'Implementación del videojuego', '', '', ''),
(15, 'team-placeholder.svg', 'Colaboraciones', 'Apoyo externo de producción', '', '', '');

-- -------------------------------------------------------------
-- Tabla `tbl_portafolio` (historia)
-- -------------------------------------------------------------

CREATE TABLE `tbl_portafolio` (
  `ID` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `subtitulo` varchar(255) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `cliente` varchar(255) NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbl_portafolio` (`ID`, `titulo`, `subtitulo`, `imagen`, `descripcion`, `cliente`, `categoria`, `url`) VALUES
(15, 'Cempasúchil', 'Sinopsis', 'historia-sinopsis.jpg', 'Xóchitl, joven azteca aprendiz de curandera, se encuentra en medio de sus lecciones cuando un gran pesar la invade: no ha tenido noticias de Huitzilin, su amado, que partió a la guerra para defender a su señorío.', '', '', ''),
(16, 'La leyenda del cempasúchil', 'Historia tradicional', 'historia-leyenda-cempasuchil.jpg', 'El juego está basado en la popular leyenda de esta flor. Para adaptar el contenido a un nuevo formato se modificaron algunos aspectos de la historia.', '', '', 'https://www.gob.mx/siap/es/articulos/el-dia-de-muertos-y-la-leyenda-de-la-flor-de-cempasuchil?idiom=es'),
(17, 'Día de Muertos', 'El papel del cempasúchil en esta tradición', 'historia-dia-de-muertos.jpg', 'La flor de cempasúchil posee distintos significados y simbolismos. Uno de los más comunes es su uso para guiar a las almas de los muertos hacia las ofrendas de sus hogares el 2 de noviembre.', '', '', 'https://www.gob.mx/siap/articulos/la-flor-de-cempasuchil-un-icono-de-mexico?idiom=es');

-- -------------------------------------------------------------
-- Tabla `tbl_servicios` (compatibilidad)
-- -------------------------------------------------------------

CREATE TABLE `tbl_servicios` (
  `ID` int(11) NOT NULL,
  `icono` varchar(255) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbl_servicios` (`ID`, `icono`, `titulo`, `descripcion`) VALUES
(8, 'fa-desktop', 'Computadora', 'Sistema operativo Windows'),
(11, 'fa-window-maximize', 'Tablet', 'Sistemas Android e iOS'),
(12, 'fa-mobile', 'Celular', 'Sistemas Android e iOS');

-- -------------------------------------------------------------
-- Tabla `tbl_usuarios`
-- -------------------------------------------------------------
-- Se entrega SIN registros. Crea el primer administrador con:
--     php admin/crear-admin.php <usuario> <correo>

CREATE TABLE `tbl_usuarios` (
  `ID` int(11) NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -------------------------------------------------------------
-- Índices
-- -------------------------------------------------------------

ALTER TABLE `tbl_configuraciones` ADD PRIMARY KEY (`ID`);
ALTER TABLE `tbl_entradas`        ADD PRIMARY KEY (`ID`);
ALTER TABLE `tbl_equipo`          ADD PRIMARY KEY (`ID`);
ALTER TABLE `tbl_portafolio`      ADD PRIMARY KEY (`ID`);
ALTER TABLE `tbl_servicios`       ADD PRIMARY KEY (`ID`);
ALTER TABLE `tbl_usuarios`        ADD PRIMARY KEY (`ID`), ADD UNIQUE KEY `usuario` (`usuario`);

-- -------------------------------------------------------------
-- AUTO_INCREMENT
-- -------------------------------------------------------------

ALTER TABLE `tbl_configuraciones` MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
ALTER TABLE `tbl_entradas`        MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
ALTER TABLE `tbl_equipo`          MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
ALTER TABLE `tbl_portafolio`      MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
ALTER TABLE `tbl_servicios`       MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
ALTER TABLE `tbl_usuarios`        MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
