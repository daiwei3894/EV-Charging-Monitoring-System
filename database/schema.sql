SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `charger_unit`;
CREATE TABLE `charger_unit` (
  `UNIT_ID` int NOT NULL AUTO_INCREMENT,
  `CONNECTOR_TYPE` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `POWER_OUTPUT` int NOT NULL,
  `STATION_ID` int DEFAULT NULL,
  `UNIT_STATUS` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Available',
  `UNIT_RATE` decimal(10,2) DEFAULT '0.60',
  PRIMARY KEY (`UNIT_ID`),
  KEY `STATION_ID` (`STATION_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `charger_unit` VALUES("1","AC Type 2","7","1","Available","0.60");
INSERT INTO `charger_unit` VALUES("2","CCS2","180","2","Available","1.50");
INSERT INTO `charger_unit` VALUES("3","CCS2","350","3","Available","2.20");
INSERT INTO `charger_unit` VALUES("4","Type 2","22","3","Available","0.90");
INSERT INTO `charger_unit` VALUES("5","CCS2","90","3","Available","1.40");
INSERT INTO `charger_unit` VALUES("6","Type 2","11","4","Available","0.75");
INSERT INTO `charger_unit` VALUES("7","CCS2","50","4","Occupied","1.20");
INSERT INTO `charger_unit` VALUES("8","Type 2","7","5","Available","0.60");
INSERT INTO `charger_unit` VALUES("9","Type 2","11","5","Available","0.75");
INSERT INTO `charger_unit` VALUES("10","Type 2","22","6","Available","0.90");
INSERT INTO `charger_unit` VALUES("11","CCS2","60","6","Available","1.20");
INSERT INTO `charger_unit` VALUES("12","Type 2","11","7","Available","0.75");
INSERT INTO `charger_unit` VALUES("13","CCS2","50","7","Available","1.20");
INSERT INTO `charger_unit` VALUES("14","CCS2","180","8","Available","1.50");
INSERT INTO `charger_unit` VALUES("15","CCS2","180","8","Occupied","1.50");
INSERT INTO `charger_unit` VALUES("16","Type 2","22","9","Available","0.90");
INSERT INTO `charger_unit` VALUES("17","CCS2","50","9","Available","1.20");
INSERT INTO `charger_unit` VALUES("18","CCS2","90","10","Available","1.40");
INSERT INTO `charger_unit` VALUES("19","CCS2","180","10","Available","1.50");
INSERT INTO `charger_unit` VALUES("20","Type 2","11","11","Available","0.75");
INSERT INTO `charger_unit` VALUES("21","CCS2","90","11","Available","1.40");
INSERT INTO `charger_unit` VALUES("22","Type 2","22","12","Available","0.90");
INSERT INTO `charger_unit` VALUES("23","CCS2","90","12","Available","1.40");
INSERT INTO `charger_unit` VALUES("24","Type 2","22","13","Available","0.90");
INSERT INTO `charger_unit` VALUES("25","CCS2","180","13","Available","1.50");
INSERT INTO `charger_unit` VALUES("26","Type 2","7","14","Available","0.60");
INSERT INTO `charger_unit` VALUES("27","CCS2","50","14","Offline / Maintenanc","1.20");
INSERT INTO `charger_unit` VALUES("28","CCS2","180","15","Available","1.50");
INSERT INTO `charger_unit` VALUES("29","CCS2","350","15","Available","2.20");
INSERT INTO `charger_unit` VALUES("30","Type 2","11","16","Available","0.75");
INSERT INTO `charger_unit` VALUES("31","CCS2","60","16","Available","1.20");
INSERT INTO `charger_unit` VALUES("32","Type 2","22","17","Available","0.90");
INSERT INTO `charger_unit` VALUES("33","CCS2","90","17","Occupied","1.40");
INSERT INTO `charger_unit` VALUES("34","CCS2","180","18","Available","1.50");
INSERT INTO `charger_unit` VALUES("35","Type 2","22","19","Available","0.90");
INSERT INTO `charger_unit` VALUES("36","CCS2","90","19","Available","1.40");
INSERT INTO `charger_unit` VALUES("37","Type 2","11","20","Available","0.75");
INSERT INTO `charger_unit` VALUES("38","CCS2","50","20","Available","1.20");
INSERT INTO `charger_unit` VALUES("39","CCS2","180","21","Available","1.50");
INSERT INTO `charger_unit` VALUES("40","CCS2","350","22","Available","2.20");
INSERT INTO `charger_unit` VALUES("41","Type 2","22","23","Available","0.90");
INSERT INTO `charger_unit` VALUES("42","CCS2","90","23","Occupied","1.40");
INSERT INTO `charger_unit` VALUES("43","Type 2","11","24","Available","0.75");
INSERT INTO `charger_unit` VALUES("44","CCS2","120","24","Available","1.50");
INSERT INTO `charger_unit` VALUES("45","CCS2","180","25","Available","1.50");
INSERT INTO `charger_unit` VALUES("46","Type 2","11","26","Available","0.75");
INSERT INTO `charger_unit` VALUES("47","CCS2","60","27","Available","1.20");
INSERT INTO `charger_unit` VALUES("48","CCS2","90","28","Available","1.40");
INSERT INTO `charger_unit` VALUES("49","Type 2","7","29","Available","0.60");
INSERT INTO `charger_unit` VALUES("50","CCS2","50","30","Available","1.20");

DROP TABLE IF EXISTS `charging_session`;
CREATE TABLE `charging_session` (
  `SESSION_ID` int NOT NULL AUTO_INCREMENT,
  `START_TIME` datetime NOT NULL,
  `END_TIME` datetime NOT NULL,
  `UNIT_ID` int DEFAULT NULL,
  `STATION_ID` int DEFAULT NULL,
  `PLATE_NO` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`SESSION_ID`),
  KEY `UNIT_ID` (`UNIT_ID`),
  KEY `PLATE_NO` (`PLATE_NO`),
  KEY `fk_session_station` (`STATION_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=213 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `charging_session` VALUES("1","2026-04-24 01:05:00","2026-04-24 02:05:00","1","1","TDA 9799");
INSERT INTO `charging_session` VALUES("2","2026-05-17 22:09:00","2026-05-17 22:25:00","2","2","TDA 9799");
INSERT INTO `charging_session` VALUES("3","2026-06-02 08:15:00","2026-06-02 08:45:00","1","1","VMA 7784");
INSERT INTO `charging_session` VALUES("4","2026-06-02 10:00:00","2026-06-02 12:30:00","2","2","W/P 2201 X");
INSERT INTO `charging_session` VALUES("5","2026-06-02 11:10:00","2026-06-02 11:55:00","4","3","MCE 9932");
INSERT INTO `charging_session` VALUES("6","2026-06-02 09:30:00","2026-06-02 13:00:00","5","4","JUB 1108");
INSERT INTO `charging_session` VALUES("7","2026-06-02 14:00:00","2026-06-02 17:15:00","8","5","BND 414");
INSERT INTO `charging_session` VALUES("8","2026-06-02 15:30:00","2026-06-02 16:20:00","10","6","AKM 8223");
INSERT INTO `charging_session` VALUES("9","2026-06-02 16:45:00","2026-06-02 17:25:00","12","8","VCS 606");
INSERT INTO `charging_session` VALUES("10","2026-06-02 18:20:00","2026-06-02 19:05:00","17","11","WWC 5512");
INSERT INTO `charging_session` VALUES("11","2026-06-02 19:00:00","2026-06-02 21:30:00","20","13","MCD 8841");
INSERT INTO `charging_session` VALUES("12","2026-06-02 20:10:00","2026-06-02 20:35:00","24","15","QAA 3379 B");
INSERT INTO `charging_session` VALUES("13","2026-06-03 16:19:42","2026-06-03 17:59:42","30","16","KCH 3388 W");
INSERT INTO `charging_session` VALUES("14","2026-05-31 10:12:42","2026-05-31 10:53:42","17","9","QAA 3379 B");
INSERT INTO `charging_session` VALUES("15","2026-05-10 09:08:42","2026-05-10 10:51:42","30","16","MCE 4412");
INSERT INTO `charging_session` VALUES("16","2026-05-13 17:41:42","2026-05-13 20:42:42","42","23","W/P 2201 X");
INSERT INTO `charging_session` VALUES("17","2026-05-28 00:37:42","2026-05-28 04:14:42","14","8","VMA 7784");
INSERT INTO `charging_session` VALUES("18","2026-05-16 02:04:42","2026-05-16 05:10:42","48","28","MCE 4412");
INSERT INTO `charging_session` VALUES("19","2026-05-08 08:18:42","2026-05-08 10:37:42","32","17","KCH 3388 W");
INSERT INTO `charging_session` VALUES("20","2026-05-24 11:06:42","2026-05-24 14:17:42","6","4","VMA 7784");
INSERT INTO `charging_session` VALUES("21","2026-05-19 11:52:42","2026-05-19 12:34:42","42","23","VMA 7784");
INSERT INTO `charging_session` VALUES("22","2026-05-07 09:38:42","2026-05-07 09:56:42","30","16","QAA 3379 B");
INSERT INTO `charging_session` VALUES("23","2026-05-26 02:05:42","2026-05-26 04:54:42","14","8","PPA 9921");
INSERT INTO `charging_session` VALUES("24","2026-05-24 06:04:42","2026-05-24 07:34:42","13","7","VDA 202");
INSERT INTO `charging_session` VALUES("25","2026-05-13 06:16:42","2026-05-13 07:43:42","14","8","VDA 202");
INSERT INTO `charging_session` VALUES("26","2026-05-24 19:54:42","2026-05-24 23:14:42","46","26","MCE 9932");
INSERT INTO `charging_session` VALUES("27","2026-05-27 20:49:42","2026-05-27 22:29:42","22","12","BND 414");
INSERT INTO `charging_session` VALUES("28","2026-05-30 05:25:42","2026-05-30 07:35:42","44","24","VDA 202");
INSERT INTO `charging_session` VALUES("29","2026-06-03 21:12:42","2026-06-03 23:17:42","17","9","BND 414");
INSERT INTO `charging_session` VALUES("30","2026-05-30 05:09:42","2026-05-30 08:09:42","32","17","KCH 3388 W");
INSERT INTO `charging_session` VALUES("31","2026-05-26 16:02:42","2026-05-26 19:01:42","38","20","AKM 8223");
INSERT INTO `charging_session` VALUES("32","2026-05-26 12:18:42","2026-05-26 12:50:42","16","9","MCD 8841");
INSERT INTO `charging_session` VALUES("33","2026-05-17 16:56:42","2026-05-17 18:15:42","34","18","WWC 5512");
INSERT INTO `charging_session` VALUES("34","2026-05-15 12:29:42","2026-05-15 13:15:42","34","18","MCD 8841");
INSERT INTO `charging_session` VALUES("35","2026-05-10 22:50:42","2026-05-11 01:00:42","29","15","BND 414");
INSERT INTO `charging_session` VALUES("36","2026-05-28 00:34:42","2026-05-28 01:12:42","31","16","WYV 1088");
INSERT INTO `charging_session` VALUES("37","2026-05-30 10:14:42","2026-05-30 13:47:42","32","17","AKM 8223");
INSERT INTO `charging_session` VALUES("38","2026-05-28 08:22:42","2026-05-28 09:25:42","40","22","WWC 5512");
INSERT INTO `charging_session` VALUES("39","2026-05-25 01:02:42","2026-05-25 04:24:42","33","17","KCH 3388 W");
INSERT INTO `charging_session` VALUES("40","2026-05-24 04:46:42","2026-05-24 07:12:42","46","26","VDA 202");
INSERT INTO `charging_session` VALUES("41","2026-05-13 21:29:42","2026-05-13 22:33:42","40","22","W/P 2201 X");
INSERT INTO `charging_session` VALUES("42","2026-05-26 17:10:42","2026-05-26 18:14:42","48","28","AKM 8223");
INSERT INTO `charging_session` VALUES("43","2026-05-08 04:25:42","2026-05-08 06:05:42","49","29","MCE 9932");
INSERT INTO `charging_session` VALUES("44","2026-06-01 04:58:42","2026-06-01 07:32:42","34","18","PPA 9921");
INSERT INTO `charging_session` VALUES("45","2026-05-27 15:43:42","2026-05-27 17:01:42","28","15","MCD 8841");
INSERT INTO `charging_session` VALUES("46","2026-05-05 17:14:42","2026-05-05 20:36:42","48","28","PPA 9921");
INSERT INTO `charging_session` VALUES("47","2026-05-05 15:59:42","2026-05-05 19:41:42","25","13","PPA 9921");
INSERT INTO `charging_session` VALUES("48","2026-05-28 19:29:42","2026-05-28 23:13:42","9","5","KCH 3388 W");
INSERT INTO `charging_session` VALUES("49","2026-05-27 20:54:42","2026-05-27 21:15:42","39","21","AKM 8223");
INSERT INTO `charging_session` VALUES("50","2026-06-03 12:32:42","2026-06-03 15:44:42","8","5","PPA 9921");
INSERT INTO `charging_session` VALUES("51","2026-06-02 22:45:42","2026-06-02 23:16:42","7","4","VMA 7784");
INSERT INTO `charging_session` VALUES("52","2026-05-21 12:44:42","2026-05-21 15:49:42","48","28","KCH 3388 W");
INSERT INTO `charging_session` VALUES("53","2026-05-27 05:46:42","2026-05-27 08:58:42","32","17","W/P 2201 X");
INSERT INTO `charging_session` VALUES("54","2026-05-26 10:57:42","2026-05-26 13:15:42","45","25","VDA 202");
INSERT INTO `charging_session` VALUES("55","2026-05-28 06:55:42","2026-05-28 07:58:42","2","2","W/P 2201 X");
INSERT INTO `charging_session` VALUES("56","2026-05-05 22:26:42","2026-05-06 00:32:42","8","5","BND 414");
INSERT INTO `charging_session` VALUES("57","2026-05-20 21:43:42","2026-05-20 22:01:42","15","8","W/P 2201 X");
INSERT INTO `charging_session` VALUES("58","2026-05-11 00:17:42","2026-05-11 02:29:42","33","17","WYV 1088");
INSERT INTO `charging_session` VALUES("59","2026-06-01 21:37:42","2026-06-01 23:55:42","48","28","MCE 4412");
INSERT INTO `charging_session` VALUES("60","2026-05-24 01:03:42","2026-05-24 03:58:42","2","2","QAA 3379 B");
INSERT INTO `charging_session` VALUES("61","2026-05-06 19:38:42","2026-05-06 20:33:42","13","7","MCE 4412");
INSERT INTO `charging_session` VALUES("62","2026-06-01 15:02:42","2026-06-01 17:07:42","8","5","VDA 202");
INSERT INTO `charging_session` VALUES("63","2026-05-28 16:51:42","2026-05-28 19:42:42","1","1","MCD 8841");
INSERT INTO `charging_session` VALUES("64","2026-05-18 00:36:42","2026-05-18 04:11:42","32","17","QAA 3379 B");
INSERT INTO `charging_session` VALUES("65","2026-05-08 06:55:42","2026-05-08 07:59:42","47","27","KCH 3388 W");
INSERT INTO `charging_session` VALUES("66","2026-05-31 21:33:42","2026-06-01 00:39:42","12","7","MCE 4412");
INSERT INTO `charging_session` VALUES("67","2026-05-24 10:59:42","2026-05-24 12:13:42","1","1","VMA 7784");
INSERT INTO `charging_session` VALUES("68","2026-05-12 15:18:42","2026-05-12 16:52:42","38","20","VCS 606");
INSERT INTO `charging_session` VALUES("69","2026-05-26 03:14:42","2026-05-26 03:46:42","5","3","WWC 5512");
INSERT INTO `charging_session` VALUES("70","2026-05-13 23:49:42","2026-05-14 02:38:42","25","13","MCE 9932");
INSERT INTO `charging_session` VALUES("71","2026-05-15 21:07:42","2026-05-16 00:47:42","25","13","VMA 7784");
INSERT INTO `charging_session` VALUES("72","2026-05-13 11:05:42","2026-05-13 14:18:42","31","16","VDA 202");
INSERT INTO `charging_session` VALUES("73","2026-05-21 10:11:42","2026-05-21 11:13:42","42","23","MCD 8841");
INSERT INTO `charging_session` VALUES("74","2026-05-12 02:35:42","2026-05-12 04:01:42","49","29","QAA 3379 B");
INSERT INTO `charging_session` VALUES("75","2026-05-19 09:23:42","2026-05-19 10:21:42","40","22","QAA 3379 B");
INSERT INTO `charging_session` VALUES("76","2026-05-12 07:31:42","2026-05-12 08:38:42","29","15","VDA 202");
INSERT INTO `charging_session` VALUES("77","2026-05-28 04:24:42","2026-05-28 06:28:42","3","3","VMA 7784");
INSERT INTO `charging_session` VALUES("78","2026-05-05 10:58:42","2026-05-05 12:44:42","4","3","MCE 4412");
INSERT INTO `charging_session` VALUES("79","2026-05-06 23:33:42","2026-05-07 00:07:42","20","11","MCD 8841");
INSERT INTO `charging_session` VALUES("80","2026-05-13 06:03:42","2026-05-13 07:32:42","25","13","JUB 1108");
INSERT INTO `charging_session` VALUES("81","2026-05-26 01:58:42","2026-05-26 03:10:42","11","6","WWC 5512");
INSERT INTO `charging_session` VALUES("82","2026-05-14 07:23:42","2026-05-14 11:01:42","33","17","MCE 9932");
INSERT INTO `charging_session` VALUES("83","2026-05-27 14:33:42","2026-05-27 14:50:42","16","9","KCH 3388 W");
INSERT INTO `charging_session` VALUES("84","2026-05-30 17:48:42","2026-05-30 18:26:42","50","30","W/P 2201 X");
INSERT INTO `charging_session` VALUES("85","2026-05-18 10:37:42","2026-05-18 11:31:42","12","7","WYV 1088");
INSERT INTO `charging_session` VALUES("86","2026-05-20 14:06:42","2026-05-20 14:54:42","2","2","BND 414");
INSERT INTO `charging_session` VALUES("87","2026-05-13 09:57:42","2026-05-13 11:34:42","20","11","VDA 202");
INSERT INTO `charging_session` VALUES("88","2026-05-06 10:52:42","2026-05-06 14:28:42","4","3","AKM 8223");
INSERT INTO `charging_session` VALUES("89","2026-05-20 05:30:42","2026-05-20 06:12:42","37","20","JUB 1108");
INSERT INTO `charging_session` VALUES("90","2026-05-24 18:42:42","2026-05-24 21:34:42","27","14","WWC 5512");
INSERT INTO `charging_session` VALUES("91","2026-05-16 20:58:42","2026-05-16 23:29:42","6","4","VDA 202");
INSERT INTO `charging_session` VALUES("92","2026-05-24 07:10:42","2026-05-24 10:33:42","27","14","VDA 202");
INSERT INTO `charging_session` VALUES("93","2026-05-14 07:12:42","2026-05-14 10:02:42","17","9","MCE 9932");
INSERT INTO `charging_session` VALUES("94","2026-05-19 09:04:42","2026-05-19 11:34:42","34","18","VDA 202");
INSERT INTO `charging_session` VALUES("95","2026-05-11 01:40:42","2026-05-11 04:56:42","40","22","WYV 1088");
INSERT INTO `charging_session` VALUES("96","2026-05-21 04:01:42","2026-05-21 05:27:42","34","18","W/P 2201 X");
INSERT INTO `charging_session` VALUES("97","2026-05-18 13:15:42","2026-05-18 14:55:42","2","2","VMA 7784");
INSERT INTO `charging_session` VALUES("98","2026-05-09 18:17:42","2026-05-09 21:40:42","2","2","VDA 202");
INSERT INTO `charging_session` VALUES("99","2026-06-01 05:16:42","2026-06-01 06:43:42","35","19","KCH 3388 W");
INSERT INTO `charging_session` VALUES("100","2026-05-25 22:32:42","2026-05-25 23:23:42","44","24","WWC 5512");
INSERT INTO `charging_session` VALUES("101","2026-05-26 13:32:42","2026-05-26 13:49:42","41","23","QAA 3379 B");
INSERT INTO `charging_session` VALUES("102","2026-05-28 14:30:42","2026-05-28 15:44:42","48","28","JUB 1108");
INSERT INTO `charging_session` VALUES("103","2026-05-05 07:02:42","2026-05-05 09:10:42","10","6","AKM 8223");
INSERT INTO `charging_session` VALUES("104","2026-05-17 22:08:42","2026-05-17 22:26:42","5","3","JUB 1108");
INSERT INTO `charging_session` VALUES("105","2026-06-02 16:09:42","2026-06-02 16:49:42","44","24","JUB 1108");
INSERT INTO `charging_session` VALUES("106","2026-05-09 02:53:42","2026-05-09 06:16:42","20","11","W/P 2201 X");
INSERT INTO `charging_session` VALUES("107","2026-06-02 21:31:42","2026-06-02 22:04:42","23","12","AKM 8223");
INSERT INTO `charging_session` VALUES("108","2026-05-30 19:03:42","2026-05-30 19:20:42","16","9","MCE 4412");
INSERT INTO `charging_session` VALUES("109","2026-05-22 16:27:42","2026-05-22 19:08:42","29","15","JUB 1108");
INSERT INTO `charging_session` VALUES("110","2026-05-18 23:14:42","2026-05-19 01:45:42","7","4","KCH 3388 W");
INSERT INTO `charging_session` VALUES("111","2026-05-10 10:29:42","2026-05-10 13:39:42","10","6","MCE 9932");
INSERT INTO `charging_session` VALUES("112","2026-05-11 07:47:42","2026-05-11 08:15:42","48","28","AKM 8223");
INSERT INTO `charging_session` VALUES("113","2026-05-29 23:11:42","2026-05-30 02:34:42","48","28","BND 414");
INSERT INTO `charging_session` VALUES("114","2026-05-17 06:53:42","2026-05-17 08:05:42","19","10","VMA 7784");
INSERT INTO `charging_session` VALUES("115","2026-05-21 00:24:42","2026-05-21 00:50:42","18","10","MCE 4412");
INSERT INTO `charging_session` VALUES("116","2026-05-14 17:37:42","2026-05-14 18:18:42","42","23","AKM 8223");
INSERT INTO `charging_session` VALUES("117","2026-05-17 03:02:42","2026-05-17 03:35:42","41","23","QAA 3379 B");
INSERT INTO `charging_session` VALUES("118","2026-05-26 13:32:42","2026-05-26 13:50:42","45","25","BND 414");
INSERT INTO `charging_session` VALUES("119","2026-05-14 23:45:42","2026-05-15 00:21:42","49","29","MCE 4412");
INSERT INTO `charging_session` VALUES("120","2026-05-29 16:48:42","2026-05-29 17:06:42","2","2","PPA 9921");
INSERT INTO `charging_session` VALUES("121","2026-06-03 07:22:42","2026-06-03 07:47:42","42","23","W/P 2201 X");
INSERT INTO `charging_session` VALUES("122","2026-06-01 15:07:42","2026-06-01 15:59:42","36","19","BND 414");
INSERT INTO `charging_session` VALUES("123","2026-05-06 19:43:42","2026-05-06 22:35:42","32","17","WWC 5512");
INSERT INTO `charging_session` VALUES("124","2026-05-19 20:46:42","2026-05-19 23:33:42","11","6","MCE 9932");
INSERT INTO `charging_session` VALUES("125","2026-05-17 19:33:42","2026-05-17 21:50:42","12","7","KCH 3388 W");
INSERT INTO `charging_session` VALUES("126","2026-05-25 09:43:42","2026-05-25 11:47:42","46","26","VDA 202");
INSERT INTO `charging_session` VALUES("127","2026-05-24 12:22:42","2026-05-24 14:42:42","2","2","VMA 7784");
INSERT INTO `charging_session` VALUES("128","2026-05-17 19:39:42","2026-05-17 20:17:42","22","12","JUB 1108");
INSERT INTO `charging_session` VALUES("129","2026-05-27 03:07:42","2026-05-27 05:46:42","43","24","VCS 606");
INSERT INTO `charging_session` VALUES("130","2026-05-05 21:17:42","2026-05-05 22:20:42","2","2","KCH 3388 W");
INSERT INTO `charging_session` VALUES("131","2026-05-14 06:17:42","2026-05-14 07:40:42","17","9","KCH 3388 W");
INSERT INTO `charging_session` VALUES("132","2026-05-15 17:07:42","2026-05-15 18:39:42","44","24","VDA 202");
INSERT INTO `charging_session` VALUES("133","2026-06-03 23:47:42","2026-06-04 03:24:42","29","15","WYV 1088");
INSERT INTO `charging_session` VALUES("134","2026-05-29 07:59:42","2026-05-29 08:22:42","27","14","WYV 1088");
INSERT INTO `charging_session` VALUES("135","2026-05-13 21:20:42","2026-05-14 00:52:42","25","13","W/P 2201 X");
INSERT INTO `charging_session` VALUES("136","2026-05-17 05:41:42","2026-05-17 06:44:42","50","30","AKM 8223");
INSERT INTO `charging_session` VALUES("137","2026-05-12 03:47:42","2026-05-12 05:40:42","28","15","JUB 1108");
INSERT INTO `charging_session` VALUES("138","2026-05-09 04:21:42","2026-05-09 07:28:42","50","30","VCS 606");
INSERT INTO `charging_session` VALUES("139","2026-05-05 07:04:42","2026-05-05 08:49:42","24","13","AKM 8223");
INSERT INTO `charging_session` VALUES("140","2026-05-15 17:07:42","2026-05-15 18:50:42","35","19","BND 414");
INSERT INTO `charging_session` VALUES("141","2026-05-13 11:24:42","2026-05-13 13:12:42","40","22","BND 414");
INSERT INTO `charging_session` VALUES("142","2026-05-20 07:58:42","2026-05-20 08:43:42","39","21","MCD 8841");
INSERT INTO `charging_session` VALUES("143","2026-05-29 02:54:42","2026-05-29 05:51:42","47","27","VDA 202");
INSERT INTO `charging_session` VALUES("144","2026-05-14 04:54:42","2026-05-14 05:26:42","46","26","PPA 9921");
INSERT INTO `charging_session` VALUES("145","2026-05-14 16:01:42","2026-05-14 18:58:42","20","11","VDA 202");
INSERT INTO `charging_session` VALUES("146","2026-05-15 22:30:42","2026-05-15 23:57:42","12","7","VMA 7784");
INSERT INTO `charging_session` VALUES("147","2026-05-28 11:47:42","2026-05-28 13:27:42","28","15","PPA 9921");
INSERT INTO `charging_session` VALUES("148","2026-05-07 22:15:42","2026-05-08 00:29:42","39","21","W/P 2201 X");
INSERT INTO `charging_session` VALUES("149","2026-05-19 01:48:42","2026-05-19 02:41:42","46","26","JUB 1108");
INSERT INTO `charging_session` VALUES("150","2026-05-22 11:28:42","2026-05-22 12:07:42","32","17","WWC 5512");
INSERT INTO `charging_session` VALUES("151","2026-05-09 07:51:42","2026-05-09 10:06:42","13","7","MCE 9932");
INSERT INTO `charging_session` VALUES("152","2026-05-09 02:49:42","2026-05-09 03:36:42","40","22","W/P 2201 X");
INSERT INTO `charging_session` VALUES("153","2026-05-16 07:04:42","2026-05-16 08:56:42","29","15","VCS 606");
INSERT INTO `charging_session` VALUES("154","2026-05-07 10:51:42","2026-05-07 11:23:42","45","25","VDA 202");
INSERT INTO `charging_session` VALUES("155","2026-05-15 16:05:42","2026-05-15 18:02:42","13","7","VDA 202");
INSERT INTO `charging_session` VALUES("156","2026-05-21 00:31:42","2026-05-21 02:28:42","50","30","MCE 9932");
INSERT INTO `charging_session` VALUES("157","2026-05-23 14:57:42","2026-05-23 15:14:42","17","9","MCE 9932");
INSERT INTO `charging_session` VALUES("158","2026-05-05 14:42:42","2026-05-05 15:45:42","11","6","MCE 4412");
INSERT INTO `charging_session` VALUES("159","2026-05-08 21:54:42","2026-05-08 22:24:42","31","16","W/P 2201 X");
INSERT INTO `charging_session` VALUES("160","2026-05-24 23:53:42","2026-05-25 02:05:42","20","11","KCH 3388 W");
INSERT INTO `charging_session` VALUES("161","2026-05-12 00:03:42","2026-05-12 02:30:42","40","22","BND 414");
INSERT INTO `charging_session` VALUES("162","2026-05-17 12:02:42","2026-05-17 13:12:42","34","18","W/P 2201 X");
INSERT INTO `charging_session` VALUES("163","2026-05-28 04:19:42","2026-05-28 07:45:42","40","22","WYV 1088");
INSERT INTO `charging_session` VALUES("164","2026-05-17 23:24:42","2026-05-18 02:36:42","43","24","JUB 1108");
INSERT INTO `charging_session` VALUES("165","2026-05-21 05:06:42","2026-05-21 05:21:42","40","22","W/P 2201 X");
INSERT INTO `charging_session` VALUES("166","2026-05-22 03:49:42","2026-05-22 05:05:42","34","18","W/P 2201 X");
INSERT INTO `charging_session` VALUES("167","2026-06-02 01:28:42","2026-06-02 04:40:42","10","6","MCE 9932");
INSERT INTO `charging_session` VALUES("168","2026-05-07 06:58:42","2026-05-07 10:27:42","47","27","VDA 202");
INSERT INTO `charging_session` VALUES("169","2026-05-31 00:19:42","2026-05-31 02:01:42","45","25","JUB 1108");
INSERT INTO `charging_session` VALUES("170","2026-05-08 19:30:42","2026-05-08 22:40:42","17","9","VMA 7784");
INSERT INTO `charging_session` VALUES("171","2026-05-23 01:11:42","2026-05-23 01:50:42","49","29","WYV 1088");
INSERT INTO `charging_session` VALUES("172","2026-05-28 01:49:42","2026-05-28 02:06:42","25","13","MCE 4412");
INSERT INTO `charging_session` VALUES("173","2026-05-20 04:16:42","2026-05-20 05:10:42","44","24","WWC 5512");
INSERT INTO `charging_session` VALUES("174","2026-05-14 23:52:42","2026-05-15 02:17:42","2","2","W/P 2201 X");
INSERT INTO `charging_session` VALUES("175","2026-05-26 20:58:42","2026-05-26 23:49:42","50","30","VMA 7784");
INSERT INTO `charging_session` VALUES("176","2026-05-11 06:34:42","2026-05-11 10:17:42","47","27","VMA 7784");
INSERT INTO `charging_session` VALUES("177","2026-05-30 20:31:42","2026-05-30 23:50:42","48","28","MCE 9932");
INSERT INTO `charging_session` VALUES("178","2026-06-01 11:29:42","2026-06-01 14:58:42","12","7","VDA 202");
INSERT INTO `charging_session` VALUES("179","2026-05-15 07:22:42","2026-05-15 08:05:42","22","12","WWC 5512");
INSERT INTO `charging_session` VALUES("180","2026-05-24 19:56:42","2026-05-24 22:37:42","1","1","WWC 5512");
INSERT INTO `charging_session` VALUES("181","2026-05-20 05:12:42","2026-05-20 07:18:42","34","18","MCE 9932");
INSERT INTO `charging_session` VALUES("182","2026-05-19 15:39:42","2026-05-19 18:17:42","30","16","AKM 8223");
INSERT INTO `charging_session` VALUES("183","2026-05-27 03:24:42","2026-05-27 05:07:42","35","19","W/P 2201 X");
INSERT INTO `charging_session` VALUES("184","2026-05-07 06:50:42","2026-05-07 09:02:42","34","18","MCD 8841");
INSERT INTO `charging_session` VALUES("185","2026-05-13 03:41:42","2026-05-13 03:56:42","32","17","MCD 8841");
INSERT INTO `charging_session` VALUES("186","2026-05-16 09:38:42","2026-05-16 13:18:42","19","10","PPA 9921");
INSERT INTO `charging_session` VALUES("187","2026-05-08 09:30:42","2026-05-08 12:04:42","2","2","MCD 8841");
INSERT INTO `charging_session` VALUES("188","2026-05-25 22:32:42","2026-05-25 23:17:42","7","4","PPA 9921");
INSERT INTO `charging_session` VALUES("189","2026-05-10 14:20:42","2026-05-10 14:57:42","34","18","KCH 3388 W");
INSERT INTO `charging_session` VALUES("190","2026-05-26 22:20:42","2026-05-26 22:50:42","45","25","W/P 2201 X");
INSERT INTO `charging_session` VALUES("191","2026-05-28 05:35:42","2026-05-28 08:24:42","39","21","MCE 4412");
INSERT INTO `charging_session` VALUES("192","2026-06-01 00:05:42","2026-06-01 01:52:42","39","21","MCE 9932");
INSERT INTO `charging_session` VALUES("193","2026-05-14 04:47:42","2026-05-14 07:06:42","41","23","WWC 5512");
INSERT INTO `charging_session` VALUES("194","2026-05-05 08:37:42","2026-05-05 12:06:42","32","17","MCE 4412");
INSERT INTO `charging_session` VALUES("195","2026-05-20 01:40:42","2026-05-20 04:43:42","43","24","PPA 9921");
INSERT INTO `charging_session` VALUES("196","2026-05-23 07:37:42","2026-05-23 10:50:42","16","9","AKM 8223");
INSERT INTO `charging_session` VALUES("197","2026-06-03 11:03:42","2026-06-03 11:21:42","20","11","PPA 9921");
INSERT INTO `charging_session` VALUES("198","2026-05-11 01:33:42","2026-05-11 03:09:42","30","16","AKM 8223");
INSERT INTO `charging_session` VALUES("199","2026-05-16 23:38:42","2026-05-17 02:34:42","46","26","VDA 202");
INSERT INTO `charging_session` VALUES("200","2026-05-22 22:49:42","2026-05-23 01:33:42","1","1","VDA 202");
INSERT INTO `charging_session` VALUES("201","2026-05-28 00:42:42","2026-05-28 02:48:42","19","10","W/P 2201 X");
INSERT INTO `charging_session` VALUES("202","2026-05-11 13:55:42","2026-05-11 14:18:42","1","1","VCS 606");
INSERT INTO `charging_session` VALUES("203","2026-05-27 17:17:42","2026-05-27 20:24:42","13","7","VDA 202");
INSERT INTO `charging_session` VALUES("204","2026-05-09 19:30:42","2026-05-09 23:08:42","13","7","VDA 202");
INSERT INTO `charging_session` VALUES("205","2026-05-06 22:27:42","2026-05-07 00:39:42","35","19","JUB 1108");
INSERT INTO `charging_session` VALUES("206","2026-05-08 23:08:42","2026-05-08 23:39:42","24","13","W/P 2201 X");
INSERT INTO `charging_session` VALUES("207","2026-05-13 11:02:42","2026-05-13 11:25:42","2","2","VDA 202");
INSERT INTO `charging_session` VALUES("208","2026-05-29 04:01:42","2026-05-29 05:06:42","34","18","BND 414");
INSERT INTO `charging_session` VALUES("209","2026-05-11 09:02:42","2026-05-11 12:32:42","33","17","W/P 2201 X");
INSERT INTO `charging_session` VALUES("210","2026-06-02 06:24:42","2026-06-02 09:25:42","1","1","MCE 9932");
INSERT INTO `charging_session` VALUES("211","2026-05-10 02:49:42","2026-05-10 03:43:42","26","14","AKM 8223");
INSERT INTO `charging_session` VALUES("212","2026-05-29 14:09:42","2026-05-29 17:20:42","39","21","MCE 9932");

DROP TABLE IF EXISTS `energy_log`;
CREATE TABLE `energy_log` (
  `LOG_ID` int NOT NULL AUTO_INCREMENT,
  `kWh_CONSUMED` decimal(10,2) NOT NULL,
  `COST_PER_kWh` decimal(10,2) NOT NULL,
  `TOTAL_FEE` decimal(10,2) NOT NULL,
  `SESSION_ID` int DEFAULT NULL,
  PRIMARY KEY (`LOG_ID`),
  KEY `SESSION_ID` (`SESSION_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=213 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `energy_log` VALUES("1","7.00","0.60","4.20","1");
INSERT INTO `energy_log` VALUES("2","48.00","1.50","72.00","2");
INSERT INTO `energy_log` VALUES("3","67.50","1.40","94.50","3");
INSERT INTO `energy_log` VALUES("4","38.50","0.75","28.88","4");
INSERT INTO `energy_log` VALUES("5","35.75","0.75","26.81","5");
INSERT INTO `energy_log` VALUES("6","50.00","1.20","60.00","6");
INSERT INTO `energy_log` VALUES("7","120.00","1.50","180.00","7");
INSERT INTO `energy_log` VALUES("8","67.50","1.40","94.50","8");
INSERT INTO `energy_log` VALUES("9","55.00","0.90","49.50","9");
INSERT INTO `energy_log` VALUES("10","145.83","2.20","320.83","10");
INSERT INTO `energy_log` VALUES("11","90.00","1.50","135.00","11");
INSERT INTO `energy_log` VALUES("12","135.00","1.50","202.50","12");
INSERT INTO `energy_log` VALUES("13","18.33","0.75","13.75","13");
INSERT INTO `energy_log` VALUES("14","34.17","1.20","41.00","14");
INSERT INTO `energy_log` VALUES("15","18.88","0.75","14.16","15");
INSERT INTO `energy_log` VALUES("16","271.50","1.40","380.10","16");
INSERT INTO `energy_log` VALUES("17","651.00","1.50","976.50","17");
INSERT INTO `energy_log` VALUES("18","279.00","1.40","390.60","18");
INSERT INTO `energy_log` VALUES("19","50.97","0.90","45.87","19");
INSERT INTO `energy_log` VALUES("20","35.02","0.75","26.27","20");
INSERT INTO `energy_log` VALUES("21","63.00","1.40","88.20","21");
INSERT INTO `energy_log` VALUES("22","3.30","0.75","2.48","22");
INSERT INTO `energy_log` VALUES("23","507.00","1.50","760.50","23");
INSERT INTO `energy_log` VALUES("24","75.00","1.20","90.00","24");
INSERT INTO `energy_log` VALUES("25","261.00","1.50","391.50","25");
INSERT INTO `energy_log` VALUES("26","36.67","0.75","27.50","26");
INSERT INTO `energy_log` VALUES("27","36.67","0.90","33.00","27");
INSERT INTO `energy_log` VALUES("28","260.00","1.50","390.00","28");
INSERT INTO `energy_log` VALUES("29","104.17","1.20","125.00","29");
INSERT INTO `energy_log` VALUES("30","66.00","0.90","59.40","30");
INSERT INTO `energy_log` VALUES("31","149.17","1.20","179.00","31");
INSERT INTO `energy_log` VALUES("32","11.73","0.90","10.56","32");
INSERT INTO `energy_log` VALUES("33","237.00","1.50","355.50","33");
INSERT INTO `energy_log` VALUES("34","138.00","1.50","207.00","34");
INSERT INTO `energy_log` VALUES("35","758.33","2.20","1668.33","35");
INSERT INTO `energy_log` VALUES("36","38.00","1.20","45.60","36");
INSERT INTO `energy_log` VALUES("37","78.10","0.90","70.29","37");
INSERT INTO `energy_log` VALUES("38","367.50","2.20","808.50","38");
INSERT INTO `energy_log` VALUES("39","303.00","1.40","424.20","39");
INSERT INTO `energy_log` VALUES("40","26.77","0.75","20.08","40");
INSERT INTO `energy_log` VALUES("41","373.33","2.20","821.33","41");
INSERT INTO `energy_log` VALUES("42","96.00","1.40","134.40","42");
INSERT INTO `energy_log` VALUES("43","11.67","0.60","7.00","43");
INSERT INTO `energy_log` VALUES("44","462.00","1.50","693.00","44");
INSERT INTO `energy_log` VALUES("45","234.00","1.50","351.00","45");
INSERT INTO `energy_log` VALUES("46","303.00","1.40","424.20","46");
INSERT INTO `energy_log` VALUES("47","666.00","1.50","999.00","47");
INSERT INTO `energy_log` VALUES("48","41.07","0.75","30.80","48");
INSERT INTO `energy_log` VALUES("49","63.00","1.50","94.50","49");
INSERT INTO `energy_log` VALUES("50","22.40","0.60","13.44","50");
INSERT INTO `energy_log` VALUES("51","25.83","1.20","31.00","51");
INSERT INTO `energy_log` VALUES("52","277.50","1.40","388.50","52");
INSERT INTO `energy_log` VALUES("53","70.40","0.90","63.36","53");
INSERT INTO `energy_log` VALUES("54","414.00","1.50","621.00","54");
INSERT INTO `energy_log` VALUES("55","189.00","1.50","283.50","55");
INSERT INTO `energy_log` VALUES("56","14.70","0.60","8.82","56");
INSERT INTO `energy_log` VALUES("57","54.00","1.50","81.00","57");
INSERT INTO `energy_log` VALUES("58","198.00","1.40","277.20","58");
INSERT INTO `energy_log` VALUES("59","207.00","1.40","289.80","59");
INSERT INTO `energy_log` VALUES("60","525.00","1.50","787.50","60");
INSERT INTO `energy_log` VALUES("61","45.83","1.20","55.00","61");
INSERT INTO `energy_log` VALUES("62","14.58","0.60","8.75","62");
INSERT INTO `energy_log` VALUES("63","19.95","0.60","11.97","63");
INSERT INTO `energy_log` VALUES("64","78.83","0.90","70.95","64");
INSERT INTO `energy_log` VALUES("65","64.00","1.20","76.80","65");
INSERT INTO `energy_log` VALUES("66","34.10","0.75","25.58","66");
INSERT INTO `energy_log` VALUES("67","8.63","0.60","5.18","67");
INSERT INTO `energy_log` VALUES("68","78.33","1.20","94.00","68");
INSERT INTO `energy_log` VALUES("69","48.00","1.40","67.20","69");
INSERT INTO `energy_log` VALUES("70","507.00","1.50","760.50","70");
INSERT INTO `energy_log` VALUES("71","660.00","1.50","990.00","71");
INSERT INTO `energy_log` VALUES("72","193.00","1.20","231.60","72");
INSERT INTO `energy_log` VALUES("73","93.00","1.40","130.20","73");
INSERT INTO `energy_log` VALUES("74","10.03","0.60","6.02","74");
INSERT INTO `energy_log` VALUES("75","338.33","2.20","744.33","75");
INSERT INTO `energy_log` VALUES("76","390.83","2.20","859.83","76");
INSERT INTO `energy_log` VALUES("77","723.33","2.20","1591.33","77");
INSERT INTO `energy_log` VALUES("78","38.87","0.90","34.98","78");
INSERT INTO `energy_log` VALUES("79","6.23","0.75","4.67","79");
INSERT INTO `energy_log` VALUES("80","267.00","1.50","400.50","80");
INSERT INTO `energy_log` VALUES("81","72.00","1.20","86.40","81");
INSERT INTO `energy_log` VALUES("82","327.00","1.40","457.80","82");
INSERT INTO `energy_log` VALUES("83","6.23","0.90","5.61","83");
INSERT INTO `energy_log` VALUES("84","31.67","1.20","38.00","84");
INSERT INTO `energy_log` VALUES("85","9.90","0.75","7.43","85");
INSERT INTO `energy_log` VALUES("86","144.00","1.50","216.00","86");
INSERT INTO `energy_log` VALUES("87","17.78","0.75","13.34","87");
INSERT INTO `energy_log` VALUES("88","79.20","0.90","71.28","88");
INSERT INTO `energy_log` VALUES("89","7.70","0.75","5.78","89");
INSERT INTO `energy_log` VALUES("90","143.33","1.20","172.00","90");
INSERT INTO `energy_log` VALUES("91","27.68","0.75","20.76","91");
INSERT INTO `energy_log` VALUES("92","169.17","1.20","203.00","92");
INSERT INTO `energy_log` VALUES("93","141.67","1.20","170.00","93");
INSERT INTO `energy_log` VALUES("94","450.00","1.50","675.00","94");
INSERT INTO `energy_log` VALUES("95","1143.33","2.20","2515.33","95");
INSERT INTO `energy_log` VALUES("96","258.00","1.50","387.00","96");
INSERT INTO `energy_log` VALUES("97","300.00","1.50","450.00","97");
INSERT INTO `energy_log` VALUES("98","609.00","1.50","913.50","98");
INSERT INTO `energy_log` VALUES("99","31.90","0.90","28.71","99");
INSERT INTO `energy_log` VALUES("100","102.00","1.50","153.00","100");
INSERT INTO `energy_log` VALUES("101","6.23","0.90","5.61","101");
INSERT INTO `energy_log` VALUES("102","111.00","1.40","155.40","102");
INSERT INTO `energy_log` VALUES("103","46.93","0.90","42.24","103");
INSERT INTO `energy_log` VALUES("104","27.00","1.40","37.80","104");
INSERT INTO `energy_log` VALUES("105","80.00","1.50","120.00","105");
INSERT INTO `energy_log` VALUES("106","37.22","0.75","27.92","106");
INSERT INTO `energy_log` VALUES("107","49.50","1.40","69.30","107");
INSERT INTO `energy_log` VALUES("108","6.23","0.90","5.61","108");
INSERT INTO `energy_log` VALUES("109","939.17","2.20","2066.17","109");
INSERT INTO `energy_log` VALUES("110","125.83","1.20","151.00","110");
INSERT INTO `energy_log` VALUES("111","69.67","0.90","62.70","111");
INSERT INTO `energy_log` VALUES("112","42.00","1.40","58.80","112");
INSERT INTO `energy_log` VALUES("113","304.50","1.40","426.30","113");
INSERT INTO `energy_log` VALUES("114","216.00","1.50","324.00","114");
INSERT INTO `energy_log` VALUES("115","39.00","1.40","54.60","115");
INSERT INTO `energy_log` VALUES("116","61.50","1.40","86.10","116");
INSERT INTO `energy_log` VALUES("117","12.10","0.90","10.89","117");
INSERT INTO `energy_log` VALUES("118","54.00","1.50","81.00","118");
INSERT INTO `energy_log` VALUES("119","4.20","0.60","2.52","119");
INSERT INTO `energy_log` VALUES("120","54.00","1.50","81.00","120");
INSERT INTO `energy_log` VALUES("121","37.50","1.40","52.50","121");
INSERT INTO `energy_log` VALUES("122","78.00","1.40","109.20","122");
INSERT INTO `energy_log` VALUES("123","63.07","0.90","56.76","123");
INSERT INTO `energy_log` VALUES("124","167.00","1.20","200.40","124");
INSERT INTO `energy_log` VALUES("125","25.12","0.75","18.84","125");
INSERT INTO `energy_log` VALUES("126","22.73","0.75","17.05","126");
INSERT INTO `energy_log` VALUES("127","420.00","1.50","630.00","127");
INSERT INTO `energy_log` VALUES("128","13.93","0.90","12.54","128");
INSERT INTO `energy_log` VALUES("129","29.15","0.75","21.86","129");
INSERT INTO `energy_log` VALUES("130","189.00","1.50","283.50","130");
INSERT INTO `energy_log` VALUES("131","69.17","1.20","83.00","131");
INSERT INTO `energy_log` VALUES("132","184.00","1.50","276.00","132");
INSERT INTO `energy_log` VALUES("133","1265.83","2.20","2784.83","133");
INSERT INTO `energy_log` VALUES("134","19.17","1.20","23.00","134");
INSERT INTO `energy_log` VALUES("135","636.00","1.50","954.00","135");
INSERT INTO `energy_log` VALUES("136","52.50","1.20","63.00","136");
INSERT INTO `energy_log` VALUES("137","339.00","1.50","508.50","137");
INSERT INTO `energy_log` VALUES("138","155.83","1.20","187.00","138");
INSERT INTO `energy_log` VALUES("139","38.50","0.90","34.65","139");
INSERT INTO `energy_log` VALUES("140","37.77","0.90","33.99","140");
INSERT INTO `energy_log` VALUES("141","630.00","2.20","1386.00","141");
INSERT INTO `energy_log` VALUES("142","135.00","1.50","202.50","142");
INSERT INTO `energy_log` VALUES("143","177.00","1.20","212.40","143");
INSERT INTO `energy_log` VALUES("144","5.87","0.75","4.40","144");
INSERT INTO `energy_log` VALUES("145","32.45","0.75","24.34","145");
INSERT INTO `energy_log` VALUES("146","15.95","0.75","11.96","146");
INSERT INTO `energy_log` VALUES("147","300.00","1.50","450.00","147");
INSERT INTO `energy_log` VALUES("148","402.00","1.50","603.00","148");
INSERT INTO `energy_log` VALUES("149","9.72","0.75","7.29","149");
INSERT INTO `energy_log` VALUES("150","14.30","0.90","12.87","150");
INSERT INTO `energy_log` VALUES("151","112.50","1.20","135.00","151");
INSERT INTO `energy_log` VALUES("152","274.17","2.20","603.17","152");
INSERT INTO `energy_log` VALUES("153","653.33","2.20","1437.33","153");
INSERT INTO `energy_log` VALUES("154","96.00","1.50","144.00","154");
INSERT INTO `energy_log` VALUES("155","97.50","1.20","117.00","155");
INSERT INTO `energy_log` VALUES("156","97.50","1.20","117.00","156");
INSERT INTO `energy_log` VALUES("157","14.17","1.20","17.00","157");
INSERT INTO `energy_log` VALUES("158","63.00","1.20","75.60","158");
INSERT INTO `energy_log` VALUES("159","30.00","1.20","36.00","159");
INSERT INTO `energy_log` VALUES("160","24.20","0.75","18.15","160");
INSERT INTO `energy_log` VALUES("161","857.50","2.20","1886.50","161");
INSERT INTO `energy_log` VALUES("162","210.00","1.50","315.00","162");
INSERT INTO `energy_log` VALUES("163","1201.67","2.20","2643.67","163");
INSERT INTO `energy_log` VALUES("164","35.20","0.75","26.40","164");
INSERT INTO `energy_log` VALUES("165","87.50","2.20","192.50","165");
INSERT INTO `energy_log` VALUES("166","228.00","1.50","342.00","166");
INSERT INTO `energy_log` VALUES("167","70.40","0.90","63.36","167");
INSERT INTO `energy_log` VALUES("168","209.00","1.20","250.80","168");
INSERT INTO `energy_log` VALUES("169","306.00","1.50","459.00","169");
INSERT INTO `energy_log` VALUES("170","158.33","1.20","190.00","170");
INSERT INTO `energy_log` VALUES("171","4.55","0.60","2.73","171");
INSERT INTO `energy_log` VALUES("172","51.00","1.50","76.50","172");
INSERT INTO `energy_log` VALUES("173","108.00","1.50","162.00","173");
INSERT INTO `energy_log` VALUES("174","435.00","1.50","652.50","174");
INSERT INTO `energy_log` VALUES("175","142.50","1.20","171.00","175");
INSERT INTO `energy_log` VALUES("176","223.00","1.20","267.60","176");
INSERT INTO `energy_log` VALUES("177","298.50","1.40","417.90","177");
INSERT INTO `energy_log` VALUES("178","38.32","0.75","28.74","178");
INSERT INTO `energy_log` VALUES("179","15.77","0.90","14.19","179");
INSERT INTO `energy_log` VALUES("180","18.78","0.60","11.27","180");
INSERT INTO `energy_log` VALUES("181","378.00","1.50","567.00","181");
INSERT INTO `energy_log` VALUES("182","28.97","0.75","21.73","182");
INSERT INTO `energy_log` VALUES("183","37.77","0.90","33.99","183");
INSERT INTO `energy_log` VALUES("184","396.00","1.50","594.00","184");
INSERT INTO `energy_log` VALUES("185","5.50","0.90","4.95","185");
INSERT INTO `energy_log` VALUES("186","660.00","1.50","990.00","186");
INSERT INTO `energy_log` VALUES("187","462.00","1.50","693.00","187");
INSERT INTO `energy_log` VALUES("188","37.50","1.20","45.00","188");
INSERT INTO `energy_log` VALUES("189","111.00","1.50","166.50","189");
INSERT INTO `energy_log` VALUES("190","90.00","1.50","135.00","190");
INSERT INTO `energy_log` VALUES("191","507.00","1.50","760.50","191");
INSERT INTO `energy_log` VALUES("192","321.00","1.50","481.50","192");
INSERT INTO `energy_log` VALUES("193","50.97","0.90","45.87","193");
INSERT INTO `energy_log` VALUES("194","76.63","0.90","68.97","194");
INSERT INTO `energy_log` VALUES("195","33.55","0.75","25.16","195");
INSERT INTO `energy_log` VALUES("196","70.77","0.90","63.69","196");
INSERT INTO `energy_log` VALUES("197","3.30","0.75","2.48","197");
INSERT INTO `energy_log` VALUES("198","17.60","0.75","13.20","198");
INSERT INTO `energy_log` VALUES("199","32.27","0.75","24.20","199");
INSERT INTO `energy_log` VALUES("200","19.13","0.60","11.48","200");
INSERT INTO `energy_log` VALUES("201","378.00","1.50","567.00","201");
INSERT INTO `energy_log` VALUES("202","2.68","0.60","1.61","202");
INSERT INTO `energy_log` VALUES("203","155.83","1.20","187.00","203");
INSERT INTO `energy_log` VALUES("204","181.67","1.20","218.00","204");
INSERT INTO `energy_log` VALUES("205","48.40","0.90","43.56","205");
INSERT INTO `energy_log` VALUES("206","11.37","0.90","10.23","206");
INSERT INTO `energy_log` VALUES("207","69.00","1.50","103.50","207");
INSERT INTO `energy_log` VALUES("208","195.00","1.50","292.50","208");
INSERT INTO `energy_log` VALUES("209","315.00","1.40","441.00","209");
INSERT INTO `energy_log` VALUES("210","21.12","0.60","12.67","210");
INSERT INTO `energy_log` VALUES("211","6.30","0.60","3.78","211");
INSERT INTO `energy_log` VALUES("212","573.00","1.50","859.50","212");

DROP TABLE IF EXISTS `issue`;
CREATE TABLE `issue` (
  `ISSUE_ID` int NOT NULL AUTO_INCREMENT,
  `STATION_ID` int DEFAULT NULL,
  `ISSUE_DESC` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `OPERATOR_NOTE` text COLLATE utf8mb4_unicode_ci,
  `UNIT_ID` int DEFAULT NULL,
  `PRIORITY` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `FAULT_DATE` date NOT NULL,
  `FAULT_TIME` time DEFAULT NULL,
  `OPERATOR_ID` int DEFAULT NULL,
  PRIMARY KEY (`ISSUE_ID`),
  KEY `UNIT_ID` (`UNIT_ID`),
  KEY `OPERATOR_ID` (`OPERATOR_ID`),
  KEY `fk_issue_station` (`STATION_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `issue` VALUES("1",NULL,"Maintenance","","1","Medium","2026-05-08","03:53:52","1");
INSERT INTO `issue` VALUES("2","1","Damaged Connector Lock","The latch on the Type 2 gun is cracked and fails to stay locked in the vehicle socket.","1","Medium","2026-06-03","08:30:00","4");
INSERT INTO `issue` VALUES("3","2","RFID Card Reader Failure","Screen turns blank when scanning membership cards. Unit needs a cold system reboot.","2","Low","2026-06-03","09:45:00","5");
INSERT INTO `issue` VALUES("4","3","Emergency Stop Button Stuck","The physical E-Stop button was forced down by a user and is jammed. Unit completely non-functional.","4","High","2026-06-03","11:15:00","6");
INSERT INTO `issue` VALUES("5","4","Cooling Fan Overheating Warning","The internal ventilation fan is making a loud grinding noise. Temperature logs are peaking.","5","Medium","2026-06-03","13:20:00","7");
INSERT INTO `issue` VALUES("6","5","Total Unit Blackout","No power output and the display screen is dead. Breaker fuse at the distribution box might have tripped.","8","Critical","2026-06-03","14:05:00","8");
INSERT INTO `issue` VALUES("7","6","Vandalisme Check","Cable casing has been slashed exposing protective insulation. Immediate replacement required.","10","High","2026-06-03","15:55:00","9");
INSERT INTO `issue` VALUES("8","8","EV-to-Charger Handshake Timeout","Vehicles fail to initiate charging session. Communication protocol throws Error Code 0x14.","12","Medium","2026-06-03","16:10:00","10");
INSERT INTO `issue` VALUES("9","11","Firmware Loop Crash","Unit keeps restarting continuously on a boot loop after a brief local power trip.","17","Low","2026-06-03","17:40:00","11");
INSERT INTO `issue` VALUES("10","13","Cabinet Door Unlocked","The side maintenance panel door is swinging open due to a loose mechanical lock bracket.","20","Low","2026-06-03","18:50:00","12");
INSERT INTO `issue` VALUES("11","15","Liquid Crystal Display Bleeding","The touch screen interface is heavily cracked and leaking purple ink, making text unreadable.","24","Medium","2026-06-03","20:15:00","13");

DROP TABLE IF EXISTS `maintenance_log`;
CREATE TABLE `maintenance_log` (
  `MAINT_ID` int NOT NULL AUTO_INCREMENT,
  `FEEDBACK` text COLLATE utf8mb4_unicode_ci,
  `RESOLUTION_DATE` date DEFAULT NULL,
  `ISSUE_ID` int DEFAULT NULL,
  `STATUS` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`MAINT_ID`),
  KEY `ISSUE_ID` (`ISSUE_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `maintenance_log` VALUES("1","Resolved by operator","2026-05-16","1","Resolved");

DROP TABLE IF EXISTS `password_reset`;
CREATE TABLE `password_reset` (
  `RESET_ID` int NOT NULL AUTO_INCREMENT,
  `TOKEN` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `EXPIRY` datetime NOT NULL,
  `USER_ID` int DEFAULT NULL,
  PRIMARY KEY (`RESET_ID`),
  KEY `fk_password_reset_user_id` (`USER_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `password_reset` VALUES("1","45e4c1639d565343c95a9fff6e6ca2bc108aade1c554a7682610dfeee86111b0","2026-04-25 07:32:50",NULL);

DROP TABLE IF EXISTS `station`;
CREATE TABLE `station` (
  `STATION_ID` int NOT NULL AUTO_INCREMENT,
  `LOCATION` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ACTIVE_STATUS` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `LATITUDE` decimal(10,8) NOT NULL,
  `LONGITUDE` decimal(11,8) NOT NULL,
  PRIMARY KEY (`STATION_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `station` VALUES("1","Ayer Keroh Station","Active","2.26710000","102.28540000");
INSERT INTO `station` VALUES("2","MYDIN","Active","3.10000000","101.20000000");
INSERT INTO `station` VALUES("3","Pavilion Bukit Jalil","Active","3.05124500","101.67265600");
INSERT INTO `station` VALUES("4","KL Sentral","Active","3.13351600","101.68658300");
INSERT INTO `station` VALUES("5","UTeM Library","Active","2.30902700","102.32068000");
INSERT INTO `station` VALUES("6","Sunway Velocity","Active","3.12810000","101.73017900");
INSERT INTO `station` VALUES("7","Mahkota Parade Melaka","Active","2.18840000","102.24760000");
INSERT INTO `station` VALUES("8","Penang Bridge Toll Plaza (Perai)","Active","5.36010000","100.39950000");
INSERT INTO `station` VALUES("9","Ipoh Parade Shopping Mall","Active","4.59750000","101.09030000");
INSERT INTO `station` VALUES("10","Genting Highlands Premium Outlets","Active","3.40370000","101.76920000");
INSERT INTO `station` VALUES("11","KLCC Basement Parking Hub","Active","3.15780000","101.71200000");
INSERT INTO `station` VALUES("12","Mid Valley Megamall KL","Active","3.11680000","101.67610000");
INSERT INTO `station` VALUES("13","IOI City Mall Putrajaya","Active","2.97040000","101.71340000");
INSERT INTO `station` VALUES("14","Seremban Gateway","Active","2.72310000","101.91680000");
INSERT INTO `station` VALUES("15","Johor Premium Outlets (JPO)","Active","1.61140000","103.62120000");
INSERT INTO `station` VALUES("16","Besta Jaya Driving Range (Perak)","Active","4.59210000","101.11450000");
INSERT INTO `station` VALUES("17","Kuantan City Mall (Pahang)","Active","3.81940000","103.32520000");
INSERT INTO `station` VALUES("18","Aman Central Alor Setar (Kedah)","Active","6.12480000","100.36730000");
INSERT INTO `station` VALUES("19","Kuala Terengganu Drawbridge Hub","Active","5.33920000","103.14910000");
INSERT INTO `station` VALUES("20","Aeon Mall Kota Bharu (Kelantan)","Active","6.12150000","102.23040000");
INSERT INTO `station` VALUES("21","Gambang R&R (Eastbound)","Active","3.75320000","103.04920000");
INSERT INTO `station` VALUES("22","Skudai Toll Plaza (Johor)","Active","1.54580000","103.66210000");
INSERT INTO `station` VALUES("23","Pavilion Damansara Heights","Active","3.14320000","101.66240000");
INSERT INTO `station` VALUES("24","Gurney Plaza George Town","Active","5.43770000","100.30970000");
INSERT INTO `station` VALUES("25","Tapah R&R (Northbound)","Active","4.21240000","101.26150000");
INSERT INTO `station` VALUES("26","Suria Sabah Mall (Kota Kinabalu)","Active","5.98920000","116.07920000");
INSERT INTO `station` VALUES("27","The Spring Shopping Mall (Kuching)","Active","1.53580000","110.35840000");
INSERT INTO `station` VALUES("28","Tangkak R&R (Southbound)","Active","2.27420000","102.54890000");
INSERT INTO `station` VALUES("29","Chukai Center (Kemaman)","Active","4.22550000","103.42620000");
INSERT INTO `station` VALUES("30","KB Mall Kota Bharu","Active","6.11320000","102.24210000");

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `USER_ID` int NOT NULL AUTO_INCREMENT,
  `NAME` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `EMAIL` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `PASSWORD` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ROLE` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`USER_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user` VALUES("1","admin","daiwei3894@gmail.com","123123","admin");
INSERT INTO `user` VALUES("2","operator","daiwei3894@gmail.com","123123","operator");
INSERT INTO `user` VALUES("3","management","daiwei3894@gmail.com","123123","management");
INSERT INTO `user` VALUES("4","Mohamad Hafiz Bin Idris","hafiz.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("5","Siti Aminah Binti Mansor","aminah.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("6","Khairul Asraf Bin Zainal","asraf.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("7","Ling Mee Hua","ling.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("8","Nur Diana Binti Ghazali","diana.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("9","Vikneswaran A/L Subramaniam","viknes.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("10","Faizal Bin Abdul Rahman","faizal.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("11","Tee Wei Liang","tee.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("12","Aiman Hakim Bin Razali","aiman.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");
INSERT INTO `user` VALUES("13","Farah Nabilah Binti Shukor","farah.operator@evgrid.com","$2y$10$vY3ZOnXm0i7bZ4pS6f7BLeIq5ZzYtJp3W9c7mX2r6vO6mO7oK3u2q","Operator");

DROP TABLE IF EXISTS `vehicle`;
CREATE TABLE `vehicle` (
  `PLATE_NO` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `MODEL` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `BRAND` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `BATTERY_CAPACITY` int NOT NULL,
  `DRIVER_NAME` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DRIVER_CONTACT` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`PLATE_NO`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vehicle` VALUES("TDA 9799","model 3","tesla","61","Wong Zhi Wei","0149378197");
INSERT INTO `vehicle` VALUES("VMA 7784","e.MAS 7 Premium","Proton","60","Muhammad Ammar Bin Zulkifli","012-3456789");
INSERT INTO `vehicle` VALUES("W/P 2201 X","Model 3 RWD","Tesla","58","Lim Jin Hao","016-7891234");
INSERT INTO `vehicle` VALUES("MCE 9932","Atto 3 Extended","BYD","60","Santhiran A/L Ganesan","017-4561122");
INSERT INTO `vehicle` VALUES("JUB 1108","e.MAS 5 Premium","Proton","40","Nurul Aishah Binti Md Ali","019-8877665");
INSERT INTO `vehicle` VALUES("BND 414","Seal Premium","BYD","83","Tan Wei Sheng","011-1234567");
INSERT INTO `vehicle` VALUES("AKM 8223","Model Y Standard","Tesla","60","Khairul Anuar Bin Razak","013-9876543");
INSERT INTO `vehicle` VALUES("VCS 606","Ora Good Cat","GWM","63","Chong Mee Ling","014-3322110");
INSERT INTO `vehicle` VALUES("WWC 5512","Omoda E5","Chery","61","Farhan Bin Mohd Nazri","018-5544332");
INSERT INTO `vehicle` VALUES("MCD 8841","QV-E","Perodua","53","Zulkifli Bin Ahmad","012-9988776");
INSERT INTO `vehicle` VALUES("QAA 3379 B","iX1","BMW","65","Syarifah Hafizah","016-2233445");

SET FOREIGN_KEY_CHECKS = 1;
