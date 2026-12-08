-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 08 déc. 2026 à 11:20
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hit_strike`
--

-- --------------------------------------------------------

--
-- Structure de la table `formules`
--

CREATE TABLE `formules` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prix` decimal(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `formules`
--

INSERT INTO `formules` (`id`, `nom`, `prix`) VALUES
(1, 'Formule Découverte', 25.00),
(2, 'Formule Commando', 40.00);

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `terrain_id` int(11) DEFAULT NULL,
  `formule_id` int(11) DEFAULT NULL,
  `date_resa` date NOT NULL,
  `creneau` enum('matin','apres-midi','journee') NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `utilisateur_id`, `terrain_id`, `formule_id`, `date_resa`, `creneau`, `date_creation`) VALUES
(1, 1, 4, 1, '2026-12-27', 'apres-midi', '2026-12-01 14:30:34'),
(2, 3, 5, 1, '2026-12-25', 'matin', '2026-12-01 16:13:16'),
(3, 3, 2, NULL, '2026-12-03', 'apres-midi', '2026-12-01 16:16:29');

-- --------------------------------------------------------

--
-- Structure de la table `terrains`
--

CREATE TABLE `terrains` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `taille` enum('petit','moyen','grand') NOT NULL,
  `prix` decimal(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `terrains`
--

INSERT INTO `terrains` (`id`, `nom`, `taille`, `prix`) VALUES
(1, 'Petit terrain 1', 'petit', 50.00),
(2, 'Petit terrain 2', 'petit', 50.00),
(3, 'Petit terrain 3', 'petit', 50.00),
(4, 'Petit terrain 4', 'petit', 50.00),
(5, 'Moyen terrain 1', 'moyen', 75.00),
(6, 'Moyen terrain 2', 'moyen', 75.00),
(7, 'Moyen terrain 3', 'moyen', 75.00),
(8, 'Moyen terrain 4', 'moyen', 75.00),
(9, 'Grand terrain', 'grand', 150.00);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_naissance` date NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `date_naissance`, `date_creation`) VALUES
(1, 'ARJOL', 'Mathis', 'arjolmathis@gmail.com', '$2y$12$rUgI/M0Fy.jpQO9UTJ6dgea/f7gVPy0o6RK0RWwxw4FhPwMNUEPCO', '2007-09-14', '2026-11-10 14:35:58'),
(2, 'ARJOL2', 'Mathis2', 'arjolmathis@gmail.com2', '$2y$12$jMPS5QnA4euGUcrDq7./N.mbkGUhCAfHZFy2AP6xKxEylPXUmbPEy', '1967-07-06', '2026-11-10 14:45:49'),
(3, 'dede', 'dudu', 'dededudu@wowlol.supa', '$2y$12$ddLn9gMKg8Dcf6GoQGiow.5nOyLrKs1a7/mzpdqpr6vdP..jqRM1O', '1679-06-07', '2026-12-01 14:37:20');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `formules`
--
ALTER TABLE `formules`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_reservation` (`terrain_id`,`date_resa`,`creneau`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `formule_id` (`formule_id`);

--
-- Index pour la table `terrains`
--
ALTER TABLE `terrains`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `formules`
--
ALTER TABLE `formules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `terrains`
--
ALTER TABLE `terrains`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`terrain_id`) REFERENCES `terrains` (`id`),
  ADD CONSTRAINT `reservations_ibfk_3` FOREIGN KEY (`formule_id`) REFERENCES `formules` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
