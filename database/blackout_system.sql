-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 09 déc. 2026 à 11:26
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `blackout_system`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` double NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `is_active`, `created_at`) VALUES
(1, 'its', '$2y$10$FToRpzwacwy91MDiIRRMUuFXh4314UeWtAINfhnO5EgUNFyPeF5FC', 1, '2026-11-26 12:09:17'),
(2, 'admin', '$2y$10$cFpa7n7F6eJoMhpNanHw2uziq6iXIwuSukVzSc1ORkwwZuniT3rAK', 1, '2026-12-09 09:52:56');

-- --------------------------------------------------------

--
-- Structure de la table `agents`
--

DROP TABLE IF EXISTS `agents`;
CREATE TABLE IF NOT EXISTS `agents` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `agent_id` varchar(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firstName` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agent_id` (`agent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=194 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `agents`
--

INSERT INTO `agents` (`id`, `agent_id`, `name`, `firstName`, `is_active`, `created_at`) VALUES
(1, 'ID885544', 'MALALI', 'Mouaad', 0, '2026-11-26 08:47:05'),
(2, 'ID854501', 'BARDALLOU', 'Yousra', 1, '2026-11-26 08:47:05'),
(3, 'ID854889', 'BENHAID', 'Nouria', 1, '2026-11-26 08:47:05'),
(4, 'ID855216', 'DERMAJ', 'Latifa', 1, '2026-11-26 08:47:05'),
(5, 'ID884464', 'KOUADIO HULICE', 'Franck Olivier', 1, '2026-11-26 08:47:05'),
(6, 'ID853892', 'MRABET', 'Fatimzahra', 1, '2026-11-26 08:47:05'),
(7, 'ID853897', 'MRABET', 'Rajae', 0, '2026-11-26 08:47:05'),
(8, 'ID853903', 'AMINE', 'Jamai', 1, '2026-11-26 08:47:05'),
(9, 'ID857023', 'ZAIDOUN', 'Khaoula', 1, '2026-11-26 08:47:05'),
(10, 'ID884461', 'JAAD', 'Abderrahim', 1, '2026-11-26 08:47:05'),
(11, 'ID854519', 'LAHRIZI', 'Amina', 1, '2026-11-26 08:47:05'),
(12, 'ID854760', 'KHAYATI', 'Abdel ali', 1, '2026-11-26 08:47:05'),
(13, 'ID854762', 'HEZI', 'Otman', 0, '2026-11-26 08:47:05'),
(14, 'ID857018', 'ALLAL', 'Chafik', 1, '2026-11-26 08:47:05'),
(15, 'ID860214', 'KHAOULA', 'Benhayoune', 1, '2026-11-26 08:47:05'),
(16, 'ID856730', 'Benyechou', 'Maryeme', 1, '2026-11-26 08:47:05'),
(17, 'ID863916', 'AISSAOUI', 'Soukaina', 1, '2026-11-26 08:47:05'),
(18, 'ID884465', 'KOUAKOU ADJIA DONGO', 'Adeline', 1, '2026-11-26 08:47:05'),
(19, 'ID891262', 'SIDOUNA', 'Abdelali', 1, '2026-11-26 08:47:05'),
(20, 'ID864001', 'AARAB', 'Dounia', 1, '2026-11-26 08:47:05'),
(21, 'ID891267', 'ELKHAMLICHI', 'Youssef', 1, '2026-11-26 08:47:05'),
(22, 'ID854518', 'KEITA', 'Mohmed', 1, '2026-11-26 08:47:05'),
(23, 'ID864003', 'DERDAK', 'Meryem', 1, '2026-11-26 08:47:05'),
(24, 'ID854917', 'LOFTI', 'Ismaeli', 0, '2026-11-26 08:47:05'),
(25, 'ID856716', 'Abou Osmane', 'Diomonde', 1, '2026-11-26 08:47:05'),
(26, 'ID860055', 'ELYADRI', 'Sahar', 1, '2026-11-26 08:47:05'),
(27, 'ID884460', 'YEO APSE ADJEI', 'Massogolo', 1, '2026-11-26 08:47:05'),
(28, 'ID859871', 'N\'GORAN', 'Cyrielle Joelle', 1, '2026-11-26 08:47:05'),
(29, 'ID867539', 'RHESSAL', 'Imane', 0, '2026-11-26 08:47:05'),
(30, 'ID856726', 'NDIN', 'Deborah', 1, '2026-11-26 08:47:05'),
(31, 'ID856283', 'BENNANI', 'Amine', 1, '2026-11-26 08:47:05'),
(32, 'ID887997', 'MVUMBI KIBINGWA', 'Nino Feraud', 1, '2026-11-26 08:47:05'),
(33, 'ID859855', 'HADDANE', 'Hamza', 1, '2026-11-26 08:47:05'),
(34, 'ID888726', 'BEN JELLOUN', 'Kenza', 0, '2026-11-26 08:47:05'),
(35, 'ID857015', 'FALAHI', 'Zakia', 1, '2026-11-26 08:47:05'),
(36, 'ID865150', 'FATHI', 'Radouane', 0, '2026-11-26 08:47:05'),
(37, 'ID857028', 'ELHDIDDIOUI', 'Moussa', 0, '2026-11-26 08:47:05'),
(38, 'ID885543', 'CHERKAOUI OMARI', 'Yousra', 1, '2026-11-26 08:47:05'),
(39, 'ID865620', 'SARBOUT', 'Salima', 0, '2026-11-26 08:47:05'),
(40, 'ID856285', 'AQIQI', 'Zineb', 1, '2026-11-26 08:47:05'),
(41, 'ID865282', 'BENDIDI', 'Adnane', 1, '2026-11-26 08:47:05'),
(42, 'ID885542', 'BENZIANE OUARITINI', 'Laila', 1, '2026-11-26 08:47:05'),
(43, 'ID885540', 'EL JAOUHARI', 'Ghita', 1, '2026-11-26 08:47:05'),
(44, 'ID858383', 'GHIZLANE', 'Fettah', 1, '2026-11-26 08:47:05'),
(45, 'ID884457', 'KOUADIO NGUESSAN', 'Benedicte', 1, '2026-11-26 08:47:05'),
(46, 'ID855634', 'CHAHID', 'Leila', 1, '2026-11-26 08:47:05'),
(47, 'ID858976', 'MALIGA', 'Franklin', 1, '2026-11-26 08:47:05'),
(48, 'ID865617', 'CHMANTI', 'Sanae', 1, '2026-11-26 08:47:05'),
(49, 'ID875356', 'N\'DIN', 'Inchaud Gédéon Jericho', 1, '2026-11-26 08:47:05'),
(50, 'ID865287', 'ELOUARDY', 'Ghizlane', 1, '2026-11-26 08:47:05'),
(51, 'ID860959', 'BOUCHOUIHA', 'Younes', 1, '2026-11-26 08:47:05'),
(52, 'ID858966', 'TAYBI', 'Hamid', 1, '2026-11-26 08:47:05'),
(53, 'ID855406', 'ERRAJI', 'Zineb', 1, '2026-11-26 08:47:05'),
(54, 'ID855217', 'PHARES', 'Gna', 1, '2026-11-26 08:47:05'),
(55, 'ID876259', 'ABOUDOU HASSANI', 'Abasse', 1, '2026-11-26 08:47:05'),
(56, 'ID876257', 'TOKPESSI', 'Seda Harold', 1, '2026-11-26 08:47:05'),
(57, 'ID875758', 'ZEKRAOUI', 'Niema', 1, '2026-11-26 08:47:05'),
(58, 'ID873002', 'DIALLO OUMOU', 'Habibata', 1, '2026-11-26 08:47:05'),
(59, 'ID859703', 'WAWA', 'Blaise', 1, '2026-11-26 08:47:05'),
(60, 'ID869600', 'GNABA', 'Audrey', 1, '2026-11-26 08:47:05'),
(61, 'ID859868', 'EL KANDOUSSI', 'Houda', 1, '2026-11-26 08:47:05'),
(62, 'ID887983', 'MOLOMUNZAMA MAYALA', 'Celeste', 1, '2026-11-26 08:47:05'),
(63, 'ID887996', 'BOUAKRI', 'Abdel-Ilah', 1, '2026-11-26 08:47:05'),
(64, 'ID888728', 'HAZZAZ', 'Chafik', 1, '2026-11-26 08:47:05'),
(65, 'ID890978', 'RAZAFINDRAIBE', 'Edith', 1, '2026-11-26 08:47:05'),
(66, 'ID890976', 'ETBER', 'Hajar', 1, '2026-11-26 08:47:05'),
(67, 'ID890971', 'SAHAL', 'Safae', 1, '2026-11-26 08:47:05'),
(68, 'ID887985', 'TOKPESSI', 'Jean-Junior Gbenan', 1, '2026-11-26 08:47:05'),
(69, 'ID887986', 'NGAGUENE', 'Rachel Pamela', 1, '2026-11-26 08:47:05'),
(70, 'ID875762', 'MALLOUKI', 'Soukaina', 1, '2026-11-26 08:47:05'),
(71, 'ID889533', 'YANN CEDRIC', 'MANGRE', 1, '2026-11-26 08:47:05'),
(72, 'ID889525', 'EL HASSAN', 'BALLOUK', 0, '2026-11-26 08:47:05'),
(73, 'ID891398', 'NIAGNE', 'Djeson Chris Marius', 1, '2026-11-26 08:47:05'),
(74, 'ID891404', 'LAZRAK', 'Khalil', 1, '2026-11-26 08:47:05'),
(75, 'ID893747', 'NAJM', 'Ouijdane', 1, '2026-11-26 08:47:05'),
(76, 'ID893755', 'GUEDRAOGO GRACE', 'Syntyche', 1, '2026-11-26 08:47:05'),
(77, 'ID893756', 'KANDAR', 'Imane', 1, '2026-11-26 08:47:05'),
(78, 'ID894404', 'AGOUA INGRID', 'Vanessa', 1, '2026-11-26 08:47:05'),
(79, 'ID894406', 'SAYYOUR', 'Jalal', 1, '2026-11-26 08:47:05'),
(80, 'ID895378', 'NAJIBI', 'Nisrine', 1, '2026-11-26 08:47:05'),
(81, 'ID895600', 'WILLIAM MOUKALA', 'Adham', 1, '2026-11-26 08:47:05'),
(82, 'ID895601', 'ADJOBIGNON BILEMBA', 'Lucrecia', 1, '2026-11-26 08:47:05'),
(83, 'ID895602', 'BASSALA MALEMODO', 'Cedric', 1, '2026-11-26 08:47:05'),
(84, 'ID895604', 'LAAMOURI', 'Hassan', 1, '2026-11-26 08:47:05'),
(85, 'ID895606', 'DITAMBA NGOUKA', 'Dorin', 1, '2026-11-26 08:47:05'),
(86, 'ID895607', 'MOUITY MOUITY', 'Karl', 1, '2026-11-26 08:47:05'),
(87, 'ID895950', 'EL HIHI', 'Youssef', 1, '2026-11-26 08:47:05'),
(88, 'ID895952', 'ZADI', 'Audrey', 1, '2026-11-26 08:47:05'),
(89, 'ID891402', 'DEBBARH', 'Abderrazzak', 1, '2026-11-26 08:47:05'),
(90, 'ID896292', 'COULIBALY', 'Fatoumata', 1, '2026-11-26 08:47:05'),
(91, 'ID896293', 'MBANA MAKAHO NOBLE', 'Havelin', 1, '2026-11-26 08:47:05'),
(92, 'ID896294', 'MAROGA RUTH', 'Cecilia', 1, '2026-11-26 08:47:05'),
(93, 'ID896458', 'GEORNY ASSEMBE BEKALE', 'Evan', 1, '2026-11-26 08:47:05'),
(94, 'ID896463', 'NDOMALE TINA', 'Junior', 1, '2026-11-26 08:47:05'),
(95, 'ID896464', 'SAID DJAMA', 'Sougal', 1, '2026-11-26 08:47:05'),
(96, 'ID896611', 'ELAREBI', 'Safae', 1, '2026-11-26 08:47:05'),
(97, 'ID896614', 'EL ALAMI ELHASSANI', 'Saad', 1, '2026-11-26 08:47:05'),
(98, 'ID896615', 'HARCHI', 'Sanae', 1, '2026-11-26 08:47:05'),
(99, 'ID895609', 'SLIMANI TLEMCANI', 'Mounim', 1, '2026-11-26 08:47:05'),
(100, 'ID896979', 'ELBOUASAMI EL FILALI', 'Mouad', 1, '2026-11-26 08:47:05'),
(101, 'ID896980', 'MOKABA BIKINDOU', 'Jeanchel Wenlove', 1, '2026-11-26 08:47:05'),
(102, 'ID896981', 'NDOUKA NKOMBE', 'Leslie', 1, '2026-11-26 08:47:05'),
(103, 'ID896982', 'LACHHAB', 'Walid', 1, '2026-11-26 08:47:05'),
(104, 'ID896983', 'EL BAKKALI', 'Oumaima', 1, '2026-11-26 08:47:05'),
(105, 'ID896461', 'BOUYSOUKRANE', 'Abderrahim', 1, '2026-11-26 08:47:05'),
(106, 'ID896459', 'LEMRABET', 'Najib', 1, '2026-11-26 08:47:05'),
(107, 'ID898963', 'AHIRI', 'Khalid', 1, '2026-11-26 08:47:05'),
(108, 'ID898964', 'BOUBACAR LALYA', 'Bah', 1, '2026-11-26 08:47:05'),
(109, 'ID898965', 'BERRAHO', 'Hicham', 1, '2026-11-26 08:47:05'),
(110, 'ID898966', 'NADOU ASSIA', 'Jacquelin', 1, '2026-11-26 08:47:05'),
(111, 'ID898967', 'BENJELLOUN TOUIMI', 'Meryem', 1, '2026-11-26 08:47:05'),
(112, 'ID898968', 'CORINSIO WERNER', 'Tanoh', 1, '2026-11-26 08:47:05'),
(113, 'ID898969', 'HOBIGUE DIEU TEMOIN', 'Paterne', 1, '2026-11-26 08:47:05'),
(114, 'ID898970', 'YOLOU YODE', 'Serge Armand', 1, '2026-11-26 08:47:05'),
(115, 'ID899118', 'NOEL', 'Didline Ronicah', 1, '2026-11-26 08:47:05'),
(116, 'ID899120', 'AWEISSOU KARANENI', 'Toure Cheick Karaneni', 1, '2026-11-26 08:47:05'),
(117, 'ID899121', 'MBENGA TSIA', 'Prudence Mauviane', 1, '2026-11-26 08:47:05'),
(118, 'ID899122', 'KPONTON', 'Marie Laure', 1, '2026-11-26 08:47:05'),
(119, 'ID899123', 'GHOUDANE', 'Adil', 1, '2026-11-26 08:47:05'),
(120, 'ID899124', 'Asse Suzanne Natacha', 'NDOLI', 1, '2026-11-26 08:47:05'),
(121, 'ID899125', 'TAHIROU', 'Yameogo', 1, '2026-11-26 08:47:05'),
(122, 'ID859701', 'HRIMACH', 'Rim', 1, '2026-11-26 08:47:05'),
(123, 'ID899396', 'MALEKOUDOU', 'Clarence', 1, '2026-11-26 08:47:05'),
(124, 'ID899397', 'FILALI HANINE', 'Hatim', 1, '2026-11-26 08:47:05'),
(125, 'ID899398', 'GBAGBA DE NGATA', 'Eddy Innocent', 1, '2026-11-26 08:47:05'),
(126, 'ID899399', 'KOBENAN APPAH', 'Koffi', 1, '2026-11-26 08:47:05'),
(127, 'ID857032', 'DEDOU', 'Natacha', 1, '2026-11-26 08:47:05'),
(128, 'ID899400', 'BERGSON KOFFI', 'Charles Konan', 1, '2026-11-26 08:47:05'),
(129, 'ID899532', 'KONAN KOUAME', 'Lucien', 1, '2026-11-26 08:47:05'),
(130, 'ID899533', 'MOUBOGHA LEBAKA', 'Grâce', 1, '2026-11-26 08:47:05'),
(131, 'ID899534', 'NAYEM', 'Fatime Zohra', 1, '2026-11-26 08:47:05'),
(132, 'ID899535', 'DRAMÉ', 'Khady', 1, '2026-11-26 08:47:05'),
(133, 'ID899537', 'YAO', 'Jefferson', 1, '2026-11-26 08:47:05'),
(134, 'ID860836', 'EL ADIBE', 'Hanane', 1, '2026-11-26 08:47:05'),
(135, 'ID899538', 'MBAYE', 'Oumy', 1, '2026-11-26 08:47:05'),
(136, 'ID899950', 'RAQIQ', 'Hiba', 1, '2026-11-26 08:47:05'),
(137, 'ID899951', 'DIDI', 'Asmae', 1, '2026-11-26 08:47:05'),
(138, 'ID899952', 'GORI', 'Anass', 1, '2026-11-26 08:47:05'),
(139, 'ID899953', 'NOE AKHEYAN', 'Yannick', 1, '2026-11-26 08:47:05'),
(140, 'ID899954', 'KEITA', 'Fatoumata', 1, '2026-11-26 08:47:05'),
(141, 'ID899955', 'OUMAROU', 'Djibrilla', 1, '2026-11-26 08:47:05'),
(142, 'ID899956', 'EL KHAIRI', 'Yassine', 1, '2026-11-26 08:47:05'),
(143, 'ID899957', 'ABDESSAMAD', 'El Moussaoui', 0, '2026-11-26 08:47:05'),
(144, 'ID899126', 'AGBOKPIN', 'Afi Sylvie', 1, '2026-11-26 08:47:05'),
(145, 'ID680147', 'EL IRARI', 'Mehdi', 1, '2026-11-26 08:47:05'),
(146, 'ID680148', 'BELCO TOURE', 'Amadou', 1, '2026-11-26 08:47:05'),
(147, 'ID680149', 'FETAL', 'Tarik', 1, '2026-11-26 08:47:05'),
(148, 'ID680150', 'KANZI', 'Mohammed', 1, '2026-11-26 08:47:05'),
(149, 'ID680521', 'BENAISSA', 'Faissal', 1, '2026-11-26 08:47:05'),
(150, 'ID680522', 'FILALI MIKOU', 'Fouad', 1, '2026-11-26 08:47:05'),
(151, 'ID680523', 'BOULAMANE', 'Aimad', 1, '2026-11-26 08:47:05'),
(152, 'ID680524', 'DJOLO', 'Tra Lorraine', 1, '2026-11-26 08:47:05'),
(153, 'ID680550', 'SOULÉ', 'Nazid', 1, '2026-11-26 08:47:05'),
(154, 'ID680526', 'ABABOU', 'Asaad', 0, '2026-11-26 08:47:05'),
(155, 'ID680528', 'DIRABOU OPHELIE', 'Lucrece', 1, '2026-11-26 08:47:05'),
(156, 'ID680529', 'RGUIE', 'Meryem', 1, '2026-11-26 08:47:05'),
(157, 'ID680530', 'MOKPEM WANGAIBOY', 'Baudelaire Incarné', 1, '2026-11-26 08:47:05'),
(158, 'ID680531', 'KPANTE', 'Cherif Boris', 1, '2026-11-26 08:47:05'),
(159, 'ID680532', 'ORNELLA YAKIZI', 'Justine', 1, '2026-11-26 08:47:05'),
(160, 'ID680737', 'GAADA', 'Houssam', 1, '2026-11-26 08:47:05'),
(161, 'ID680738', 'ZIBO', 'Morelle', 1, '2026-11-26 08:47:05'),
(162, 'ID680739', 'BENGANE', 'Josette Heleonce', 1, '2026-11-26 08:47:05'),
(163, 'ID680740', 'NGOUGNON', 'Abdoul Hamid', 1, '2026-11-26 08:47:05'),
(164, 'ID680741', 'HARMAK', 'Chaymae', 1, '2026-11-26 08:47:05'),
(165, 'ID680742', 'BAH', 'Fatoumata Binta', 1, '2026-11-26 08:47:05'),
(166, 'ID680743', 'NDIAYE', 'Boubacar Pierre', 1, '2026-11-26 08:47:05'),
(167, 'ID680744', 'DIOUF', 'Cheikh Sene', 1, '2026-11-26 08:47:05'),
(168, 'ID680745', 'SLIMI', 'Imane', 1, '2026-11-26 08:47:05'),
(169, 'ID680746', 'CHRIST ORLANDO KOUDOUNGUERE', 'Endjito', 1, '2026-11-26 08:47:05'),
(170, 'ID681079', 'ABDOUNI', 'Samir', 0, '2026-11-26 08:47:05'),
(171, 'ID681080', 'LAAGUIDI', 'Souhayla', 1, '2026-11-26 08:47:05'),
(172, 'ID681081', 'AKANDE', 'Franck Thierry', 1, '2026-11-26 08:47:05'),
(173, 'ID681082', 'SOUMAORO', 'Mohamed', 1, '2026-11-26 08:47:05'),
(174, 'ID681083', 'MAAMOUR', 'Aouatif', 1, '2026-11-26 08:47:05'),
(175, 'ID681679', 'EL HADIRI', 'Saida', 1, '2026-11-26 08:47:05'),
(176, 'ID854895', 'ALAMI', 'Amine', 1, '2026-11-26 08:47:05'),
(177, 'ID681680', 'MERGHICH', 'Nisrine', 1, '2026-11-26 08:47:05'),
(178, 'ID681681', 'MERGHICH', 'Oumaima', 1, '2026-11-26 08:47:05'),
(179, 'ID681683', 'SAMBA GABIA', 'Dave Osni', 1, '2026-11-26 08:47:05'),
(180, 'ID681685', 'ECH-CHIBI', 'Abdelkader', 1, '2026-11-26 08:47:05'),
(181, 'ID681688', 'ASSANDE MORO', 'Lacina', 1, '2026-11-26 08:47:05'),
(182, 'ID682045', 'Xavier Armel', 'MESSINA MFEGUE', 1, '2026-11-26 08:47:05'),
(183, 'ID682046', 'TERGAL', 'Mohamed', 1, '2026-11-26 08:47:05'),
(184, 'ID682047', 'SOSSAVI', 'Mensah Onarcisse Espoir', 1, '2026-11-26 08:47:05'),
(185, 'ID683819', 'GHOMRI', 'ACHRAF', 1, '2026-11-26 08:47:05'),
(186, 'ID683818', 'EL BORJI', 'MOHAMED', 1, '2026-11-26 08:47:05'),
(187, 'ID683820', 'Layimani', 'Said', 1, '2026-11-26 08:47:05'),
(188, 'ID853891', 'BiBLI', 'LEZIH', 1, '2026-11-26 08:47:05'),
(189, 'ID683821', 'Rahal', 'BABA', 1, '2026-11-26 08:47:05'),
(190, 'ID683822', 'NIETZSCHE', 'JAREDH', 1, '2026-11-26 08:47:05'),
(191, 'ID683823', 'JAI', 'KAMAL', 1, '2026-11-26 08:47:05'),
(192, 'ID683824', 'KEVIN', 'NICOLAS', 1, '2026-11-26 08:47:05');

-- --------------------------------------------------------

--
-- Structure de la table `blackouts`
--

DROP TABLE IF EXISTS `blackouts`;
CREATE TABLE IF NOT EXISTS `blackouts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `agent_id` int UNSIGNED NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime DEFAULT NULL,
  `comment` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isShown` double NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_blackouts_agent` (`agent_id`),
  KEY `idx_blackouts_start` (`start_datetime`),
  KEY `idx_blackouts_end` (`end_datetime`)
) ;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `blackouts`
--
ALTER TABLE `blackouts`
  ADD CONSTRAINT `fk_blackouts_agent` FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
