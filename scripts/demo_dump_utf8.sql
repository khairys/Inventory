-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: demo
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `fa_itemmasterdata`
--

DROP TABLE IF EXISTS `fa_itemmasterdata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fa_itemmasterdata` (
  `ItemCode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ItemName` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Spec07` smallint DEFAULT NULL,
  `ItemGroup` int DEFAULT NULL,
  `ItemType` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `InventoryItem` tinyint(1) NOT NULL DEFAULT '1',
  `Active` tinyint(1) NOT NULL DEFAULT '1',
  `BasePrice` decimal(18,2) NOT NULL DEFAULT '0.00',
  `InvMinStock` decimal(10,2) NOT NULL DEFAULT '0.00',
  `InvMaxStock` decimal(10,2) NOT NULL DEFAULT '0.00',
  `BaseUom` smallint DEFAULT NULL,
  PRIMARY KEY (`ItemCode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_itemmasterdata`
--

LOCK TABLES `fa_itemmasterdata` WRITE;
/*!40000 ALTER TABLE `fa_itemmasterdata` DISABLE KEYS */;
INSERT INTO `fa_itemmasterdata` VALUES ('CHM-001','Oli Mesin SAE 40 Drum 200L',6,5,'Chemical',1,1,3800000.00,2.00,10.00,9),('CHM-002','Grease Lithium 1kg',6,5,'Chemical',1,1,95000.00,20.00,80.00,8),('CHM-003','Thinner A Spesial 5L',9,5,'Chemical',1,1,120000.00,10.00,50.00,8),('ELC-001','MCB 1 Phase 10A',1,3,'Electrical',1,1,85000.00,50.00,200.00,1),('ELC-002','MCB 3 Phase 32A',1,3,'Electrical',1,1,350000.00,20.00,100.00,1),('ELC-003','Kabel NYY 4x2.5mm 100m',9,3,'Electrical',1,1,950000.00,5.00,30.00,6),('ELC-004','Contactor 3P 25A',3,3,'Electrical',1,1,480000.00,15.00,60.00,1),('ELC-005','Push Button ON/OFF 22mm',4,3,'Electrical',1,1,55000.00,100.00,500.00,1),('ELC-006','Pilot Lamp 220V Merah',4,3,'Electrical',1,1,35000.00,50.00,300.00,1),('ELC-007','Terminal Block 4mm',5,3,'Electrical',1,1,8500.00,200.00,1000.00,1),('MEC-001','Bearing 6205-2RS',9,4,'Mechanical',1,1,65000.00,20.00,100.00,1),('MEC-002','V-Belt A-42',9,4,'Mechanical',1,1,75000.00,30.00,150.00,1),('MEC-003','Gear Box 1:10',7,4,'Mechanical',1,1,2500000.00,3.00,15.00,1),('MEC-004','Seal NBR 50x65x8',9,4,'Mechanical',1,1,25000.00,50.00,200.00,1),('MEC-005','Bolt M10x50 Stainless',9,4,'Mechanical',1,1,3500.00,100.00,500.00,1),('OFC-001','Kertas A4 80gr (Rim)',9,8,'Office',1,1,55000.00,20.00,100.00,10),('OFC-002','Toner Printer HP 85A',8,8,'Office',1,1,680000.00,5.00,20.00,1),('OFC-003','Ballpoint Pilot BPS-GP',9,8,'Office',1,1,8500.00,50.00,200.00,1),('SAF-001','Helm Safety Kuning',9,6,'Safety',1,1,85000.00,30.00,100.00,1),('SAF-002','Sepatu Safety Ukuran 42',9,6,'Safety',1,1,350000.00,20.00,60.00,1),('SAF-003','Sarung Tangan Katun',9,6,'Safety',1,1,15000.00,100.00,500.00,10),('SAF-004','Masker N95',8,6,'Safety',1,1,25000.00,100.00,500.00,1);
/*!40000 ALTER TABLE `fa_itemmasterdata` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_mperiod`
--

DROP TABLE IF EXISTS `fa_mperiod`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fa_mperiod` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `PeriodCode` int NOT NULL,
  `JournalPeriod` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Posted` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fa_mperiod_periodcode_index` (`PeriodCode`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_mperiod`
--

LOCK TABLES `fa_mperiod` WRITE;
/*!40000 ALTER TABLE `fa_mperiod` DISABLE KEYS */;
INSERT INTO `fa_mperiod` VALUES (1,202401,'Jan 2024',1),(2,202402,'Feb 2024',1),(3,202403,'Mar 2024',1),(4,202404,'Apr 2024',1),(5,202405,'May 2024',1),(6,202406,'Jun 2024',1),(7,202407,'Jul 2024',1),(8,202408,'Aug 2024',1),(9,202409,'Sep 2024',1),(10,202410,'Oct 2024',1),(11,202411,'Nov 2024',1),(12,202412,'Dec 2024',1),(13,202501,'Jan 2025',1),(14,202502,'Feb 2025',1),(15,202503,'Mar 2025',1),(16,202504,'Apr 2025',1),(17,202505,'May 2025',1),(18,202506,'Jun 2025',1),(19,202507,'Jul 2025',1),(20,202508,'Aug 2025',1),(21,202509,'Sep 2025',1),(22,202510,'Oct 2025',1),(23,202511,'Nov 2025',1),(24,202512,'Dec 2025',1),(25,202601,'Jan 2026',1),(26,202602,'Feb 2026',1),(27,202603,'Mar 2026',0);
/*!40000 ALTER TABLE `fa_mperiod` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_mspec07`
--

DROP TABLE IF EXISTS `fa_mspec07`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fa_mspec07` (
  `Id` smallint NOT NULL,
  `SpecDescription` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_mspec07`
--

LOCK TABLES `fa_mspec07` WRITE;
/*!40000 ALTER TABLE `fa_mspec07` DISABLE KEYS */;
INSERT INTO `fa_mspec07` VALUES (1,'SCHNEIDER'),(2,'ABB'),(3,'SIEMENS'),(4,'OMRON'),(5,'LEGRAND'),(6,'PANASONIC'),(7,'MITSUBISHI'),(8,'PHILIPS'),(9,'GENERAL'),(10,'LOCAL');
/*!40000 ALTER TABLE `fa_mspec07` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_purchaseorder`
--

DROP TABLE IF EXISTS `fa_purchaseorder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fa_purchaseorder` (
  `DocNo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TRX_Date` date NOT NULL,
  `BP_Code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `BPName` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DeptId` int DEFAULT NULL,
  `LastDocStatus` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`DocNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_purchaseorder`
--

LOCK TABLES `fa_purchaseorder` WRITE;
/*!40000 ALTER TABLE `fa_purchaseorder` DISABLE KEYS */;
INSERT INTO `fa_purchaseorder` VALUES ('PO-2026/001','2026-01-10','SUP-001','PT Sumber Listrik Abadi',14,3),('PO-2026/002','2026-01-15','SUP-003','PT Graha Mekanikal Sejati',14,3),('PO-2026/003','2026-02-05','SUP-002','CV Teknik Mandiri Jaya',14,2),('PO-2026/004','2026-02-20','SUP-004','UD Kimia Bersama',14,2),('PO-2026/005','2026-03-01','SUP-005','PT Aneka Keselamatan Kerja',14,1),('PO-EDGE/999','2026-04-30','SUP-999','Unknown Supplier',14,1),('PO-EDGE/LARGE','2026-04-30','SUP-001','PT Sumber Listrik Abadi',14,1);
/*!40000 ALTER TABLE `fa_purchaseorder` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_purchaseorderdetail`
--

DROP TABLE IF EXISTS `fa_purchaseorderdetail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fa_purchaseorderdetail` (
  `LineUID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `DocNo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ItemCode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `QtyPO` decimal(10,2) NOT NULL DEFAULT '0.00',
  `QtyReceived` decimal(10,2) NOT NULL DEFAULT '0.00',
  `Price` decimal(18,2) NOT NULL DEFAULT '0.00',
  `UomId` smallint NOT NULL DEFAULT '1',
  `LineRemark` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`LineUID`),
  KEY `fa_purchaseorderdetail_docno_index` (`DocNo`),
  KEY `fa_purchaseorderdetail_itemcode_index` (`ItemCode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_purchaseorderdetail`
--

LOCK TABLES `fa_purchaseorderdetail` WRITE;
/*!40000 ALTER TABLE `fa_purchaseorderdetail` DISABLE KEYS */;
INSERT INTO `fa_purchaseorderdetail` VALUES ('1b3fb780-30e9-4661-a151-ccd75548b4b3','PO-2026/002','MEC-002',60.00,60.00,75000.00,1,NULL),('2ef26c22-48c9-4f72-81e3-91b384f2604f','PO-2026/002','MEC-001',50.00,50.00,65000.00,1,NULL),('4f0b88fe-3200-4714-b4ca-73c513189611','PO-2026/003','ELC-006',150.00,0.00,35000.00,1,NULL),('50671a97-fb47-4b84-92eb-a9f0791e26b9','PO-EDGE/999','NON-999',10.00,0.00,1000.00,1,NULL),('627cdf39-cb18-4bdf-a01d-ea92db728106','PO-2026/005','SAF-002',30.00,0.00,350000.00,1,NULL),('63958fca-e72b-4415-a069-aa009638423b','PO-2026/003','ELC-005',200.00,0.00,55000.00,1,NULL),('6a9c0e2a-34bc-48a6-8b2f-d0c5f54f74b5','PO-EDGE/LARGE','ELC-001',1000000.00,0.00,85000.00,1,NULL),('732b6cbe-8efa-4ec9-8c68-aa8cb3cd9d45','PO-2026/005','SAF-001',50.00,0.00,85000.00,1,NULL),('8704b6e8-dc68-4817-b6e2-5d00031fe05c','PO-2026/001','ELC-001',100.00,80.00,85000.00,1,NULL),('a0450266-6dd5-4866-b841-52d67e02b9a1','PO-2026/004','CHM-002',30.00,0.00,95000.00,8,NULL),('c2b9dee9-b589-4cc8-b7d0-bb23a1a976a5','PO-2026/001','ELC-002',30.00,30.00,350000.00,1,NULL),('ce5b2527-139f-438c-b326-40977b95f879','PO-2026/001','ELC-004',20.00,15.00,480000.00,1,NULL),('f4931fc1-300f-414d-afaa-204e4be96b16','PO-2026/004','CHM-001',5.00,0.00,3800000.00,9,NULL);
/*!40000 ALTER TABLE `fa_purchaseorderdetail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hr_employee`
--

DROP TABLE IF EXISTS `hr_employee`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hr_employee` (
  `EmployeeNo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `FullName` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `DeptId` int DEFAULT NULL,
  `IsDriver` tinyint(1) NOT NULL DEFAULT '0',
  `Active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`EmployeeNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hr_employee`
--

LOCK TABLES `hr_employee` WRITE;
/*!40000 ALTER TABLE `hr_employee` DISABLE KEYS */;
INSERT INTO `hr_employee` VALUES ('EMP001','Budi Santoso',14,0,1),('EMP002','Joko Widodo',12,1,1),('EMP003','Agus Salim',12,1,1),('EMP004','Hendra Gunawan',12,1,1),('EMP005','Rudi Hermawan',12,1,1),('EMP006','Sari Wulandari',14,0,1);
/*!40000 ALTER TABLE `hr_employee` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hr_morganization`
--

DROP TABLE IF EXISTS `hr_morganization`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hr_morganization` (
  `Id` int NOT NULL,
  `Department` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Initial` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ParentId` int DEFAULT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hr_morganization`
--

LOCK TABLES `hr_morganization` WRITE;
/*!40000 ALTER TABLE `hr_morganization` DISABLE KEYS */;
INSERT INTO `hr_morganization` VALUES (1,'Board of Directors','BOD',NULL,1),(2,'Finance & Accounting','FIN',1,1),(3,'Human Resources','HRD',1,1),(4,'Information Technology','IT',1,1),(5,'Production','PROD',1,1),(6,'Quality Control','QC',1,1),(7,'Engineering','ENG',1,1),(8,'Maintenance','MNT',1,1),(9,'Purchasing','PUR',1,1),(10,'Marketing & Sales','MKT',1,1),(11,'Research & Development','R&D',1,1),(12,'Logistics','LOG',1,1),(13,'General Affairs','GA',1,1),(14,'Warehouse SKI','WH-SKI',1,1),(15,'Warehouse MEI','WH-MEI',1,1);
/*!40000 ALTER TABLE `hr_morganization` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_mcurrency`
--

DROP TABLE IF EXISTS `inv_mcurrency`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_mcurrency` (
  `Id` smallint NOT NULL,
  `CurrCode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CurrName` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_mcurrency`
--

LOCK TABLES `inv_mcurrency` WRITE;
/*!40000 ALTER TABLE `inv_mcurrency` DISABLE KEYS */;
INSERT INTO `inv_mcurrency` VALUES (1,'IDR','Rupiah'),(2,'USD','US Dollar');
/*!40000 ALTER TABLE `inv_mcurrency` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_mr_issued`
--

DROP TABLE IF EXISTS `inv_mr_issued`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_mr_issued` (
  `TRX_UID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TRX_Date` date NOT NULL,
  `ModuleId` int NOT NULL DEFAULT '84',
  `SeriesNum` int DEFAULT NULL,
  `DocNum` int DEFAULT NULL,
  `DocNo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ReffNo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DocSeriesName` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Location` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SKI',
  `DeptIdFrom` int DEFAULT NULL,
  `DeptIdTo` int DEFAULT NULL,
  `BP_Code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `VehicleNo` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DriverName` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ShipTo` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Remarks` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CreatedBy` int DEFAULT NULL,
  `CreatedDate` datetime DEFAULT NULL,
  `LastDocStatus` tinyint NOT NULL DEFAULT '1',
  `DataStatus` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open Data',
  `Editable` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`TRX_UID`),
  UNIQUE KEY `inv_mr_issued_docno_unique` (`DocNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_mr_issued`
--

LOCK TABLES `inv_mr_issued` WRITE;
/*!40000 ALTER TABLE `inv_mr_issued` DISABLE KEYS */;
INSERT INTO `inv_mr_issued` VALUES ('0809df22-9e61-4462-a2bb-9db2e97f04ad','2026-03-05',84,273,1,'SKI-BON/2026/0001',NULL,'Bon Keluar Pemakaian Barang (SKI)','SKI',14,7,NULL,NULL,NULL,'Engineering Workshop','Pengeluaran tools ke engineering',3,'2026-03-05 09:15:00',3,'Dept Verified',1,NULL,NULL),('14cd1355-9f1c-4aea-8491-9fa13108fabc','2026-02-15',84,235,2,'MEI-BON/2026/0002','WO-2026/025','Bon Keluar Pemakaian Barang (MEI)','SKI',14,5,NULL,'B-5678-DEF','Agus Salim','Production Line 3','Pengeluaran material ke produksi',2,'2026-02-15 13:30:00',2,'Printed',0,NULL,NULL),('54e7c157-44a8-48d6-9d8d-fa36f4a781de','2026-04-30',84,235,99,'MEI-EDGE-ISS/99',NULL,'MEI Edge Issue','SKI',14,8,NULL,NULL,NULL,NULL,'Issue exceeding stock',2,'2026-04-30 15:15:53',1,'Open Data',1,NULL,NULL),('f801aa1d-aa0d-4138-acbf-0fa40193a78c','2026-01-22',84,235,1,'MEI-BON/2026/0001','WO-2026/012','Bon Keluar Pemakaian Barang (MEI)','SKI',14,8,NULL,'B-1234-ABC','Joko Widodo','Maintenance Area Lt.2','Pengeluaran material untuk WO maintenance',2,'2026-01-22 10:00:00',3,'Dept Verified',0,NULL,NULL);
/*!40000 ALTER TABLE `inv_mr_issued` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_mr_issueddetail`
--

DROP TABLE IF EXISTS `inv_mr_issueddetail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_mr_issueddetail` (
  `LineUID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TRX_UID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `LineUIDJO` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ItemCode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `QtyOut` decimal(10,2) NOT NULL DEFAULT '0.00',
  `QtyPack` decimal(10,2) NOT NULL DEFAULT '0.00',
  `QtyPerPack` decimal(10,2) NOT NULL DEFAULT '1.00',
  `UnitPack` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `UomOut` smallint NOT NULL DEFAULT '1',
  `Price` decimal(18,2) NOT NULL DEFAULT '0.00',
  `Cur` smallint NOT NULL DEFAULT '1',
  `LineRemark` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`LineUID`),
  KEY `inv_mr_issueddetail_trx_uid_index` (`TRX_UID`),
  KEY `inv_mr_issueddetail_itemcode_index` (`ItemCode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_mr_issueddetail`
--

LOCK TABLES `inv_mr_issueddetail` WRITE;
/*!40000 ALTER TABLE `inv_mr_issueddetail` DISABLE KEYS */;
INSERT INTO `inv_mr_issueddetail` VALUES ('15e3519e-cc3a-462a-82c8-58dcc3af3251','14cd1355-9f1c-4aea-8491-9fa13108fabc',NULL,'CHM-001',1.00,0.00,1.00,NULL,9,3800000.00,1,'Ganti oli mesin produksi'),('373f47f3-d71e-460f-8c97-089659532afc','f801aa1d-aa0d-4138-acbf-0fa40193a78c',NULL,'MEC-001',5.00,0.00,1.00,NULL,1,65000.00,1,'Bearing pompa air'),('51b52aac-a315-478b-ae9d-819979b6dd29','14cd1355-9f1c-4aea-8491-9fa13108fabc',NULL,'MEC-002',8.00,0.00,1.00,NULL,1,75000.00,1,'V-belt mesin stamping'),('601f6f04-48b6-40cd-a0c6-e0d485a0beec','f801aa1d-aa0d-4138-acbf-0fa40193a78c',NULL,'ELC-001',10.00,1.00,10.00,NULL,1,85000.00,1,'Ganti MCB panel MCC-01'),('69b1ca9f-8670-4037-a496-3868b1303d70','0809df22-9e61-4462-a2bb-9db2e97f04ad',NULL,'ELC-007',50.00,0.00,1.00,NULL,1,8500.00,1,'Terminal block panel baru'),('6fcae504-73d9-4d24-992d-b6b891e554ba','0809df22-9e61-4462-a2bb-9db2e97f04ad',NULL,'ELC-005',20.00,2.00,10.00,NULL,1,55000.00,1,''),('9ee1326d-2b6a-4a06-8669-ff6c24d45b94','54e7c157-44a8-48d6-9d8d-fa36f4a781de',NULL,'ELC-002',99999.00,0.00,1.00,NULL,1,350000.00,1,'Attempt to issue huge qty'),('af4f77a2-206c-41e0-aacc-71886f1b430d','14cd1355-9f1c-4aea-8491-9fa13108fabc',NULL,'SAF-003',50.00,0.00,1.00,NULL,10,15000.00,1,''),('cd4044ea-085e-4974-8fb7-89fbe923661a','f801aa1d-aa0d-4138-acbf-0fa40193a78c',NULL,'ELC-004',3.00,0.00,1.00,NULL,1,480000.00,1,'');
/*!40000 ALTER TABLE `inv_mr_issueddetail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_mr_receive`
--

DROP TABLE IF EXISTS `inv_mr_receive`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_mr_receive` (
  `TRX_UID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TRX_Date` date NOT NULL,
  `ModuleId` int NOT NULL DEFAULT '83',
  `SeriesNum` int DEFAULT NULL,
  `DocNum` int DEFAULT NULL,
  `DocNo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `RefNumber` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DocSeriesName` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Location` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SKI',
  `DeptIdFrom` int DEFAULT NULL,
  `DeptIdTo` int DEFAULT NULL,
  `BP_Code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `BPName` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Remarks` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CreatedBy` int DEFAULT NULL,
  `Operator` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CreatedDate` datetime DEFAULT NULL,
  `PaymentDue` date DEFAULT NULL,
  `LastDocStatus` tinyint NOT NULL DEFAULT '1',
  `DataStatus` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open Data',
  `Editable` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`TRX_UID`),
  UNIQUE KEY `inv_mr_receive_docno_unique` (`DocNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_mr_receive`
--

LOCK TABLES `inv_mr_receive` WRITE;
/*!40000 ALTER TABLE `inv_mr_receive` DISABLE KEYS */;
INSERT INTO `inv_mr_receive` VALUES ('1f64bbc1-db56-4002-b16f-f4a15b66950d','2026-04-30',83,234,999,'MEI-EDGE/999','PO-NOT-EXIST','MEI Edge','SKI',9,14,'SUP-999','Unknown Supplier','Receive with invalid ref',99,NULL,'2026-04-30 15:15:53',NULL,1,'Open Data',1,NULL,NULL),('2654f7a9-d709-45c7-ba78-cc00cf3b9b82','2026-01-20',83,234,1,'MEI-PO/2026/0001','PO-2026/001','Bukti Penerimaan Barang Pembelian (MEI)','SKI',9,14,'SUP-001','PT Sumber Listrik Abadi','Penerimaan barang sesuai PO-2026/001',2,'Budi Santoso','2026-01-20 09:30:00','2026-02-20',3,'Dept Verified',0,NULL,NULL),('30feb2d4-e829-4c48-8aa8-a38b28c480f0','2026-02-10',83,234,3,'MEI-PO/2026/0003','PO-2026/003','Bukti Penerimaan Barang Pembelian (MEI)','SKI',9,14,'SUP-001','PT Sumber Listrik Abadi','Partial delivery dari PO-2026/003',3,'Sari Wulandari','2026-02-10 14:00:00','2026-03-10',1,'Open Data',1,NULL,NULL),('73a3606f-a07f-47e2-84d2-5ba366bf758b','2026-03-03',83,234,4,'MEI-PO/2026/0004','INV/SUPP/2026-089','Bukti Penerimaan Barang Pembelian (MEI)','SKI',9,14,'SUP-005','PT Aneka Keselamatan Kerja','Penerimaan perlengkapan safety',2,'Budi Santoso','2026-03-03 08:45:00','2026-04-03',1,'Open Data',1,NULL,NULL),('a403d4ae-44a7-11f1-ae33-0a002700000b','2026-04-30',83,234,9999,'MEI-PO/2026/9999','SKI-BON/2026/0001','Bukti Penerimaan Barang Pembelian (MEI)','SKI',0,7,NULL,NULL,'Auto-created from SKI-BON/2026/0001',2,NULL,'2026-04-30 22:17:02',NULL,3,'Dept Verified',0,'2026-04-30 15:17:02','2026-04-30 15:17:02'),('d17836ee-5bee-4d5a-8088-967d35a76e0a','2026-01-25',83,234,2,'MEI-PO/2026/0002','PO-2026/002','Bukti Penerimaan Barang Pembelian (MEI)','SKI',9,14,'SUP-003','PT Graha Mekanikal Sejati','Penerimaan spare part mekanik',2,'Budi Santoso','2026-01-25 10:15:00','2026-02-25',3,'Dept Verified',0,NULL,NULL);
/*!40000 ALTER TABLE `inv_mr_receive` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_mr_receivedetail`
--

DROP TABLE IF EXISTS `inv_mr_receivedetail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_mr_receivedetail` (
  `LineUID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TRX_UID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `LineUIDJO` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ItemCode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `QtyTotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `QtyPack` decimal(10,2) NOT NULL DEFAULT '0.00',
  `QtyPerPack` decimal(10,2) NOT NULL DEFAULT '1.00',
  `UomContent` smallint NOT NULL DEFAULT '1',
  `Price` decimal(18,2) NOT NULL DEFAULT '0.00',
  `Cur` smallint NOT NULL DEFAULT '1',
  `QtyReject` decimal(10,2) NOT NULL DEFAULT '0.00',
  `DocPurchase` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `LineRemark` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Batch` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ReceiveRemain` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`LineUID`),
  KEY `inv_mr_receivedetail_trx_uid_index` (`TRX_UID`),
  KEY `inv_mr_receivedetail_itemcode_index` (`ItemCode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_mr_receivedetail`
--

LOCK TABLES `inv_mr_receivedetail` WRITE;
/*!40000 ALTER TABLE `inv_mr_receivedetail` DISABLE KEYS */;
INSERT INTO `inv_mr_receivedetail` VALUES ('26c2d19d-2729-4097-96b9-a92ccde036f7','1f64bbc1-db56-4002-b16f-f4a15b66950d',NULL,'NON-999',5.00,0.00,1.00,1,1000.00,1,0.00,'PO-NOT-EXIST','Invalid item on receive',NULL,5.00),('280945e8-9167-4e7e-b4ed-5750dfc42112','30feb2d4-e829-4c48-8aa8-a38b28c480f0',NULL,'ELC-005',100.00,10.00,10.00,1,55000.00,1,0.00,'PO-2026/003','',NULL,100.00),('3c3e232c-25eb-4696-8bb6-308b02b332fa','30feb2d4-e829-4c48-8aa8-a38b28c480f0',NULL,'ELC-006',80.00,0.00,1.00,1,35000.00,1,0.00,'PO-2026/003','',NULL,70.00),('79101b9c-fae5-4748-8f23-88271ce568dd','73a3606f-a07f-47e2-84d2-5ba366bf758b',NULL,'SAF-003',200.00,10.00,20.00,10,15000.00,1,0.00,'','',NULL,300.00),('82fbf41e-92cd-493b-af1c-2e5122c77332','d17836ee-5bee-4d5a-8088-967d35a76e0a',NULL,'MEC-002',60.00,6.00,10.00,1,75000.00,1,0.00,'PO-2026/002','',NULL,0.00),('a40502a8-44a7-11f1-ae33-0a002700000b','a403d4ae-44a7-11f1-ae33-0a002700000b',NULL,'ELC-007',50.00,0.00,1.00,1,8500.00,1,0.00,'','Copied from issue SKI-BON/2026/0001',NULL,50.00),('a405060b-44a7-11f1-ae33-0a002700000b','a403d4ae-44a7-11f1-ae33-0a002700000b',NULL,'ELC-005',20.00,2.00,10.00,1,55000.00,1,0.00,'','Copied from issue SKI-BON/2026/0001',NULL,20.00),('aa7cd217-bce7-499e-91d9-17c2a1147bd8','73a3606f-a07f-47e2-84d2-5ba366bf758b',NULL,'SAF-001',30.00,3.00,10.00,1,85000.00,1,0.00,'','',NULL,20.00),('bea2a8cc-c091-4bba-99a9-0e5ba49f2895','2654f7a9-d709-45c7-ba78-cc00cf3b9b82',NULL,'ELC-001',50.00,5.00,10.00,1,85000.00,1,0.00,'PO-2026/001','',NULL,30.00),('e197b8f5-12a6-46e8-a742-2411491914e4','2654f7a9-d709-45c7-ba78-cc00cf3b9b82',NULL,'ELC-002',30.00,3.00,10.00,1,350000.00,1,0.00,'PO-2026/001','',NULL,0.00),('e34bdba1-8298-498d-85ad-cfafc4932e20','d17836ee-5bee-4d5a-8088-967d35a76e0a',NULL,'MEC-001',50.00,5.00,10.00,1,65000.00,1,0.00,'PO-2026/002','',NULL,0.00),('e72ae831-d253-4c7c-98c8-0bba29a083c0','2654f7a9-d709-45c7-ba78-cc00cf3b9b82',NULL,'ELC-004',15.00,0.00,1.00,1,480000.00,1,0.00,'PO-2026/001','Partial',NULL,5.00);
/*!40000 ALTER TABLE `inv_mr_receivedetail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_muom`
--

DROP TABLE IF EXISTS `inv_muom`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_muom` (
  `Id` smallint NOT NULL,
  `Uom` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_muom`
--

LOCK TABLES `inv_muom` WRITE;
/*!40000 ALTER TABLE `inv_muom` DISABLE KEYS */;
INSERT INTO `inv_muom` VALUES (1,'PCS'),(2,'M'),(3,'KG'),(4,'LITER'),(5,'BOX'),(6,'ROLL'),(7,'SET'),(8,'CAN'),(9,'DRUM'),(10,'PAK'),(11,'PCS'),(12,'LOT'),(13,'SET');
/*!40000 ALTER TABLE `inv_muom` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_sdet_scanhistory`
--

DROP TABLE IF EXISTS `inv_sdet_scanhistory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_sdet_scanhistory` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `TRX_UID` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `VehicleNo` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ScanDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_sdet_scanhistory`
--

LOCK TABLES `inv_sdet_scanhistory` WRITE;
/*!40000 ALTER TABLE `inv_sdet_scanhistory` DISABLE KEYS */;
INSERT INTO `inv_sdet_scanhistory` VALUES (1,'f801aa1d-aa0d-4138-acbf-0fa40193a78c','B-1234-ABC','2026-01-22 10:30:00'),(2,'14cd1355-9f1c-4aea-8491-9fa13108fabc','B-5678-DEF','2026-02-15 14:00:00'),(3,NULL,'D-9012-GHI','2026-02-20 08:00:00'),(4,NULL,'B-3456-JKL','2026-03-01 07:30:00');
/*!40000 ALTER TABLE `inv_sdet_scanhistory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv_trx_log`
--

DROP TABLE IF EXISTS `inv_trx_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inv_trx_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `TRX_UID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ActionWhat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ActionDate` datetime DEFAULT NULL,
  `ActionBy` int DEFAULT NULL,
  `ModuleId` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv_trx_log`
--

LOCK TABLES `inv_trx_log` WRITE;
/*!40000 ALTER TABLE `inv_trx_log` DISABLE KEYS */;
INSERT INTO `inv_trx_log` VALUES (1,'54e7c157-44a8-48d6-9d8d-fa36f4a781de','CreateIssue','2026-04-30 15:15:53',2,84),(2,'1f64bbc1-db56-4002-b16f-f4a15b66950d','CreateReceive','2026-04-30 15:15:53',99,83);
/*!40000 ALTER TABLE `inv_trx_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_03_08_000001_create_demo_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `v_fa_mperiod`
--

DROP TABLE IF EXISTS `v_fa_mperiod`;
/*!50001 DROP VIEW IF EXISTS `v_fa_mperiod`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_fa_mperiod` AS SELECT 
 1 AS `JournalPeriod`,
 1 AS `PeriodCode`,
 1 AS `Posted`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_hr_driver`
--

DROP TABLE IF EXISTS `v_hr_driver`;
/*!50001 DROP VIEW IF EXISTS `v_hr_driver`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_hr_driver` AS SELECT 
 1 AS `Id`,
 1 AS `DriverName`,
 1 AS `DeptId`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_hr_morganization`
--

DROP TABLE IF EXISTS `v_hr_morganization`;
/*!50001 DROP VIEW IF EXISTS `v_hr_morganization`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_hr_morganization` AS SELECT 
 1 AS `Id`,
 1 AS `Department`,
 1 AS `Initial`,
 1 AS `ParentId`,
 1 AS `Active`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `z_businesspartners`
--

DROP TABLE IF EXISTS `z_businesspartners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `z_businesspartners` (
  `BP_Code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `BPType` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'S',
  `Active` tinyint(1) NOT NULL DEFAULT '1',
  `Address` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`BP_Code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `z_businesspartners`
--

LOCK TABLES `z_businesspartners` WRITE;
/*!40000 ALTER TABLE `z_businesspartners` DISABLE KEYS */;
INSERT INTO `z_businesspartners` VALUES ('SUP-001','PT Sumber Listrik Abadi','S',1,'Jl. Industri No. 12, Jakarta'),('SUP-002','CV Teknik Mandiri Jaya','S',1,'Jl. Raya Bogor KM 32, Bogor'),('SUP-003','PT Graha Mekanikal Sejati','S',1,'Kawasan Industri MM2100, Bekasi'),('SUP-004','UD Kimia Bersama','S',1,'Jl. Cikokol No. 5, Tangerang'),('SUP-005','PT Aneka Keselamatan Kerja','S',1,'Jl. Gatot Subroto No. 88, Jakarta'),('SUP-006','CV Alat Tulis Murah','S',1,'Jl. Pahlawan No. 22, Bekasi');
/*!40000 ALTER TABLE `z_businesspartners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `z_docseries`
--

DROP TABLE IF EXISTS `z_docseries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `z_docseries` (
  `DocSeries` int NOT NULL,
  `ModuleId` int NOT NULL,
  `DocDesc` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Prefix` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`DocSeries`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `z_docseries`
--

LOCK TABLES `z_docseries` WRITE;
/*!40000 ALTER TABLE `z_docseries` DISABLE KEYS */;
INSERT INTO `z_docseries` VALUES (226,83,'Penerimaan Antar Plant (Dari SKC)','SKC-PLANT',1),(229,83,'Penerimaan Barang Antar Gudang (MEI)','MEI-GDG',1),(234,83,'Bukti Penerimaan Barang Pembelian (MEI)','MEI-PO',1),(235,84,'Bon Keluar Pemakaian Barang (MEI)','MEI-BON',1),(240,83,'Konfirmasi Penerimaan Non Barang / Jasa (MEI)','MEI-NON',1),(242,84,'Pemakaian Antar Gudang (SKI)','SKI-GDG',1),(273,84,'Bon Keluar Pemakaian Barang (SKI)','SKI-BON',1),(275,84,'Pengeluaran Barang (Retur/Dll)','RETUR',1);
/*!40000 ALTER TABLE `z_docseries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `z_modules`
--

DROP TABLE IF EXISTS `z_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `z_modules` (
  `Id` int NOT NULL,
  `ParentId` int DEFAULT NULL,
  `ModIcon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ModInitial` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ModTitle` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ObjectExection` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `WebExecution` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ModSequence` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `z_modules`
--

LOCK TABLES `z_modules` WRITE;
/*!40000 ALTER TABLE `z_modules` DISABLE KEYS */;
INSERT INTO `z_modules` VALUES (1,NULL,'home','DASH','Dashboard',NULL,'/dashboard',1),(80,NULL,'box','MATL','Material',NULL,NULL,10),(83,80,'download','RMIN','Material Received',NULL,'/material/received',1),(84,80,'upload','RMOUT','Material Issued',NULL,'/material/issued',2),(85,80,'layers','STOCK','Material Stock',NULL,'/material/stock',3);
/*!40000 ALTER TABLE `z_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `z_userdocseries`
--

DROP TABLE IF EXISTS `z_userdocseries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `z_userdocseries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `UserId` int NOT NULL,
  `DocSeries` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `z_userdocseries`
--

LOCK TABLES `z_userdocseries` WRITE;
/*!40000 ALTER TABLE `z_userdocseries` DISABLE KEYS */;
INSERT INTO `z_userdocseries` VALUES (1,1,234),(2,1,240),(3,1,229),(4,1,226),(5,1,235),(6,1,242),(7,1,275),(8,1,273),(9,2,234),(10,2,240),(11,2,229),(12,2,226),(13,2,235),(14,2,242),(15,2,275),(16,2,273),(17,3,234),(18,3,240),(19,3,229),(20,3,226),(21,3,235),(22,3,242),(23,3,275),(24,3,273),(25,4,234),(26,4,240),(27,4,229),(28,4,226),(29,4,235),(30,4,242),(31,4,275),(32,4,273),(33,5,234),(34,5,240),(35,5,229),(36,5,226),(37,5,235),(38,5,242),(39,5,275),(40,5,273);
/*!40000 ALTER TABLE `z_userdocseries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `z_usermodules`
--

DROP TABLE IF EXISTS `z_usermodules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `z_usermodules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `UserId` int NOT NULL,
  `ModuleId` int NOT NULL,
  `CanOpen` tinyint(1) NOT NULL DEFAULT '1',
  `CanAdd` tinyint(1) NOT NULL DEFAULT '1',
  `CanEdit` tinyint(1) NOT NULL DEFAULT '1',
  `CanDelete` tinyint(1) NOT NULL DEFAULT '0',
  `CanPrint` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `z_usermodules`
--

LOCK TABLES `z_usermodules` WRITE;
/*!40000 ALTER TABLE `z_usermodules` DISABLE KEYS */;
INSERT INTO `z_usermodules` VALUES (1,1,1,1,1,1,1,1),(2,1,80,1,1,1,1,1),(3,1,83,1,1,1,1,1),(4,1,84,1,1,1,1,1),(5,1,85,1,1,1,1,1),(6,2,1,1,1,1,0,1),(7,2,80,1,1,1,0,1),(8,2,83,1,1,1,0,1),(9,2,84,1,1,1,0,1),(10,2,85,1,1,1,0,1),(11,3,1,1,1,1,0,1),(12,3,80,1,1,1,0,1),(13,3,83,1,1,1,0,1),(14,3,84,1,1,1,0,1),(15,3,85,1,1,1,0,1),(16,4,1,1,1,1,0,1),(17,4,80,1,1,1,0,1),(18,4,83,1,1,1,0,1),(19,4,84,1,1,1,0,1),(20,4,85,1,1,1,0,1),(21,5,1,1,1,1,0,1),(22,5,80,1,1,1,0,1),(23,5,83,1,1,1,0,1),(24,5,84,1,1,1,0,1),(25,5,85,1,1,1,0,1);
/*!40000 ALTER TABLE `z_usermodules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `z_users`
--

DROP TABLE IF EXISTS `z_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `z_users` (
  `UserId` int NOT NULL,
  `UserLogon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `UserPassword` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `NamaUser` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `DeptId` int NOT NULL DEFAULT '1',
  `Location` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SKI',
  `Skin` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Office 2016 Colorful',
  `WebDashboard` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`UserId`),
  UNIQUE KEY `z_users_userlogon_unique` (`UserLogon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `z_users`
--

LOCK TABLES `z_users` WRITE;
/*!40000 ALTER TABLE `z_users` DISABLE KEYS */;
INSERT INTO `z_users` VALUES (1,'admin','admin123','Administrator',1,'SKI','Office 2016 Colorful',NULL,1,NULL,NULL),(2,'budi','budi123','Budi Santoso',14,'SKI','Office 2016 Colorful',NULL,1,NULL,NULL),(3,'sari','sari123','Sari Wulandari',14,'SKI','Office 2016 Colorful',NULL,1,NULL,NULL),(4,'andi','andi123','Andi Prasetyo',5,'MEI','Office 2016 Colorful',NULL,1,NULL,NULL),(5,'demo','demo123','Demo User',14,'SKI','Office 2016 Colorful',NULL,1,NULL,NULL),(99,'edge_inactive','edge123','Edge Inactive',14,'SKI','Office 2016 Colorful',NULL,0,NULL,NULL),(100,'edge_noaccess','edge123','Edge NoAccess',14,'SKI','Office 2016 Colorful',NULL,1,NULL,NULL);
/*!40000 ALTER TABLE `z_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zdoc_registernumber`
--

DROP TABLE IF EXISTS `zdoc_registernumber`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `zdoc_registernumber` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `DocYear` int NOT NULL,
  `DocSeries` int NOT NULL,
  `DocNum` int NOT NULL,
  `DocNo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `UserId` int DEFAULT NULL,
  `CreatedAt` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `zdoc_registernumber_docyear_docseries_index` (`DocYear`,`DocSeries`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zdoc_registernumber`
--

LOCK TABLES `zdoc_registernumber` WRITE;
/*!40000 ALTER TABLE `zdoc_registernumber` DISABLE KEYS */;
INSERT INTO `zdoc_registernumber` VALUES (1,2026,234,1,'MEI-PO/2026/0001',2,NULL),(2,2026,234,2,'MEI-PO/2026/0002',2,NULL),(3,2026,235,1,'MEI-BON/2026/0001',2,NULL),(4,2026,235,2,'MEI-BON/2026/0002',2,NULL),(5,2026,273,1,'SKI-BON/2026/0001',2,NULL);
/*!40000 ALTER TABLE `zdoc_registernumber` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zlog_tran`
--

DROP TABLE IF EXISTS `zlog_tran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `zlog_tran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `TRX_UID` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `IdAction` int NOT NULL DEFAULT '1',
  `UserId` int DEFAULT NULL,
  `DateTimeAction` datetime DEFAULT NULL,
  `MAC` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `zlog_tran_trx_uid_index` (`TRX_UID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zlog_tran`
--

LOCK TABLES `zlog_tran` WRITE;
/*!40000 ALTER TABLE `zlog_tran` DISABLE KEYS */;
INSERT INTO `zlog_tran` VALUES (1,'2654f7a9-d709-45c7-ba78-cc00cf3b9b82',1,2,'2026-01-20 09:30:00',NULL),(2,'2654f7a9-d709-45c7-ba78-cc00cf3b9b82',3,2,'2026-01-20 16:00:00',NULL),(3,'d17836ee-5bee-4d5a-8088-967d35a76e0a',1,2,'2026-01-25 10:15:00',NULL),(4,'d17836ee-5bee-4d5a-8088-967d35a76e0a',3,1,'2026-01-26 09:00:00',NULL),(5,'f801aa1d-aa0d-4138-acbf-0fa40193a78c',1,2,'2026-01-22 10:00:00',NULL),(6,'f801aa1d-aa0d-4138-acbf-0fa40193a78c',2,2,'2026-01-22 11:00:00',NULL),(7,'f801aa1d-aa0d-4138-acbf-0fa40193a78c',3,1,'2026-01-23 08:30:00',NULL),(8,'14cd1355-9f1c-4aea-8491-9fa13108fabc',1,2,'2026-02-15 13:30:00',NULL),(9,'14cd1355-9f1c-4aea-8491-9fa13108fabc',2,2,'2026-02-15 14:00:00',NULL),(10,'0809df22-9e61-4462-a2bb-9db2e97f04ad',1,3,'2026-03-05 09:15:00',NULL),(11,'0809df22-9e61-4462-a2bb-9db2e97f04ad',3,2,'2026-04-30 22:17:02',NULL),(12,'a403d4ae-44a7-11f1-ae33-0a002700000b',1,2,'2026-04-30 22:17:02',NULL);
/*!40000 ALTER TABLE `zlog_tran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zopr`
--

DROP TABLE IF EXISTS `zopr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `zopr` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `UserId` int NOT NULL,
  `LinkToEmployee` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zopr`
--

LOCK TABLES `zopr` WRITE;
/*!40000 ALTER TABLE `zopr` DISABLE KEYS */;
INSERT INTO `zopr` VALUES (1,2,'EMP001'),(2,3,'EMP006');
/*!40000 ALTER TABLE `zopr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'demo'
--
/*!50003 DROP PROCEDURE IF EXISTS `SP_AddEdit_INV_RMIN` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_AddEdit_INV_RMIN`(IN p_trxUid VARCHAR(36))
BEGIN
    SELECT
        d.TRX_UID,
        d.LineUID    AS LINE_UID,
        d.ItemCode,
        IFNULL(m.ItemName, d.ItemCode)        AS ItemName,
        IFNULL(sp.SpecDescription, '-')       AS Brand,
        d.QtyTotal,
        d.QtyPack,
        d.QtyPerPack,
        IFNULL(u.Uom, 'PCS')                  AS UnitContent,
        d.Price,
        d.Cur,
        IFNULL(d.DocPurchase, '')             AS DocPurchase,
        IFNULL(d.LineRemark, '')              AS LineRemark,
        IFNULL(d.ReceiveRemain, 0)            AS ReceiveRemain,
        d.UomContent
    FROM INV_MR_ReceiveDetail d
    LEFT JOIN FA_ItemMasterData m  ON d.ItemCode = m.ItemCode
    LEFT JOIN FA_mSpec07        sp ON m.Spec07   = sp.Id
    LEFT JOIN INV_mUOM          u  ON d.UomContent = u.Id
    WHERE d.TRX_UID = p_trxUid
    ORDER BY d.ItemCode;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_AddEdit_INV_RMOUT` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_AddEdit_INV_RMOUT`(IN p_trxUid VARCHAR(36))
BEGIN
    SELECT
        d.TRX_UID,
        d.LineUID    AS LINE_UID,
        d.ItemCode,
        IFNULL(m.ItemName, d.ItemCode)       AS ItemName,
        IFNULL(sp.SpecDescription, '-')      AS Brand,
        d.QtyOut,
        d.QtyPack,
        d.QtyPerPack,
        IFNULL(u.Uom, 'PCS')                 AS UnitContent,
        d.Price,
        d.Cur,
        IFNULL(d.LineRemark, '')             AS LineRemark,
        d.UomOut
    FROM INV_MR_IssuedDetail d
    LEFT JOIN FA_ItemMasterData m  ON d.ItemCode = m.ItemCode
    LEFT JOIN FA_mSpec07        sp ON m.Spec07   = sp.Id
    LEFT JOIN INV_mUOM          u  ON d.UomOut   = u.Id
    WHERE d.TRX_UID = p_trxUid
    ORDER BY d.ItemCode;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Cari_ItemPOPR` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Cari_ItemPOPR`(IN p_nDeptId INT)
BEGIN
    SELECT
        pod.LineUID,
        po.DocNo AS DocPurchase,
        po.TRX_Date,
        pod.ItemCode,
        IFNULL(m.ItemName, pod.ItemCode) AS ItemName,
        IFNULL(sp.SpecDescription, '-')  AS Brand,
        pod.QtyPO,
        IFNULL(pod.QtyReceived, 0)       AS QtyReceived,
        pod.QtyPO - IFNULL(pod.QtyReceived, 0) AS QtyRemain,
        pod.Price,
        IFNULL(u.Uom, 'PCS')             AS UomName,
        IFNULL(bp.Name, '-')             AS Vendor
    FROM FA_PurchaseOrderDetail pod
    INNER JOIN FA_PurchaseOrder po ON pod.DocNo = po.DocNo
    LEFT JOIN FA_ItemMasterData  m  ON pod.ItemCode  = m.ItemCode
    LEFT JOIN FA_mSpec07         sp ON m.Spec07       = sp.Id
    LEFT JOIN INV_mUOM           u  ON pod.UomId      = u.Id
    LEFT JOIN Z_BusinessPartners bp ON po.BP_Code     = bp.BP_Code
    WHERE po.LastDocStatus >= 2
      AND (pod.QtyPO - IFNULL(pod.QtyReceived, 0)) > 0
      AND (p_nDeptId = 0 OR po.DeptId = p_nDeptId)
    ORDER BY po.TRX_Date DESC, po.DocNo;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Cari_StockRM` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Cari_StockRM`(
    IN p_cSearch   VARCHAR(200),
    IN p_nDeptId   INT,
    IN p_cLocation VARCHAR(10),
    IN p_nSeries   INT
)
BEGIN
    SELECT
        i.ItemCode,
        i.ItemName,
        IFNULL(sp.SpecDescription, '-') AS Brand,
        CASE i.ItemGroup
            WHEN 3 THEN 'Electrical'
            WHEN 4 THEN 'Mechanical'
            WHEN 5 THEN 'Chemical'
            WHEN 6 THEN 'Safety'
            WHEN 8 THEN 'Office'
            ELSE 'General'
        END AS ItemGroup,
        IFNULL(i.ItemType, 'General') AS ItemType,
        IFNULL(u.Uom, 'PCS') AS UomName,
        IFNULL((
            SELECT SUM(rd.QtyTotal) FROM INV_MR_ReceiveDetail rd
            INNER JOIN INV_MR_Receive rh ON rd.TRX_UID = rh.TRX_UID
            WHERE rd.ItemCode = i.ItemCode
        ), 0) -
        IFNULL((
            SELECT SUM(id2.QtyOut) FROM INV_MR_IssuedDetail id2
            INNER JOIN INV_MR_Issued ih ON id2.TRX_UID = ih.TRX_UID
            WHERE id2.ItemCode = i.ItemCode
        ), 0) AS OnhandStock,
        i.InvMinStock AS MinStock,
        i.InvMaxStock AS MaxStock
    FROM FA_ItemMasterData i
    LEFT JOIN FA_mSpec07 sp ON i.Spec07  = sp.Id
    LEFT JOIN INV_mUOM   u  ON i.BaseUom = u.Id
    WHERE i.InventoryItem = 1 AND i.Active = 1
      AND i.ItemGroup IN (3,4,5,6,8)
      AND (p_cSearch = '' OR p_cSearch IS NULL
           OR i.ItemCode LIKE CONCAT('%', p_cSearch, '%')
           OR i.ItemName LIKE CONCAT('%', p_cSearch, '%'))
    ORDER BY i.ItemGroup, i.ItemCode;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Gridutama_BP` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Gridutama_BP`(
    IN p_nGrid     INT,
    IN p_nModuleId INT,
    IN p_cKeyword  VARCHAR(200)
)
BEGIN
    SELECT
        bp.BP_Code,
        bp.Name,
        bp.BPType,
        bp.Active,
        IFNULL(bp.Address, '') AS Address
    FROM Z_BusinessPartners bp
    WHERE bp.Active = 1
      AND (p_cKeyword = '' OR p_cKeyword IS NULL
           OR bp.Name    LIKE CONCAT('%', p_cKeyword, '%')
           OR bp.BP_Code LIKE CONCAT('%', p_cKeyword, '%'))
    ORDER BY bp.Name;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Gridutama_INV_MR_KARTUSTOCK` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Gridutama_INV_MR_KARTUSTOCK`(
    IN p_itemCode  VARCHAR(20),
    IN p_dateFrom  VARCHAR(20),
    IN p_dateTo    VARCHAR(20),
    IN p_nDeptId   INT
)
BEGIN
    -- Combine received and issued into chronological stock card
    SELECT
        DocNo,
        DocDate,
        TglEntry,
        QtyIN,
        QtyOUT,
        '' AS CutOffIn,
        '' AS CutOffOut
    FROM (
        -- Received lines
        SELECT
            h.DocNo,
            h.TRX_Date    AS DocDate,
            h.CreatedDate AS TglEntry,
            d.QtyTotal    AS QtyIN,
            0             AS QtyOUT,
            1             AS SortOrder
        FROM INV_MR_ReceiveDetail d
        INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
        WHERE d.ItemCode = p_itemCode
          AND h.TRX_Date BETWEEN STR_TO_DATE(p_dateFrom, '%Y-%m-%d')
                             AND STR_TO_DATE(p_dateTo,   '%Y-%m-%d')

        UNION ALL

        -- Issued lines
        SELECT
            h.DocNo,
            h.TRX_Date    AS DocDate,
            h.CreatedDate AS TglEntry,
            0             AS QtyIN,
            d.QtyOut      AS QtyOUT,
            2             AS SortOrder
        FROM INV_MR_IssuedDetail d
        INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
        WHERE d.ItemCode = p_itemCode
          AND h.TRX_Date BETWEEN STR_TO_DATE(p_dateFrom, '%Y-%m-%d')
                             AND STR_TO_DATE(p_dateTo,   '%Y-%m-%d')
    ) stk
    ORDER BY DocDate ASC, SortOrder ASC, DocNo ASC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Gridutama_INV_MR_PRICE` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Gridutama_INV_MR_PRICE`(
    IN p_itemCode VARCHAR(20),
    IN p_dateFrom VARCHAR(20),
    IN p_dateTo   VARCHAR(20),
    IN p_nDeptId  INT
)
BEGIN
    SELECT
        h.DocNo,
        h.TRX_Date,
        d.ItemCode,
        IFNULL(m.ItemName, d.ItemCode)   AS ItemName,
        d.Price                          AS ItemPrice,
        d.QtyTotal                       AS QtyPO,
        IFNULL(u.Uom, 'PCS')             AS Uom,
        d.QtyTotal * d.Price             AS SubTotalFinal,
        IFNULL(bp.Name, '-')             AS Vendor
    FROM INV_MR_ReceiveDetail d
    INNER JOIN INV_MR_Receive    h  ON d.TRX_UID  = h.TRX_UID
    LEFT JOIN  FA_ItemMasterData m  ON d.ItemCode  = m.ItemCode
    LEFT JOIN  INV_mUOM          u  ON d.UomContent = u.Id
    LEFT JOIN  Z_BusinessPartners bp ON h.BP_Code  = bp.BP_Code
    WHERE d.ItemCode = p_itemCode
      AND h.TRX_Date BETWEEN STR_TO_DATE(p_dateFrom, '%Y-%m-%d')
                         AND STR_TO_DATE(p_dateTo,   '%Y-%m-%d')
      AND d.Price > 0
    ORDER BY h.TRX_Date DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Gridutama_INV_MR_sSUMxx` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Gridutama_INV_MR_sSUMxx`(
    IN p_nGrid    INT,
    IN p_cLoc     VARCHAR(10),
    IN p_dateFrom VARCHAR(20),
    IN p_dateTo   VARCHAR(20),
    IN p_nDeptId  INT,
    IN p_nX       INT,
    IN p_nY       INT
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;
    DECLARE v_prevDate DATE;

    SET v_dateFrom = STR_TO_DATE(p_dateFrom, '%Y-%m-%d');
    SET v_dateTo   = STR_TO_DATE(p_dateTo,   '%Y-%m-%d');
    SET v_prevDate = DATE_SUB(v_dateFrom, INTERVAL 1 DAY);

    SELECT
        i.ItemCode,
        i.ItemName,
        IFNULL(sp.SpecDescription, '-')  AS Brand,
        CASE i.ItemGroup
            WHEN 3 THEN 'Electrical'
            WHEN 4 THEN 'Mechanical'
            WHEN 5 THEN 'Chemical'
            WHEN 6 THEN 'Safety'
            WHEN 8 THEN 'Office'
            ELSE 'General'
        END AS SubCategory,
        IFNULL(u.Uom, 'PCS')             AS UnitContent,
        -- Begin Stock (before dateFrom)
        IFNULL((
            SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_prevDate
        ), 0) -
        IFNULL((
            SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_prevDate
        ), 0)                            AS BeginContent,
        -- Received in period
        IFNULL((
            SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS ReceivedContent,
        -- Issued in period
        IFNULL((
            SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS IssuedContent,
        -- End Stock
        (
            IFNULL((SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0) -
            IFNULL((SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0)
        )                                AS EndStockContent,
        -- Pack equivalents (simplified ΓÇö same as content for demo)
        IFNULL((
            SELECT SUM(d.QtyPack) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_prevDate
        ), 0)                            AS BeginPack,
        IFNULL((
            SELECT SUM(d.QtyPack) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS ReceivedPack,
        IFNULL((
            SELECT SUM(d.QtyPack) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode
              AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
        ), 0)                            AS IssuedPack,
        (
            IFNULL((SELECT SUM(d.QtyPack) FROM INV_MR_ReceiveDetail d
            INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0) -
            IFNULL((SELECT SUM(d.QtyPack) FROM INV_MR_IssuedDetail d
            INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
            WHERE d.ItemCode = i.ItemCode AND h.TRX_Date <= v_dateTo), 0)
        )                                AS EndStockPack
    FROM FA_ItemMasterData i
    LEFT JOIN FA_mSpec07 sp ON i.Spec07  = sp.Id
    LEFT JOIN INV_mUOM   u  ON i.BaseUom = u.Id
    WHERE i.InventoryItem = 1 AND i.Active = 1
      AND i.ItemGroup IN (3,4,5,6,8)
    HAVING (ReceivedContent > 0 OR IssuedContent > 0 OR EndStockContent > 0 OR BeginContent > 0)
    ORDER BY i.ItemGroup, i.ItemCode;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Gridutama_INV_sSUM` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Gridutama_INV_sSUM`(
    IN p_nGrid    INT,
    IN p_nPeriode INT,
    IN p_nDeptId  INT
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;

    IF p_nPeriode > 0 THEN
        SET v_dateFrom = STR_TO_DATE(CONCAT(LEFT(p_nPeriode,4), '-', RIGHT(p_nPeriode,2), '-01'), '%Y-%m-%d');
        SET v_dateTo   = LAST_DAY(v_dateFrom);
    ELSE
        SET v_dateFrom = DATE_FORMAT(NOW(), '%Y-%m-01');
        SET v_dateTo   = LAST_DAY(NOW());
    END IF;

    SELECT
        i.ItemCode,
        IFNULL(
            (SELECT SUM(d.QtyTotal) FROM INV_MR_ReceiveDetail d
             INNER JOIN INV_MR_Receive h ON d.TRX_UID = h.TRX_UID
             WHERE d.ItemCode = i.ItemCode
               AND h.TRX_Date <= v_dateTo)
            -
            IFNULL((SELECT SUM(d.QtyOut) FROM INV_MR_IssuedDetail d
             INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
             WHERE d.ItemCode = i.ItemCode
               AND h.TRX_Date <= v_dateTo), 0)
        , 0) AS OnhandStock,
        IFNULL(m.BaseUom, 1) AS UomId,
        IFNULL(u.Uom, 'PCS') AS UomName
    FROM FA_ItemMasterData i
    LEFT JOIN INV_mUOM m_uom ON i.BaseUom = m_uom.Id
    LEFT JOIN INV_mUOM u     ON i.BaseUom = u.Id
    LEFT JOIN FA_mSpec07 sp  ON i.Spec07  = sp.Id
    WHERE i.InventoryItem = 1 AND i.Active = 1
    ORDER BY i.ItemCode;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Gridutama_RMIN` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Gridutama_RMIN`(
    IN p_nGrid      INT,
    IN p_nModuleId  INT,
    IN p_cLocation  VARCHAR(10),
    IN p_nPeriode   INT,
    IN p_nDeptId    INT,
    IN p_nDateFrom  VARCHAR(20),
    IN p_nDateTo    VARCHAR(20)
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;

    -- Tentukan range tanggal
    IF p_nPeriode > 0 THEN
        SET v_dateFrom = STR_TO_DATE(CONCAT(LEFT(p_nPeriode,4), '-', RIGHT(p_nPeriode,2), '-01'), '%Y-%m-%d');
        SET v_dateTo   = LAST_DAY(v_dateFrom);
    ELSE
        SET v_dateFrom = STR_TO_DATE(p_nDateFrom, '%Y-%m-%d');
        SET v_dateTo   = STR_TO_DATE(p_nDateTo,   '%Y-%m-%d');
    END IF;

    -- Return received documents
    SELECT
        r.TRX_UID,
        r.TRX_Date,
        r.DocNo,
        IFNULL(r.DocSeriesName, 'Bukti Penerimaan Barang') AS DocSeriesName,
        IFNULL(r.RefNumber, '')   AS RefNumber,
        IFNULL(r.DeptIdFrom, 0)  AS DeptIdFrom,
        IFNULL(r.DeptIdTo, 0)    AS DeptIdTo,
        IFNULL(r.Remarks, '')    AS Remarks,
        IFNULL(r.Operator, '')   AS Operator,
        r.CreatedDate,
        r.PaymentDue,
        IFNULL(r.BPName, '')     AS BPName,
        r.LastDocStatus,
        CASE r.LastDocStatus
            WHEN 1 THEN 'Open Data'
            WHEN 2 THEN 'Printed'
            WHEN 3 THEN 'Dept Verified'
            ELSE 'Unknown'
        END                      AS DataStatus,
        r.ModuleId
    FROM INV_MR_Receive r
    WHERE r.Location = p_cLocation
      AND r.TRX_Date BETWEEN v_dateFrom AND v_dateTo
      AND (p_nDeptId = 0 OR r.DeptIdTo = p_nDeptId OR r.DeptIdFrom = p_nDeptId)
    ORDER BY r.TRX_Date DESC, r.DocNo DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Gridutama_RMOUT` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Gridutama_RMOUT`(
    IN p_nGrid     INT,
    IN p_nModuleId INT,
    IN p_cLocation VARCHAR(10),
    IN p_nDateFrom VARCHAR(20),
    IN p_nDateTo   VARCHAR(20),
    IN p_nX        INT,
    IN p_nDeptId   INT
)
BEGIN
    DECLARE v_dateFrom DATE;
    DECLARE v_dateTo   DATE;

    SET v_dateFrom = STR_TO_DATE(p_nDateFrom, '%Y-%m-%d');
    SET v_dateTo   = STR_TO_DATE(p_nDateTo,   '%Y-%m-%d');

    IF p_nGrid = 1 THEN
        -- Header/summary view
        SELECT
            h.TRX_UID,
            h.TRX_Date,
            h.DocNo,
            IFNULL(h.DocSeriesName, 'Bon Keluar') AS DocSeriesName,
            IFNULL(h.ReffNo, '')        AS ReffNo,
            IFNULL(f.Department, '')    AS DeptFrom,
            IFNULL(t.Department, '')    AS DeptTo,
            IFNULL(h.VehicleNo, '')     AS VehicleNo,
            IFNULL(h.DriverName, '')    AS DriverName,
            IFNULL(h.ShipTo, '')        AS ShipTo,
            h.Location,
            IFNULL(h.Remarks, '')       AS Remarks,
            CASE h.LastDocStatus
                WHEN 1 THEN 'Open Data'
                WHEN 2 THEN 'Printed'
                WHEN 3 THEN 'Dept Verified'
                ELSE 'Unknown'
            END                         AS DataStatus,
            h.LastDocStatus,
            h.Editable,
            h.DeptIdFrom,
            h.DeptIdTo,
            h.ModuleId
        FROM INV_MR_Issued h
        LEFT JOIN HR_mOrganization f ON h.DeptIdFrom = f.Id
        LEFT JOIN HR_mOrganization t ON h.DeptIdTo   = t.Id
        WHERE h.Location = p_cLocation
          AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
          AND (p_nDeptId = 0 OR h.DeptIdFrom = p_nDeptId OR h.DeptIdTo = p_nDeptId)
        ORDER BY h.TRX_Date DESC, h.DocNo DESC;

    ELSE
        -- Detail/line view (each item line)
        SELECT
            h.TRX_UID,
            h.TRX_Date,
            h.DocNo,
            IFNULL(h.ReffNo, '')        AS ReffNo,
            d.ItemCode,
            IFNULL(m.ItemName, d.ItemCode) AS ItemName,
            IFNULL(sp.SpecDescription, '') AS Brand,
            d.QtyOut,
            IFNULL(u.Uom, 'PCS')        AS UnitContent,
            IFNULL(d.LineRemark, '')    AS LineRemark,
            ''                          AS JobOrder,
            h.DeptIdFrom,
            h.DeptIdTo,
            h.LastDocStatus,
            h.Editable
        FROM INV_MR_Issued h
        LEFT JOIN INV_MR_IssuedDetail  d  ON h.TRX_UID  = d.TRX_UID
        LEFT JOIN FA_ItemMasterData     m  ON d.ItemCode = m.ItemCode
        LEFT JOIN FA_mSpec07            sp ON m.Spec07   = sp.Id
        LEFT JOIN INV_mUOM              u  ON d.UomOut   = u.Id
        WHERE h.Location = p_cLocation
          AND h.TRX_Date BETWEEN v_dateFrom AND v_dateTo
          AND (p_nDeptId = 0 OR h.DeptIdFrom = p_nDeptId OR h.DeptIdTo = p_nDeptId)
        ORDER BY h.TRX_Date DESC, h.DocNo DESC;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Save_ApproveRMIN` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Save_ApproveRMIN`(
    IN p_userId INT,
    IN p_seriesTerima INT,
    IN p_oldTrxUid VARCHAR(36),
    IN p_oldDocNo VARCHAR(50),
    IN p_newTrxUid VARCHAR(36),
    IN p_newDocNo VARCHAR(50),
    IN p_newDocNum INT,
    IN p_deptIdTo INT
)
BEGIN
    -- Mark old Issued document as Dept Verified
    UPDATE INV_MR_Issued SET LastDocStatus = 3, DataStatus = 'Dept Verified' WHERE TRX_UID = p_oldTrxUid;

    -- Insert new Receive header (basic fields)
    INSERT INTO INV_MR_Receive (TRX_UID, TRX_Date, ModuleId, SeriesNum, DocNum, DocNo, RefNumber, DocSeriesName, Location, DeptIdFrom, DeptIdTo, Remarks, CreatedBy, CreatedDate, Editable, LastDocStatus, DataStatus, updated_at, created_at)
    SELECT p_newTrxUid, CURDATE(), 83, p_seriesTerima, p_newDocNum, p_newDocNo, p_oldDocNo, IFNULL((SELECT DocDesc FROM Z_DocSeries WHERE DocSeries = p_seriesTerima LIMIT 1), 'Receive'), 'SKI', 0, p_deptIdTo, CONCAT('Auto-created from ', p_oldDocNo), p_userId, NOW(), 0, 3, 'Dept Verified', NOW(), NOW()
    FROM DUAL
    WHERE NOT EXISTS (SELECT 1 FROM INV_MR_Receive WHERE TRX_UID = p_newTrxUid LIMIT 1);

    -- Copy issued details into receive details (QtyOut -> QtyTotal)
    INSERT IGNORE INTO INV_MR_ReceiveDetail (LineUID, TRX_UID, ItemCode, QtyTotal, QtyPack, QtyPerPack, UomContent, Price, Cur, DocPurchase, LineRemark, ReceiveRemain)
    SELECT UUID(), p_newTrxUid, d.ItemCode, d.QtyOut, d.QtyPack, d.QtyPerPack, d.UomOut, d.Price, d.Cur, '', CONCAT('Copied from issue ', p_oldDocNo), d.QtyOut
    FROM INV_MR_IssuedDetail d
    WHERE d.TRX_UID = p_oldTrxUid;

    -- Insert log entries
    INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction) VALUES (p_oldTrxUid, 3, p_userId, NOW());
    INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction) VALUES (p_newTrxUid, 1, p_userId, NOW());

    -- Return simple result
    SELECT 'OK' AS Status, p_newTrxUid AS NewTrxUid, p_newDocNo AS NewDocNo;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Save_INV_RMIN` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Save_INV_RMIN`(
    IN p_trxUid         VARCHAR(36),
    IN p_trxDate        DATE,
    IN p_moduleId       INT,
    IN p_seriesNum      INT,
    IN p_docNum         INT,
    IN p_docNo          VARCHAR(50),
    IN p_refNumber      VARCHAR(100),
    IN p_location       VARCHAR(10),
    IN p_deptIdFrom     INT,
    IN p_deptIdTo       INT,
    IN p_remarks        VARCHAR(500),
    IN p_createdBy      INT,
    IN p_createdDate    DATETIME,
    IN p_editable       TINYINT,
    IN p_lastDocStatus  TINYINT
)
BEGIN
    DECLARE v_ds_name VARCHAR(100);
    DECLARE v_operator VARCHAR(100);

    SELECT IFNULL(DocDesc, 'Penerimaan Barang') INTO v_ds_name
    FROM Z_DocSeries WHERE DocSeries = p_seriesNum LIMIT 1;

    SELECT IFNULL(NamaUser, 'Unknown') INTO v_operator
    FROM Z_Users WHERE UserId = p_createdBy LIMIT 1;

    INSERT INTO INV_MR_Receive
        (TRX_UID, TRX_Date, ModuleId, SeriesNum, DocNum, DocNo, RefNumber,
         DocSeriesName, Location, DeptIdFrom, DeptIdTo, Remarks,
         CreatedBy, Operator, CreatedDate, Editable, LastDocStatus, DataStatus,
         updated_at, created_at)
    VALUES
        (p_trxUid, p_trxDate, p_moduleId, p_seriesNum, p_docNum, p_docNo, p_refNumber,
         v_ds_name, p_location, p_deptIdFrom, p_deptIdTo, p_remarks,
         p_createdBy, v_operator, p_createdDate, p_editable, p_lastDocStatus,
         CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
         NOW(), NOW())
    ON DUPLICATE KEY UPDATE
        TRX_Date       = p_trxDate,
        RefNumber      = p_refNumber,
        DeptIdFrom     = p_deptIdFrom,
        DeptIdTo       = p_deptIdTo,
        Remarks        = p_remarks,
        Editable       = p_editable,
        LastDocStatus  = p_lastDocStatus,
        DataStatus     = CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
        updated_at     = NOW();
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Save_INV_RMIN_Detail` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Save_INV_RMIN_Detail`(
    IN p_trxUid      VARCHAR(36),
    IN p_lineUid     VARCHAR(36),
    IN p_lineUidJO   VARCHAR(36),
    IN p_itemCode    VARCHAR(20),
    IN p_itemName    VARCHAR(200),
    IN p_qtyPack     DECIMAL(10,2),
    IN p_unitPack    VARCHAR(20),
    IN p_qtyPerPack  DECIMAL(10,2),
    IN p_qtyTotal    DECIMAL(10,2),
    IN p_uomContent  SMALLINT,
    IN p_cur         SMALLINT,
    IN p_price       DECIMAL(18,2),
    IN p_qtyReject   DECIMAL(10,2),
    IN p_uomReject   SMALLINT,
    IN p_lineRemark  VARCHAR(200),
    IN p_batch       VARCHAR(50)
)
BEGIN
    INSERT INTO INV_MR_ReceiveDetail
        (LineUID, TRX_UID, LineUIDJO, ItemCode, QtyTotal, QtyPack, QtyPerPack,
         UomContent, Price, Cur, QtyReject, LineRemark, Batch, ReceiveRemain)
    VALUES
        (p_lineUid, p_trxUid, p_lineUidJO, p_itemCode, p_qtyTotal, p_qtyPack, p_qtyPerPack,
         p_uomContent, p_price, p_cur, p_qtyReject, p_lineRemark, p_batch, 0)
    ON DUPLICATE KEY UPDATE
        QtyTotal   = p_qtyTotal,
        Price      = p_price,
        LineRemark = p_lineRemark;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Save_INV_RMOUT` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Save_INV_RMOUT`(
    IN p_trxUid        VARCHAR(36),
    IN p_trxDate       DATE,
    IN p_moduleId      INT,
    IN p_seriesNum     INT,
    IN p_docNum        INT,
    IN p_docNo         VARCHAR(50),
    IN p_bpCode        VARCHAR(20),
    IN p_reffNo        VARCHAR(100),
    IN p_vehicleNo     VARCHAR(30),
    IN p_driverName    VARCHAR(100),
    IN p_location      VARCHAR(10),
    IN p_deptIdFrom    INT,
    IN p_deptIdTo      INT,
    IN p_remarks       VARCHAR(500),
    IN p_createdBy     INT,
    IN p_createdDate   DATETIME,
    IN p_editable      TINYINT,
    IN p_lastDocStatus TINYINT
)
BEGIN
    DECLARE v_ds_name VARCHAR(100);

    SELECT IFNULL(DocDesc, 'Pengeluaran Barang') INTO v_ds_name
    FROM Z_DocSeries WHERE DocSeries = p_seriesNum LIMIT 1;

    INSERT INTO INV_MR_Issued
        (TRX_UID, TRX_Date, ModuleId, SeriesNum, DocNum, DocNo, ReffNo,
         DocSeriesName, BP_Code, VehicleNo, DriverName, Location,
         DeptIdFrom, DeptIdTo, Remarks, CreatedBy, CreatedDate,
         Editable, LastDocStatus, DataStatus, updated_at, created_at)
    VALUES
        (p_trxUid, p_trxDate, p_moduleId, p_seriesNum, p_docNum, p_docNo, p_reffNo,
         v_ds_name, p_bpCode, p_vehicleNo, p_driverName, p_location,
         p_deptIdFrom, p_deptIdTo, p_remarks, p_createdBy, p_createdDate,
         p_editable, p_lastDocStatus,
         CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
         NOW(), NOW())
    ON DUPLICATE KEY UPDATE
        TRX_Date      = p_trxDate,
        ReffNo        = p_reffNo,
        BP_Code       = p_bpCode,
        VehicleNo     = p_vehicleNo,
        DriverName    = p_driverName,
        DeptIdFrom    = p_deptIdFrom,
        DeptIdTo      = p_deptIdTo,
        Remarks       = p_remarks,
        Editable      = p_editable,
        LastDocStatus = p_lastDocStatus,
        DataStatus    = CASE p_lastDocStatus WHEN 1 THEN 'Open Data' WHEN 2 THEN 'Printed' WHEN 3 THEN 'Dept Verified' ELSE 'Open Data' END,
        updated_at    = NOW();
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_Save_INV_RMOUT_Detail` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_Save_INV_RMOUT_Detail`(
    IN p_trxUid     VARCHAR(36),
    IN p_lineUid    VARCHAR(36),
    IN p_lineUidJO  VARCHAR(36),
    IN p_itemCode   VARCHAR(20),
    IN p_qtyPack    DECIMAL(10,2),
    IN p_unitPack   VARCHAR(20),
    IN p_qtyPerPack DECIMAL(10,2),
    IN p_qtyOut     DECIMAL(10,2),
    IN p_uomOut     SMALLINT,
    IN p_cur        SMALLINT,
    IN p_price      DECIMAL(18,2),
    IN p_lineRemark VARCHAR(200)
)
BEGIN
    INSERT INTO INV_MR_IssuedDetail
        (LineUID, TRX_UID, LineUIDJO, ItemCode, QtyOut, QtyPack, QtyPerPack,
         UnitPack, UomOut, Price, Cur, LineRemark)
    VALUES
        (p_lineUid, p_trxUid, p_lineUidJO, p_itemCode, p_qtyOut, p_qtyPack, p_qtyPerPack,
         p_unitPack, p_uomOut, p_price, p_cur, p_lineRemark)
    ON DUPLICATE KEY UPDATE
        QtyOut     = p_qtyOut,
        Price      = p_price,
        LineRemark = p_lineRemark;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZDocNumbering` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZDocNumbering`(
    IN p_dDate   VARCHAR(20),
    IN p_nSeries INT
)
BEGIN
    DECLARE v_year    INT;
    DECLARE v_maxNum  INT;
    DECLARE v_docNum  INT;
    DECLARE v_prefix  VARCHAR(20);
    DECLARE v_docNo   VARCHAR(50);
    DECLARE v_noUnik  INT;

    SET v_year = YEAR(STR_TO_DATE(p_dDate, '%Y-%m-%d'));

    -- Ambil prefix dari Z_DocSeries
    SELECT IFNULL(Prefix, 'DOC') INTO v_prefix
    FROM Z_DocSeries WHERE DocSeries = p_nSeries LIMIT 1;

    -- Cari nomor terakhir
    SELECT IFNULL(MAX(DocNum), 0) INTO v_maxNum
    FROM ZDOC_RegisterNumber
    WHERE DocYear = v_year AND DocSeries = p_nSeries;

    SET v_docNum = v_maxNum + 1;
    SET v_noUnik = v_docNum;

    -- Format: PREFIX/YYYY/NNNN
    SET v_docNo = CONCAT(v_prefix, '/', v_year, '/', LPAD(v_docNum, 4, '0'));

    SELECT v_docNo AS DocNo, v_docNum AS DocNum, v_noUnik AS NoUnik;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZDOC_SaveRegisterNumber` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZDOC_SaveRegisterNumber`(
    IN p_year    INT,
    IN p_series  INT,
    IN p_docNum  INT,
    IN p_userId  INT
)
BEGIN
    INSERT INTO ZDOC_RegisterNumber (DocYear, DocSeries, DocNum, UserId, CreatedAt)
    VALUES (p_year, p_series, p_docNum, p_userId, NOW())
    ON DUPLICATE KEY UPDATE UserId = p_userId;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZLoginAuthUserWeb` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZLoginAuthUserWeb`(
    IN p_username VARCHAR(50),
    IN p_password VARCHAR(100),
    IN p_loginType INT
)
BEGIN
    DECLARE v_userId INT DEFAULT NULL;
    DECLARE v_count INT DEFAULT 0;

    SELECT COUNT(*) INTO v_count
    FROM Z_Users
    WHERE UserLogon = p_username AND UserPassword = p_password AND Active = 1;

    IF v_count > 0 THEN
        SELECT
            u.UserId,
            u.UserLogon,
            u.NamaUser,
            u.DeptId,
            IFNULL(o.Department, 'Warehouse') AS DeptName,
            u.Location,
            u.Skin,
            u.WebDashboard,
            'OK' AS LogonStatus,
            'OK' AS PasswordStatus
        FROM Z_Users u
        LEFT JOIN HR_mOrganization o ON u.DeptId = o.Id
        WHERE u.UserLogon = p_username AND u.UserPassword = p_password AND u.Active = 1
        LIMIT 1;
    ELSE
        SELECT
            NULL AS UserId,
            p_username AS UserLogon,
            NULL AS NamaUser,
            NULL AS DeptId,
            NULL AS DeptName,
            NULL AS Location,
            NULL AS Skin,
            NULL AS WebDashboard,
            'NG' AS LogonStatus,
            'NG' AS PasswordStatus;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZMODULE_ListActionGET` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZMODULE_ListActionGET`(IN p_nModuleId INT, IN p_nUserId INT)
BEGIN
    SELECT 1 AS ActionId, 'Open' AS ActionName, 1 AS CanPerform
    UNION ALL SELECT 2, 'Add', 1
    UNION ALL SELECT 3, 'Edit', 1
    UNION ALL SELECT 4, 'Delete', IF(p_nUserId = 1, 1, 0)
    UNION ALL SELECT 5, 'Print', 1;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZOpenDocSeries` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZOpenDocSeries`(IN p_userId INT, IN p_moduleId INT)
BEGIN
    SELECT
        ds.DocSeries,
        ds.DocDesc,
        ds.Prefix
    FROM Z_DocSeries ds
    INNER JOIN Z_UserDocSeries uds ON ds.DocSeries = uds.DocSeries
    WHERE uds.UserId = p_userId
      AND ds.ModuleId = p_moduleId
      AND ds.Active = 1
    ORDER BY ds.DocSeries;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZTRX_LogStatus` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZTRX_LogStatus`(
    IN p_trxUid VARCHAR(36),
    IN p_nMode  INT
)
BEGIN
    SELECT
        l.id,
        l.TRX_UID,
        l.IdAction,
        CASE l.IdAction
            WHEN 1 THEN 'Open Data'
            WHEN 2 THEN 'Print'
            WHEN 3 THEN 'Dept Approved'
            WHEN 4 THEN 'Verified'
            WHEN 9 THEN 'Cancelled'
            ELSE 'Action #' || l.IdAction
        END                        AS ActionName,
        l.DateTimeAction,
        IFNULL(u.NamaUser, 'System') AS UserName,
        l.UserId
    FROM ZLOG_Tran l
    LEFT JOIN Z_Users u ON l.UserId = u.UserId
    WHERE l.TRX_UID = p_trxUid
    ORDER BY l.DateTimeAction ASC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZUserAuth` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZUserAuth`(IN p_userId INT)
BEGIN
    SELECT
        m.Id,
        m.ParentId,
        IFNULL(m.ModIcon, '') AS ModIcon,
        IFNULL(m.ModInitial, '') AS ModInitial,
        m.ModTitle,
        IFNULL(m.ObjectExection, '') AS ObjectExection,
        IFNULL(m.WebExecution, '') AS WebExecution,
        m.ModSequence,
        p_userId AS UserId
    FROM Z_Modules m
    INNER JOIN Z_UserModules um ON m.Id = um.ModuleId
    WHERE um.UserId = p_userId
    ORDER BY m.ModSequence, m.Id;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZUserAuthDOC` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZUserAuthDOC`(IN p_userId INT, IN p_nType INT, IN p_userName VARCHAR(100))
BEGIN
    SELECT DocSeries, DocDesc, Prefix FROM Z_DocSeries WHERE DocSeries IN (SELECT DocSeries FROM Z_UserDocSeries WHERE UserId = p_userId);
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `SP_ZUserAuthGive` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_ZUserAuthGive`(IN p_userId INT, IN p_nType INT, IN p_mode VARCHAR(50))
BEGIN
    IF p_nType = 1 THEN
        SELECT ModuleId AS Id, 'Module' AS Name, 1 AS CanOpen FROM Z_UserModules WHERE UserId = p_userId LIMIT 0;
    ELSE
        SELECT 1 AS ActionId, 'Open' AS ActionName, 1 AS CanPerform;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Final view structure for view `v_fa_mperiod`
--

/*!50001 DROP VIEW IF EXISTS `v_fa_mperiod`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = cp850 */;
/*!50001 SET character_set_results     = cp850 */;
/*!50001 SET collation_connection      = cp850_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_fa_mperiod` AS select `fa_mperiod`.`JournalPeriod` AS `JournalPeriod`,`fa_mperiod`.`PeriodCode` AS `PeriodCode`,`fa_mperiod`.`Posted` AS `Posted` from `fa_mperiod` order by `fa_mperiod`.`PeriodCode` desc */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_hr_driver`
--

/*!50001 DROP VIEW IF EXISTS `v_hr_driver`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = cp850 */;
/*!50001 SET character_set_results     = cp850 */;
/*!50001 SET collation_connection      = cp850_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_hr_driver` AS select `hr_employee`.`EmployeeNo` AS `Id`,`hr_employee`.`FullName` AS `DriverName`,`hr_employee`.`DeptId` AS `DeptId` from `hr_employee` where ((`hr_employee`.`IsDriver` = 1) and (`hr_employee`.`Active` = 1)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_hr_morganization`
--

/*!50001 DROP VIEW IF EXISTS `v_hr_morganization`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = cp850 */;
/*!50001 SET character_set_results     = cp850 */;
/*!50001 SET collation_connection      = cp850_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_hr_morganization` AS select `hr_morganization`.`Id` AS `Id`,`hr_morganization`.`Department` AS `Department`,`hr_morganization`.`Initial` AS `Initial`,`hr_morganization`.`ParentId` AS `ParentId`,`hr_morganization`.`Active` AS `Active` from `hr_morganization` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-30 22:31:54
