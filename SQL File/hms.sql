-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 06-12-2024 a las 18:27:54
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
-- Base de datos: `hms`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `updationDate`) VALUES
(1, 'admin', 'admin1234', '28-12-2016 11:42:05 AM');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `doctorSpecialization` varchar(255) DEFAULT NULL,
  `doctorId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `consultancyFees` int(11) DEFAULT NULL,
  `appointmentDate` varchar(255) DEFAULT NULL,
  `appointmentTime` varchar(255) DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `userStatus` int(11) DEFAULT NULL,
  `doctorStatus` int(11) DEFAULT NULL,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `appointment`
--

INSERT INTO `appointment` (`id`, `doctorSpecialization`, `doctorId`, `userId`, `consultancyFees`, `appointmentDate`, `appointmentTime`, `postingDate`, `userStatus`, `doctorStatus`, `updationDate`) VALUES
(3, 'Demo test', 7, 6, 600, '2019-06-29', '9:15 AM', '2019-06-23 17:31:28', 1, 0, '0000-00-00 00:00:00'),
(4, 'Ayuda', 5, 5, 8050, '2019-11-08', '1:00 PM', '2019-11-05 09:28:54', 1, 1, '2024-06-10 16:08:47'),
(5, 'Dermatologia', 9, 7, 500, '2019-11-30', '5:30 PM', '2019-11-10 17:41:34', 1, 0, '2024-06-10 16:08:35'),
(6, 'Medicina general', 6, 2, 2500, '2022-07-22', '6:30 PM', '2022-07-15 20:24:38', 1, 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `specilization` varchar(255) DEFAULT NULL,
  `doctorName` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `docFees` varchar(255) DEFAULT NULL,
  `contactno` bigint(11) DEFAULT NULL,
  `docEmail` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `doctors`
--

INSERT INTO `doctors` (`id`, `specilization`, `doctorName`, `address`, `docFees`, `contactno`, `docEmail`, `password`, `creationDate`, `updationDate`) VALUES
(1, 'Dentista', 'Omar', 'New York', '500', 8285703354, 'omar@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2016-12-29 05:25:37', '2024-06-10 16:09:58'),
(2, 'Homeopatia', 'Sarita ', 'Varanasi', '600', 2147483647, 'sarita@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2016-12-29 05:51:51', '2024-06-10 16:11:33'),
(3, 'Medicina general', 'Aron', 'Vaticano', '1200', 8523699999, 'aron@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2017-01-07 06:43:35', '2024-06-10 16:12:23'),
(4, 'Homeopatia', 'Diego', 'Brasil', '700', 25668888, 'diego@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2017-01-07 06:45:09', '2024-06-10 16:13:02'),
(5, 'Ayuda', 'Samanta', 'Bolivia', '8050', 442166644646, 'samanta@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2017-01-07 06:47:07', '2024-06-10 16:13:46'),
(6, 'Medicina general', 'Joel', 'Chile', '2500', 45497964, 'joel@test.com', 'f925916e2754e5e03f75dd58a5733251', '2017-01-07 06:52:50', '2024-06-10 16:14:36'),
(7, 'Demo ', 'abc ', 'bcd', '200', 852888888, 'test@demo.com', 'f925916e2754e5e03f75dd58a5733251', '2017-01-07 07:08:58', '2024-06-10 16:14:56'),
(8, 'Ayu', 'Test Doctor', 'Xyz Abc ', '600', 1234567890, 'test@test.com', '202cb962ac59075b964b07152d234b70', '2019-06-23 16:57:43', '2024-06-10 16:15:18'),
(9, 'Dermatologia', 'Leonar', 'India', '500', 1234567890, 'leonar@test.com', 'f925916e2754e5e03f75dd58a5733251', '2019-11-10 17:37:47', '2024-06-10 16:15:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctorslog`
--

CREATE TABLE `doctorslog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `doctorslog`
--

INSERT INTO `doctorslog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(20, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2022-07-15 19:59:57', '16-07-2022 02:30:39 AM', 1),
(21, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2022-07-15 20:25:47', '16-07-2022 02:56:57 AM', 1),
(22, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2023-12-18 23:19:35', '19-12-2023 04:56:40 AM', 1),
(23, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-06-19 14:52:26', NULL, 0),
(24, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-06-19 14:52:45', '19-06-2024 09:21:27 PM', 1),
(25, NULL, 'test@demo.com/', 0x3a3a3100000000000000000000000000, '2024-06-19 15:54:46', NULL, 0),
(26, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-06-19 15:55:08', '19-06-2024 09:25:49 PM', 1),
(27, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-25 12:42:05', NULL, 0),
(28, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-25 12:42:28', '25-11-2024 06:13:17 PM', 1),
(29, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-30 01:20:25', NULL, 1),
(30, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-30 01:29:59', NULL, 1),
(31, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-30 01:49:41', NULL, 1),
(32, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-12-01 00:01:40', '01-12-2024 05:47:35 AM', 1),
(33, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-12-02 12:19:27', '02-12-2024 05:50:17 PM', 1),
(34, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-12-02 12:44:09', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctorspecilization`
--

CREATE TABLE `doctorspecilization` (
  `id` int(11) NOT NULL,
  `specilization` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `doctorspecilization`
--

INSERT INTO `doctorspecilization` (`id`, `specilization`, `creationDate`, `updationDate`) VALUES
(1, 'ginecologia', '2016-12-28 05:37:25', '2023-12-18 22:54:59'),
(2, 'Medicina general', '2016-12-28 05:38:12', '2024-05-29 14:37:36'),
(3, 'Dermatologia', '2016-12-28 05:38:48', '2024-05-29 14:38:01'),
(4, 'Homeopatia', '2016-12-28 05:39:26', '2024-05-29 14:39:59'),
(5, 'Ayuda', '2016-12-28 05:39:51', '2024-05-29 14:39:42'),
(6, 'Dentista', '2016-12-28 05:40:08', '2024-05-29 14:38:23'),
(7, 'Prueba ', '2016-12-28 05:41:18', '2024-05-29 14:38:56'),
(11, 'Test', '2019-06-23 16:51:06', '2019-06-23 16:55:06'),
(13, 'pedriatria', '2024-12-02 12:40:50', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblcontactus`
--

CREATE TABLE `tblcontactus` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contactno` bigint(12) DEFAULT NULL,
  `message` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT current_timestamp(),
  `AdminRemark` mediumtext DEFAULT NULL,
  `LastupdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `IsRead` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `tblcontactus`
--

INSERT INTO `tblcontactus` (`id`, `fullname`, `email`, `contactno`, `message`, `PostingDate`, `AdminRemark`, `LastupdationDate`, `IsRead`) VALUES
(1, 'user', 'test@gmail.com', 2523523522523523, 'texto', '2019-06-29 18:03:08', 'Tetriz', '2024-06-10 16:02:42', 1),
(2, 'omar', 'test123@gmail.com', 1111111111111111, 'cardiaco', '2019-06-30 12:06:50', 'este no atendio la cita', '2024-12-02 12:43:49', 1),
(3, 'fdsfsdf', 'fsdfsd@ghashhgs.com', 3264826346, 'ejemplos', '2019-11-10 17:53:48', 'vfdsfgfd', '2024-06-10 16:03:00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblmedicalhistory`
--

CREATE TABLE `tblmedicalhistory` (
  `ID` int(10) NOT NULL,
  `PatientID` int(10) DEFAULT NULL,
  `BloodPressure` varchar(200) DEFAULT NULL,
  `BloodSugar` varchar(200) NOT NULL,
  `Weight` varchar(100) DEFAULT NULL,
  `Temperature` varchar(200) DEFAULT NULL,
  `MedicalPres` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `tblmedicalhistory`
--

INSERT INTO `tblmedicalhistory` (`ID`, `PatientID`, `BloodPressure`, `BloodSugar`, `Weight`, `Temperature`, `MedicalPres`, `CreationDate`) VALUES
(2, 3, '120/185', '80/120', '85 Kg', '101 degree', '#Fiebre\r\n1.Paracetamol\r\n\r\n', '2024-06-10 16:03:48'),
(3, 2, '90/120', '92/190', '86 kg', '99 deg', '#Azucar alta\r\n1.Petz 30', '2024-06-10 16:04:04'),
(4, 1, '125/200', '86/120', '56 kg', '98 deg', '# blood pressure is high\r\n1.koil cipla', '2019-11-06 03:52:42'),
(5, 1, '96/120', '98/120', '57 kg', '102 deg', '#Viral\r\n1.gjgjh-1Ml\r\n2.kjhuiy-2M', '2019-11-06 03:56:55'),
(6, 4, '90/120', '120', '56', '98 F', 'Iboprofeno', '2024-06-10 16:05:18'),
(7, 5, '80/120', '120', '85', '98.6', 'Rx\r\n\r\nAbc tab\r\nxyz Syrup', '2019-11-10 17:50:23'),
(8, NULL, '123', '23', '3', '54', 'fdsa', '2024-11-30 03:15:32'),
(9, 3, '56', '76', '45', '29', 'resfraido se le dio paracetamol', '2024-12-02 12:46:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblpatient`
--

CREATE TABLE `tblpatient` (
  `ID` int(10) NOT NULL,
  `Docid` int(10) DEFAULT NULL,
  `PatientName` varchar(200) DEFAULT NULL,
  `PatientContno` bigint(10) DEFAULT NULL,
  `PatientEmail` varchar(200) DEFAULT NULL,
  `PatientGender` varchar(50) DEFAULT NULL,
  `PatientAdd` mediumtext DEFAULT NULL,
  `PatientAge` int(10) DEFAULT NULL,
  `PatientMedhis` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `tblpatient`
--

INSERT INTO `tblpatient` (`ID`, `Docid`, `PatientName`, `PatientContno`, `PatientEmail`, `PatientGender`, `PatientAdd`, `PatientAge`, `PatientMedhis`, `CreationDate`, `UpdationDate`) VALUES
(1, 1, 'Misha ', 4558968789, 'test@gmail.com', 'femenino', 'cm ', 26, 'Ella tiene diabetes', '2019-11-04 20:38:06', '2024-11-30 01:31:21'),
(2, 5, 'Raul', 9797977979, 'raul@gmail.com', 'masculino', 'ABC A', 39, 'No', '2019-11-05 09:40:13', '2024-11-30 01:31:38'),
(3, 7, 'brenda', 7890987, 'jk@gmail.com', 'femenino', '\"fdghyj', 46, 'No', '2019-11-05 09:49:41', '2024-12-02 12:44:46'),
(4, 7, 'Mana', 9888988989, 'mana@gmail.com', 'femenino', '123', 45, 'asma', '2019-11-06 13:33:54', '2024-11-30 01:30:49'),
(5, 9, 'John', 1234567890, 'john@test.com', 'male', 'Test ', 25, 'THis is sample text for testing.', '2019-11-10 17:49:24', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `userlog`
--

CREATE TABLE `userlog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `userlog`
--

INSERT INTO `userlog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(24, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2022-07-15 19:57:20', NULL, 0),
(25, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2022-07-15 19:57:57', '16-07-2022 02:29:28 AM', 1),
(26, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2022-07-15 20:11:12', '16-07-2022 02:55:17 AM', 1),
(27, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2023-12-18 23:27:00', NULL, 1),
(28, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2023-12-20 03:02:34', '29-05-2024 08:03:39 PM', 1),
(29, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-06-19 15:56:24', NULL, 1),
(30, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-06 15:00:30', NULL, 1),
(31, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-06 15:03:25', NULL, 0),
(32, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-06 15:03:46', NULL, 1),
(33, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-12-01 00:18:06', '01-12-2024 05:49:17 AM', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullName` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `regDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `fullName`, `address`, `city`, `gender`, `email`, `password`, `regDate`, `updationDate`) VALUES
(2, 'Sarita ', 'Brasil', 'Sau paulo', 'femenino', 'test@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2016-12-30 04:34:39', '2024-06-10 16:17:20'),
(4, 'Raul', 'vaticano', 'vaticano', 'masculino', 'raul@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2017-01-07 06:41:14', '2024-06-10 16:18:04'),
(5, 'Omar', 'USE', 'New York', 'masculino', 'Omar12@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2017-01-07 07:00:26', '2024-06-10 16:19:13'),
(6, 'Test user', 'India', 'Delhi', 'masculino', 'tetuser@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2019-06-23 17:24:53', '2024-06-10 16:19:36'),
(7, 'John', 'USA', 'Newyork', 'male', 'john@test.com', 'f925916e2754e5e03f75dd58a5733251', '2019-11-10 17:40:21', '2019-11-10 17:40:51');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `doctorslog`
--
ALTER TABLE `doctorslog`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `doctorspecilization`
--
ALTER TABLE `doctorspecilization`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tblcontactus`
--
ALTER TABLE `tblcontactus`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `tblpatient`
--
ALTER TABLE `tblpatient`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `userlog`
--
ALTER TABLE `userlog`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `doctorslog`
--
ALTER TABLE `doctorslog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `doctorspecilization`
--
ALTER TABLE `doctorspecilization`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `tblcontactus`
--
ALTER TABLE `tblcontactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `tblpatient`
--
ALTER TABLE `tblpatient`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
