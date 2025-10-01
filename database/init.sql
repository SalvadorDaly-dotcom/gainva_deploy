-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 01, 2025 at 08:02 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bd_gainva`
--

-- --------------------------------------------------------

--
-- Table structure for table `almacen`
--

CREATE TABLE `almacen` (
  `idAlmacen` int UNSIGNED NOT NULL,
  `zona` enum('PRINCIPAL','SECUNDARIO') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `idInsumo` int UNSIGNED NOT NULL DEFAULT '0',
  `fecha_guardado` date NOT NULL,
  `cant_stock` int NOT NULL,
  `lote` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `fechaVencimiento` date DEFAULT NULL,
  `updated_at` varchar(50) DEFAULT NULL,
  `created_at` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `control_cebado`
--

CREATE TABLE `control_cebado` (
  `idControl` int NOT NULL,
  `actualFecha` date DEFAULT NULL,
  `siguienteFecha` date DEFAULT NULL,
  `lote1` varchar(50) DEFAULT NULL,
  `cant1` int DEFAULT NULL,
  `lote2` varchar(50) DEFAULT NULL,
  `cant2` int DEFAULT NULL,
  `lote3` varchar(50) DEFAULT NULL,
  `cant3` int DEFAULT NULL,
  `lote4` varchar(50) DEFAULT NULL,
  `cant4` int DEFAULT NULL,
  `status` enum('Y','N','D') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `fk_insumos` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `insumos`
--

CREATE TABLE `insumos` (
  `idInsumo` int UNSIGNED NOT NULL,
  `Nombre` varchar(50) DEFAULT NULL,
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `idKarness` int UNSIGNED NOT NULL,
  `control_cebado` enum('Y','N') DEFAULT NULL,
  `control_emergencia` enum('Y','N') DEFAULT NULL,
  `almacenPrincipal` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `almacenSegundo` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `created_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `insumos`
--

INSERT INTO `insumos` (`idInsumo`, `Nombre`, `descripcion`, `idKarness`, `control_cebado`, `control_emergencia`, `almacenPrincipal`, `almacenSegundo`, `updated_at`, `created_at`) VALUES
(1, 'Acido - A Galonera 4L', NULL, 1, 'N', 'N', 'N', 'Y', NULL, NULL),
(2, 'ACIDO - B BICARBONATO  4L', NULL, 1, 'N', 'N', 'N', 'Y', NULL, NULL),
(3, 'ACIDO - DIAFLEX', NULL, 1, 'N', 'N', 'N', 'Y', NULL, NULL),
(4, 'BIG GAG', NULL, 1, 'N', 'N', 'N', 'Y', NULL, NULL),
(5, 'SET DE LINEA', NULL, 1, 'Y', 'Y', 'Y', 'Y', NULL, NULL),
(6, 'FILTRO 1.8', NULL, 1, 'Y', 'Y', 'Y', 'Y', NULL, NULL),
(7, 'FILTRO 2.2', NULL, 1, 'Y', 'N', 'Y', 'Y', NULL, NULL),
(8, 'EQUIPO DE VENOCLISIS', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(9, 'FISTULA N°15', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(10, 'FISTULA N°16', NULL, 1, 'N', 'N', 'Y', 'Y', NULL, NULL),
(11, 'FISTULA N°17', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(12, 'JERINGA 1CC', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(13, 'JERINGA 3CC', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(14, 'JERINGA 5CC', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(15, 'JERINGA 10 CC', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(16, 'JERINGA 20CC', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(17, 'HEPARINA 1000', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(18, 'HEPARINA 5000', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(19, 'CLORURO 0.9 1- LITRO', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(20, 'MASCARRILLA - SIMPLE', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(21, 'GORRO', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(22, 'GUANTES \"S\"', NULL, 1, 'N', 'N', 'Y', 'Y', NULL, NULL),
(23, 'GUANTES \"M\"', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(24, 'GUANTES 7 1 1/2', NULL, 1, 'N', 'N', 'Y', 'Y', NULL, NULL),
(25, 'TEGGADER', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(26, 'MICROPORE', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(27, 'TRANSPORE', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(28, 'BOLSA 10*15', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(29, 'BOLSA 8*12', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(30, 'BOLSA 14*20', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(31, 'PAÑOS DE MAQUINA', NULL, 1, 'N', 'N', 'Y', 'N', NULL, NULL),
(32, 'CLORURO 100 ML', NULL, 2, 'N', 'N', 'Y', 'Y', NULL, NULL),
(33, 'PAPEL CREPADO', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(34, 'PAPEL TOALLA Ó INTERFOLEADO', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(35, 'GASA', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(36, 'ALGODÓN HIDROFILICO', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(37, 'ALCOHOL 1LITRO', NULL, 2, 'N', 'N', 'N', 'Y', NULL, NULL),
(38, 'ALCOHOL EN GEL 70X500 ML', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(39, 'HISTORIA CLINICA', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(40, 'CLOREXIHIDINA Ó HIBICLEN 2%', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(41, 'CLOREXIHIDINA Ó HIBICLEN 4%', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(42, 'CAJA PUNZO CORTANTE', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(43, 'CAJA PUNZO CORTANTE AMARILLO', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(44, 'BENCINA', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(45, 'MANDILES', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(46, 'PAPEL BOND', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(47, 'FILTRO DE CARBON', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(48, 'FILTRO DE DIAFASE', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(49, 'FILTRO 0.45', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(50, 'FILTRO 0.02', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(51, 'FILTRO MICRO N°5', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(52, 'FILTRO DE SEDIMENTO -EMERGENCIA', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(53, 'FILTRO CARTUCHO', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(54, 'CINTA TESTIGO', NULL, 2, 'N', 'N', 'Y', 'N', NULL, NULL),
(55, 'TEST DE BOWIE', NULL, 2, 'N', 'N', 'Y', 'N', '2025-06-02', NULL),
(56, 'AGUJA N°18', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(57, 'AGUJA N°21', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(58, 'AGUJA N°25', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(59, 'ABOCAT N°20', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(60, 'ABOCAT N°18', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(61, 'LLAVE DE TRIPLE VIA', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(62, 'EPINEFRINA 1MG/ML', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(63, 'BICARBONATO DE SODIO 8.4%', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(64, 'PROTAMINA', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(65, 'GLUCONATO DE CALCIO 10%', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(66, 'DEXTROSA AL 33%', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(67, 'DICLOFENACO 75MG/3ML', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(68, 'DIMENHIDRINATO 50MG/5ML', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(69, 'CLORFENAMINA', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(70, 'HIOSCINA 20MG /ESCOPOLAMINA', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(71, 'CAPTOPRIL TAB.', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(72, 'PARACETAMOL 500 MG', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(73, 'LOSARTAN POTASICO 50 MG X 100 TAB', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(74, 'METAMIZOL X 1GR.AMP', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(75, 'NIFEDIPINO DE 10 MG', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(76, 'DEXAMETASONA 4MG AMP.', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(77, 'DIAZEPAM 10 MG/2ML', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(78, 'ACCU-CHEK', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(79, 'HIDROCORTISONA SUCCINATO 250MG X 10 VIAL-PHARMAGEN', NULL, 3, 'N', 'N', 'Y', 'N', NULL, NULL),
(82, 'Puristeril', NULL, 3, 'N', 'N', 'N', 'Y', '2025-06-22', '2025-06-22');

-- --------------------------------------------------------

--
-- Table structure for table `inventario`
--

CREATE TABLE `inventario` (
  `idInsumo` int UNSIGNED NOT NULL,
  `cant_atencion` int DEFAULT NULL,
  `tipo_cantidad` enum('s','d') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `inventario`
--

INSERT INTO `inventario` (`idInsumo`, `cant_atencion`, `tipo_cantidad`) VALUES
(1, 15, 'd'),
(2, 15, 'd'),
(3, 46, 'd'),
(4, 46, 'd'),
(5, 60, 'd'),
(6, 50, 'd'),
(7, 20, 'd'),
(8, 50, 'd'),
(9, 35, 'd'),
(10, 51, 'd'),
(11, 45, 'd'),
(12, 12, 'd'),
(13, 45, 'd'),
(14, 78, 'd'),
(15, 45, 'd'),
(16, 13, 'd'),
(17, 35, 'd'),
(18, 30, 'd'),
(19, 50, 'd'),
(20, 50, 'd'),
(21, 35, 'd'),
(22, 45, 'd'),
(23, 45, 'd'),
(24, 50, 'd'),
(25, 40, 's'),
(26, 20, 's'),
(27, 15, 's'),
(28, 3, 'd'),
(29, 3, 'd'),
(30, 3, 'd'),
(31, 47, 'd'),
(32, 50, 'd'),
(33, 20, 'd'),
(34, 47, 'd'),
(35, 2, 'd'),
(36, 1, 'd'),
(37, 2, 'd'),
(38, 1, 's'),
(39, 6, 's'),
(40, 12, 'd'),
(41, 32, 'd'),
(42, 31, 'd'),
(43, 12, 'd'),
(44, 3, 'd'),
(45, 12, 'd'),
(46, 9, 'd'),
(47, 20, 'd'),
(48, 21, 'd'),
(49, 25, 'd'),
(50, 15, 'd'),
(51, 0, 'd'),
(52, 0, 'd'),
(53, 0, 'd'),
(54, 0, 'd'),
(55, 0, 'd'),
(56, 0, 'd'),
(57, 0, 'd'),
(58, 0, 'd'),
(59, 0, 'd'),
(60, 0, 'd'),
(61, 0, 'd'),
(62, 0, 'd'),
(63, 0, 'd'),
(64, 0, 'd'),
(65, 0, 'd'),
(66, 0, 'd'),
(67, 0, 'd'),
(68, 0, 'd'),
(69, 0, 'd'),
(70, 0, 'd'),
(71, 0, 'd'),
(72, 0, 'd'),
(73, 0, 'd'),
(74, 0, 'd'),
(75, 0, 'd'),
(76, 0, 'd'),
(77, 0, 'd'),
(78, 0, 'd'),
(79, 0, 'd'),
(82, 6, 's');

-- --------------------------------------------------------

--
-- Table structure for table `karness`
--

CREATE TABLE `karness` (
  `idKarness` int UNSIGNED NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `karness`
--

INSERT INTO `karness` (`idKarness`, `nombre`) VALUES
(1, 'ALTO'),
(3, 'BAJO'),
(2, 'MEDIO'),
(4, 'OTRO');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_02_02_131917_create_permission_tables', 1),
(6, '2025_02_02_235942_add_apellido_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 6),
(3, 'App\\Models\\User', 7),
(4, 'App\\Models\\User', 8);

-- --------------------------------------------------------

--
-- Table structure for table `movimiento_almacen`
--

CREATE TABLE `movimiento_almacen` (
  `idMovimiento` int NOT NULL,
  `fk_insumos` int UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo_movimiento` enum('salida','entrada') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `cant_movida` int NOT NULL,
  `stock` int DEFAULT NULL,
  `factu_o_boleta` varchar(50) DEFAULT NULL,
  `observacion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `lote` varchar(50) DEFAULT NULL,
  `proveedor` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `updated_at` varchar(50) DEFAULT NULL,
  `created_at` varchar(50) DEFAULT NULL,
  `almacen` enum('PRINCIPAL','SECUNDARIO') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int NOT NULL,
  `Nombre` int NOT NULL DEFAULT '0',
  `Apellido` int NOT NULL DEFAULT '0',
  `DNI` int NOT NULL DEFAULT '0',
  `Telefono` int NOT NULL DEFAULT '0',
  `Direccion` int NOT NULL DEFAULT '0',
  `Control` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'users.index', 'web', '2025-02-04 04:40:36', '2025-02-04 04:40:36'),
(2, 'users.create', 'web', '2025-02-04 04:40:36', '2025-02-04 04:40:36'),
(3, 'users.edit', 'web', '2025-02-04 04:40:36', '2025-02-04 04:40:36'),
(4, 'users.delete', 'web', '2025-02-04 04:40:36', '2025-02-04 04:40:36'),
(5, 'almacen.index', 'web', '2025-06-02 17:50:10', '2025-06-02 17:50:11'),
(6, 'almacen.create', 'web', '2025-06-02 17:50:22', '2025-06-02 17:50:23'),
(7, 'almacen.edit', 'web', '2025-06-02 17:50:37', '2025-06-02 17:50:38'),
(8, 'almacen.delete', 'web', '2025-06-02 17:50:49', '2025-06-02 17:50:50'),
(9, 'control_cebado.index', 'web', '2025-06-02 17:51:30', '2025-06-02 17:51:30'),
(10, 'control_cebado.create', 'web', '2025-06-02 17:51:45', '2025-06-02 17:51:46'),
(11, 'control_cebado.edit', 'web', '2025-06-02 17:51:56', '2025-06-02 17:51:57'),
(12, 'control_cebado.delete', 'web', '2025-06-02 17:52:02', '2025-06-02 17:52:03'),
(13, 'inventario.index', 'web', '2025-06-02 17:52:46', '2025-06-02 17:52:47'),
(14, 'inventario.create', 'web', '2025-06-02 17:53:00', '2025-06-02 17:53:03'),
(15, 'inventario.edit', 'web', '2025-06-02 17:53:15', '2025-06-02 17:53:16'),
(16, 'inventario.delete', 'web', '2025-06-02 17:53:39', '2025-06-02 17:53:40'),
(17, 'permisos.index', 'web', '2025-06-02 17:54:54', '2025-06-02 17:54:55'),
(18, 'permisos.create', 'web', '2025-06-02 17:55:14', '2025-06-02 17:55:15'),
(19, 'permisos.edit', 'web', '2025-06-02 17:55:24', '2025-06-02 17:55:25'),
(20, 'permisos.delete', 'web', '2025-06-02 17:55:36', '2025-06-02 17:55:37'),
(21, 'role.index', 'web', '2025-06-02 17:55:55', '2025-06-02 17:55:56'),
(22, 'role.create', 'web', '2025-06-02 17:56:07', '2025-06-02 17:56:08'),
(23, 'role.edit', 'web', '2025-06-02 17:56:19', '2025-06-02 17:56:19'),
(24, 'role.delete', 'web', '2025-06-02 17:56:31', '2025-06-02 17:56:31'),
(25, 'petitorio.index', 'web', '2025-06-23 19:09:41', '2025-06-23 19:09:41'),
(26, 'petitorio.create', 'web', '2025-06-23 19:09:42', '2025-06-23 19:09:42'),
(27, 'petitorio.edit', 'web', '2025-06-23 19:09:43', '2025-06-23 19:09:44'),
(28, 'petitorio.delete', 'web', '2025-06-23 19:09:45', '2025-06-23 19:09:46'),
(29, 'petitorio.rectificador', 'web', '2025-07-01 00:35:52', '2025-07-01 00:35:53'),
(30, 'petitorio.borrador', 'web', '2025-07-01 00:36:14', '2025-07-01 00:36:15'),
(31, 'petitorio.confirmacion', 'web', '2025-07-01 00:36:40', '2025-07-01 00:36:41'),
(32, 'petitorio.show', 'web', '2025-07-05 18:55:34', '2025-07-05 18:55:35'),
(33, 'movimiento.create', 'web', '2025-07-05 22:21:58', '2025-07-05 22:21:59'),
(34, 'movimiento.edit', 'web', '2025-07-05 22:22:22', '2025-07-05 22:22:23'),
(35, 'movimiento.delete', 'web', '2025-07-05 22:22:34', '2025-07-05 22:22:35');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `petitorio`
--

CREATE TABLE `petitorio` (
  `idpetitorio` int UNSIGNED NOT NULL,
  `fecha_servicio` date DEFAULT NULL,
  `fecha_creado` date DEFAULT NULL,
  `insumos_cant` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `status_proceso` enum('borrador','rectificado','confirmado','cancelado') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `status_confirmacion` enum('Y','N') DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `created_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2025-02-03 07:58:40', '2025-02-03 07:58:40'),
(2, 'Almacen', 'web', '2025-02-03 07:58:40', '2025-02-03 07:58:40'),
(3, 'Tecnico', 'web', '2025-02-03 07:58:40', '2025-02-03 07:58:40'),
(4, 'jefatura_medica', 'web', '2025-06-22 08:45:42', '2025-06-22 08:45:42');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(5, 2),
(6, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(25, 2),
(27, 2),
(29, 2),
(32, 2),
(9, 3),
(25, 3),
(32, 3),
(5, 4),
(9, 4),
(25, 4),
(26, 4),
(27, 4),
(28, 4),
(32, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `dni` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `dni`) VALUES
(2, 'Administrador', 'admin2', 'admin2@gmail.com', NULL, '$2y$12$93KIJShWfVshdPvH50AxiOBeOapWpOlISuFXCMSznBqf4iLiDMkvy', 'FXrEfOChL1eed3DiooiB0HCPWBDP3IyWMNndwXO0e6Djpg4kUu6EeZVPJgmL', '2025-02-03 05:35:33', '2025-05-29 12:01:20', NULL),
(6, 'almacen-PEDRO', 'Perez', '2323@gmail.com', NULL, '$2y$12$1uGKlz7.mhy1VoDctXgiquFV1KvUqJ36j/RgObThAvlUpRhgWaFgG', NULL, '2025-05-06 19:23:23', '2025-07-06 04:53:33', NULL),
(7, 'tecnico- Maria', 'Torres', 'maria@gmail.com', NULL, '$2y$12$F2yUr27Irz0NfLSD9kGjyuqRr0sXUbLGDfcTpgoS3KR3pJjIl5Nfy', NULL, '2025-07-06 02:01:28', '2025-07-06 04:53:44', NULL),
(8, 'jefe_medico - Pablo', 'Smith', 'juan@gmail.com', NULL, '$2y$12$dSJBI3JtJBHCzfd/E/GqFeOM7P5g97lafwImpwB3MmYkCg2Xo0vTu', NULL, '2025-07-06 02:02:11', '2025-07-06 04:53:57', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `almacen`
--
ALTER TABLE `almacen`
  ADD PRIMARY KEY (`idAlmacen`),
  ADD KEY `idInsumo` (`idInsumo`);

--
-- Indexes for table `control_cebado`
--
ALTER TABLE `control_cebado`
  ADD PRIMARY KEY (`idControl`),
  ADD KEY `fk_insumos` (`fk_insumos`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `insumos`
--
ALTER TABLE `insumos`
  ADD PRIMARY KEY (`idInsumo`),
  ADD KEY `FKidKarness` (`idKarness`);

--
-- Indexes for table `inventario`
--
ALTER TABLE `inventario`
  ADD KEY `fk_insumo` (`idInsumo`);

--
-- Indexes for table `karness`
--
ALTER TABLE `karness`
  ADD PRIMARY KEY (`idKarness`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `movimiento_almacen`
--
ALTER TABLE `movimiento_almacen`
  ADD PRIMARY KEY (`idMovimiento`),
  ADD KEY `FKidInsumos` (`fk_insumos`);

--
-- Indexes for table `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `petitorio`
--
ALTER TABLE `petitorio`
  ADD PRIMARY KEY (`idpetitorio`) USING BTREE;

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `almacen`
--
ALTER TABLE `almacen`
  MODIFY `idAlmacen` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `control_cebado`
--
ALTER TABLE `control_cebado`
  MODIFY `idControl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `insumos`
--
ALTER TABLE `insumos`
  MODIFY `idInsumo` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `karness`
--
ALTER TABLE `karness`
  MODIFY `idKarness` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `movimiento_almacen`
--
ALTER TABLE `movimiento_almacen`
  MODIFY `idMovimiento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `petitorio`
--
ALTER TABLE `petitorio`
  MODIFY `idpetitorio` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `almacen`
--
ALTER TABLE `almacen`
  ADD CONSTRAINT `idInsumo` FOREIGN KEY (`idAlmacen`) REFERENCES `insumos` (`idInsumo`);

--
-- Constraints for table `control_cebado`
--
ALTER TABLE `control_cebado`
  ADD CONSTRAINT `fk_insumos` FOREIGN KEY (`fk_insumos`) REFERENCES `insumos` (`idInsumo`);

--
-- Constraints for table `insumos`
--
ALTER TABLE `insumos`
  ADD CONSTRAINT `FKidKarness` FOREIGN KEY (`idKarness`) REFERENCES `karness` (`idKarness`);

--
-- Constraints for table `inventario`
--
ALTER TABLE `inventario`
  ADD CONSTRAINT `fk_insumo` FOREIGN KEY (`idInsumo`) REFERENCES `insumos` (`idInsumo`);

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `movimiento_almacen`
--
ALTER TABLE `movimiento_almacen`
  ADD CONSTRAINT `FKidInsumos` FOREIGN KEY (`fk_insumos`) REFERENCES `insumos` (`idInsumo`);

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
