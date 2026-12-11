CREATE DATABASE  IF NOT EXISTS `gestor_tareas` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `gestor_tareas`;
-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: gestor_tareas
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `asignacion_tarea`
--

DROP TABLE IF EXISTS `asignacion_tarea`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asignacion_tarea` (
  `id_asignacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_tarea` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_asignacion` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_asignacion`),
  KEY `fk_asignacion_tarea` (`id_tarea`),
  KEY `fk_asignacion_usuario` (`id_usuario`),
  CONSTRAINT `fk_asignacion_tarea` FOREIGN KEY (`id_tarea`) REFERENCES `tarea` (`id_tarea`),
  CONSTRAINT `fk_asignacion_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asignacion_tarea`
--

LOCK TABLES `asignacion_tarea` WRITE;
/*!40000 ALTER TABLE `asignacion_tarea` DISABLE KEYS */;
INSERT INTO `asignacion_tarea` VALUES (1,1,1,'2026-12-05 16:32:46');
/*!40000 ALTER TABLE `asignacion_tarea` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auditoria`
--

DROP TABLE IF EXISTS `auditoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auditoria` (
  `id_auditoria` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `id_tarea` int(11) DEFAULT NULL,
  `accion` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_auditoria`),
  KEY `fk_auditoria_usuario` (`id_usuario`),
  KEY `fk_auditoria_tarea` (`id_tarea`),
  CONSTRAINT `fk_auditoria_tarea` FOREIGN KEY (`id_tarea`) REFERENCES `tarea` (`id_tarea`),
  CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auditoria`
--

LOCK TABLES `auditoria` WRITE;
/*!40000 ALTER TABLE `auditoria` DISABLE KEYS */;
INSERT INTO `auditoria` VALUES (1,3,NULL,'LOGIN','Inició sesión (melissa0329@hotmail.com)','2026-12-02 20:34:18'),(2,3,NULL,'LOGOUT','Cerró sesión','2026-12-02 20:51:23'),(3,3,NULL,'LOGIN','Inició sesión (melissa0329@hotmail.com)','2026-12-02 20:51:37'),(4,3,NULL,'LOGOUT','Cerró sesión','2026-12-02 20:52:56'),(5,3,NULL,'LOGIN','Inició sesión (melissa0329@hotmail.com)','2026-12-05 15:02:33'),(6,3,NULL,'LOGIN','Inició sesión (melissa0329@hotmail.com)','2026-12-05 15:46:45'),(7,3,1,'CREAR_TAREA','Creó la tarea \'Entrega\'','2026-12-05 16:31:05'),(8,3,1,'EDITAR_TAREA','Editó la tarea \'Entrega\'','2026-12-05 16:32:05'),(9,3,1,'EDITAR_TAREA','Editó la tarea \'Entrega\'','2026-12-05 16:32:26'),(10,3,1,'ASIGNAR_TAREA','Asignó la tarea \'Entrega\' a Administrador','2026-12-05 16:32:46'),(11,3,2,'CREAR_TAREA','Creó la tarea \'Presentación\'','2026-12-05 16:34:42'),(12,3,2,'ESTADO_TAREA','Cambió la tarea \'Presentación\' a Completada','2026-12-05 16:35:03');
/*!40000 ALTER TABLE `auditoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categoria`
--

DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria`
--

LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES (2,'Laborales','Tareas de trabajo'),(3,'Personales','Tareas personales'),(4,'Académicas','Tareas relacionadas con la universidad'),(5,'General','Categoría por defecto'),(6,'Salud','Control médico y ejercicio');
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recordatorio`
--

DROP TABLE IF EXISTS `recordatorio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recordatorio` (
  `id_recordatorio` int(11) NOT NULL AUTO_INCREMENT,
  `id_tarea` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `mensaje` varchar(255) DEFAULT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_envio` datetime DEFAULT NULL,
  `enviado` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_recordatorio`),
  KEY `fk_recordatorio_tarea` (`id_tarea`),
  KEY `fk_recordatorio_usuario` (`id_usuario`),
  CONSTRAINT `fk_recordatorio_tarea` FOREIGN KEY (`id_tarea`) REFERENCES `tarea` (`id_tarea`),
  CONSTRAINT `fk_recordatorio_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recordatorio`
--

LOCK TABLES `recordatorio` WRITE;
/*!40000 ALTER TABLE `recordatorio` DISABLE KEYS */;
/*!40000 ALTER TABLE `recordatorio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recuperacion_contrasena`
--

DROP TABLE IF EXISTS `recuperacion_contrasena`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recuperacion_contrasena` (
  `id_recuperacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `fecha_expiracion` datetime NOT NULL,
  `utilizado` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_recuperacion`),
  KEY `fk_recuperacion_usuario` (`id_usuario`),
  CONSTRAINT `fk_recuperacion_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recuperacion_contrasena`
--

LOCK TABLES `recuperacion_contrasena` WRITE;
/*!40000 ALTER TABLE `recuperacion_contrasena` DISABLE KEYS */;
/*!40000 ALTER TABLE `recuperacion_contrasena` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES (1,'Administrador','Control total del sistema'),(2,'Usuario','Usuario estándar');
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tarea`
--

DROP TABLE IF EXISTS `tarea`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tarea` (
  `id_tarea` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario_creador` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_vencimiento` datetime DEFAULT NULL,
  `fecha_completada` datetime DEFAULT NULL,
  `estado` enum('Pendiente','En progreso','Completada') DEFAULT 'Pendiente',
  `prioridad` enum('Alta','Media','Baja') DEFAULT 'Media',
  PRIMARY KEY (`id_tarea`),
  KEY `fk_tarea_usuario` (`id_usuario_creador`),
  KEY `fk_tarea_categoria` (`id_categoria`),
  CONSTRAINT `fk_tarea_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`),
  CONSTRAINT `fk_tarea_usuario` FOREIGN KEY (`id_usuario_creador`) REFERENCES `usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tarea`
--

LOCK TABLES `tarea` WRITE;
/*!40000 ALTER TABLE `tarea` DISABLE KEYS */;
INSERT INTO `tarea` VALUES (1,3,4,'Entrega','Entrega Proyecto Final','2026-12-05 16:31:05','2026-12-06 16:31:00',NULL,'Pendiente','Alta'),(2,3,4,'Presentación','Listo.','2026-12-05 16:34:42','2026-12-04 16:34:00','2026-12-05 16:35:03','Completada','Media');
/*!40000 ALTER TABLE `tarea` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `correo` (`correo`),
  KEY `fk_usuario_rol` (`id_rol`),
  CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (1,1,'Administrador','admin@gtweb.com','$2b$12$ov7WIaTo7n.ihQ.N370nnu/c4sbbzqsVJtPb.B8QaTjvI1HTzAUcu',1,'2026-11-01 17:17:57'),(2,2,'Usuario Demo','usuario@gtweb.com','$2b$12$tXym6mxmzpla5PWjLk70j.XlpKYbRIOVZjQrzmEnzMeJ3st9YiaCW',1,'2026-11-01 17:17:57'),(3,2,'Melissa Murillo','melissa0329@hotmail.com','$2y$10$zxL1QsJDLtKz/PblKWCREe0Cal.r/2e2rHQ1Vq1c5SepZeYFnfUpS',1,'2026-12-02 20:24:28');
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'gestor_tareas'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_asignacion_agregar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_asignacion_agregar`(
    IN p_id_tarea    INT,
    IN p_id_usuario  INT,
    IN p_es_admin    TINYINT,
    IN p_id_asignado INT
)
BEGIN
    DECLARE v_creador INT DEFAULT NULL;
    DECLARE v_titulo  VARCHAR(150) DEFAULT NULL;
    DECLARE v_nombre  VARCHAR(100) DEFAULT NULL;

    SELECT id_usuario_creador, titulo INTO v_creador, v_titulo
      FROM tarea WHERE id_tarea = p_id_tarea;
    SELECT nombre INTO v_nombre
      FROM usuario WHERE id_usuario = p_id_asignado AND activo = 1;

    IF v_creador IS NULL THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSEIF NOT (p_es_admin = 1 OR v_creador = p_id_usuario) THEN
        SELECT 'SIN_PERMISO' AS resultado;
    ELSEIF v_nombre IS NULL THEN
        SELECT 'USUARIO_INVALIDO' AS resultado;
    ELSEIF p_id_asignado = v_creador THEN
        SELECT 'ES_PROPIETARIO' AS resultado;
    ELSEIF EXISTS (SELECT 1 FROM asignacion_tarea
                    WHERE id_tarea = p_id_tarea AND id_usuario = p_id_asignado) THEN
        SELECT 'DUPLICADO' AS resultado;
    ELSE
        INSERT INTO asignacion_tarea (id_tarea, id_usuario)
        VALUES (p_id_tarea, p_id_asignado);

        SELECT 'OK' AS resultado, v_titulo AS titulo, v_nombre AS usuario;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_asignacion_listar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_asignacion_listar`(
    IN p_id_tarea   INT,
    IN p_id_usuario INT,
    IN p_es_admin   TINYINT
)
BEGIN
    SELECT u.id_usuario, u.nombre, u.correo
      FROM asignacion_tarea a
     INNER JOIN usuario u ON u.id_usuario = a.id_usuario
     INNER JOIN tarea t   ON t.id_tarea   = a.id_tarea
     WHERE a.id_tarea = p_id_tarea
       AND (p_es_admin = 1
            OR t.id_usuario_creador = p_id_usuario
            OR EXISTS (SELECT 1 FROM asignacion_tarea x
                        WHERE x.id_tarea = p_id_tarea AND x.id_usuario = p_id_usuario))
     ORDER BY u.nombre;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_asignacion_quitar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_asignacion_quitar`(
    IN p_id_tarea    INT,
    IN p_id_usuario  INT,
    IN p_es_admin    TINYINT,
    IN p_id_asignado INT
)
BEGIN
    DECLARE v_creador INT DEFAULT NULL;
    DECLARE v_titulo  VARCHAR(150) DEFAULT NULL;
    DECLARE v_nombre  VARCHAR(100) DEFAULT NULL;
    DECLARE v_puede   TINYINT DEFAULT 0;

    SELECT id_usuario_creador, titulo INTO v_creador, v_titulo
      FROM tarea WHERE id_tarea = p_id_tarea;
    SELECT nombre INTO v_nombre
      FROM usuario WHERE id_usuario = p_id_asignado;

    IF v_creador IS NULL THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSE
        SET v_puede = (p_es_admin = 1 OR v_creador = p_id_usuario);

        IF v_puede = 0 AND p_id_asignado <> p_id_usuario THEN
            SELECT 'SIN_PERMISO' AS resultado;
        ELSEIF NOT EXISTS (SELECT 1 FROM asignacion_tarea
                            WHERE id_tarea = p_id_tarea AND id_usuario = p_id_asignado) THEN
            SELECT 'NO_ASIGNADO' AS resultado;
        ELSE
            DELETE FROM asignacion_tarea
             WHERE id_tarea = p_id_tarea AND id_usuario = p_id_asignado;

            SELECT 'OK' AS resultado, v_titulo AS titulo, v_nombre AS usuario;
        END IF;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_auditoria_registrar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_auditoria_registrar`(
    IN p_id_usuario INT,
    IN p_id_tarea INT,
    IN p_tipo VARCHAR(50),
    IN p_descripcion VARCHAR(255)
)
BEGIN
    INSERT INTO auditoria (id_usuario, id_tarea, accion, descripcion, fecha_hora)
    VALUES (p_id_usuario, p_id_tarea, p_tipo, p_descripcion, NOW());
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_calendario_eventos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_calendario_eventos`(
    IN p_id_usuario INT,
    IN p_es_admin   TINYINT,
    IN p_desde      DATE,
    IN p_hasta      DATE
)
BEGIN
    SELECT 'tarea' AS tipo,
           t.id_tarea,
           NULL AS id_recordatorio,
           t.titulo,
           t.fecha_vencimiento AS fecha,
           t.estado,
           t.prioridad,
           NULL AS mensaje
      FROM tarea t
     WHERE t.fecha_vencimiento IS NOT NULL
       AND t.fecha_vencimiento >= p_desde
       AND t.fecha_vencimiento <  DATE_ADD(p_hasta, INTERVAL 1 DAY)
       AND (p_es_admin = 1
            OR t.id_usuario_creador = p_id_usuario
            OR EXISTS (SELECT 1 FROM asignacion_tarea a
                        WHERE a.id_tarea = t.id_tarea AND a.id_usuario = p_id_usuario))
    UNION ALL
    SELECT 'recordatorio',
           r.id_tarea,
           r.id_recordatorio,
           t.titulo,
           r.fecha_hora,
           t.estado,
           t.prioridad,
           r.mensaje
      FROM recordatorio r
     INNER JOIN tarea t ON t.id_tarea = r.id_tarea
     WHERE r.id_usuario = p_id_usuario
       AND r.fecha_hora >= p_desde
       AND r.fecha_hora <  DATE_ADD(p_hasta, INTERVAL 1 DAY)
    ORDER BY fecha;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_categoria_crear` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_categoria_crear`(
    IN p_nombre VARCHAR(60),
    IN p_descripcion VARCHAR(255)
)
BEGIN
    IF EXISTS (
        SELECT 1
        FROM categoria
        WHERE nombre = p_nombre
    ) THEN

        SELECT
            'DUPLICADO' AS resultado,
            0 AS id_categoria;

    ELSE

        INSERT INTO categoria (
            nombre,
            descripcion
        )
        VALUES (
            p_nombre,
            p_descripcion
        );

        SELECT
            'OK' AS resultado,
            LAST_INSERT_ID() AS id_categoria;

    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_categoria_editar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_categoria_editar`(
    IN p_id INT,
    IN p_nombre VARCHAR(60),
    IN p_descripcion VARCHAR(255)
)
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM categoria
        WHERE id_categoria = p_id
    ) THEN

        SELECT 'NO_EXISTE' AS resultado;

    ELSEIF EXISTS (
        SELECT 1
        FROM categoria
        WHERE nombre = p_nombre
        AND id_categoria <> p_id
    ) THEN

        SELECT 'DUPLICADO' AS resultado;

    ELSE

        UPDATE categoria
        SET
            nombre = p_nombre,
            descripcion = p_descripcion
        WHERE id_categoria = p_id;

        SELECT 'OK' AS resultado;

    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_categoria_eliminar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_categoria_eliminar`(IN p_id INT)
BEGIN
    DECLARE v_nombre VARCHAR(60);

    SELECT nombre
    INTO v_nombre
    FROM categoria
    WHERE id_categoria = p_id;

    IF v_nombre IS NULL THEN

        SELECT 'NO_EXISTE' AS resultado;

    ELSEIF v_nombre = 'General' THEN

        SELECT 'PROTEGIDA' AS resultado;

    ELSEIF EXISTS (
        SELECT 1
        FROM tarea
        WHERE id_categoria = p_id
    ) THEN

        SELECT 'CON_TAREAS' AS resultado;

    ELSE

        DELETE FROM categoria
        WHERE id_categoria = p_id;

        SELECT 'OK' AS resultado;

    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_categoria_listar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_categoria_listar`()
BEGIN
    SELECT
        c.id_categoria,
        c.nombre,
        c.descripcion,
        (
            SELECT COUNT(*)
            FROM tarea t
            WHERE t.id_categoria = c.id_categoria
        ) AS total_tareas
    FROM categoria c
    ORDER BY c.nombre;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_categoria_obtener` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_categoria_obtener`(IN p_id INT)
BEGIN
    SELECT
        id_categoria,
        nombre,
        descripcion
    FROM categoria
    WHERE id_categoria = p_id;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_categoria_reasignar_eliminar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_categoria_reasignar_eliminar`(
    IN p_id INT,
    IN p_destino INT
)
BEGIN
    DECLARE v_nombre VARCHAR(60);

    SELECT nombre
    INTO v_nombre
    FROM categoria
    WHERE id_categoria = p_id;

    IF v_nombre IS NULL THEN

        SELECT 'NO_EXISTE' AS resultado;

    ELSEIF v_nombre = 'General' THEN

        SELECT 'PROTEGIDA' AS resultado;

    ELSEIF p_destino = p_id
        OR NOT EXISTS (
            SELECT 1
            FROM categoria
            WHERE id_categoria = p_destino
        ) THEN

        SELECT 'DESTINO_INVALIDO' AS resultado;

    ELSE

        UPDATE tarea
        SET id_categoria = p_destino
        WHERE id_categoria = p_id;

        DELETE FROM categoria
        WHERE id_categoria = p_id;

        SELECT 'OK' AS resultado;

    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_historial_contar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_historial_contar`(
    IN p_id_usuario INT,
    IN p_es_admin TINYINT,
    IN p_buscar VARCHAR(100),
    IN p_accion VARCHAR(50),
    IN p_solo_tareas TINYINT
)
BEGIN
    SELECT COUNT(*) AS total
      FROM auditoria a
      JOIN usuario u ON u.id_usuario = a.id_usuario
      LEFT JOIN tarea t ON t.id_tarea = a.id_tarea
     WHERE (p_es_admin = 1
            OR a.id_usuario = p_id_usuario
            OR t.id_usuario_creador = p_id_usuario
            OR EXISTS (SELECT 1 FROM asignacion_tarea x
                        WHERE x.id_tarea = a.id_tarea AND x.id_usuario = p_id_usuario))
       AND (p_buscar IS NULL
            OR a.descripcion LIKE CONCAT('%', p_buscar, '%')
            OR u.nombre LIKE CONCAT('%', p_buscar, '%')
            OR t.titulo LIKE CONCAT('%', p_buscar, '%'))
       AND (p_accion IS NULL OR a.accion = p_accion)
       AND (p_solo_tareas = 0 OR a.accion LIKE '%TAREA%');
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_historial_listar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_historial_listar`(
    IN p_id_usuario INT,
    IN p_es_admin TINYINT,
    IN p_buscar VARCHAR(100),
    IN p_accion VARCHAR(50),
    IN p_solo_tareas TINYINT,
    IN p_limite INT,
    IN p_offset INT
)
BEGIN
    SELECT a.id_auditoria, a.id_usuario, a.id_tarea, a.accion,
           a.descripcion, a.fecha_hora,
           u.nombre AS usuario, t.titulo AS tarea
      FROM auditoria a
      JOIN usuario u ON u.id_usuario = a.id_usuario
      LEFT JOIN tarea t ON t.id_tarea = a.id_tarea
     WHERE (p_es_admin = 1
            OR a.id_usuario = p_id_usuario
            OR t.id_usuario_creador = p_id_usuario
            OR EXISTS (SELECT 1 FROM asignacion_tarea x
                        WHERE x.id_tarea = a.id_tarea AND x.id_usuario = p_id_usuario))
       AND (p_buscar IS NULL
            OR a.descripcion LIKE CONCAT('%', p_buscar, '%')
            OR u.nombre LIKE CONCAT('%', p_buscar, '%')
            OR t.titulo LIKE CONCAT('%', p_buscar, '%'))
       AND (p_accion IS NULL OR a.accion = p_accion)
       AND (p_solo_tareas = 0 OR a.accion LIKE '%TAREA%')
     ORDER BY a.fecha_hora DESC, a.id_auditoria DESC
     LIMIT p_offset, p_limite;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_home_proximas` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_home_proximas`(IN p_id_usuario INT, IN p_es_admin TINYINT)
BEGIN
    SELECT
        t.id_tarea,
        t.titulo,
        t.fecha_vencimiento,
        DATE_FORMAT(t.fecha_vencimiento, '%Y-%m-%d %H:%i:%s') AS fecha_limite,
        t.estado,
        t.prioridad,
        c.nombre AS categoria,
        (t.fecha_vencimiento < NOW()) AS vencida
    FROM tarea t
    INNER JOIN categoria c ON c.id_categoria = t.id_categoria
    WHERE t.estado <> 'Completada'
      AND t.fecha_vencimiento IS NOT NULL
      AND t.fecha_vencimiento >= CURDATE()
      AND (p_es_admin = 1
           OR t.id_usuario_creador = p_id_usuario
           OR EXISTS (SELECT 1 FROM asignacion_tarea a
                      WHERE a.id_tarea = t.id_tarea AND a.id_usuario = p_id_usuario))
    ORDER BY t.fecha_vencimiento ASC
    LIMIT 6;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_recordatorio_crear` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_recordatorio_crear`(
    IN p_id_tarea   INT,
    IN p_id_usuario INT,
    IN p_es_admin   TINYINT,
    IN p_fecha_hora DATETIME,
    IN p_mensaje    VARCHAR(255)
)
BEGIN
    DECLARE v_creador INT DEFAULT NULL;
    DECLARE v_titulo  VARCHAR(150) DEFAULT NULL;

    SELECT id_usuario_creador, titulo INTO v_creador, v_titulo
      FROM tarea WHERE id_tarea = p_id_tarea;

    IF v_creador IS NULL
       OR NOT (p_es_admin = 1
               OR v_creador = p_id_usuario
               OR EXISTS (SELECT 1 FROM asignacion_tarea a
                           WHERE a.id_tarea = p_id_tarea AND a.id_usuario = p_id_usuario)) THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSE
        INSERT INTO recordatorio (id_tarea, id_usuario, fecha_hora, mensaje)
        VALUES (p_id_tarea, p_id_usuario, p_fecha_hora, NULLIF(p_mensaje, ''));

        SELECT 'OK' AS resultado,
               LAST_INSERT_ID() AS id_recordatorio,
               v_titulo AS titulo;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_recordatorio_eliminar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_recordatorio_eliminar`(
    IN p_id         INT,
    IN p_id_usuario INT
)
BEGIN
    DECLARE v_id_tarea INT DEFAULT NULL;

    SELECT id_tarea INTO v_id_tarea
      FROM recordatorio
     WHERE id_recordatorio = p_id AND id_usuario = p_id_usuario;

    IF v_id_tarea IS NULL THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSE
        DELETE FROM recordatorio WHERE id_recordatorio = p_id;
        SELECT 'OK' AS resultado, v_id_tarea AS id_tarea;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_recordatorio_leer` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_recordatorio_leer`(
    IN p_id         INT,
    IN p_id_usuario INT
)
BEGIN
    UPDATE recordatorio SET leido = 1
     WHERE id_recordatorio = p_id AND id_usuario = p_id_usuario;

    SELECT 'OK' AS resultado;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_recordatorio_leer_todos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_recordatorio_leer_todos`(IN p_id_usuario INT)
BEGIN
    UPDATE recordatorio SET leido = 1
     WHERE id_usuario = p_id_usuario AND leido = 0;

    SELECT 'OK' AS resultado;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_recordatorio_listar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_recordatorio_listar`(
    IN p_id_tarea   INT,
    IN p_id_usuario INT
)
BEGIN
    SELECT id_recordatorio, fecha_hora, mensaje, leido
      FROM recordatorio
     WHERE id_tarea = p_id_tarea
       AND id_usuario = p_id_usuario
     ORDER BY fecha_hora;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_recordatorio_pendientes` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_recordatorio_pendientes`(IN p_id_usuario INT)
BEGIN
    SELECT r.id_recordatorio,
           r.id_tarea,
           t.titulo,
           r.fecha_hora,
           r.mensaje,
           (r.fecha_hora <= NOW()) AS vencido
      FROM recordatorio r
     INNER JOIN tarea t ON t.id_tarea = r.id_tarea
     WHERE r.id_usuario = p_id_usuario
       AND r.leido = 0
       AND r.fecha_hora <= DATE_ADD(NOW(), INTERVAL 24 HOUR)
     ORDER BY r.fecha_hora;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_reporte_completadas_mes` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_completadas_mes`(IN p_id_usuario INT, IN p_es_admin TINYINT)
BEGIN
    SELECT
        DATE_FORMAT(t.fecha_completada, '%Y-%m') AS mes,
        COUNT(*) AS total
    FROM tarea t
    WHERE t.estado = 'Completada'
      AND t.fecha_completada IS NOT NULL
      AND t.fecha_completada >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH)
      AND (p_es_admin = 1
           OR t.id_usuario_creador = p_id_usuario
           OR EXISTS (SELECT 1 FROM asignacion_tarea a
                      WHERE a.id_tarea = t.id_tarea AND a.id_usuario = p_id_usuario))
    GROUP BY DATE_FORMAT(t.fecha_completada, '%Y-%m')
    ORDER BY mes;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_reporte_por_categoria` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_por_categoria`(IN p_id_usuario INT, IN p_es_admin TINYINT)
BEGIN
    SELECT
        c.nombre AS categoria,
        COUNT(t.id_tarea) AS total,
        COALESCE(SUM(t.estado = 'Completada'), 0) AS completadas
    FROM categoria c
    LEFT JOIN tarea t
        ON t.id_categoria = c.id_categoria
       AND (p_es_admin = 1
            OR t.id_usuario_creador = p_id_usuario
            OR EXISTS (SELECT 1 FROM asignacion_tarea a
                       WHERE a.id_tarea = t.id_tarea AND a.id_usuario = p_id_usuario))
    GROUP BY c.id_categoria, c.nombre
    ORDER BY c.nombre;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_reporte_por_prioridad` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_por_prioridad`(IN p_id_usuario INT, IN p_es_admin TINYINT)
BEGIN
    SELECT
        t.prioridad AS prioridad,
        COUNT(*) AS total,
        COALESCE(SUM(t.estado = 'Completada'), 0) AS completadas
    FROM tarea t
    WHERE p_es_admin = 1
       OR t.id_usuario_creador = p_id_usuario
       OR EXISTS (SELECT 1 FROM asignacion_tarea a
                  WHERE a.id_tarea = t.id_tarea AND a.id_usuario = p_id_usuario)
    GROUP BY t.prioridad
    ORDER BY FIELD(t.prioridad, 'Alta', 'Media', 'Baja');
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_reporte_resumen` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_resumen`(IN p_id_usuario INT, IN p_es_admin TINYINT)
BEGIN
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(t.estado = 'Pendiente'), 0)   AS pendientes,
        COALESCE(SUM(t.estado = 'En progreso'), 0) AS en_progreso,
        COALESCE(SUM(t.estado = 'Completada'), 0)  AS completadas,
        COALESCE(SUM(t.estado <> 'Completada'
                     AND t.fecha_vencimiento IS NOT NULL
                     AND t.fecha_vencimiento < CURDATE()), 0) AS vencidas
    FROM tarea t
    WHERE p_es_admin = 1
       OR t.id_usuario_creador = p_id_usuario
       OR EXISTS (SELECT 1 FROM asignacion_tarea a
                  WHERE a.id_tarea = t.id_tarea AND a.id_usuario = p_id_usuario);
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_tarea_crear` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tarea_crear`(
    IN p_id_usuario   INT,
    IN p_id_categoria INT,
    IN p_titulo       VARCHAR(150),
    IN p_descripcion  TEXT,
    IN p_prioridad    VARCHAR(10),
    IN p_fecha        DATETIME
)
BEGIN
    IF NOT EXISTS (SELECT 1 FROM categoria WHERE id_categoria = p_id_categoria) THEN
        SELECT 'CATEGORIA_INVALIDA' AS resultado, 0 AS id_tarea;
    ELSE
        INSERT INTO tarea (id_usuario_creador, id_categoria, titulo, descripcion,
                           prioridad, fecha_vencimiento)
        VALUES (p_id_usuario, p_id_categoria, p_titulo, NULLIF(p_descripcion, ''),
                p_prioridad, p_fecha);

        SELECT 'OK' AS resultado, LAST_INSERT_ID() AS id_tarea;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_tarea_editar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tarea_editar`(
    IN p_id           INT,
    IN p_id_usuario   INT,
    IN p_es_admin     TINYINT,
    IN p_id_categoria INT,
    IN p_titulo       VARCHAR(150),
    IN p_descripcion  TEXT,
    IN p_prioridad    VARCHAR(10),
    IN p_fecha        DATETIME
)
BEGIN
    DECLARE v_creador INT DEFAULT NULL;

    SELECT id_usuario_creador INTO v_creador FROM tarea WHERE id_tarea = p_id;

    IF v_creador IS NULL THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSEIF NOT (p_es_admin = 1 OR v_creador = p_id_usuario) THEN
        SELECT 'SIN_PERMISO' AS resultado;
    ELSEIF NOT EXISTS (SELECT 1 FROM categoria WHERE id_categoria = p_id_categoria) THEN
        SELECT 'CATEGORIA_INVALIDA' AS resultado;
    ELSE
        UPDATE tarea
           SET id_categoria      = p_id_categoria,
               titulo            = p_titulo,
               descripcion       = NULLIF(p_descripcion, ''),
               prioridad         = p_prioridad,
               fecha_vencimiento = p_fecha
         WHERE id_tarea = p_id;

        SELECT 'OK' AS resultado;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_tarea_eliminar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tarea_eliminar`(
    IN p_id         INT,
    IN p_id_usuario INT,
    IN p_es_admin   TINYINT
)
BEGIN
    DECLARE v_creador INT DEFAULT NULL;
    DECLARE v_titulo  VARCHAR(150) DEFAULT NULL;

    SELECT id_usuario_creador, titulo INTO v_creador, v_titulo
      FROM tarea WHERE id_tarea = p_id;

    IF v_creador IS NULL THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSEIF NOT (p_es_admin = 1 OR v_creador = p_id_usuario) THEN
        SELECT 'SIN_PERMISO' AS resultado;
    ELSE
        UPDATE auditoria SET id_tarea = NULL WHERE id_tarea = p_id;
        DELETE FROM recordatorio    WHERE id_tarea = p_id;
        DELETE FROM asignacion_tarea WHERE id_tarea = p_id;
        DELETE FROM tarea           WHERE id_tarea = p_id;

        SELECT 'OK' AS resultado, v_titulo AS titulo;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_tarea_estado` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tarea_estado`(
    IN p_id         INT,
    IN p_id_usuario INT,
    IN p_es_admin   TINYINT,
    IN p_estado     VARCHAR(20)
)
BEGIN
    DECLARE v_creador INT DEFAULT NULL;
    DECLARE v_titulo  VARCHAR(150) DEFAULT NULL;

    SELECT id_usuario_creador, titulo INTO v_creador, v_titulo
      FROM tarea WHERE id_tarea = p_id;

    IF v_creador IS NULL THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSEIF NOT (p_es_admin = 1
                OR v_creador = p_id_usuario
                OR EXISTS (SELECT 1 FROM asignacion_tarea a
                            WHERE a.id_tarea = p_id AND a.id_usuario = p_id_usuario)) THEN
        SELECT 'SIN_PERMISO' AS resultado;
    ELSE
        UPDATE tarea
           SET estado = p_estado,
               fecha_completada = IF(p_estado = 'Completada',
                                     COALESCE(fecha_completada, NOW()),
                                     NULL)
         WHERE id_tarea = p_id;

        SELECT 'OK' AS resultado, v_titulo AS titulo;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_tarea_listar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tarea_listar`(
    IN p_id_usuario INT,
    IN p_es_admin   TINYINT,
    IN p_q          VARCHAR(100),
    IN p_categoria  INT,
    IN p_estado     VARCHAR(20),
    IN p_prioridad  VARCHAR(10),
    IN p_desde      VARCHAR(30),
    IN p_hasta      VARCHAR(30),
    IN p_alcance    VARCHAR(20)
)
BEGIN
    SELECT
        t.id_tarea,
        t.titulo,
        t.descripcion,
        t.id_categoria,
        c.nombre AS categoria,
        t.prioridad,
        t.estado,
        DATE_FORMAT(t.fecha_vencimiento, '%Y-%m-%d %H:%i:%s') AS fecha_limite,
        t.id_usuario_creador AS id_propietario,
        u.nombre AS propietario,
        (t.id_usuario_creador = p_id_usuario) AS es_propia,
        (p_es_admin = 1 OR t.id_usuario_creador = p_id_usuario) AS puede_editar,
        (t.estado <> 'Completada'
         AND t.fecha_vencimiento IS NOT NULL
         AND t.fecha_vencimiento < NOW()) AS vencida,
        (SELECT COUNT(*) FROM asignacion_tarea a
          WHERE a.id_tarea = t.id_tarea) AS total_colaboradores
    FROM tarea t
    INNER JOIN categoria c ON c.id_categoria = t.id_categoria
    INNER JOIN usuario u   ON u.id_usuario   = t.id_usuario_creador
    WHERE (p_q IS NULL OR p_q = ''
           OR t.titulo LIKE CONCAT('%', p_q, '%')
           OR t.descripcion LIKE CONCAT('%', p_q, '%'))
      AND (p_categoria IS NULL OR t.id_categoria = p_categoria)
      AND (p_estado IS NULL OR t.estado = p_estado)
      AND (p_prioridad IS NULL OR t.prioridad = p_prioridad)
      AND (p_desde IS NULL OR p_desde = '' OR DATE(t.fecha_vencimiento) >= DATE(p_desde))
      AND (p_hasta IS NULL OR p_hasta = '' OR DATE(t.fecha_vencimiento) <= DATE(p_hasta))
      AND CASE p_alcance
            WHEN 'propias' THEN t.id_usuario_creador = p_id_usuario
            WHEN 'asignadas' THEN EXISTS (SELECT 1 FROM asignacion_tarea a
                                           WHERE a.id_tarea = t.id_tarea
                                             AND a.id_usuario = p_id_usuario)
            ELSE (p_es_admin = 1
                  OR t.id_usuario_creador = p_id_usuario
                  OR EXISTS (SELECT 1 FROM asignacion_tarea a
                              WHERE a.id_tarea = t.id_tarea
                                AND a.id_usuario = p_id_usuario))
          END
    ORDER BY (t.estado = 'Completada'),
             (t.fecha_vencimiento IS NULL),
             t.fecha_vencimiento,
             t.id_tarea DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_usuario_actualizar_clave` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_actualizar_clave`(
    IN p_id_usuario INT,
    IN p_contrasena VARCHAR(255)
)
BEGIN
    IF EXISTS (
        SELECT 1
        FROM usuario
        WHERE id_usuario = p_id_usuario
    ) THEN

        UPDATE usuario
        SET contrasena = p_contrasena
        WHERE id_usuario = p_id_usuario;

        SELECT 'OK' AS resultado;

    ELSE

        SELECT 'NO_EXISTE' AS resultado;

    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_usuario_asignables` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_asignables`()
BEGIN
    SELECT id_usuario, nombre, correo
      FROM usuario
     WHERE activo = 1
     ORDER BY nombre;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_usuario_crear` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_crear`(
	IN p_nombre VARCHAR(100),
    IN p_correo VARCHAR(120),
    IN p_contrasena VARCHAR(255)
)
BEGIN
	DECLARE v_id_rol INT;

    IF EXISTS (SELECT 1 FROM usuario WHERE correo = p_correo) THEN
        SELECT 'DUPLICADO' AS resultado, 0 AS id_usuario;
    ELSE
        SELECT id_rol INTO v_id_rol FROM rol WHERE nombre = 'Usuario' LIMIT 1;

        INSERT INTO usuario (id_rol, nombre, correo, contrasena, activo, fecha_registro)
        VALUES (v_id_rol, p_nombre, p_correo, p_contrasena, 1, NOW());

        SELECT 'OK' AS resultado, LAST_INSERT_ID() AS id_usuario;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_usuario_por_correo` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_por_correo`(IN p_correo VARCHAR(120))
BEGIN
	SELECT u.id_usuario, u.id_rol, u.nombre, u.correo, u.contrasena, u.activo, r.nombre AS rol
    FROM usuario u
    INNER JOIN rol r ON u.id_rol = r.id_rol
    WHERE u.correo = p_correo;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_usuario_por_id` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_por_id`(
    IN p_id_usuario INT
)
BEGIN
    SELECT
        u.id_usuario,
        u.id_rol,
        u.nombre,
        u.correo,
        u.contrasena,
        u.activo,
        r.nombre AS rol
    FROM usuario u
    INNER JOIN rol r
        ON u.id_rol = r.id_rol
    WHERE u.id_usuario = p_id_usuario;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10 21:44:37
