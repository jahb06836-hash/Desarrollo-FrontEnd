/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.5.2-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: tienda_pc
-- ------------------------------------------------------
-- Server version	11.5.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `pedidos`
--


CREATE DATABASE IF NOT EXISTS tienda_pc;


USE tienda_pc;

DROP TABLE IF EXISTS `pedidos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) DEFAULT NULL,
  `producto` varchar(255) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pedidos`
--

LOCK TABLES `pedidos` WRITE;
/*!40000 ALTER TABLE `pedidos` DISABLE KEYS */;
INSERT INTO `pedidos` VALUES
(1,'cliente1','Procesador AMD Ryzen 5 5600XT, Socket AM4, 4.70GHz, 6 NÃºcleos, 32MB CachÃ© - Incluye Disipador',2589.00,'Despachado','2026-03-17 00:20:57'),
(2,'cliente1','Memori RAM KINGSTON 16GB',1500.00,'Pendiente','2026-03-17 00:20:57'),
(3,'cliente1','Tarjeta de Video Sapphire AMD Radeon RX 9060 XT PULSE XT OC, 16GB 128-bit GDDR6, PCI Express 5.0',9219.00,'Pendiente','2026-03-17 00:20:57'),
(4,'cliente1','Tarjeta de Video ASUS NVIDIA GeForce RTX 5080 PRIME, 16GB 256-bit GDDR7, PCI Express 5.0',27529.00,'Pendiente','2026-03-17 00:20:57'),
(5,'cliente1','Tarjeta Madre MSI Pro PRO B850M-P WIFI, Micro-ATX, Socket AM5, AMD B850, 256GB DDR5, HDMI/DP para AMD',2269.00,'Pendiente','2026-03-17 00:20:57'),
(6,'cliente1','Tarjeta de Video MSI NVIDIA GeForce RTX 5080 GAMING TRIO OC WHITE, 16GB 256-bit GDDR7',29809.00,'Pendiente','2026-03-17 00:30:56'),
(7,'cliente1','Tarjeta Madre MSI B840M Gaming, Micro-ATX, Socket AM5, AMD B840, 128GB DDR5, HDMI/DP para AMD ',1729.00,'Pendiente','2026-03-17 00:30:56');
/*!40000 ALTER TABLE `pedidos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES
(1,'Memori RAM KINGSTON 16GB',1500.00,8,'2026-03-16 19:24:36'),
(2,'Procesador AMD Ryzen 5 5600XT, Socket AM4, 4.70GHz, 6 NÃºcleos, 32MB CachÃ© - Incluye Disipador',2589.00,9,'2026-03-16 19:52:54'),
(3,'Tarjeta Madre ASUS ROG Strix B550-F GAMING WIFI II, ATX, ',3019.00,9,'2026-03-16 19:57:16'),
(5,'Tarjeta Madre MSI B840M Gaming, Micro-ATX, Socket AM5, AMD B840, 128GB DDR5, HDMI/DP para AMD ',1729.00,9,'2026-03-16 19:59:47'),
(6,'Tarjeta Madre MSI Pro PRO B850M-P WIFI, Micro-ATX, Socket AM5, AMD B850, 256GB DDR5, HDMI/DP para AMD',2269.00,9,'2026-03-16 20:00:14'),
(7,'Tarjeta de Video ASUS NVIDIA GeForce RTX 5080 PRIME, 16GB 256-bit GDDR7, PCI Express 5.0',27529.00,8,'2026-03-16 20:00:49'),
(8,'Tarjeta de Video MSI NVIDIA GeForce RTX 5080 GAMING TRIO OC WHITE, 16GB 256-bit GDDR7',29809.00,9,'2026-03-16 20:01:33'),
(9,'Tarjeta de Video Sapphire AMD Radeon RX 9060 XT PULSE XT OC, 16GB 128-bit GDDR6, PCI Express 5.0',9219.00,8,'2026-03-16 20:02:07');
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','vendedor','cliente') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES
(1,'admin','Admin123!','admin'),
(2,'vendedor1','Vendedor123!','vendedor'),
(3,'cliente1','Cliente123!','cliente');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-03-16 20:09:33
