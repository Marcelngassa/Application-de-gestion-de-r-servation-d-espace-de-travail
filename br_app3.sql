-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 01 sep. 2021 à 16:55
-- Version du serveur : 10.4.20-MariaDB
-- Version de PHP : 7.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `br_app3`
--

-- --------------------------------------------------------

--
-- Structure de la table `abonnement`
--

CREATE TABLE `abonnement` (
  `id` int(11) NOT NULL,
  `date_abonnement` int(11) DEFAULT NULL,
  `formule_id` int(11) NOT NULL,
  `espace_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `activite`
--

CREATE TABLE `activite` (
  `id` int(11) NOT NULL,
  `date_activite` date DEFAULT NULL,
  `temps_mis_activite` int(11) DEFAULT NULL,
  `temps_restant_activite` int(11) DEFAULT NULL,
  `abonnement_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `agence`
--

CREATE TABLE `agence` (
  `id` int(11) NOT NULL,
  `nom_agence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_agence` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_agence` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ville_agence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quartier_agence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bp__agence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone1_agence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone2_agence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse_mail_agence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `superficie_agence` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `agence`
--

INSERT INTO `agence` (`id`, `nom_agence`, `description_agence`, `image_agence`, `ville_agence`, `quartier_agence`, `bp__agence`, `telephone1_agence`, `telephone2_agence`, `adresse_mail_agence`, `superficie_agence`) VALUES
(4, 'Elig-Essono', '220m ( 11 grands bureaux prives, une salle de réunion modulable, 4 meeting corners, 8 postes en open space, une kitchenette, une salle d\'eau)', '830065962d877cfba089db91c769a3dc.jpg', 'Yaounde-Cameroun', 'Elig-Essono', '14087', '(+237) 692 76 94 92', '(+237) 654 21 87 61', 'contact@brain-booster.net', 87),
(7, 'Etoa-Meki', 'Grand espace ouvert au réez de chaussée, où sont accueillis vos clients', 'e312855ff46012f31b3e82cb8db63774.png', 'Yaounde', 'Etoa-meki Face Cabaret', '14087', '(+237) 654 21 87 61', '+237 694 23 50 19', 'contact@brain-booster.net', 220),
(10, 'INSTITUT SAINT JEAN', 'Formation d\'ingenieur', '8e897ad7906bed2173d0a44aec933584.jpeg', 'Yaoundé', 'Simbock-Etokoss', '14087', '+237677615364', '+237677615364', 'amngassa@yahoo.fr', 89);

-- --------------------------------------------------------

--
-- Structure de la table `espace`
--

CREATE TABLE `espace` (
  `id` int(11) NOT NULL,
  `etiquette_espace` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dimension_espace` int(11) DEFAULT NULL,
  `image_espace` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut_espace` tinyint(1) DEFAULT NULL,
  `description_espace` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agence_id` int(11) NOT NULL,
  `type_espace` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `espace`
--

INSERT INTO `espace` (`id`, `etiquette_espace`, `dimension_espace`, `image_espace`, `statut_espace`, `description_espace`, `agence_id`, `type_espace`) VALUES
(5, 'open space EtoaM1', NULL, '930065962d877cfba089db91c769a3dc.jpg', 0, 'Le meilleur plan pour les freelancers et les télétravailleurs! Des postes individuels dans un grand espace partage par d\'autres entrepreneurs. Accessibles a l\'heure( a partir de 1000f), a la journée ( a partir de 5000f) ou au mois ( a partir de 35000f)', 7, 'open space'),
(6, 'open space EligEss1', NULL, '5d9c4bbf6030db53d21039104d4884d3.jpg', 0, 'Le meilleur plan pour les freelancers et les télétravailleurs! Des postes individuels dans un grand espace partage par d\'autres entrepreneurs. Accessibles a l\'heure( a partir de 2000f), a la journée ( a partir de15000f) ou au mois ( a partir de 50000f)', 4, 'open space'),
(7, 'meeting corner EtoaM1', NULL, 'e312855ff46012f31b3e82cb8db637.jpg', 0, 'Ideal pour les professionnels qui ont besoin d\'un espace corporate pour recevoir leurs clients/partenaires disponible a partir 2000f/h', 7, 'meeting corner'),
(8, 'meeting corner EligEsso1', NULL, '8d9c4bbf6030db53d21039104d4884d3.jpg', 0, 'Ideal pour les professionnels qui ont besoin d\'un espace corporate pour recevoir leurs clients/partenaires disponible a partir 2000f/h', 4, 'meeting corner'),
(9, 'Bureaux privés EtoaM1', NULL, '7d9c4bbf6030db53d21039104d4884d3.jpg', 0, 'Efficaces pour des equipes de 2 a 4 personnes ou pour des rendez-vous d\'affaires. Juste ce qu\'il faut pour du cachet a votre activité. Disponibles(a partir de 2000f/h ou 10000f/jr) ainsi qu\'en mode résidentiel(a partir de 100 000f/mois.', 7, 'Bureaux Prives'),
(10, 'Bureaux prives EligEsso1', NULL, '6d9c4bbf6030db53d21039104d4884d3.jpg', 0, 'Spacieux,lumineux,corporates,inspirant parfait pour des équipes de 4 a 10 personnes.Vous avez une large gamme de choix en terme d\'ergonomie et de taille de bureau disponible en mode nomade(5000f/h ,25000f/jr)et en mode résident a partir de 1500000/mois  )', 4, 'Bureaux Prives'),
(11, 'ZaBP3', 22, '26573a7eb77ac656d7c93da3c3e71a95.jpeg', 0, 'Plus de convivialité, d\'échange et de partage', 4, 'open space'),
(12, 'KaBP3', 22, '04e9f82f4fbf5b9d1cc913fe9d6e757a.jpeg', 0, 'Accessible pour 10 personnes avec des avantages de services', 10, 'salle de conférence'),
(13, 'Eyang', 25, 'e9dfcaf2be186168640901e5e49a91c4.jpeg', 1, 'Haut-Niveau de formation', 10, 'Bureaux Fixes');

-- --------------------------------------------------------

--
-- Structure de la table `formule`
--

CREATE TABLE `formule` (
  `id` int(11) NOT NULL,
  `nom_formule` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `temps_formule` int(11) DEFAULT NULL,
  `prix_formule` int(11) DEFAULT NULL,
  `description_formule` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `formule`
--

INSERT INTO `formule` (`id`, `nom_formule`, `temps_formule`, `prix_formule`, `description_formule`) VALUES
(1, 'ssd', 3, 22989, 'sd8sf1d1fs');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id` int(11) NOT NULL,
  `date_debut_reservation` date DEFAULT NULL,
  `datefin_reservation` date DEFAULT NULL,
  `heure_debut_reservation` int(11) DEFAULT NULL,
  `heure_fin_reservation` int(11) DEFAULT NULL,
  `statut_reservation` tinyint(1) DEFAULT NULL,
  `visiteur_id` int(11) NOT NULL,
  `espace_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id`, `date_debut_reservation`, `datefin_reservation`, `heure_debut_reservation`, `heure_fin_reservation`, `statut_reservation`, `visiteur_id`, `espace_id`) VALUES
(2, '2021-06-24', '2021-06-25', 0, 0, 1, 1, 10),
(5, '2021-01-07', '2021-02-07', 2147483647, 2147483647, 1, 4, 7),
(6, '2021-01-07', '2021-02-07', 2147483647, 2147483647, 0, 5, 6),
(9, '2021-05-08', '2021-06-08', 3, 12, 0, 8, 10),
(10, '2021-05-08', '2023-04-08', 2, 2, 0, 9, 6),
(11, '2021-05-08', '2021-05-08', 3, 3, 0, 10, 6),
(12, '2021-05-08', '2021-06-08', 1, 25, 0, 16, 7),
(13, '2023-03-08', '2021-01-07', 22, 33, 0, 17, 10),
(14, '2021-05-08', '2021-06-08', 11, 12, 1, 19, 12),
(15, '2021-08-10', '2021-08-11', 12, 15, 0, 20, 5);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`roles`)),
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` int(11) NOT NULL,
  `reset_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `email`, `roles`, `password`, `nom`, `prenom`, `active`, `reset_token`, `image`) VALUES
(1, 'stevekamga18@gmail.com', '[\"ROLE_ADMIN\"]', '$argon2id$v=19$m=65536,t=4,p=1$b2FnREI5Ty8ubkM1clNycA$aB0G2X2YRXPJNZgt4g4FM4ohTnPrNEW9HPOFYs3FxFs', 'kuetche', 'ariel', 1, '8lKFUzZ1Z_maWksRriv3YkkucLNNXW85QWHIgpJBaD8', ''),
(3, 'ngassamarcel@gmail.com', '[\"ROLE_USER\"]', '$argon2id$v=19$m=65536,t=4,p=1$bHJCeklndHQ3amtmLlYvSA$PLJf8aW1ou8Ya7bdZ258hhEU8SM6IlS37Kjao09IMc4', 'Ngassa', 'marcel', 1, NULL, ''),
(4, 'simojoel@gmail.com', '[\"ROLE_USER\"]', '$argon2id$v=19$m=65536,t=4,p=1$Tmt5Q0s0NUhydzN0VVNxcA$NUp/iM/xM0bN4OgEzdnN5kIYkc2uR22ixtkFIFSnVdE', 'Simo', 'joel', 1, NULL, ''),
(5, 'ngayonpatrick@gmail.com', '[\"ROLE_USER\"]', '$argon2id$v=19$m=65536,t=4,p=1$WWVuenl0QUZGUS5RVlVESQ$GUgA7wGJ95urEl+en7VpO4LVQEBNFOAA4GZJEpghoBw', 'Ngayon', 'patrick', 1, NULL, ''),
(6, 'jeanpaul8@gmail.com', '[]', '$argon2id$v=19$m=65536,t=4,p=1$dUVlSDAxRGkzWC5aZFA2eQ$VZyw+dtv5cPCqntSzIYLV3gTIBqehpBiRI/dRG5dDfQ', 'jean', 'paul', 1, NULL, 'C:\\xampp\\tmp\\phpF7C3.tmp'),
(9, 'amngassa@yahoo.fr', '[\"ROLE_USER\"]', '$argon2id$v=19$m=65536,t=4,p=1$S0QuNVdqT0QvOXFTL0RrQw$+l0T+hVqplfNXqxnENIgrQanAJK0rrblHVf6tgiU7kI', 'Ngassa', 'Antoine Marie', 1, NULL, 'C:\\xampp\\tmp\\phpD294.tmp');

-- --------------------------------------------------------

--
-- Structure de la table `visiteur`
--

CREATE TABLE `visiteur` (
  `id` int(11) NOT NULL,
  `nom_complet_visiteur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse_visiteur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_visiteur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone_visiteur` int(11) DEFAULT NULL,
  `secteur_activite_visiteur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `visiteur`
--

INSERT INTO `visiteur` (`id`, `nom_complet_visiteur`, `adresse_visiteur`, `email_visiteur`, `telephone_visiteur`, `secteur_activite_visiteur`) VALUES
(1, 'Ngassa Marcel', 'Ngousso', 'axelkondjio5@gmail.com', 691008316, 'sfjsdfjhksd'),
(2, 'Marcel NGASSA KONDJIO', 'Ngousso', 'axelkondjio5@gmail.com', 691008316, 'dfsf'),
(3, 'Antoine Marie Ngassa', 'Ngousso', 'amngassa@yahoo.fr', 691008316, 'dfsf'),
(4, 'Antoine Marie', 'Ngousso', 'amngassa@yahoo.fr', 691008316, 'dfsf'),
(5, 'Ngassa Antoine Marie', 'Ngousso', 'amngassa@yahoo.fr', 691008316, 'comptabilite'),
(6, 'Ekodeck Stephane', 'Yaounde-Messassi', 'ekodeckstephane@gmail.com', 691857896, 'Data sciences'),
(7, 'Marcel NGASSA KONDJIO', 'Ngousso', 'axelkondjio5@gmail.com', 691008316, 'Data sciences'),
(8, 'Marcel NGASSA KONDJIO', 'Ngousso', 'axelkondjio5@gmail.com', 691008316, 'Data sciences'),
(9, 'Aline Ngassa', 'Ngousso', 'alinengassa@yahoo.fr', NULL, 'comptabilite'),
(10, 'Elono', 'Yaounde-jouvence', 'elonobrice@gmail.com', 672528565, 'RST'),
(16, 'Marcel NGASSA KONDJIO', 'Ngousso', 'axelkondjio5@gmail.com', 691008316, 'Data sciences'),
(17, 'Marcel NGASSA KONDJIO', 'Ngousso', 'axelkondjio5@gmail.com', 691008316, 'comptabilite'),
(19, 'Ekodeck Stephane', 'Yaounde-Messassi', 'ekodeckstephane@gmail.com', 675215875, 'Data sciences'),
(20, 'Taga Arsene', 'Yaounde-Medong', 'arsenetaga@gmail.com', 691008619, 'Startup');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `abonnement`
--
ALTER TABLE `abonnement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_351268BB2A68F4D1` (`formule_id`),
  ADD KEY `IDX_351268BBB6885C6C` (`espace_id`);

--
-- Index pour la table `activite`
--
ALTER TABLE `activite`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_B8755515F1D74413` (`abonnement_id`);

--
-- Index pour la table `agence`
--
ALTER TABLE `agence`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `espace`
--
ALTER TABLE `espace`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_6AB096DD725330D` (`agence_id`);

--
-- Index pour la table `formule`
--
ALTER TABLE `formule`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_42C849557F72333D` (`visiteur_id`),
  ADD KEY `IDX_42C84955B6885C6C` (`espace_id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_8D93D649E7927C74` (`email`);

--
-- Index pour la table `visiteur`
--
ALTER TABLE `visiteur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `abonnement`
--
ALTER TABLE `abonnement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `activite`
--
ALTER TABLE `activite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `agence`
--
ALTER TABLE `agence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `espace`
--
ALTER TABLE `espace`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `formule`
--
ALTER TABLE `formule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `visiteur`
--
ALTER TABLE `visiteur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `abonnement`
--
ALTER TABLE `abonnement`
  ADD CONSTRAINT `FK_351268BB2A68F4D1` FOREIGN KEY (`formule_id`) REFERENCES `formule` (`id`),
  ADD CONSTRAINT `FK_351268BBB6885C6C` FOREIGN KEY (`espace_id`) REFERENCES `espace` (`id`);

--
-- Contraintes pour la table `activite`
--
ALTER TABLE `activite`
  ADD CONSTRAINT `FK_B8755515F1D74413` FOREIGN KEY (`abonnement_id`) REFERENCES `abonnement` (`id`);

--
-- Contraintes pour la table `espace`
--
ALTER TABLE `espace`
  ADD CONSTRAINT `FK_6AB096DD725330D` FOREIGN KEY (`agence_id`) REFERENCES `agence` (`id`);

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `FK_42C849557F72333D` FOREIGN KEY (`visiteur_id`) REFERENCES `visiteur` (`id`),
  ADD CONSTRAINT `FK_42C84955B6885C6C` FOREIGN KEY (`espace_id`) REFERENCES `espace` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
